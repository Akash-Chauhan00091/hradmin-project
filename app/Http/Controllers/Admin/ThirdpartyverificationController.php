<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use App\Models\Thirdpartyverification;
use App\Models\User;
use App\Models\jobApplication;
use App\Models\Userdocument;

class ThirdpartyverificationController extends Controller
{
    //

    public function thirdpartyverificationList(){
        $agents['agents'] = Thirdpartyverification::get();
        return view('admin.third-party-verification.list',$agents);
    }

    public function thirdpartyAgentsAdd(){
        return view('admin.third-party-verification.create');
    }

    public function thirdpartyAgentsStore(Request $request){
        // return $request->all();
        // return $request->all();
          $validate = Validator::make($request->all(),[
            'email' => 'required|email|unique:thirdpartyverifications,email',
            'name'=>'required|min:4',
            'phone'=>'required|min:9|max:10',
            'password'=>'required|min:4',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $agents = new Thirdpartyverification;
           

            // Assign to the agents model
            $agents->name = $request->name;
            $agents->email = $request->email;
            $agents->phone = $request->phone;
            $agents->password = Hash::make($request->password);
            $agents->check_password = $request->password; 
            $agents->status = 1; 
           
            $save = $agents->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Agent Added!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

    public function thirdpartyAgentsedit($id){
        // return $id;
        $agents['agents'] = Thirdpartyverification::where('id',$id)->first();
        return view('admin.third-party-verification.edit',$agents);
    }

    public function thirdpartyAgentsUpdate(Request $request, $id){
        // return $id;
           $validate = Validator::make($request->all(),[
            'email' => 'required|email',
            'name'=>'required|min:4',
            'phone'=>'required|min:4|max:10',
            'password'=>'required|min:4',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $agents =  Thirdpartyverification::where('id',$id)->first();
            
            // Assign to the agents model
            $agents->name = $request->name;
            $agents->email = $request->email;
            $agents->phone = $request->phone;
            $agents->password = Hash::make($request->password);
            $agents->check_password = $request->password; 
            $agents->status = 1; 

            $save = $agents->update();

            if($save){
                return response()->json(['status' => 200, 'message' => "Agent Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }



      public function agentLogin(){
        return view('third-party-agent.login.login');
    }



    public function agentLoginSession(Request $request){
        // return $request->all();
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
              $agent = DB::table('thirdpartyverifications')->where(['email' => $request->email])->first();
              
              if($agent){
                if($agent->status != 1){
                    return response()->json(['status' => 301, 'message' => 'Your account is inactive or blocked. Please contact Support Team for assistance.']);
                }
                $pass = Hash::check($request->password,$agent->password);
                if($pass){
                    Session::put(['agent_logged_id' => $agent->id, 'agent_logged_email' => $agent->email]);
                    return response()->json([
                        "status" => 200,
                        "message" => "Login Successfully!",
                    ]);
                }else{
                    return response()->json(['status' => 302, 'message' => 'Password Invalid']);
                }
              }else{
                return response()->json(['status' => 301, 'message' => 'Email ID Invalid']);
              }
        }
    }
  

    public function agentDashboard(){
        $agent_id = Session::get('agent_logged_id');
        $agent['agent'] = Thirdpartyverification::where('id',$agent_id)->first();

        $agent['users'] = User::whereHas('jobApplication', function ($query) {
            $query->where('final_selection', 1);
        })->with(['jobApplication' => function ($query) {
            $query->where('final_selection', 1); 
        }])->count();
      
        return view('third-party-agent.dashboard',$agent);    
    }

    public function selectedCandidateslistforVerification(){
        $agent['users'] = User::whereHas('jobApplication', function ($query) {
            $query->where('final_selection', 1);
        })->with(['jobApplication' => function ($query) {
            $query->where('final_selection', 1);  
        }])->get();
        return view('third-party-agent.selected-candidates-list-for-verification',$agent);    
    }

    public function candidateDocumentDetails($id, $aid, $did){
        // return $did;
        $user['user'] = User::where('id',$id)->with('jobApplication','userDocumets')->first();
        return view('third-party-agent.selected-candidates-documents-list',$user);    
    }










    
    public function logoutAgent(){
        Session::forget(['agent_logged_id', 'agent_logged_email']);
        return redirect('/agent-login');
    }

}