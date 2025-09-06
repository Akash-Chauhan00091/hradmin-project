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
        Schema::create('job_application_round1_answers', function (Blueprint $table) {
            $table->id();
            $table->text("user_id")->nullable();
            $table->text("department_id")->nullable();
            $table->text("vacancy_id")->nullable();
            $table->text("application_id")->nullable();
            $table->text("general_question_paper_id")->nullable();
            $table->text("round_1_set_1_answer_1")->nullable();
            $table->text("round_1_set_1_answer_2")->nullable();
            $table->text("round_1_set_1_answer_3")->nullable();
            $table->text("round_1_set_1_answer_4")->nullable();
            $table->text("round_1_set_1_answer_5")->nullable();
            $table->text("round_1_set_1_answer_6")->nullable();
            $table->text("round_1_set_1_answer_7")->nullable();
            $table->text("round_1_set_1_answer_8")->nullable();
            $table->text("round_1_set_1_answer_9")->nullable();
            $table->text("round_1_set_1_answer_10")->nullable();
            $table->text("round_1_set_1_answer_11")->nullable();
            $table->text("round_1_set_1_answer_12")->nullable();
            $table->text("round_1_set_1_answer_13")->nullable();
            $table->text("round_1_set_1_answer_14")->nullable();
            $table->text("round_1_set_1_answer_15")->nullable();
            $table->text("round_1_set_1_answer_16")->nullable();
            $table->text("round_1_set_1_answer_17")->nullable();
            $table->text("round_1_set_1_answer_18")->nullable();
            $table->text("round_1_set_1_answer_19")->nullable();
            $table->text("round_1_set_1_answer_20")->nullable();
            $table->text("round_1_set_1_answer_21")->nullable();
            $table->text("round_1_set_1_answer_22")->nullable();
            $table->text("round_1_set_1_answer_23")->nullable();
            $table->text("round_1_set_1_answer_24")->nullable();
            $table->text("round_1_set_1_answer_25")->nullable();
            $table->text("round_1_set_2_answer_1")->nullable();
            $table->text("round_1_set_2_answer_2")->nullable();
            $table->text("round_1_set_2_answer_3")->nullable();
            $table->text("round_1_set_2_answer_4")->nullable();
            $table->text("round_1_set_2_answer_5")->nullable();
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
        Schema::dropIfExists('job_application_round1_answers');
    }
};
