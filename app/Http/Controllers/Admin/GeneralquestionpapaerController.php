<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Questionpaper;
use App\Models\Generalquestionpapaer;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;

class GeneralquestionpapaerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response 
     */
    public function index()
    {
        //
        $generalquestionpapaer['generalquestionpapaers'] = Generalquestionpapaer::get();
        return view('admin.test-papers-and-vacancy-department.general-question-paper.list',$generalquestionpapaer);

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        return view('admin.test-papers-and-vacancy-department.general-question-paper.create');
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
        // return "working";
        $validate = Validator::make($request->all(), [
            'set_1_question_1' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }

        // Get the latest question paper
        $latest = Generalquestionpapaer::orderBy('id', 'desc')->first(); 

        if ($latest && $latest->general_question_paper_code) {
            // Extract numeric part from the code
            $lastNumber = (int) filter_var($latest->general_question_paper_code, FILTER_SANITIZE_NUMBER_INT);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Generate the new code like GEN0001, GEN0002, ...
        $code = "GEN" . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Fillable input
        $input = $request->only((new Generalquestionpapaer)->getFillable());

        // Add question_paper_code manually
        $input['general_question_paper_code'] = $code;

        // Create new record
        $generalquestionpapaer = Generalquestionpapaer::create($input);

        // Return response
        if ($generalquestionpapaer) {
            return response()->json([
                'status' => 200,
                'message' => "Question Paper Created!",
                'code' => $code
            ]);
        } else {
            return response()->json([
                'status' => 301,
                'message' => "Error saving data!"
            ]);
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
        $test['generalquestionpapaer'] = Generalquestionpapaer::where('id',$id)->first();
        return view('admin.test-papers-and-vacancy-department.general-question-paper.edit',$test);
        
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
            'set_1_question_1' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

            $generalquestionpapaer = Generalquestionpapaer::where(['id' => $id])->first();

            $updateData = $request->only((new Generalquestionpapaer)->getFillable());

            $updated = $generalquestionpapaer->update($updateData);


            if($generalquestionpapaer){
                return response()->json(['status' => 200, 'message' => "Question Paper Updated!"]);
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


    public function printQuestionpapertoPDF($id){
        // return $id;
        
        $questionpaper = Generalquestionpapaer::where(['id' => $id])->first();

        $data = [
            'general_question_paper_code' => $questionpaper['general_question_paper_code'],

            'set_1_question_1' => $questionpaper['set_1_question_1'],
            'set_1_question_1_ans_1' => $questionpaper['set_1_question_1_ans_1'],
            'set_1_question_1_ans_2' => $questionpaper['set_1_question_1_ans_2'],
            'set_1_question_1_ans_3' => $questionpaper['set_1_question_1_ans_3'],
            'set_1_question_1_ans_4' => $questionpaper['set_1_question_1_ans_4'],

            'set_1_question_2' => $questionpaper['set_1_question_2'],
            'set_1_question_2_ans_1' => $questionpaper['set_1_question_2_ans_1'],
            'set_1_question_2_ans_2' => $questionpaper['set_1_question_2_ans_2'],
            'set_1_question_2_ans_3' => $questionpaper['set_1_question_2_ans_3'],
            'set_1_question_2_ans_4' => $questionpaper['set_1_question_2_ans_4'],

            'set_1_question_3' => $questionpaper['set_1_question_3'],
            'set_1_question_3_ans_1' => $questionpaper['set_1_question_3_ans_1'],
            'set_1_question_3_ans_2' => $questionpaper['set_1_question_3_ans_2'],
            'set_1_question_3_ans_3' => $questionpaper['set_1_question_3_ans_3'], 
            'set_1_question_3_ans_4' => $questionpaper['set_1_question_3_ans_4'],

            'set_1_question_4' => $questionpaper['set_1_question_4'],
            'set_1_question_4_ans_1' => $questionpaper['set_1_question_4_ans_1'],
            'set_1_question_4_ans_2' => $questionpaper['set_1_question_4_ans_2'],
            'set_1_question_4_ans_3' => $questionpaper['set_1_question_4_ans_3'],
            'set_1_question_4_ans_4' => $questionpaper['set_1_question_4_ans_4'],

            'set_1_question_5' => $questionpaper['set_1_question_5'],
            'set_1_question_5_ans_1' => $questionpaper['set_1_question_5_ans_1'],
            'set_1_question_5_ans_2' => $questionpaper['set_1_question_5_ans_2'],
            'set_1_question_5_ans_3' => $questionpaper['set_1_question_5_ans_3'],
            'set_1_question_5_ans_4' => $questionpaper['set_1_question_5_ans_4'],

            'set_1_question_6' => $questionpaper['set_1_question_6'],
            'set_1_question_6_ans_1' => $questionpaper['set_1_question_6_ans_1'],
            'set_1_question_6_ans_2' => $questionpaper['set_1_question_6_ans_2'],
            'set_1_question_6_ans_3' => $questionpaper['set_1_question_6_ans_3'],
            'set_1_question_6_ans_4' => $questionpaper['set_1_question_6_ans_4'],

            'set_1_question_7' => $questionpaper['set_1_question_7'],
            'set_1_question_7_ans_1' => $questionpaper['set_1_question_7_ans_1'],
            'set_1_question_7_ans_2' => $questionpaper['set_1_question_7_ans_2'],
            'set_1_question_7_ans_3' => $questionpaper['set_1_question_7_ans_3'],
            'set_1_question_7_ans_4' => $questionpaper['set_1_question_7_ans_4'],

            'set_1_question_8' => $questionpaper['set_1_question_8'],
            'set_1_question_8_ans_1' => $questionpaper['set_1_question_8_ans_1'],
            'set_1_question_8_ans_2' => $questionpaper['set_1_question_8_ans_2'],
            'set_1_question_8_ans_3' => $questionpaper['set_1_question_8_ans_3'],
            'set_1_question_8_ans_4' => $questionpaper['set_1_question_8_ans_4'],

            'set_1_question_9' => $questionpaper['set_1_question_9'],
            'set_1_question_9_ans_1' => $questionpaper['set_1_question_9_ans_1'],
            'set_1_question_9_ans_2' => $questionpaper['set_1_question_9_ans_2'],
            'set_1_question_9_ans_3' => $questionpaper['set_1_question_9_ans_3'],
            'set_1_question_9_ans_4' => $questionpaper['set_1_question_9_ans_4'],

            'set_1_question_10' => $questionpaper['set_1_question_10'],
            'set_1_question_10_ans_1' => $questionpaper['set_1_question_10_ans_1'],
            'set_1_question_10_ans_2' => $questionpaper['set_1_question_10_ans_2'],
            'set_1_question_10_ans_3' => $questionpaper['set_1_question_10_ans_3'],
            'set_1_question_10_ans_4' => $questionpaper['set_1_question_10_ans_4'],

            'set_1_question_11' => $questionpaper['set_1_question_11'],
            'set_1_question_11_ans_1' => $questionpaper['set_1_question_11_ans_1'],
            'set_1_question_11_ans_2' => $questionpaper['set_1_question_11_ans_2'],
            'set_1_question_11_ans_3' => $questionpaper['set_1_question_11_ans_3'],
            'set_1_question_11_ans_4' => $questionpaper['set_1_question_11_ans_4'],

            'set_1_question_12' => $questionpaper['set_1_question_12'],
            'set_1_question_12_ans_1' => $questionpaper['set_1_question_12_ans_1'],
            'set_1_question_12_ans_2' => $questionpaper['set_1_question_12_ans_2'],
            'set_1_question_12_ans_3' => $questionpaper['set_1_question_12_ans_3'],
            'set_1_question_12_ans_4' => $questionpaper['set_1_question_12_ans_4'],

            'set_1_question_13' => $questionpaper['set_1_question_13'],
            'set_1_question_13_ans_1' => $questionpaper['set_1_question_13_ans_1'],
            'set_1_question_13_ans_2' => $questionpaper['set_1_question_13_ans_2'],
            'set_1_question_13_ans_3' => $questionpaper['set_1_question_13_ans_3'],
            'set_1_question_13_ans_4' => $questionpaper['set_1_question_13_ans_4'],

            'set_1_question_14' => $questionpaper['set_1_question_14'],
            'set_1_question_14_ans_1' => $questionpaper['set_1_question_14_ans_1'],
            'set_1_question_14_ans_2' => $questionpaper['set_1_question_14_ans_2'],
            'set_1_question_14_ans_3' => $questionpaper['set_1_question_14_ans_3'],
            'set_1_question_14_ans_4' => $questionpaper['set_1_question_14_ans_4'],

            'set_1_question_15' => $questionpaper['set_1_question_15'],
            'set_1_question_15_ans_1' => $questionpaper['set_1_question_15_ans_1'],
            'set_1_question_15_ans_2' => $questionpaper['set_1_question_15_ans_2'],
            'set_1_question_15_ans_3' => $questionpaper['set_1_question_15_ans_3'],
            'set_1_question_15_ans_4' => $questionpaper['set_1_question_15_ans_4'],

            'set_1_question_16' => $questionpaper['set_1_question_16'],
            'set_1_question_16_ans_1' => $questionpaper['set_1_question_16_ans_1'],
            'set_1_question_16_ans_2' => $questionpaper['set_1_question_16_ans_2'],
            'set_1_question_16_ans_3' => $questionpaper['set_1_question_16_ans_3'],
            'set_1_question_16_ans_4' => $questionpaper['set_1_question_16_ans_4'],

            'set_1_question_17' => $questionpaper['set_1_question_17'],
            'set_1_question_17_ans_1' => $questionpaper['set_1_question_17_ans_1'],
            'set_1_question_17_ans_2' => $questionpaper['set_1_question_17_ans_2'],
            'set_1_question_17_ans_3' => $questionpaper['set_1_question_17_ans_3'],
            'set_1_question_17_ans_4' => $questionpaper['set_1_question_17_ans_4'],

            'set_1_question_18' => $questionpaper['set_1_question_18'],
            'set_1_question_18_ans_1' => $questionpaper['set_1_question_18_ans_1'],
            'set_1_question_18_ans_2' => $questionpaper['set_1_question_18_ans_2'],
            'set_1_question_18_ans_3' => $questionpaper['set_1_question_18_ans_3'],
            'set_1_question_18_ans_4' => $questionpaper['set_1_question_18_ans_4'],

            'set_1_question_19' => $questionpaper['set_1_question_19'],
            'set_1_question_19_ans_1' => $questionpaper['set_1_question_19_ans_1'],
            'set_1_question_19_ans_2' => $questionpaper['set_1_question_19_ans_2'],
            'set_1_question_19_ans_3' => $questionpaper['set_1_question_19_ans_3'],
            'set_1_question_19_ans_4' => $questionpaper['set_1_question_19_ans_4'],

            'set_1_question_20' => $questionpaper['set_1_question_20'],
            'set_1_question_20_ans_1' => $questionpaper['set_1_question_20_ans_1'],
            'set_1_question_20_ans_2' => $questionpaper['set_1_question_20_ans_2'],
            'set_1_question_20_ans_3' => $questionpaper['set_1_question_20_ans_3'],
            'set_1_question_20_ans_4' => $questionpaper['set_1_question_20_ans_4'],

            'set_1_question_21' => $questionpaper['set_1_question_21'],
            'set_1_question_21_ans_1' => $questionpaper['set_1_question_21_ans_1'],
            'set_1_question_21_ans_2' => $questionpaper['set_1_question_21_ans_2'],
            'set_1_question_21_ans_3' => $questionpaper['set_1_question_21_ans_3'],
            'set_1_question_21_ans_4' => $questionpaper['set_1_question_21_ans_4'],

            'set_1_question_22' => $questionpaper['set_1_question_22'],
            'set_1_question_22_ans_1' => $questionpaper['set_1_question_22_ans_1'],
            'set_1_question_22_ans_2' => $questionpaper['set_1_question_22_ans_2'],
            'set_1_question_22_ans_3' => $questionpaper['set_1_question_22_ans_3'],
            'set_1_question_22_ans_4' => $questionpaper['set_1_question_22_ans_4'],

            'set_1_question_23' => $questionpaper['set_1_question_23'],
            'set_1_question_23_ans_1' => $questionpaper['set_1_question_23_ans_1'],
            'set_1_question_23_ans_2' => $questionpaper['set_1_question_23_ans_2'],
            'set_1_question_23_ans_3' => $questionpaper['set_1_question_23_ans_3'],
            'set_1_question_23_ans_4' => $questionpaper['set_1_question_23_ans_4'],

            'set_1_question_24' => $questionpaper['set_1_question_24'],
            'set_1_question_24_ans_1' => $questionpaper['set_1_question_24_ans_1'],
            'set_1_question_24_ans_2' => $questionpaper['set_1_question_24_ans_2'],
            'set_1_question_24_ans_3' => $questionpaper['set_1_question_24_ans_3'],
            'set_1_question_24_ans_4' => $questionpaper['set_1_question_24_ans_4'],

            'set_1_question_25' => $questionpaper['set_1_question_25'],
            'set_1_question_25_ans_1' => $questionpaper['set_1_question_25_ans_1'],
            'set_1_question_25_ans_2' => $questionpaper['set_1_question_25_ans_2'],
            'set_1_question_25_ans_3' => $questionpaper['set_1_question_25_ans_3'],
            'set_1_question_25_ans_4' => $questionpaper['set_1_question_25_ans_4'],

            'set_2_question_1' => $questionpaper['set_2_question_1'],
            'set_2_question_1_ans_1' => $questionpaper['set_2_question_1_ans_1'],
            'set_2_question_1_ans_2' => $questionpaper['set_2_question_1_ans_2'],

            'set_2_question_2' => $questionpaper['set_2_question_2'],
            'set_2_question_2_ans_1' => $questionpaper['set_2_question_2_ans_1'],
            'set_2_question_2_ans_2' => $questionpaper['set_2_question_2_ans_2'],

            'set_2_question_3' => $questionpaper['set_2_question_3'],
            'set_2_question_3_ans_1' => $questionpaper['set_2_question_3_ans_1'],
            'set_2_question_3_ans_2' => $questionpaper['set_2_question_3_ans_2'],

            'set_2_question_4' => $questionpaper['set_2_question_4'],
            'set_2_question_4_ans_1' => $questionpaper['set_2_question_4_ans_1'],
            'set_2_question_4_ans_2' => $questionpaper['set_2_question_4_ans_2'],

            'set_2_question_5' => $questionpaper['set_2_question_5'],
            'set_2_question_5_ans_1' => $questionpaper['set_2_question_5_ans_1'],
            'set_2_question_5_ans_2' => $questionpaper['set_2_question_5_ans_2'],
        ];



        $pdf = Pdf::loadView('admin.test-papers-and-vacancy-department.general-question-paper.pdf', compact('data'));
        return $pdf->stream('general-question-paper.pdf');
    }

}
