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
        Schema::create('job_application_final_rounds', function (Blueprint $table) {
            $table->id();
            $table->text("application_id")->nullable();
            $table->text("user_id")->nullable();
            $table->text("round_1_map_id")->nullable();
            $table->text("round_1_total_question")->nullable();
            $table->text("round_1_result")->nullable();
            $table->text("round_2_map_id")->nullable();
            $table->text("round_2_total_question")->nullable();
            $table->text("round_2_result")->nullable();
            $table->text("round_3_map_id")->nullable();
            $table->text("round_3_rating")->nullable();
            $table->text("final_result")->nullable();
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
        Schema::dropIfExists('job_application_final_rounds');
    }
};
