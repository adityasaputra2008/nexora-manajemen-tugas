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
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('scope_tag')->nullable(); // e.g. "Sprint Q3 - Cakupan D-4"
            $table->longText('description');
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('target_type', 30)->default('individual'); // 'individual' or 'group'
            $table->string('priority', 20)->default('medium'); // 'low', 'medium', 'high'
            $table->timestamp('due_date')->nullable();
            $table->string('status', 30)->default('active'); // 'draft', 'active', 'completed', 'archived'
            $table->string('attachment_path')->nullable();
            $table->string('attachment_name')->nullable();
            $table->unsignedInteger('max_score')->default(100);
            $table->unsignedInteger('passing_score')->default(75);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('assignment_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->string('recipient_type', 30)->default('user'); // 'user' or 'group'
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->foreignId('group_id')->nullable()->constrained('groups')->cascadeOnDelete();
            $table->string('status', 30)->default('pending'); // 'pending', 'in_progress', 'submitted', 'revision_required', 'completed'
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assignment_recipients');
        Schema::dropIfExists('assignments');
    }
};
