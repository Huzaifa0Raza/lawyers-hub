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
        if(!schema::hastable('register')){
            schema::create('register', function(Blueprint $table){
                $table->id('user_id')->AUTO_INCREMENT()->NOTNULL()->PRIMARYKEY();
                $table->string('name');
                $table->string('email')->UNIQUE();
                $table->string('password');
                $table->string('c_password');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        schema::dropifexists('register');
    }
};