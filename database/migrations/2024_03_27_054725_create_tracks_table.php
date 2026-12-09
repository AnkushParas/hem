<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTracksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->string('track_title');
            $table->text('track_desc')->nullable();
            $table->integer('track_category_id');
            $table->integer('track_sub_category_id');
            $table->string('track_thumbnail');
            $table->string('track_thumbnail_first');
            $table->string('track_thumbnail_second');
            $table->integer('background_music_id')->nullable();
            $table->integer('background_img_id')->nullable();
            $table->enum('track_status', ['active', 'deactive'])->default('active');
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
        Schema::dropIfExists('tracks');
    }
}
