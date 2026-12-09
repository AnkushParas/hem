<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBackgroundThemeImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('background_theme_images', function (Blueprint $table) {
            $table->id();
            $table->string('background_theme_img');
            $table->integer('background_theme_category_id');
            $table->enum('background_theme_type', ['free', 'premium']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('background_theme_images');
    }
}
