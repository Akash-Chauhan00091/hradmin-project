<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Questionpaper;
use App\Models\Designation;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;


class QuestionpaperController extends Controller
{
    //

    public function departmentQuestionpaperslist($id, $did){
        // return $did;
        $test['department'] = Department::where('id',$id)->first();
        $test['questionpapers'] = Questionpaper::where('department_id',$id)->where('designation_id',$did)->get();
        $test['designation'] = Designation::where('id',$did)->first();
        return view('admin.test-papers-and-vacancy-department.questionpaper.list',$test);
    }
 
    public function departmentQuestionpapersCreate($id, $did){
        // return $id;
        $test['department'] = Department::where('id',$id)->first();
        $test['designation'] = Designation::where('id',$did)->first();
        return view('admin.test-papers-and-vacancy-department.questionpaper.create',$test);
    }

    public function departmentQuestionpapersStore(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'department_id' => 'required',
            'designation_id' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }

        // return $request->all();
        // return $request->all();
        $department = Department::find($request->department_id);
        $designation = Designation::find($request->designation_id);

        if (!$department) {
            return response()->json(['status' => 404, 'message' => "Department not found!"]);
        }
        if (!$designation) {
            return response()->json(['status' => 404, 'message' => "Designation not found!"]);
        }

        // Get prefix: first 3 uppercase letters of department and designation
        $deptPrefix = strtoupper(substr($department->department_name, 0, 3));
        $desigPrefix = strtoupper(substr($designation->designation_name, 0, 3));

        // Combine -> DEP-DES
        $prefix = $deptPrefix . '-' . $desigPrefix;

        // Count how many question papers already exist for this Department-Designation combo
        $count = Questionpaper::where('question_paper_code', 'LIKE', $prefix . '-%')->count();

        // Generate next code like DEP-DES-0001
        $code = $prefix . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        // Fillable input
        $input = $request->only((new Questionpaper)->getFillable());

        // Add question_paper_code manually
        $input['question_paper_code'] = $code;


        $questionpaper = Questionpaper::create($input);

