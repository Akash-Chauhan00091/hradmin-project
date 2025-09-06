<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Interviewerlist;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session; 

class InterviewerlistController extends Controller
{
    /** 
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response 
     */
    public function index()
    {
        //
        $interviewer['interviewer'] = Interviewerlist::get();
        return view('admin.interviewerlist.list',$interviewer);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.interviewerlist.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
         // return $request->all();
        $validate = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required|email|unique:interviewerlists,email',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $interviewerlist = new Interviewerlist;
            
            // Assign to the mailformat model
            $interviewerlist->name = $request->name;
            $interviewerlist->email = $request->email;

            $save = $interviewerlist->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Interviewer Added!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
        $interviewerlist['interviewerlist'] = Interviewerlist::find($id);
        return view('admin.interviewerlist.edit',$interviewerlist);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
         // return $request->all();
        $validate = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $interviewer = Interviewerlist::where('id',$id)->first();
            
            // Assign to the interviewer model
            $interviewer->name = $request->name;
            $interviewer->email = $request->email;

            $update = $interviewer->update();

            if($update){
                return response()->json(['status' => 200, 'message' => "Interviewer Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
