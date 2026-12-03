<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ai_conversations')) {
            Schema::create('ai_conversations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('case_id')->nullable();
                $table->string('title');
                $table->string('category')->default('Umum');
                $table->string('status')->default('in_progress');
                $table->json('collected_items')->nullable();
                $table->json('summary_data')->nullable();
                $table->timestamp('summary_confirmed_at')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('ai_conversations', function (Blueprint $table) {
                if (!Schema::hasColumn('ai_conversations', 'case_id')) {
                    $table->unsignedBigInteger('case_id')->nullable();
                }
                if (!Schema::hasColumn('ai_conversations', 'title')) {
                    $table->string('title')->default('New conversation');
                }
                if (!Schema::hasColumn('ai_conversations', 'category')) {
                    $table->string('category')->default('Umum');
                }
                if (!Schema::hasColumn('ai_conversations', 'status')) {
                    $table->string('status')->default('in_progress');
                }
                if (!Schema::hasColumn('ai_conversations', 'collected_items')) {
                    $table->json('collected_items')->nullable();
                }
                if (!Schema::hasColumn('ai_conversations', 'summary_data')) {
                    $table->json('summary_data')->nullable();
                }
                if (!Schema::hasColumn('ai_conversations', 'summary_confirmed_at')) {
                    $table->timestamp('summary_confirmed_at')->nullable();
                }
            });
        }

        if (!Schema::hasTable('ai_messages')) {
            Schema::create('ai_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('ai_conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
                $table->string('sender');
                $table->text('content');
                $table->json('citations')->nullable();
                $table->string('attachment_path')->nullable();
                $table->string('attachment_name')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('ai_messages', function (Blueprint $table) {
                if (!Schema::hasColumn('ai_messages', 'ai_conversation_id')) {
                    $table->foreignId('ai_conversation_id')->nullable()->constrained('ai_conversations')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('ai_messages', 'sender')) {
                    $table->string('sender')->default('user');
                }
                if (!Schema::hasColumn('ai_messages', 'content')) {
                    $table->text('content')->nullable();
                }
                if (!Schema::hasColumn('ai_messages', 'citations')) {
                    $table->json('citations')->nullable();
                }
                if (!Schema::hasColumn('ai_messages', 'attachment_path')) {
                    $table->string('attachment_path')->nullable();
                }
                if (!Schema::hasColumn('ai_messages', 'attachment_name')) {
                    $table->string('attachment_name')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};