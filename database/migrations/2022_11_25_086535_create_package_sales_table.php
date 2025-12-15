<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackageSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('package_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained(); 
            $table->string('slug')->unique();            
            $table->decimal('sum_of', 12, 2);            
            $table->foreignId('category_package_id')->constrained(); 
            $table->integer('time_period_suscription');
            $table->dateTime('subscription_ends_on');
            $table->dateTime('alert_start_on');
            //if eventListenere then on login event listeners must check
            //for all salesInfo with subscription_ends_on = date now()
            //then update foreach salesinfo the reminder_has_past fields to true
            $table->boolean('reminder_has_past')->default(false);// update if subscription_ends_on = date now()
            $table->boolean('reminder_sent')->default(false);// update this from the close icon receiving data by id
            $table->string('account');
            $table->text('description');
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
        Schema::table('package_sales', function (Blueprint $table) {
            $table->dropForeign(['client_id', 'category_package_id']);
        });
        Schema::dropIfExists('package_sales');
    }
}
