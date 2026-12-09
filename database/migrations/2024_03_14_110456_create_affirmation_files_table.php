<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffirmationFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('affirmation_files', function (Blueprint $table) {
            $table->id();
            $table->integer('aff_id');
            $table->string('aff_english')->nullable();
            $table->string('aff_german')->nullable();
            $table->string('aff_duration_english')->nullable();
            $table->string('aff_duration_german')->nullable();
            $table->integer('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affirmation_files');
    }
}
