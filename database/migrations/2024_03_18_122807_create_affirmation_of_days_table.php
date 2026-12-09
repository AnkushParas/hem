<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffirmationOfDaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('affirmation_of_days', function (Blueprint $table) {
            $table->id();
            $table->integer('affirmation_id');
            $table->text('affirmation_list');
            $table->string('affirmation_img');
            $table->string('background_theme_category_name')->nullable();
            $table->integer('user_id');
            $table->string('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affirmation_of_days');
    }
}
