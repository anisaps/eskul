<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
	/**
	 * Run the migrations.
	 */
	public function up(): void
	{
		// Update enum to include 'bendahara'
		DB::statement("ALTER TABLE users MODIFY role ENUM('siswa','koordinator_ekskul','koordinator_sekolah','bendahara') NOT NULL DEFAULT 'siswa'");
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		DB::statement("ALTER TABLE users MODIFY role ENUM('siswa','koordinator_ekskul','koordinator_sekolah') NOT NULL DEFAULT 'siswa'");
	}
};


