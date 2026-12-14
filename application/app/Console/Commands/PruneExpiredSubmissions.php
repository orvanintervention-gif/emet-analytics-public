<?php

namespace App\Console\Commands;

use App\Models\Document;
use App\Models\Lead;
use App\Models\QuoteSubmission;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class PruneExpiredSubmissions extends Command
{
    protected $signature = 'app:prune-expired-submissions {--execute : Supprimer les dossiers éligibles et leurs pièces jointes}';

    protected $description = 'Prévisualiser ou purger les demandes professionnelles arrivées à leur échéance de conservation';

    public function handle(): int
    {
        $closedDays = (int) config('emet.retention.closed_lead_days');
        $attachmentDays = (int) config('emet.retention.closed_attachment_days');
        $prospectDays = (int) config('emet.retention.stale_prospect_retention_days');
        $limit = (int) config('emet.retention.max_per_run');

        if ($closedDays < 365 || $attachmentDays < 30 || $prospectDays < 365 || $limit < 1 || $limit > 500) {
            $this->error('Configuration de conservation invalide. Aucun dossier modifié.');

            return self::FAILURE;
        }

        $now = CarbonImmutable::now();
        $closedCutoff = $now->subDays($closedDays);
        $attachmentCutoff = $now->subDays($attachmentDays);
        $prospectCutoff = $now->subDays($prospectDays);
        $attachmentQuery = fn (): Builder => $this->closedLeads($attachmentCutoff)
            ->where(fn (Builder $query) => $query->whereHas('documents')
                ->orWhereHas('quotes', fn (Builder $quotes) => $quotes->whereNotNull('document_path')));

        $closedCount = $this->closedLeads($closedCutoff)->count();
        $prospectCount = $this->staleProspects($prospectCutoff)->count();
        $attachmentCount = $attachmentQuery()->count();
        $expiredSessionCount = $this->countExpiredSessions();

        $this->info("Demandes perdues ou refusées, closes depuis au moins {$closedDays} jours : {$closedCount}.");
        $this->line("Prospects non convertis sans nouveau contact depuis au moins {$prospectDays} jours : {$prospectCount}.");
        $this->line("Dossiers clos avec pièces jointes à retirer après {$attachmentDays} jours : {$attachmentCount}.");
        $this->line("Sessions techniques expirées : {$expiredSessionCount}.");

        if (! $this->option('execute')) {
            $this->line('Aperçu uniquement. Aucune suppression.');

            return self::SUCCESS;
        }

        if (! config('emet.retention.enabled')) {
            $this->error('Activez EMET_RETENTION_ENABLED après revue des durées et de cet aperçu. Aucune suppression.');

            return self::FAILURE;
        }

        $errors = false;
        $deletedLeads = 0;
        $prunedAttachmentGroups = 0;

        foreach ($this->expiredLeads($closedCutoff, $prospectCutoff)->orderBy('leads.id')->limit($limit)->pluck('leads.id') as $leadId) {
            try {
                $deletedLeads += (int) $this->deleteLead((int) $leadId, $closedCutoff, $prospectCutoff);
            } catch (Throwable $exception) {
                report($exception);
                $this->warn('Une demande arrivée à échéance a été conservée après une erreur.');
                $errors = true;
            }
        }

        foreach ($attachmentQuery()->orderBy('leads.id')->limit($limit)->pluck('leads.id') as $leadId) {
            try {
                $prunedAttachmentGroups += (int) $this->deleteAttachments((int) $leadId, $attachmentCutoff);
            } catch (Throwable $exception) {
                report($exception);
                $this->warn('Les pièces d’un dossier clos ont été conservées après une erreur.');
                $errors = true;
            }
        }

        try {
            $expiredSessions = $this->pruneExpiredSessions();
        } catch (Throwable $exception) {
            report($exception);
            $this->warn('Les sessions expirées seront réessayées lors du prochain passage.');
            $expiredSessions = 0;
            $errors = true;
        }

        $pendingFiles = $this->deleteQueuedFiles($limit);
        $this->info("Demandes supprimées : {$deletedLeads}. Groupes de pièces retirés : {$prunedAttachmentGroups}. Sessions expirées supprimées : {$expiredSessions}. Fichiers en attente : {$pendingFiles}.");

        return $errors || $pendingFiles > 0 ? self::FAILURE : self::SUCCESS;
    }

    /** @return Builder<Lead> */
    private function closedLeads(CarbonImmutable $cutoff): Builder
    {
        return $this->protectRelatedRecords(
            Lead::query()
                ->whereIn('status', ['perdu', 'refuse'])
                ->whereNotNull('closed_at')
                ->where('closed_at', '<=', $cutoff),
        );
    }

    /** @return Builder<Lead> */
    private function staleProspects(CarbonImmutable $cutoff): Builder
    {
        return $this->protectRelatedRecords(
            Lead::query()
                ->whereIn('status', ['nouveau', 'a_qualifier', 'demande_recue', 'appel_a_effectuer', 'rendez_vous_reserve', 'rendez_vous_a_confirmer', 'devis_a_analyser', 'proposition_envoyee'])
                ->whereNotNull('last_inbound_contact_at')
                ->where('last_inbound_contact_at', '<=', $cutoff),
        );
    }

    /** @param Builder<Lead> $query
     * @return Builder<Lead>
     */
    private function protectRelatedRecords(Builder $query): Builder
    {
        return $query
            // Seul un rendez-vous encore à venir protège le dossier : un rendez-vous passé resté « à confirmer » ne bloque plus la purge.
            ->whereDoesntHave('appointments', fn (Builder $related) => $related->whereIn('status', ['pending', 'confirmed'])->where('ends_at', '>', now('UTC')))
            ->whereDoesntHave('tasks', fn (Builder $related) => $related->whereIn('status', ['a_faire', 'en_cours']))
            ->whereNotExists(fn (QueryBuilder $related) => $related->selectRaw('1')->from('projects')->whereColumn('projects.lead_id', 'leads.id'))
            ->whereNotExists(fn (QueryBuilder $related) => $related->selectRaw('1')->from('payments')->whereColumn('payments.lead_id', 'leads.id'))
            ->whereNotExists(fn (QueryBuilder $related) => $related->selectRaw('1')->from('outbound_notifications')
                ->whereColumn('outbound_notifications.lead_id', 'leads.id')
                ->whereIn('outbound_notifications.status', ['pending', 'failed', 'not_configured', 'processing']));
    }

    /** @return Builder<Lead> */
    private function expiredLeads(CarbonImmutable $closedCutoff, CarbonImmutable $prospectCutoff): Builder
    {
        return Lead::query()->where(function (Builder $query) use ($closedCutoff, $prospectCutoff): void {
            $query->whereIn('leads.id', $this->closedLeads($closedCutoff)->select('leads.id'))
                ->orWhereIn('leads.id', $this->staleProspects($prospectCutoff)->select('leads.id'));
        });
    }

    private function deleteLead(int $leadId, CarbonImmutable $closedCutoff, CarbonImmutable $prospectCutoff): bool
    {
        return DB::transaction(function () use ($leadId, $closedCutoff, $prospectCutoff): bool {
            $lead = $this->expiredLeads($closedCutoff, $prospectCutoff)
                ->whereKey($leadId)
                ->lockForUpdate()
                ->first();

            if ($lead === null) {
                return false;
            }

            $companyId = $lead->company_id;
            $this->queueAttachments($leadId);
            $appointmentIds = DB::table('appointments')->where('lead_id', $leadId)->pluck('id');
            $taskIds = DB::table('tasks')->where('lead_id', $leadId)->pluck('id');
            $requestIds = DB::table('project_requests')->where('lead_id', $leadId)->pluck('id');
            $quoteIds = DB::table('quote_submissions')->where('lead_id', $leadId)->pluck('id');
            $estimatorIds = DB::table('estimator_submissions')->where('lead_id', $leadId)->pluck('id');
            $documentIds = DB::table('documents')->where('lead_id', $leadId)->pluck('id');

            $auditEntities = [
                'lead' => [$leadId],
                'appointment' => $appointmentIds,
                'task' => $taskIds,
                'project_request' => $requestIds,
                'quote_submission' => $quoteIds,
                'estimator_submission' => $estimatorIds,
                'document' => $documentIds,
            ];

            foreach ($auditEntities as $entityType => $entityIds) {
                if (count($entityIds) > 0) {
                    DB::table('audit_logs')->where('entity_type', $entityType)->whereIn('entity_id', $entityIds)->delete();
                }
            }

            foreach (['documents', 'quote_submissions', 'estimator_submissions', 'appointments', 'tasks', 'outbound_notifications', 'consents', 'project_requests'] as $table) {
                DB::table($table)->where('lead_id', $leadId)->delete();
            }

            $lead->delete();

            if ($companyId !== null && ! DB::table('leads')->where('company_id', $companyId)->exists()) {
                DB::table('audit_logs')->where('entity_type', 'company')->where('entity_id', $companyId)->delete();
                DB::table('companies')->where('id', $companyId)->delete();
            }

            return true;
        }, attempts: 3);
    }

    private function deleteAttachments(int $leadId, CarbonImmutable $cutoff): bool
    {
        return DB::transaction(function () use ($leadId, $cutoff): bool {
            if ($this->closedLeads($cutoff)->whereKey($leadId)->lockForUpdate()->first() === null) {
                return false;
            }

            if ($this->queueAttachments($leadId) === []) {
                return false;
            }

            DB::table('documents')->where('lead_id', $leadId)->delete();
            DB::table('quote_submissions')->where('lead_id', $leadId)->update([
                'document_path' => null,
                'document_name' => null,
                'updated_at' => now(),
            ]);

            return true;
        }, attempts: 3);
    }

    /** @return array<int, string> */
    private function queueAttachments(int $leadId): array
    {
        $paths = Document::query()->where('lead_id', $leadId)->pluck('storage_path')
            ->merge(QuoteSubmission::query()->where('lead_id', $leadId)->whereNotNull('document_path')->pluck('document_path'))
            ->unique()->values()->all();

        foreach ($paths as $path) {
            if (! is_string($path) || ! $this->isSafePath($path)) {
                throw new RuntimeException('Chemin de pièce jointe hors du périmètre EMET.');
            }

            if (Document::query()->where('storage_path', $path)->where(fn (Builder $query) => $query->whereNull('lead_id')->orWhere('lead_id', '<>', $leadId))->exists()
                || QuoteSubmission::query()->where('document_path', $path)->where('lead_id', '<>', $leadId)->exists()) {
                throw new RuntimeException('Pièce jointe référencée par un autre dossier.');
            }

            DB::table('pending_attachment_deletions')->insertOrIgnore([
                'storage_path' => $path,
                'attempts' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $paths;
    }

    private function deleteQueuedFiles(int $limit): int
    {
        foreach (DB::table('pending_attachment_deletions')->orderBy('id')->limit($limit)->get() as $pending) {
            try {
                $path = $pending->storage_path;

                if (! is_string($path) || ! $this->isSafePath($path)
                    || Document::query()->where('storage_path', $path)->exists()
                    || QuoteSubmission::query()->where('document_path', $path)->exists()) {
                    throw new RuntimeException('Suppression de fichier bloquée : référence ou chemin à vérifier.');
                }

                $disk = Storage::disk('local');

                if ($disk->exists($path) && ! $disk->delete($path)) {
                    throw new RuntimeException('Le stockage privé a refusé la suppression d’un fichier.');
                }

                DB::table('pending_attachment_deletions')->where('id', $pending->id)->delete();
            } catch (Throwable $exception) {
                report($exception);
                DB::table('pending_attachment_deletions')->where('id', $pending->id)->update([
                    'attempts' => min(65535, $pending->attempts + 1),
                    'updated_at' => now(),
                ]);
            }
        }

        return DB::table('pending_attachment_deletions')->count();
    }

    private function expiredSessionsQuery(): ?QueryBuilder
    {
        if (config('session.driver') !== 'database') {
            return null;
        }

        $table = (string) config('session.table', 'sessions');

        if (preg_match('/\A[a-zA-Z0-9_]+\z/D', $table) !== 1) {
            return null;
        }

        $connection = DB::connection(config('session.connection'));

        if (! $connection->getSchemaBuilder()->hasTable($table)) {
            return null;
        }

        $cutoff = now()->subMinutes(max(1, (int) config('session.lifetime', 120)))->timestamp;

        return $connection->table($table)->where('last_activity', '<=', $cutoff);
    }

    private function countExpiredSessions(): int
    {
        if (config('session.driver') === 'database') {
            return $this->expiredSessionsQuery()?->count() ?? 0;
        }

        return count($this->expiredSessionFiles());
    }

    private function pruneExpiredSessions(): int
    {
        if (config('session.driver') === 'database') {
            return $this->expiredSessionsQuery()?->delete() ?? 0;
        }

        $deleted = 0;

        foreach ($this->expiredSessionFiles() as $file) {
            if (! @unlink($file->getPathname())) {
                throw new RuntimeException('La suppression d’une session expirée a échoué.');
            }

            $deleted++;
        }

        return $deleted;
    }

    /** @return array<int, \SplFileInfo> */
    private function expiredSessionFiles(): array
    {
        if (config('session.driver') !== 'file') {
            return [];
        }

        $directory = config('session.files');
        $storageRoot = realpath(storage_path());
        $sessionDirectory = is_string($directory) ? realpath($directory) : false;

        if ($storageRoot === false || $sessionDirectory === false
            || ! str_starts_with($sessionDirectory, $storageRoot.DIRECTORY_SEPARATOR)) {
            return [];
        }

        $cutoff = now()->subMinutes(max(1, (int) config('session.lifetime', 120)))->getTimestamp();

        return array_values(array_filter(File::files($sessionDirectory), function (\SplFileInfo $file) use ($sessionDirectory, $cutoff): bool {
            $path = $file->getPathname();
            $realPath = realpath($path);

            return $file->isFile()
                && ! is_link($path)
                && $realPath !== false
                && dirname($realPath) === $sessionDirectory
                && $file->getMTime() <= $cutoff;
        }));
    }

    private function isSafePath(string $path): bool
    {
        return preg_match('~\A(?:project-attachments|quotes)/[A-Za-z0-9_-]+(?:\.[A-Za-z0-9]+)?\z~D', $path) === 1;
    }
}
