<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracked_projects', function (Blueprint $table) {
            $table->id();
            $table->string('project');
            $table->string('client');
            $table->string('status');
            $table->date('end_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracked_projects');
    }
};
