<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profile_update_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->string('request_type')->default('profile_update');
            $table->string('status')->default('submitted')->index(); // draft, submitted, under_review, approved, rejected, published
            $table->text('submission_notes')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_decision_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('profile_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_update_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->string('section')->default('full'); // personal, academic, bio, qualifications, employment, identifiers, full
            $table->json('proposed_data');
            $table->json('original_data')->nullable();
            $table->string('status')->default('pending')->index(); // pending, applied, rejected
            $table->timestamps();
        });

        Schema::create('approval_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profile_update_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('comment');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action'); // login, create, update, delete, submit, review, approve, reject, publish
            $table->string('model_type')->nullable()->index();
            $table->unsignedBigInteger('model_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('approval_comments');
        Schema::dropIfExists('profile_revisions');
        Schema::dropIfExists('profile_update_requests');
    }
};
