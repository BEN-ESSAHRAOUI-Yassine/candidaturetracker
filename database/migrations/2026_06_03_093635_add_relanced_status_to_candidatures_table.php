<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE candidatures MODIFY COLUMN statut ENUM(
            'to_review', 'interview_scheduled', 'offer_received',
            'rejected', 'abandoned', 'relanced'
        ) DEFAULT 'to_review' NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE candidatures MODIFY COLUMN statut ENUM(
            'to_review', 'interview_scheduled', 'offer_received',
            'rejected', 'abandoned'
        ) DEFAULT 'to_review' NOT NULL");
    }
};
