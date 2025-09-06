<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_application_round3s', function (Blueprint $table) {
            $table->id();
            $table->text("application_id")->nullable();
            $table->text("user_id")->nullable();
            $table->text("round_3_message_input")->nullable();
            $table->text("is_round_3_mail_sent")->nullable();
            $table->text("is_round_3_pass")->nullable();
            $table->text("is_round_3_completed")->nullable();
            $table->text("round_1_id")->nullable();
            $table->text("round_2_id")->nullable();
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
        Schema::dropIfExists('job_application_round3s');
    }
};
