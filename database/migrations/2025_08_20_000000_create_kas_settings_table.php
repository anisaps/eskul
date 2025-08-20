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
		Schema::create('kas_settings', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('ekskul_id');
			$table->unsignedBigInteger('created_by');
			$table->enum('frequency_type', ['weekly', 'monthly', 'custom']);
			$table->unsignedInteger('interval_value')->default(1);
			$table->date('start_date')->nullable();
			$table->decimal('amount_per_period', 12, 2)->default(0);
			$table->boolean('locked')->default(true);
			$table->timestamp('locked_at')->nullable();
			$table->timestamps();

			$table->unique('ekskul_id');
			$table->foreign('ekskul_id')->references('id')->on('ekstrakurikulers')->onDelete('cascade');
			$table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('kas_settings');
	}
};


