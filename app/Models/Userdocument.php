<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Userdocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_id',
        'passport_size_photograph',
        'aadhar_card_front_back',
        'pan_card',
        'medical_fitness_certificate',
        'address_proof_if_different_from_aadhar',
        '10th_certificate', 
        '12th_certificate',
        'graduation_certificate',
        'post_graduation_certificate',
        'experience_letters',
        'relieving_letter_from_last_employer',
        'salary_slips_1',
        'salary_slips_2',
        'salary_slips_3',
        'bank_name',
        'account_number',
        'ifsc_code',
        'cancelled_cheque_or_bank_passbook_copy',
        'is_bank_details_verified',
        'is_cancelled_cheque_or_bank_passbook_copy_verified',
        'is_passport_size_photograph_verified',
        'is_aadhar_card_front_back_verified',
        'is_pan_card_verified',
        'is_medical_fitness_certificate_verified',
        'is_address_proof_if_different_from_aadhar_verified',
        'is_10th_certificate_verified',
        'is_12th_certificate_verified',
        'is_graduation_certificate_verified',
        'is_post_graduation_certificate_verified',
        'is_experience_letters_verified',
        'is_relieving_letter_from_last_employer_verified',
        'is_salary_slips_1_verified',
        'is_salary_slips_2_verified',
        'is_salary_slips_3_verified',
        'ask_candidate_pending_document',
        'document_verification_completed',
        'document_verification_mail_by_user_to_hr',
        'is_have_uan_account',
        'uan_account_number',
        'uan_account_generate_steps_mail',
        'uan_account_generate_steps_mail_sent',
        'is_uan_account_number_verified',
    ];

   
    
}
