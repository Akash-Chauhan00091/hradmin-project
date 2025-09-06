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
        Schema::create('userdocuments', function (Blueprint $table) {
            $table->id();
            $table->text("user_id")->nullable();
            $table->text("passport_size_photograph")->nullable();
            $table->text("aadhar_card_front")->nullable();
            $table->text("aadhar_card_back")->nullable();
            $table->text("pan_card")->nullable();
            $table->text("medical_fitness_certificate")->nullable();
            $table->text("address_proof_if_different_from_aadhar")->nullable();
            $table->text("10th_certificate")->nullable();
            $table->text("12th_certificate")->nullable();
            $table->text("graduation_certificate")->nullable();
            $table->text("post_graduation_certificate")->nullable();
            $table->text("experience_letters")->nullable();
            $table->text("relieving_letter_from_last_employer")->nullable();
            $table->text("salary_slips_1")->nullable();
            $table->text("salary_slips_2")->nullable();
            $table->text("salary_slips_3")->nullable();
            $table->text("bank_name")->nullable();
            $table->text("account_number")->nullable();
            $table->text("ifsc_code")->nullable();
            $table->text("cancelled_cheque_or_bank_passbook_copy")->nullable();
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
        Schema::dropIfExists('userdocuments');
    }
};
