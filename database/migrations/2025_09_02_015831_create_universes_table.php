<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('universes', function (Blueprint $table) {
        $table->id();
        $table->string('universe');
        $table->string('company');
        $table->string('age');
        $table->timestamps();
    });
}

};
