<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Designation;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;


class DesignationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $designation['designation'] = Designation::latest()->get();
        return view('admin.test-papers-and-vacancy-department.designation.list',$designation);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $department['department'] = Department::get();
        return view('admin.test-papers-and-vacancy-department.designation.create',$department);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'designation_name' => 'required',
            'department_id' => 'required',
            'job_description' => 'required',
            'salary_range' => 'required',
            'office_location' => 'required',
            'experience' => 'required',
            'work_scope' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $designation = new Designation;
            
            // Assign to the Designation model
            $designation->designation_name = $request->designation_name;
            $designation->department_id = $request->department_id;
            $designation->job_description = $request->job_description;
            $designation->salary_range = $request->salary_range;
            $designation->office_location = $request->office_location;
            $designation->experience = $request->experience;
            $designation->work_scope = $request->work_scope;

            $save = $designation->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Designation Added!"]);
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
        $designation['designation'] = Designation::where('id',$id)->first();
        $designation['department'] = Department::get();
        return view('admin.test-papers-and-vacancy-department.designation.edit',$designation);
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
            'designation_name' => 'required',
            'department_id' => 'required',
            'job_description' => 'required',
            'salary_range' => 'required',
            'office_location' => 'required',
            'experience' => 'required',
            'work_scope' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $designation =  Designation::where('id',$id)->first();
            
            $designation->designation_name = $request->designation_name;
            $designation->department_id = $request->department_id;
            $designation->job_description = $request->job_description;
            $designation->salary_range = $request->salary_range;
            $designation->office_location = $request->office_location;
            $designation->experience = $request->experience;
            $designation->work_scope = $request->work_scope;

            $save = $designation->update();

            if($save){
                return response()->json(['status' => 200, 'message' => "Designation Updated!"]);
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
