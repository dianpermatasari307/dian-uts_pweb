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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('nama_lengkap', 150);
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('jurusan', 100)->nullable();
            $table->enum('semester', ['1','2','3','4','5','6','7','8'])->nullable();
            $table->decimal('ipk', 3, 2)->nullable();
            $table->enum('status', ['aktif','cuti','lulus','dropout'])->default('aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
