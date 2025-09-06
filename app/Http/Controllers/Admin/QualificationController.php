<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Qualification;
use App\Models\Designation;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class QualificationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $qualification['qualification'] = Qualification::latest()->get();
        return view('admin.test-papers-and-vacancy-department.qualification.list',$qualification);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $qualification['department'] = Department::get();
        $qualification['designation'] = Designation::get();
        return view('admin.test-papers-and-vacancy-department.qualification.create',$qualification);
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
            'department_id' => 'required',
            'designation_id' => 'required',
            'qualification_name' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $qualification = new Qualification;
            
            // Assign to the qualification model
            $qualification->department_id = $request->department_id;
            $qualification->designation_id = $request->designation_id;
            $qualification->qualification_name = $request->qualification_name;

            $save = $qualification->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Qualification Added!"]);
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
        $qualification['qualification'] = Qualification::where('id',$id)->first();
        return view('admin.test-papers-and-vacancy-department.qualification.edit',$qualification);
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
            'qualification_name' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300, 
                "message" => $validate->messages(),
            ]);
        }else{

            $qualification =  Qualification::where('id',$id)->first();
            
            // Assign to the qualification model
            $qualification->qualification_name = $request->qualification_name;

            $save = $qualification->update();

            if($save){
                return response()->json(['status' => 200, 'message' => "Qualification Updated!"]);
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
