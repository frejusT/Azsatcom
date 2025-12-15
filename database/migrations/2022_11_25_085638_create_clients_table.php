<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('prenom');
            $table->string('slug')->unique();//abonne_number
            $table->string('decoder_number')->unique();
            $table->string('account_manager')->nullable();
            $table->string('mobile1')->nullable();
            $table->string('mobile2')->nullable();
            $table->string('home1')->nullable();
            $table->string('home2')->nullable();
            $table->string('work1')->nullable();
            $table->string('work2')->nullable();
            // $table->string('telephone_whatsapp_number')->unique();
            $table->string('email')->nullable();
            // $table->string('country')->nullable();
            // $table->string('city')->nullable();
            // $table->string('nationality')->nullable();
            $table->string('address')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
}
