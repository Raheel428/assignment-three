<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->engine('InnoDB');

            $table->increments('pid');
            $table->string('title', 150);
            $table->date('start_date')->index();
            $table->date('end_date');
            $table->string('short_description', 255);

            $table->enum('phase', [
                'design',
                'development',
                'testing',
                'deployment',
                'complete',
            ])->default('design');

            // Match the unsigned integer type of the users table's primary key.
            $table->unsignedInteger('uid');

            $table->foreign('uid')
                ->references('uid')
                ->on('users')
                ->restrictOnDelete();

            $table->timestamps();
        });

        // Reject projects that end before they start, including direct database writes.
        DB::statement(
            'ALTER TABLE projects ADD CONSTRAINT chk_projects_dates CHECK (end_date >= start_date)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
