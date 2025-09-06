<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Vacancy;
use App\Models\jobApplication;
use App\Models\Mailformat;
use App\Models\Generalquestionpapaer;
use App\Models\User;
use Illuminate\Support\Facades\Schema;
use App\Models\JobApplicationRound1;
use App\Models\JobApplicationRound2;
use App\Models\JobApplicationRound3;
use App\Models\Interviewerlist;

class AdminController extends Controller
{

    public function loginAdmin(Request $request){
        $validate = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
              $admin = DB::table('admins')->where(['email' => $request->email])->first();
              
              if($admin){
                if($admin->status != 1){
                    return response()->json(['status' => 301, 'message' => 'Your account is inactive or blocked. Please contact the HR administrator for assistance.']);
                }
                $pass = Hash::check($request->password,$admin->password);
                if($pass){
                   $otp = rand(100000, 999999);
                   $updated = DB::table('admins')->where('id', $admin->id)->update(['check_otp' => $otp]);
                    if(!$updated){
                        return response()->json(['status' => 500, 'message' => 'Failed to update OTP']);
                    }
                    Mail::raw("Your OTP Code is: $otp", function($message) use ($admin){
                        $message->to($admin->email)->subject('Your OTP Code');
                    });
                    Session::put('admin_email', $admin->email);
                    return response()->json([
                        "status" => 200,
                        "message" => "OTP sent to your email, Please Check!",
                    ]);
                }else{
                    return response()->json(['status' => 302, 'message' => 'Password Invalid']);
                }
              }else{
                return response()->json(['status' => 301, 'message' => 'Email ID Invalid']);
              }
        }
    }


    public function verifyAdminotp(Request $request){
        // return $request->all();
         $validate = Validator::make($request->all(),[
            'otp'=>'required|numeric|digits:6',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            $email = Session::get('admin_email');
            if(!$email){
                return response()->json(['status' => 301, 'message' => 'Session expired, please try again.']);
            }
            $admin = Admin::where('email',$email)->first();
            if (!$admin || $request->otp != $admin->check_otp) {
                return response()->json([
                    'status' => 302,
                    'message' => 'Invalid OTP'
                ]);
            }
            $admin->update(['check_otp' => null]);
            $updated = DB::table('admins')->where('id', $admin->id)->update(['check_otp' => null]);
            Session::put('admin_logged_id',$admin->id);
            return response()->json(['status' => 200, 'message' => 'Login Successful.']);
          }
    }


    public function resentAdminotp(){ 
        $email = Session::get('admin_email');
        $admin = DB::table('admins')->where('email',$email)->first();
        if(!$email){
            return response()->json(['status' => 301, 'message' => 'Session expired, please try again.']);
        }
        $otp = rand(100000, 999999);
        $updated = DB::table('admins')->where('id', $admin->id)->update(['check_otp' => $otp]);        
        if(!$updated){
            return response()->json(['status' => 500, 'message' => 'Failed to update OTP']);
        }
        Mail::raw("Your OTP Code is: $otp", function($message) use ($admin){
            $message->to($admin->email)->subject('Your OTP Code');
        });
        return response()->json([
            "status" => 200,
            "message" => "OTP sent to your email, Please Check!",
        ]);
    } 

    
    
    public function adminDashboard(){   
        $id = Session::get('admin_logged_id');
        $email = Session::get('admin_email');
        $admin['login_admin'] = DB::Table('admins')->where('id',$id)->first();
        $admin['subhr'] = Admin::where('role',2)->count();
        $admin['departments'] = Department::count();
        $admin['designation'] = Designation::count();
        $admin['vacancy'] = Vacancy::count();
        $admin['jobapplications'] = jobApplication::where('application_status',1)->count(); 
        $admin['selected_applicant'] = jobApplication::where('is_candidate_pass',1)->count(); 
        $admin['interviewerlist'] = Interviewerlist::count(); 
        $admin['generalquestionpapaers'] = Generalquestionpapaer::count(); 
        $admin['mailformat'] = Mailformat::count(); 
        $admin['users'] = User::whereHas('jobApplication', function ($query) {
            $query->where('final_selection', 1);
        })->with(['jobApplication' => function ($query) {
            $query->where('final_selection', 1); 
        }])->count();
        return view('admin.dashboard',$admin);
    }

    public function subHrList(){
        $admin['subhr'] = Admin::where('role',2)->get();
        return view('admin.sub-hr-list.list',$admin);
    }
    public function subHrcreate(){
        return view('admin.sub-hr-list.create'); 
    }
    public function subHrlistaddrecode(Request $request){
        // return $request->all();
          $validate = Validator::make($request->all(),[
            'email' => 'required|email|unique:admins,email',
            'name'=>'required|min:4',
            'password'=>'required|min:4',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $admin = new Admin;
            // Get the last admin with a unique_id like 'ALP-HR-0001'
            $lastAdmin = Admin::where('unique_id', 'LIKE', 'ALP-HR-%')->orderByDesc('id')->first();

            if ($lastAdmin && preg_match('/ALP-HR-(\d+)/', $lastAdmin->unique_id, $matches)) {
                $number = (int)$matches[1] + 1;
            } else {
                $number = 1;
            }

            $newUniqueId = 'ALP-HR-' . str_pad($number, 4, '0', STR_PAD_LEFT);

            // Assign to the admin model
            $admin->unique_id = $newUniqueId;
            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->password = Hash::make($request->password);
            $admin->check_password = $request->password; 
            $admin->status = 1; 
            $admin->role = 2;

            // ✅ Handle digital signature upload
            if ($request->hasFile('digital_signature')) {
                $file = $request->file('digital_signature');

                // Create upload path
                $destinationPath = 'upload/hr-signature/'. $admin->name .'-HR/';

                // Generate unique file name
                $filename = time() . '_Digital_Signature.' . $file->getClientOriginalExtension();

                // Move file to path
                $file->move(public_path($destinationPath), $filename);

                // Save path in DB
                $admin->digital_signature = $destinationPath . $filename;
            }

            $save = $admin->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Sub HR Added!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

    public function subHrid($id){
        $admin['subhr'] = Admin::where('id',$id)->first();
        return view('admin.sub-hr-list.edit',$admin);
    } 

    public function subHridupdate(Request $request, $id)
    {
        $validate = Validator::make($request->all(),[
            'unique_id' => 'required',
            'name'=>'required|min:4',
            'email' => 'required|email',
            'password'=>'required|min:4',
        ]); 

        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        } else {
            $admin = Admin::where('id',$id)->first();

            if(!$admin){
                return response()->json(['status' => 404, 'message' => "Admin not found!"]);
            }

            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->password = Hash::make($request->password);
            $admin->check_password = $request->password; 

            // ✅ Handle digital signature upload
            if ($request->hasFile('digital_signature')) {
                $file = $request->file('digital_signature');

                // Create upload path
                $destinationPath = 'upload/hr-signature/'. $admin->name .'-HR/';

                // Generate unique file name
                $filename = time() . '_Digital_Signature.' . $file->getClientOriginalExtension();

                // Move file to path
                $file->move(public_path($destinationPath), $filename);

                // Save path in DB
                $admin->digital_signature = $destinationPath . $filename;
            }

            $update = $admin->update();

            if($update){
                return response()->json(['status' => 200, 'message' => "Details Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }
        }
    }


   public function updateProfile($id){
    $admin['admin'] = DB::table('admins')->where('id',$id)->first();
    return view('admin.sub-hr-list.update-profile',$admin);
   }


 

    public function onboardUserslist(){
    
      $user['users'] = User::whereHas('jobApplication', function ($query) {
            $query->where('final_selection', 1);
        })->with(['jobApplication' => function ($query) {
            $query->where('final_selection', 1); 
        }])->get();

        return view('admin.selected-applicant.onboard-users-list',$user);
    }

    public function hrsetUseractiveinactive(Request $request){
        // return $request->all();
            // return $request->all();
         $tableExists = Schema::hasTable($request->table);
        if (!$tableExists) {
            return response()->json(['status' => 300, 'message' => "Table not found!"]);
        }
        $tableRow = DB::table($request->table)->where('id', $request->id)->first();
        if (!$tableRow) {
            return response()->json(['status' => 404, 'message' => "Row not found!"]);
        }
        $newStatus = $tableRow->profile_status == 1 ? 0 : 1;
        DB::table($request->table)->where('id', $request->id)->update(['profile_status' => $newStatus]);
        return response()->json(['status' => 200, 'message' => "User Status Updates", 'new_status' => $newStatus]);
    }

 
    public function userAdminpanelaccess($id){ 
        $user = User::find($id);
        $user['user'] = User::where('id',$id)->first();
        Session::put(['user_logged_id' => $user->id, 'user_logged_email' => $user->email]);
        $user['jobapplicationa'] = jobApplication::where('user_id',$user->id)->count();
        $user['jobapplicationa_data'] = jobApplication::where('user_id',$user->id)->first();
        $user['rejected_jobapplications'] = jobApplication::where(['user_id' => $user->id, 'application_reject' => 1])->count();
        $user['vacancies'] = Vacancy::where('status',1)->count();
        $user['round1mails'] = JobApplicationRound1::where('user_id', $user->id)
            ->where('is_round_1_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_1_completed', 0)
                    ->orWhereNull('is_round_1_completed') 
                    ->orWhere('is_round_1_completed', '');
            })
            ->get();
        $user['round2mails'] = JobApplicationRound2::where('user_id', $user->id)
            ->where('is_round_2_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_2_completed', 0)
                    ->orWhereNull('is_round_2_completed')
                    ->orWhere('is_round_2_completed', '');
            })
            ->get();
        $user['round3mails'] = JobApplicationRound3::where('user_id', $user->id)
            ->where('is_round_3_mail_sent', 1)
            ->where(function($query) {
                $query->where('is_round_3_completed', 0)
                    ->orWhereNull('is_round_3_completed')
                    ->orWhere('is_round_3_completed', '');
            })
            ->get();
         $user['jobapplicationa_final_select'] = jobApplication::where('user_id',$user->id)->where('final_selection',1)->whereNull('is_document_submitted')->get();    
         $user['jobapplicationa_some_documents_pending'] = jobApplication::where('user_id',$user->id)->where('final_selection',1)->where('is_document_submitted',1)->where('is_document_pending',1)->get();    

        return view('user.dashboard',$user);
    }

    




    public function agentAdminpanelaccess($id){
        // return $id;
        $agent = DB::table('thirdpartyverifications')->where(['id' => $id])->first();
        Session::put(['agent_logged_id' => $agent->id, 'agent_logged_email' => $agent->email]);
        return redirect('/agent/dashboard');
              
    }





   public function logoutAdmin() {
        Session::forget(['admin_email', 'admin_logged_id']);
        return redirect('/');
    }


}