<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('nickname', 120);
            $table->string('email', 160);
            $table->text('message');
            $table->string('status', 20)->default('baru')->index(); // baru, dibaca, dibalas
            $table->text('admin_reply')->nullable();
            $table->foreignId('replied_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('replied_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_inquiries');
    }
};
