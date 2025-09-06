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
        Schema::create('questionpapers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('department_id')->nullable(); // consider foreign key if needed

            for ($i = 1; $i <= 25; $i++) {
                $table->text("question_{$i}")->nullable();
                $table->text("question_{$i}_ans_1")->nullable();
                $table->text("question_{$i}_ans_2")->nullable();
                $table->text("question_{$i}_ans_3")->nullable();
                $table->text("question_{$i}_ans_4")->nullable();
                $table->string("question_{$i}_ans_final")->nullable();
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
        Schema::dropIfExists('questionpapers');
    }
};
