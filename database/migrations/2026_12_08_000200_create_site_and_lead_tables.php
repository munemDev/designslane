<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general')->index();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->longText('body')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('seo_metadata', function (Blueprint $table) {
            $table->id();
            $table->string('path')->unique();   // e.g. "/", "/logo-design"
            $table->string('title')->nullable();
            $table->string('description', 320)->nullable();
            $table->string('og_image')->nullable();
            $table->boolean('noindex')->default(false);
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->string('alt')->nullable();
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('contact')->index(); // contact, quote, ai-agent, package
            $table->string('status', 20)->default('new')->index();  // new, contacted, won, lost, spam
            $table->string('name');
            $table->string('email')->index();
            $table->string('phone', 40)->nullable();
            $table->string('project_type')->nullable();
            $table->string('budget')->nullable();
            $table->text('message')->nullable();
            $table->boolean('nda')->default(false);
            $table->string('package_slug')->nullable();
            $table->string('source_url', 500)->nullable();
            $table->json('utm')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('briefs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('session_id', 100)->nullable()->index();
            $table->string('status', 20)->default('draft')->index(); // draft, submitted, skipped
            $table->string('review_status', 20)->default('new');      // admin workflow
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->unsignedTinyInteger('furthest_step')->default(1);
            // Step 1 — business
            $table->string('business_name')->nullable();
            $table->string('slogan')->nullable();
            $table->string('industry', 60)->nullable();
            $table->string('keyword')->nullable();
            $table->text('description')->nullable();
            // Steps 2–7 — creative (multi-select answers as JSON lists)
            $table->json('logo_types')->nullable();
            $table->json('styles')->nullable();
            $table->json('colors')->nullable();
            $table->string('custom_colors')->nullable();
            $table->json('typography')->nullable();
            $table->text('target_audience')->nullable();
            $table->text('brand_values')->nullable();
            $table->json('personality')->nullable();
            $table->text('competitors')->nullable();
            $table->json('inspiration_items')->nullable(); // portfolio item ids
            $table->text('reference_urls')->nullable();
            $table->text('notes')->nullable();
            // Step 8 — contact
            $table->string('name')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('phone', 40)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('preferred_contact', 20)->nullable();
            // Step 9 — review
            $table->string('package_slug')->nullable();
            $table->boolean('terms_accepted')->default(false);
            $table->string('source_url', 500)->nullable();
            $table->json('utm')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('skipped_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('brief_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brief_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['brief_attachments', 'briefs', 'leads', 'media', 'seo_metadata', 'pages', 'settings'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
