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
        Schema::create('site_captions', function (Blueprint $table) {
            $table->id();
            $table->string('portfolio_title')->nullable();
            $table->longText('portfolio_desc')->nullable();
            $table->string('skill_title')->nullable();
            $table->longText('skill_desc')->nullable();
            $table->string('skill_img')->nullable();
            $table->string('client_title')->nullable();
            $table->longText('client_desc')->nullable();
            $table->string('blog_title')->nullable();
            $table->longText('blog_desc')->nullable();
            $table->string('contact_title')->nullable();
            $table->longText('contact_desc')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_captions');
    }
};
