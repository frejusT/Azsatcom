<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoryPackagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('category_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('days_disponible');
            $table->string('sku_packages')->unique();
            $table->foreignId('antenna_brand_id')->constrained();
            $table->decimal('price', 12, 2);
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
        Schema::table('category_packages', function (Blueprint $table) {
            $table->dropForeign(['antenna_brand_id']);
        });
        Schema::dropIfExists('category_packages');
    }
}
