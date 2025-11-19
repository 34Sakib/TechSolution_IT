<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('job_type', ['full-time', 'part-time', 'contract', 'internship', 'temporary']);
            $table->string('location');
            $table->string('department');
            $table->string('salary_range');
            $table->text('requirements');
            $table->text('responsibilities')->nullable();
            $table->text('benefits')->nullable();
            $table->date('application_deadline');
            $table->boolean('is_remote')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_listings');
    }
};