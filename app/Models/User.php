<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Userdocument;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone_number',
        'father_name',
        'nationality',
        'caste_category',
        'address',
        'presently_employed',
        'total_experience', 
        'resume_cv',
        'last_position',
        'password',
        'profile_status',
        'password_dumy',
        'state',
        'name_title',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'mother_name',
        'dob',
        'personal_email',
        'personal_contact',
        'emergency_contact',
        'religion',
        'blood_group',
        'identification_mark',
        'marital_status',
        'marriage_anniversary',
        'permanent_address',
        'temporary_address',
        'highest_qualification',
        'completed_year',
        'university_detail',
        'professional_course',
    ];
 
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function jobApplication(){
        return $this->hasOne(jobApplication::class, 'user_id');
    }

    public function userDocumets(){
        return $this->hasOne(Userdocument::class, 'user_id');
    }

}
