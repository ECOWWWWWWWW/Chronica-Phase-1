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
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();

            // Connected teacher/user
            $table->foreignId('teacher_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Lesson details
            $table->string('title')->default('Untitled Lesson Plan');
            $table->string('subject')->nullable();
            $table->string('section')->nullable();
            $table->string('grade_level')->nullable();
            $table->string('term')->nullable();

            // ONLYOFFICE document file details
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_type')->default('docx');
            $table->string('document_key')->nullable();

            // Approval status
            $table->enum('status', [
                'draft',
                'pending',
                'approved',
                'rejected',
                'returned',
                'archived'
            ])->default('draft');

            // Optional admin/school head feedback/comment
            $table->text('remarks')->nullable();

            $table->boolean('has_revision_changes')->default(false);

            $table->boolean('is_revision_resubmitted')->default(false);

            // Approval fields
            $table->foreignId('approved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('e_signature')->nullable();

            // Timestamps
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
