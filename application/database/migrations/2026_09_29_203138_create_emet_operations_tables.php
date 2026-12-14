<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('registration_number')->nullable();
            $table->string('activity')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone')->nullable();
            $table->string('profile')->nullable();
            $table->string('activity')->nullable();
            $table->string('status')->default('nouveau')->index();
            $table->string('source')->default('site');
            $table->timestamp('consent_at')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable();
            $table->text('description');
            $table->text('difficulty')->nullable();
            $table->json('features')->nullable();
            $table->json('demonstrates')->nullable();
            $table->string('status')->default('en_developpement')->index();
            $table->boolean('publication_allowed')->default(false);
            $table->boolean('is_published')->default(false)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('project_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('request_type')->index();
            $table->string('solution_type')->nullable();
            $table->text('description');
            $table->text('problem')->nullable();
            $table->text('users_context')->nullable();
            $table->text('workflow')->nullable();
            $table->json('tools')->nullable();
            $table->json('requested_features')->nullable();
            $table->string('timing')->nullable();
            $table->string('budget')->nullable();
            $table->string('preference')->nullable();
            $table->decimal('estimate_min', 12, 2)->nullable();
            $table->decimal('estimate_max', 12, 2)->nullable();
            $table->string('complexity')->nullable();
            $table->boolean('human_review_required')->default(true);
            $table->string('status')->default('nouveau')->index();
            $table->timestamps();
        });

        Schema::create('quote_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->nullable();
            $table->decimal('quoted_amount', 12, 2)->nullable();
            $table->string('currency', 3)->default('EUR');
            $table->string('objective')->nullable();
            $table->string('document_path')->nullable();
            $table->string('document_name')->nullable();
            $table->string('status')->default('devis_a_analyser')->index();
            $table->timestamps();
        });

        Schema::create('solutions', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->string('short_description', 500);
            $table->text('problem')->nullable();
            $table->json('features')->nullable();
            $table->json('tools')->nullable();
            $table->string('customization')->nullable();
            $table->decimal('estimate_min', 12, 2)->nullable();
            $table->decimal('estimate_max', 12, 2)->nullable();
            $table->string('delivery_hint')->nullable();
            $table->json('protocol')->nullable();
            $table->json('exclusions')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('solution_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('solution_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('estimate_min', 12, 2)->nullable();
            $table->decimal('estimate_max', 12, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('estimator_questions', function (Blueprint $table): void {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->string('help_text')->nullable();
            $table->string('input_type')->default('select');
            $table->json('options')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('estimator_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->json('conditions');
            $table->string('complexity')->default('a_cadrer');
            $table->decimal('estimate_min', 12, 2)->nullable();
            $table->decimal('estimate_max', 12, 2)->nullable();
            $table->string('delivery_hint')->nullable();
            $table->boolean('requires_human_validation')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('priority')->default(0);
            $table->timestamps();
        });

        Schema::create('estimator_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->json('answers');
            $table->text('summary')->nullable();
            $table->string('complexity')->nullable();
            $table->decimal('estimate_min', 12, 2)->nullable();
            $table->decimal('estimate_max', 12, 2)->nullable();
            $table->boolean('requires_human_validation')->default(true);
            $table->string('status')->default('brouillon');
            $table->timestamps();
        });

        Schema::create('offers', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('description', 1000);
            $table->decimal('half_day_price', 10, 2)->nullable();
            $table->decimal('full_day_price', 10, 2)->nullable();
            $table->json('included_items')->nullable();
            $table->boolean('is_bookable')->default(false);
            $table->boolean('payment_enabled')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('availability_rules', function (Blueprint $table): void {
            $table->id();
            $table->unsignedTinyInteger('weekday');
            $table->string('channel');
            $table->time('starts_at');
            $table->time('ends_at');
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->unsignedSmallInteger('buffer_minutes')->default(0);
            $table->unsignedSmallInteger('minimum_notice_minutes')->default(1440);
            $table->boolean('is_active')->default(false);
            $table->timestamps();
            $table->index(['weekday', 'channel', 'is_active']);
        });

        Schema::create('availability_blocks', function (Blueprint $table): void {
            $table->id();
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at');
            $table->string('label')->nullable();
            $table->boolean('full_day')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('service_zones', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('region')->nullable();
            $table->decimal('fee', 10, 2)->nullable();
            $table->unsignedSmallInteger('travel_minutes')->nullable();
            $table->string('notes')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('travel_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('unit')->default('minute');
            $table->decimal('rate', 10, 2)->nullable();
            $table->unsignedSmallInteger('free_allowance')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_zone_id')->nullable()->constrained()->nullOnDelete();
            $table->string('appointment_type')->default('distance');
            $table->string('offer_slug')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->default(60);
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at');
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('pending')->index();
            $table->string('confirmation_mode')->default('manual');
            $table->timestamps();
            $table->index(['starts_at', 'ends_at', 'status']);
        });

        Schema::create('payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('EUR');
            $table->string('provider')->nullable();
            $table->string('provider_reference')->nullable()->index();
            $table->string('status')->default('not_configured');
            $table->json('metadata')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_request_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category')->default('attachment');
            $table->string('storage_path');
            $table->string('original_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->text('details')->nullable();
            $table->string('status')->default('a_faire');
            $table->timestamp('due_at')->nullable()->index();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('consents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->string('purpose');
            $table->string('policy_version');
            $table->timestamp('granted_at');
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
        });

        Schema::create('publication_permissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->boolean('granted')->default(false);
            $table->string('scope')->nullable();
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();
            $table->timestamps();
        });

        Schema::create('outbound_notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->string('recipient');
            $table->string('template');
            $table->string('status')->default('pending')->index();
            $table->json('payload')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('action');
            $table->json('changes')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['entity_type', 'entity_id']);
        });

        Schema::create('settings', function (Blueprint $table): void {
            $table->string('key')->primary();
            $table->json('value')->nullable();
            $table->boolean('is_public')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('outbound_notifications');
        Schema::dropIfExists('publication_permissions');
        Schema::dropIfExists('consents');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('availability_blocks');
        Schema::dropIfExists('travel_rules');
        Schema::dropIfExists('service_zones');
        Schema::dropIfExists('availability_rules');
        Schema::dropIfExists('offers');
        Schema::dropIfExists('estimator_submissions');
        Schema::dropIfExists('estimator_rules');
        Schema::dropIfExists('estimator_questions');
        Schema::dropIfExists('solution_options');
        Schema::dropIfExists('solutions');
        Schema::dropIfExists('quote_submissions');
        Schema::dropIfExists('project_requests');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('companies');
    }
};
