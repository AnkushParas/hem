<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBackgroundAudioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('background_audio', function (Blueprint $table) {
            $table->id();
            $table->string('background_title');
            $table->string('background_audio');
            $table->string('background_img');
            $table->string('background_img_first');
            $table->string('background_img_second');
            $table->integer('background_category_id');
            $table->enum('background_type', ['free', 'premium']);
            $table->text('background_desc')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('background_audio');
    }
}
