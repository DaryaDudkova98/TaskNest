<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id(); // Уникальный ID
        $table->string('title'); // Название задачи
        $table->text('description')->nullable(); // Описание (может быть пустым)
        $table->boolean('is_done')->default(false); // Выполнена или нет
        $table->date('due_date')->nullable(); // Срок выполнения
        $table->timestamps(); // created_at и updated_at
        $table->string('status')->default('not_started');
        $table->string('priority')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
