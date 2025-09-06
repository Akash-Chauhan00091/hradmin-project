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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();   
            $table->text('candidate_name')->nullable();
            $table->text('email')->nullable();
            $table->text('phone_number')->nullable();
            $table->text('father_name')->nullable();
            $table->text('nationality')->nullable();
            $table->text('caste_category')->nullable();
            $table->text('address')->nullable();
            $table->text('position_applied')->nullable();
            $table->text('source_of_vacancy')->nullable();
            $table->text('presently_employed')->nullable();
            $table->text('total_experience')->nullable();
            $table->text('resume_cv')->nullable();
            $table->text('last_position')->nullable();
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
        Schema::dropIfExists('job_applications');
    }
};
