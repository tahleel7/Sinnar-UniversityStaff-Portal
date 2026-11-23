<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculty_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_rank_id')->constrained();
            $table->foreignId('specialization_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employment_status_id')->nullable()->constrained()->nullOnDelete();

            $table->string('first_name_ar');
            $table->string('last_name_ar');
            $table->string('first_name_en');
            $table->string('last_name_en');
            $table->string('slug')->unique();

            $table->string('title_ar')->nullable();
            $table->string('title_en')->nullable();
            $table->string('gender', 10)->default('male');
            $table->string('institutional_email')->nullable()->unique();
            $table->string('phone_office')->nullable();
            $table->string('office_location')->nullable();

            $table->string('sub_specialization_ar')->nullable();
            $table->string('sub_specialization_en')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('biography_ar')->nullable();
            $table->text('biography_en')->nullable();

            $table->string('profile_status')->default('draft')->index(); // draft, submitted, under_review, approved, rejected, published
            $table->boolean('is_public')->default(false)->index();
            $table->timestamp('published_at')->nullable();
            $table->unsignedTinyInteger('completion_percentage')->default(20);

            $table->string('external_ref_id')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('faculty_qualifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('degree_id')->nullable()->constrained()->nullOnDelete();
            $table->string('degree_name_custom')->nullable();
            $table->string('specialization_ar');
            $table->string('specialization_en')->nullable();
            $table->string('university_ar');
            $table->string('university_en')->nullable();
            $table->string('country_ar')->nullable();
            $table->string('country_en')->nullable();
            $table->unsignedSmallInteger('graduation_year');
            $table->string('document_path')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('employment_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->string('institution_ar');
            $table->string('institution_en')->nullable();
            $table->string('position_ar');
            $table->string('position_en')->nullable();
            $table->string('department_ar')->nullable();
            $table->string('department_en')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();
            $table->timestamps();
        });

        Schema::create('research_interests', function (Blueprint $table) {
            $table->id();
            $table->string('name_ar');
            $table->string('name_en');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('faculty_research_interests', function (Blueprint $table) {
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->foreignId('research_interest_id')->constrained()->cascadeOnDelete();
            $table->primary(['faculty_member_id', 'research_interest_id'], 'faculty_interest_pk');
            $table->timestamps();
        });

        Schema::create('academic_identifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->string('identifier_type'); // orcid, google_scholar, scopus, researchgate, other
            $table->string('identifier_value');
            $table->text('url')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_identifiers');
        Schema::dropIfExists('faculty_research_interests');
        Schema::dropIfExists('research_interests');
        Schema::dropIfExists('employment_history');
        Schema::dropIfExists('faculty_qualifications');
        Schema::dropIfExists('faculty_members');
    }
};
