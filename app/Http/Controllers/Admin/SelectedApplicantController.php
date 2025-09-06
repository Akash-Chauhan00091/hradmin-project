<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vacancy;
use App\Models\User;
use App\Models\jobApplication;
use App\Models\JobApplicationFinalRound;
use App\Models\Department;
use App\Models\Mailformat;
use App\Models\Generalquestionpapaer;
use App\Models\Questionpaper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema; 

class SelectedApplicantController extends Controller
{
    //  
    public function list(){
        // $selected['selected_list'] = jobApplication::where('is_candidate_pass',1)->get();
        $selected['selected_list'] = jobApplication::with('finalRoundResult')->where('is_candidate_pass',1)->get();
        
        return view('admin.selected-applicant.list',$selected);
    }
}
