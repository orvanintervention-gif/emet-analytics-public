<?php

namespace App\Actions;

use App\Models\Document;
use App\Models\EstimatorSubmission;
use App\Models\Lead;
use App\Models\ProjectRequest;
use App\Models\QuoteSubmission;
use App\Support\PublicSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Throwable;

class SubmitProject
{
    public function __construct(
        private EstimateProject $estimateProject,
        private PublicSettings $publicSettings,
        private ResolveCompany $resolveCompany,
    ) {}

    /** @param array<string, mixed> $data */
    public function handle(array $data, string $requestType, string $ipAddress): ProjectRequest
    {
        if ($requestType === 'assistant' && ($data['consent_contact'] ?? false) !== true) {
            throw new InvalidArgumentException('La transmission de la conversation nécessite un accord explicite.');
        }

        $storedFiles = [];

        try {
            foreach ($data['attachments'] ?? [] as $attachment) {
                if ($attachment instanceof UploadedFile) {
                    $storedFiles[] = [
                        'path' => $attachment->store('project-attachments', 'local'),
                        'file' => $attachment,
                        'category' => 'attachment',
                    ];
                }
            }

            if (($data['quote_file'] ?? null) instanceof UploadedFile) {
                $storedFiles[] = [
                    'path' => $data['quote_file']->store('quotes', 'local'),
                    'file' => $data['quote_file'],
                    'category' => 'quote',
                ];
            }

            return DB::transaction(function () use ($data, $requestType, $ipAddress, $storedFiles): ProjectRequest {
                $estimateAnswers = $data['estimate_answers'] ?? [];
                $estimate = $requestType === 'estimate' ? $this->estimateProject->evaluate($estimateAnswers) : null;
                $status = match ($requestType) {
                    'quote' => 'devis_a_analyser',
                    'callback' => 'appel_a_effectuer',
                    default => 'nouveau',
                };
                $company = $this->resolveCompany->handle($data);
                $lead = Lead::create([
                    'company_id' => $company?->id,
                    'name' => $data['name'],
                    'email' => filled($data['email'] ?? null) ? mb_strtolower(trim((string) $data['email'])) : null,
                    'phone' => $data['phone'] ?? null,
                    'profile' => $data['profile'] ?? null,
                    'activity' => $data['activity'] ?? null,
                    'status' => $status,
                    'source' => match ($requestType) {
                        'callback' => 'rappel_site',
                        'assistant' => 'assistant_site',
                        default => 'site',
                    },
                    'last_inbound_contact_at' => now(),
                    'ip_hash' => hash_hmac('sha256', $ipAddress, (string) config('app.key')),
                ]);

                $projectRequest = ProjectRequest::create([
                    'lead_id' => $lead->id,
                    'request_type' => $requestType,
                    'solution_type' => $data['solution_type'] ?? ($estimateAnswers['type'] ?? null),
                    'description' => $data['description'],
                    ...($requestType === 'assistant' ? ['assistant_transcript' => $data['assistant_transcript'] ?? null] : []),
                    'problem' => $data['problem'] ?? null,
                    'users_context' => $data['users_context'] ?? null,
                    'workflow' => $data['workflow'] ?? null,
                    'tools' => isset($data['tools']) && trim((string) $data['tools']) !== '' ? [trim((string) $data['tools'])] : [],
                    'requested_features' => $data['features'] ?? ($estimateAnswers['features'] ?? []),
                    'timing' => $data['timing'] ?? null,
                    'budget' => $data['budget'] ?? null,
                    'preference' => $data['preference'] ?? ($estimateAnswers['preference'] ?? null),
                    'estimate_min' => $estimate['estimate_min'] ?? null,
                    'estimate_max' => $estimate['estimate_max'] ?? null,
                    'complexity' => $estimate['complexity'] ?? null,
                    'human_review_required' => true,
                    'status' => $status,
                ]);

                if ($requestType === 'quote') {
                    $quoteDocument = collect($storedFiles)->firstWhere('category', 'quote');
                    QuoteSubmission::create([
                        'lead_id' => $lead->id,
                        'provider' => $data['provider'] ?? null,
                        'quoted_amount' => $data['quoted_amount'] ?? null,
                        'quote_date' => $data['quote_date'] ?? null,
                        'objective' => $data['objective'] ?? null,
                        'document_path' => $quoteDocument['path'] ?? null,
                        'document_name' => $quoteDocument['file']->getClientOriginalName() ?? null,
                        'transmission_authorized_at' => now(),
                        'status' => 'devis_a_analyser',
                    ]);
                }

                foreach ($storedFiles as $storedFile) {
                    $file = $storedFile['file'];
                    Document::create([
                        'lead_id' => $lead->id,
                        'project_request_id' => $projectRequest->id,
                        'category' => $storedFile['category'],
                        'storage_path' => $storedFile['path'],
                        'original_name' => $file->getClientOriginalName(),
                        'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                        'size_bytes' => $file->getSize(),
                    ]);
                }

                if ($requestType === 'quote') {
                    DB::table('consents')->insert([
                        'lead_id' => $lead->id,
                        'purpose' => 'analyse_devis_transmis',
                        'policy_version' => $this->publicSettings->all()['privacy_policy_version'],
                        'granted_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($requestType === 'apercu' && ($data['consent_preview'] ?? false) === true) {
                    DB::table('consents')->insert([
                        'lead_id' => $lead->id,
                        'purpose' => 'envoi_apercu_a_vos_couleurs',
                        'policy_version' => $this->publicSettings->all()['privacy_policy_version'],
                        'granted_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($requestType === 'assistant' && ($data['consent_contact'] ?? false) === true) {
                    DB::table('consents')->insert([
                        'lead_id' => $lead->id,
                        'purpose' => 'transmission_conversation_assistant',
                        'policy_version' => $this->publicSettings->all()['privacy_policy_version'],
                        'granted_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($requestType === 'estimate') {
                    EstimatorSubmission::create([
                        'lead_id' => $lead->id,
                        'answers' => $estimateAnswers,
                        'summary' => $this->estimateSummary($estimateAnswers),
                        'complexity' => $estimate['complexity'],
                        'estimate_min' => $estimate['estimate_min'],
                        'estimate_max' => $estimate['estimate_max'],
                        'requires_human_validation' => true,
                        'status' => 'a_etudier',
                    ]);
                }

                return $projectRequest->load('lead');
            }, attempts: 3);
        } catch (Throwable $exception) {
            Storage::disk('local')->delete(array_column($storedFiles, 'path'));

            throw $exception;
        }
    }

    /** @param array<string, mixed> $answers */
    private function estimateSummary(array $answers): string
    {
        $features = $answers['features'] ?? [];

        return implode(' · ', array_filter([
            $answers['type'] ?? null,
            $answers['users'] ?? null,
            'Fonctions envisagées : '.(count($features) ? implode(', ', $features) : 'à préciser'),
        ]));
    }
}
