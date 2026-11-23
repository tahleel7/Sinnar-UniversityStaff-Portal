<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faculty_research_interests', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('research_interest_id');
            $table->foreignId('verified_by_user_id')->nullable()->after('is_verified')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::table('faculty_research_interests', function (Blueprint $table) {
            $table->dropForeign(['verified_by_user_id']);
            $table->dropColumn(['is_verified', 'verified_by_user_id', 'verified_at']);
        });
    }
};
