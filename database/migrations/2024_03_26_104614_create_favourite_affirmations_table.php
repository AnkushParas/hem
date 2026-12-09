<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFavouriteAffirmationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('favourite_affirmations', function (Blueprint $table) {
            $table->id();
            $table->integer('def_id');
            $table->integer('user_id');
            $table->enum('fav_type', ['affirmation', 'track']);
            $table->boolean('is_favourite');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('favourite_affirmations');
    }
}