        if ($questionpaper) {
            return response()->json(['status' => 200, 'message' => "Question Paper Created!", 'code' => $code]);
        } else {
            return response()->json(['status' => 301, 'message' => "Error saving data!"]);
        }
    }



    public function departmentQuestionpapersIdedit($did, $id){
        // return $did;
        $test['department'] = Department::where('id',$did)->first();
        $test['questionpaper'] = Questionpaper::where('id',$id)->first();
        return view('admin.test-papers-and-vacancy-department.questionpaper.edit',$test);

    }

    public function departmentQuestionpapersUpdate(Request $request, $did, $id){
        // return $request->all();
        // $test['department'] = Department::where('id',$did)->first();
        // $test['questionpaper'] = Questionpaper::where('id',$id)->first();
        $validate = Validator::make($request->all(),[
            'department_id' => 'required',
            'designation_id' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $questionpaper = Questionpaper::where(['id' => $id, 'department_id' => $did])->first();

            $updateData = $request->only((new Questionpaper)->getFillable());

            $updated = $questionpaper->update($updateData);


            if($questionpaper){
                return response()->json(['status' => 200, 'message' => "Question Paper Updated!"]);
            }else{
                return response()->json(['status' => 301, 'message' => "Error!"]);
            }

        }
    }


    public function departmentQuestionpaperspaperIdprint($did, $id){

        $questionpaper = Questionpaper::where(['id' => $id, 'department_id' => $did])->first();

        $data = [
            'department_id' => $questionpaper['department_id'],
            'question_paper_code' => $questionpaper['question_paper_code'],

            'question_1' => $questionpaper['question_1'],
            'question_1_ans_1' => $questionpaper['question_1_ans_1'],
            'question_1_ans_2' => $questionpaper['question_1_ans_2'],
            'question_1_ans_3' => $questionpaper['question_1_ans_3'],
            'question_1_ans_4' => $questionpaper['question_1_ans_4'],

            'question_2' => $questionpaper['question_2'],
            'question_2_ans_1' => $questionpaper['question_2_ans_1'],
            'question_2_ans_2' => $questionpaper['question_2_ans_2'],
            'question_2_ans_3' => $questionpaper['question_2_ans_3'],
            'question_2_ans_4' => $questionpaper['question_2_ans_4'],

            'question_3' => $questionpaper['question_3'],
            'question_3_ans_1' => $questionpaper['question_3_ans_1'],
            'question_3_ans_2' => $questionpaper['question_3_ans_2'],
            'question_3_ans_3' => $questionpaper['question_3_ans_3'],
            'question_3_ans_4' => $questionpaper['question_3_ans_4'],

            'question_4' => $questionpaper['question_4'],
            'question_4_ans_1' => $questionpaper['question_4_ans_1'],
            'question_4_ans_2' => $questionpaper['question_4_ans_2'],
            'question_4_ans_3' => $questionpaper['question_4_ans_3'],
            'question_4_ans_4' => $questionpaper['question_4_ans_4'],

            'question_5' => $questionpaper['question_5'],
            'question_5_ans_1' => $questionpaper['question_5_ans_1'],
            'question_5_ans_2' => $questionpaper['question_5_ans_2'],
            'question_5_ans_3' => $questionpaper['question_5_ans_3'],
            'question_5_ans_4' => $questionpaper['question_5_ans_4'],

            'question_6' => $questionpaper['question_6'],
            'question_6_ans_1' => $questionpaper['question_6_ans_1'],
            'question_6_ans_2' => $questionpaper['question_6_ans_2'],
            'question_6_ans_3' => $questionpaper['question_6_ans_3'],
            'question_6_ans_4' => $questionpaper['question_6_ans_4'],

            'question_7' => $questionpaper['question_7'],
            'question_7_ans_1' => $questionpaper['question_7_ans_1'],
            'question_7_ans_2' => $questionpaper['question_7_ans_2'],
            'question_7_ans_3' => $questionpaper['question_7_ans_3'],
            'question_7_ans_4' => $questionpaper['question_7_ans_4'],

            'question_8' => $questionpaper['question_8'],
            'question_8_ans_1' => $questionpaper['question_8_ans_1'],
            'question_8_ans_2' => $questionpaper['question_8_ans_2'],
            'question_8_ans_3' => $questionpaper['question_8_ans_3'],
            'question_8_ans_4' => $questionpaper['question_8_ans_4'],

            'question_9' => $questionpaper['question_9'],
            'question_9_ans_1' => $questionpaper['question_9_ans_1'],
            'question_9_ans_2' => $questionpaper['question_9_ans_2'],
            'question_9_ans_3' => $questionpaper['question_9_ans_3'],
            'question_9_ans_4' => $questionpaper['question_9_ans_4'],

            'question_10' => $questionpaper['question_10'],
            'question_10_ans_1' => $questionpaper['question_10_ans_1'],
            'question_10_ans_2' => $questionpaper['question_10_ans_2'],
            'question_10_ans_3' => $questionpaper['question_10_ans_3'],
            'question_10_ans_4' => $questionpaper['question_10_ans_4'],

            'question_11' => $questionpaper['question_11'],
            'question_11_ans_1' => $questionpaper['question_11_ans_1'],
            'question_11_ans_2' => $questionpaper['question_11_ans_2'],
            'question_11_ans_3' => $questionpaper['question_11_ans_3'],
            'question_11_ans_4' => $questionpaper['question_11_ans_4'],

            'question_12' => $questionpaper['question_12'],
            'question_12_ans_1' => $questionpaper['question_12_ans_1'],
            'question_12_ans_2' => $questionpaper['question_12_ans_2'],
            'question_12_ans_3' => $questionpaper['question_12_ans_3'],
            'question_12_ans_4' => $questionpaper['question_12_ans_4'],

            'question_13' => $questionpaper['question_13'],
            'question_13_ans_1' => $questionpaper['question_13_ans_1'],
            'question_13_ans_2' => $questionpaper['question_13_ans_2'],
            'question_13_ans_3' => $questionpaper['question_13_ans_3'],
            'question_13_ans_4' => $questionpaper['question_13_ans_4'],

            'question_14' => $questionpaper['question_14'],
            'question_14_ans_1' => $questionpaper['question_14_ans_1'],
            'question_14_ans_2' => $questionpaper['question_14_ans_2'],
            'question_14_ans_3' => $questionpaper['question_14_ans_3'],
            'question_14_ans_4' => $questionpaper['question_14_ans_4'],

            'question_15' => $questionpaper['question_15'],
            'question_15_ans_1' => $questionpaper['question_15_ans_1'],
            'question_15_ans_2' => $questionpaper['question_15_ans_2'],
            'question_15_ans_3' => $questionpaper['question_15_ans_3'],
            'question_15_ans_4' => $questionpaper['question_15_ans_4'],

            'question_16' => $questionpaper['question_16'],
            'question_16_ans_1' => $questionpaper['question_16_ans_1'],
            'question_16_ans_2' => $questionpaper['question_16_ans_2'],
            'question_16_ans_3' => $questionpaper['question_16_ans_3'],
            'question_16_ans_4' => $questionpaper['question_16_ans_4'],

            'question_17' => $questionpaper['question_17'],
            'question_17_ans_1' => $questionpaper['question_17_ans_1'],
            'question_17_ans_2' => $questionpaper['question_17_ans_2'],
            'question_17_ans_3' => $questionpaper['question_17_ans_3'],
            'question_17_ans_4' => $questionpaper['question_17_ans_4'],

            'question_18' => $questionpaper['question_18'],
            'question_18_ans_1' => $questionpaper['question_18_ans_1'],
            'question_18_ans_2' => $questionpaper['question_18_ans_2'],
            'question_18_ans_3' => $questionpaper['question_18_ans_3'],
            'question_18_ans_4' => $questionpaper['question_18_ans_4'],

            'question_19' => $questionpaper['question_19'],
            'question_19_ans_1' => $questionpaper['question_19_ans_1'],
            'question_19_ans_2' => $questionpaper['question_19_ans_2'],
            'question_19_ans_3' => $questionpaper['question_19_ans_3'],
            'question_19_ans_4' => $questionpaper['question_19_ans_4'],

            'question_20' => $questionpaper['question_20'],
            'question_20_ans_1' => $questionpaper['question_20_ans_1'],
            'question_20_ans_2' => $questionpaper['question_20_ans_2'],
            'question_20_ans_3' => $questionpaper['question_20_ans_3'],
            'question_20_ans_4' => $questionpaper['question_20_ans_4'],

            'question_21' => $questionpaper['question_21'],
            'question_21_ans_1' => $questionpaper['question_21_ans_1'],
            'question_21_ans_2' => $questionpaper['question_21_ans_2'],
            'question_21_ans_3' => $questionpaper['question_21_ans_3'],
            'question_21_ans_4' => $questionpaper['question_21_ans_4'],

            'question_22' => $questionpaper['question_22'],
            'question_22_ans_1' => $questionpaper['question_22_ans_1'],
            'question_22_ans_2' => $questionpaper['question_22_ans_2'],
            'question_22_ans_3' => $questionpaper['question_22_ans_3'],
            'question_22_ans_4' => $questionpaper['question_22_ans_4'],

            'question_23' => $questionpaper['question_23'],
            'question_23_ans_1' => $questionpaper['question_23_ans_1'],
            'question_23_ans_2' => $questionpaper['question_23_ans_2'],
            'question_23_ans_3' => $questionpaper['question_23_ans_3'],
            'question_23_ans_4' => $questionpaper['question_23_ans_4'],

            'question_24' => $questionpaper['question_24'],
            'question_24_ans_1' => $questionpaper['question_24_ans_1'],
            'question_24_ans_2' => $questionpaper['question_24_ans_2'],
            'question_24_ans_3' => $questionpaper['question_24_ans_3'],
            'question_24_ans_4' => $questionpaper['question_24_ans_4'],

            'question_25' => $questionpaper['question_25'],
            'question_25_ans_1' => $questionpaper['question_25_ans_1'],
            'question_25_ans_2' => $questionpaper['question_25_ans_2'],
            'question_25_ans_3' => $questionpaper['question_25_ans_3'],
            'question_25_ans_4' => $questionpaper['question_25_ans_4'],
        ];

 

        $pdf = Pdf::loadView('admin.test-papers-and-vacancy-department.questionpaper.pdf', compact('data'));
        return $pdf->stream('question-paper.pdf');

    }

 

    

}