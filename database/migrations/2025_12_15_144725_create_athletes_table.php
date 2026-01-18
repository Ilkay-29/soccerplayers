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
       Schema::create('athletes', function (Blueprint $table) {
    $table->id(); // primary key, auto increment

    $table->string('name', 50);
    $table->string('sport', 25);
    $table->string('club', 80);
    $table->integer('salary')->nullable(); // mag leeg zijn
    $table->boolean('active');
    $table->date('date_of_birth');
    $table->integer('total_goals');

    $table->timestamps(); // created_at + updated_at
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('athletes');
    }
};
