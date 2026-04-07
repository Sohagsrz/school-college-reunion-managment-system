<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('helpline_contacts', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('designation', 200)->nullable();
            $table->string('mobile', 15);
            $table->string('facebook_url', 500)->nullable();
            $table->string('area', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helpline_contacts');
    }
};
