<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archived_emails', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->boolean('has_email')->default(false);
            $table->boolean('has_reddit')->default(false);
            $table->timestamp('archived_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archived_emails');
    }
};
