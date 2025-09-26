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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // $table->string('type');
            $table->string('image');
            $table->string('lencese_image');
            $table->enum('gender' , ['male' , 'female']);
            $table->string('birth_date');
            $table->string('national_id');
            $table->string('passport');
            $table->string('address');
            $table->string('phone');
            $table->string('email');
            // $table->string('status');
            $table->string('license');
            $table->string('nationality');
            $table->string('family_phone');
            $table->string('family_address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
