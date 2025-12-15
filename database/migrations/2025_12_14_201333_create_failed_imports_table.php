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
        Schema::create('failed_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('import_log_id')->constrained()->onDelete('cascade');
            $table->integer('row_number');
            $table->string('field');
            $table->text('error_message');
            $table->json('row_data')->nullable();
            $table->timestamps();
            
            $table->index('import_log_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('failed_imports');
    }
};