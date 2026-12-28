<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('status');
            $table->decimal('price', 12, 2)->nullable();
            $table->timestamps();

            // DB enforces label uniqueness per project; form requests mirror this for 422 errors.
            $table->unique(['project_id', 'label']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
