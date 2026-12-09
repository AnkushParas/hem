<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email');
            $table->text('password');
            $table->string('user_img')->nullable();
            $table->enum('gender', ['male', 'female', 'others', 'normalenorfemale']);
            $table->integer('min_age');
            $table->integer('max_age');
            $table->text('device_id')->nullable();
            $table->text('device_name')->nullable();
            $table->enum('device_type', ['iOS', 'android']);
            $table->text('device_token')->nullable();
            $table->string('email_otp');
            $table->boolean('is_email_verify')->default(0);
            $table->integer('is_fluentcrm_mail')->default(0);
            $table->enum('user_type', ['normal', 'social']);
            $table->enum('social_type', ['', 'google', 'apple']);
            $table->string('social_id')->nullable();
            $table->string('language')->default('de');
            $table->string('invite_code')->nullable();
            $table->boolean('is_notification')->default(1);
            $table->enum('affirmation_style', ['list', 'random'])->default('random');
            $table->text('payment_token')->nullable();
            $table->enum('subscription_status', ['', 'trial', 'subscription', 'cancelled','subscription trial','gift code']);
            $table->enum('is_user_active', ['pending', 'active'])->default('active');
            $table->boolean('is_trial_used')->default(0);
            $table->enum('is_subscription', ['', '7days', 'monthly', 'yearly','lifetime'])->default('');
            $table->string('subscription_plan')->nullable();
            $table->string('subscription_start_date');
            $table->string('subscription_last_date')->nullable();
            $table->float('price')->default(0);
            $table->string('currency')->nullable();
            $table->integer('accepted_invitations')->default(0);
            $table->integer('total_days')->default(0);
            $table->string('play_time')->default(3600);
            $table->dateTime('last_play_update_at')->nullable();
            $table->string('timezone')->nullable();
            $table->boolean('isSpokenAffirmation')->default(1);
            $table->integer('defaultSpeakerID')->nullable();
            $table->integer('defaultDelay')->default(5);
            $table->string('defaultBackgroundMusic')->nullable();
            $table->string('appVersion')->nullable();
            $table->dateTime('last_login_at')->nullable();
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
        Schema::dropIfExists('users');
    }
}
