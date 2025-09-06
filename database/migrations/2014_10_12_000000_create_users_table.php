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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->text('phone_number')->nullable();
            $table->text('father_name')->nullable();
            $table->text('nationality')->nullable();
            $table->text('caste_category')->nullable();
            $table->text('address')->nullable();
            $table->text('presently_employed')->nullable();
            $table->text('total_experience')->nullable();
            $table->text('resume_cv')->nullable();
            $table->text('last_position')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
};
