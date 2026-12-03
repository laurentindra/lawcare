<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('legal_cases')) {
            Schema::create('legal_cases', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('ai_conversation_id')->nullable();
                $table->unsignedBigInteger('lawyer_id')->nullable();
                $table->string('case_number')->unique();
                $table->string('title');
                $table->string('category')->default('General Law');
                $table->string('status')->default('open'); // draft, open, in_progress, resolved, closed
                $table->string('priority')->default('medium'); // low, medium, high
                $table->string('jurisdiction')->default('Republik Indonesia');
                $table->text('description')->nullable();
                $table->string('next_action')->nullable();
                $table->date('next_deadline')->nullable();
                $table->unsignedTinyInteger('progress')->default(15);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('case_notes')) {
            Schema::create('case_notes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('legal_case_id')->constrained('legal_cases')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('body')->nullable();
                $table->string('type')->default('update'); // update, milestone, note
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('consultations')) {
            Schema::create('consultations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('lawyer_id')->nullable();
                $table->string('lawyer_name')->nullable();
                $table->unsignedBigInteger('legal_case_id')->nullable();
                $table->unsignedBigInteger('ai_conversation_id')->nullable();
                $table->string('topic');
                $table->string('mode')->default('video'); // video, chat, in_person
                $table->dateTime('scheduled_at');
                $table->unsignedSmallInteger('duration_minutes')->default(45);
                $table->unsignedBigInteger('fee')->default(250000);
                $table->string('status')->default('confirmed'); // pending, confirmed, completed, cancelled
                $table->string('meeting_link')->nullable();
                $table->text('notes')->nullable();
                $table->unsignedTinyInteger('rating')->nullable();
                $table->text('review')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('legal_case_id')->nullable();
                $table->string('title');
                $table->string('type')->default('consultation'); // consultation, court_hearing, mediation, document_signing, other
                $table->string('with_whom')->nullable();
                $table->string('location_or_link')->nullable();
                $table->dateTime('scheduled_at');
                $table->string('status')->default('upcoming'); // upcoming, completed, cancelled
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('client_documents')) {
            Schema::create('client_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('legal_case_id')->nullable();
                $table->string('title');
                $table->string('category')->default('evidence'); // contract, evidence, identity, court_filing, correspondence, other
                $table->string('file_path');
                $table->string('file_name');
                $table->unsignedBigInteger('file_size')->default(0);
                $table->string('mime_type')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('legal_checks')) {
            Schema::create('legal_checks', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('area');
                $table->string('title');
                $table->json('answers')->nullable();
                $table->unsignedTinyInteger('score')->default(0);
                $table->string('risk_level')->default('medium'); // low, medium, high
                $table->text('recommendation')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('legal_articles')) {
            Schema::create('legal_articles', function (Blueprint $table) {
                $table->id();
                $table->string('type')->default('library'); // library | news
                $table->string('slug')->unique();
                $table->string('title');
                $table->string('category');
                $table->string('reference_code')->nullable();
                $table->text('summary');
                $table->longText('content');
                $table->string('author')->nullable();
                $table->string('status_badge')->nullable();
                $table->unsignedTinyInteger('read_minutes')->default(4);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('client_notifications')) {
            Schema::create('client_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->text('message');
                $table->string('category')->default('system'); // case, consultation, appointment, payment, system
                $table->string('action_url')->nullable();
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('payments')) {
            Schema::create('payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('consultation_id')->nullable();
                $table->string('invoice_number')->unique();
                $table->string('description');
                $table->unsignedBigInteger('amount');
                $table->string('payment_method')->default('virtual_account');
                $table->string('status')->default('unpaid'); // unpaid, paid, refunded, expired
                $table->date('due_date')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('saved_items')) {
            Schema::create('saved_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('item_type'); // lawyer, library, news, case, ai_summary
                $table->unsignedBigInteger('item_id');
                $table->string('title');
                $table->string('subtitle')->nullable();
                $table->string('url')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'item_type', 'item_id']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_items');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('client_notifications');
        Schema::dropIfExists('legal_articles');
        Schema::dropIfExists('legal_checks');
        Schema::dropIfExists('client_documents');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('consultations');
        Schema::dropIfExists('case_notes');
        Schema::dropIfExists('legal_cases');
    }
};