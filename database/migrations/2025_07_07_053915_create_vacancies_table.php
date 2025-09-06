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
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->text('jod_code')->nullable();
            $table->text('job_title')->nullable();
            $table->text('department_division')->nullable();
            $table->text('job_role')->nullable();
            $table->text('location')->nullable();
            $table->text('number_of_vacancies')->nullable();
            $table->text('employment_type')->nullable();
            $table->text('minimum_qualification')->nullable();
            $table->text('experience_required')->nullable();
            $table->text('job_description')->nullable();
            $table->text('skills_required')->nullable();
            $table->text('salary_range')->nullable();
            $table->text('application_deadline')->nullable();
            $table->text('status')->nullable();
            $table->text('posting_date')->nullable();
            $table->text('contact_email')->nullable();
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
        Schema::dropIfExists('vacancies');
    }
};
