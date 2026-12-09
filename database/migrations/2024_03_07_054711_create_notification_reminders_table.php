<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationRemindersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notification_reminders', function (Blueprint $table) {
            $table->id();
            $table->text('days')->nullable();
            $table->string('start_time');
            $table->string('end_time');
            $table->integer('times_per_day');
            $table->string('timezone');
            $table->integer('user_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('notification_reminders');
    }
}
