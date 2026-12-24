<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('language_tests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->index();
            $table->date('test_date')->index();
            $table->string('start_time');
            $table->string('end_time')->nullable();
            $table->string('location');
            $table->unsignedInteger('fee');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('registered_count')->default(0);
            $table->date('registration_deadline');
            $table->string('status')->index();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('language_tests');
    }
};
