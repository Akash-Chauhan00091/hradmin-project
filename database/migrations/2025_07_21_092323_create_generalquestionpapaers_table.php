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
        Schema::create('generalquestionpapaers', function (Blueprint $table) {
            $table->id();
            $table->text("general_question_paper_code")->nullable();

            for ($i = 1; $i <= 25; $i++) {
                $table->text("set_1_question_{$i}")->nullable();
                $table->text("set_1_question_{$i}_ans_1")->nullable();
                $table->text("set_1_question_{$i}_ans_2")->nullable();
                $table->text("set_1_question_{$i}_ans_3")->nullable();
                $table->text("set_1_question_{$i}_ans_4")->nullable();
                $table->string("set_1_question_{$i}_ans_final")->nullable();
            }

            for ($i = 1; $i <= 5; $i++) {
                $table->text("set_2_question_{$i}")->nullable();
                $table->text("set_2_question_{$i}_ans_1")->nullable();
                $table->text("set_2_question_{$i}_ans_2")->nullable();
            }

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
        Schema::dropIfExists('generalquestionpapaers');
    }
};
