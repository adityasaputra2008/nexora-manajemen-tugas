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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip')->nullable()->unique()->after('email');
            $table->string('role', 30)->default('member')->index()->after('nip');
            $table->string('status', 30)->default('pending')->index()->after('role');
            $table->foreignId('department_id')->nullable()->after('status')->constrained('departments')->nullOnDelete();
            $table->string('phone', 30)->nullable()->after('department_id');
            $table->string('avatar')->nullable()->after('phone');
            $table->text('rejection_reason')->nullable()->after('avatar');
            $table->timestamp('approved_at')->nullable()->after('rejection_reason');
            $table->foreignId('approved_by')->nullable()->after('approved_at')->constrained('users')->nullOnDelete();
            $table->softDeletes()->after('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn([
                'nip',
                'role',
                'status',
                'department_id',
                'phone',
                'avatar',
                'rejection_reason',
                'approved_at',
                'approved_by',
                'deleted_at',
            ]);
        });
    }
};
