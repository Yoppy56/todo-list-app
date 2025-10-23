<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
{
    Schema::create('todos', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->boolean('is_done')->default(false);
        $table->timestamp('completed_at')->nullable();
        $table->timestamps(); // otomatis buat created_at dan updated_at
        $table->dateTime('completed_at')->nullable();

    });
}

    public function down(): void
    {
        Schema::dropIfExists('todos');
    }
};
