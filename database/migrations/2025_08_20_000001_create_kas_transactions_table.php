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
		Schema::create('kas_transactions', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('ekskul_id');
			$table->unsignedBigInteger('recorded_by');
			$table->enum('type', ['income', 'expense']);
			$table->unsignedBigInteger('member_id')->nullable();
			$table->decimal('amount', 12, 2);
			$table->date('date');
			$table->string('reason')->nullable();
			$table->text('notes')->nullable();
			$table->timestamps();

			$table->foreign('ekskul_id')->references('id')->on('ekstrakurikulers')->onDelete('cascade');
			$table->foreign('recorded_by')->references('id')->on('users')->onDelete('cascade');
			$table->foreign('member_id')->references('id')->on('users')->onDelete('set null');
			$table->index(['ekskul_id', 'type', 'date']);
		});
	}

	/**
	 * Reverse the migrations.
	 */
	public function down(): void
	{
		Schema::dropIfExists('kas_transactions');
	}
};


