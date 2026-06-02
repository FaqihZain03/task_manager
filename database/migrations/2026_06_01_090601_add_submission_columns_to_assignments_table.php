<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->string('submission_file')->nullable()->after('submitted_at');
            $table->text('submission_note')->nullable()->after('submission_file');
            $table->integer('progress_percentage')->default(0)->after('submission_note');
            $table->enum('status', ['not_started','on_progress','waiting_revision','revision','done'])
                ->default('not_started')->after('progress_percentage');
        });
    }

    public function down(): void
    {
        Schema::table('assignments', function (Blueprint $table) {
            $table->dropColumn(['submission_file','submission_note','progress_percentage','status']);
        });
    }
};