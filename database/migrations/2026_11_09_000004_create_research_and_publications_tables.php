<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->text('title_ar')->nullable();
            $table->text('title_en');
            $table->string('publication_type'); // journal_article, conference_paper, book, book_chapter, thesis, other
            $table->text('abstract_ar')->nullable();
            $table->text('abstract_en')->nullable();
            $table->unsignedSmallInteger('publication_year');
            $table->date('publication_date')->nullable();
            $table->string('journal_or_conference_name')->nullable();
            $table->string('volume')->nullable();
            $table->string('issue')->nullable();
            $table->string('pages')->nullable();
            $table->string('doi')->nullable()->index();
            $table->text('publisher_url')->nullable();
            $table->text('repository_url')->nullable();
            $table->string('language', 10)->default('en');
            $table->string('verification_status')->default('pending')->index(); // pending, verified, rejected
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('publication_authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained()->cascadeOnDelete();
            $table->foreignId('faculty_member_id')->nullable()->constrained()->nullOnDelete();
            $table->string('author_name_ar')->nullable();
            $table->string('author_name_en');
            $table->unsignedSmallInteger('author_order')->default(1);
            $table->boolean('is_corresponding')->default(false);
            $table->string('affiliation_ar')->nullable();
            $table->string('affiliation_en')->nullable();
            $table->timestamps();
        });

        Schema::create('research_projects', function (Blueprint $table) {
            $table->id();
            $table->text('title_ar')->nullable();
            $table->text('title_en');
            $table->text('abstract_ar')->nullable();
            $table->text('abstract_en')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status')->default('ongoing'); // ongoing, completed, proposed
            $table->string('funding_source')->nullable();
            $table->string('grant_number')->nullable();
            $table->decimal('budget', 14, 2)->nullable();
            $table->string('currency', 10)->default('SDG');
            $table->text('project_url')->nullable();
            $table->string('verification_status')->default('pending')->index(); // pending, verified, rejected
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('faculty_projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('research_project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('faculty_member_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('researcher'); // principal_investigator, co_investigator, researcher, consultant
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty_projects');
        Schema::dropIfExists('research_projects');
        Schema::dropIfExists('publication_authors');
        Schema::dropIfExists('publications');
    }
};
