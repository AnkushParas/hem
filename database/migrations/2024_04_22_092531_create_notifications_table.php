<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('notification_title');
            $table->string('notification_msg');
            $table->string('notification_image');
            $table->integer('sender_id');
            $table->integer('receiver_id');
            $table->integer('aff_id');
            $table->string('notification_type');
            $table->enum('notification_read_status', ['unread', 'read'])->default('unread');
            $table->string('date_time')->nullable();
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
        Schema::dropIfExists('notifications');
    }
}
