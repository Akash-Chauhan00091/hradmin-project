<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Qualification;
use App\Models\Designation;
use App\Models\Department;
use App\Models\Vacancy;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class VacancyController extends Controller
{
    /**
     * Display a listing of the resource. 
     *
     * @return \Illuminate\Http\Response
     */ 
    public function index()
    {
        //
        $vacancy['vacancy'] = Vacancy::latest()->get();
        return view('admin.test-papers-and-vacancy-department.vacancy.list',$vacancy);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $vacancy['department'] = Department::get();
        $vacancy['designation'] = Designation::get();
        $vacancy['qualification'] = Qualification::get();
        return view('admin.test-papers-and-vacancy-department.vacancy.create',$vacancy);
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
            // 'job_title' => 'required',
            'department_id' => 'required',
            'job_role' => 'required',
            'vacancy_generated_by_id_hr' => 'required',
            // 'minimum_qualification' => 'required',
            'location' => 'required',
            'number_of_vacancies' => 'required',
            // 'employment_type' => 'required',
            'experience_required' => 'required',
            'job_description' => 'required',
            // 'skills_required' => 'required',
            'salary_range' => 'required',
            // 'posting_date' => 'required',
            // 'application_deadline' => 'required',
            // 'contact_email' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

        //    return $request->all();

            // Get the last job code from the vacancies table
            $lastVacancy = Vacancy::orderBy('id', 'desc')->first();

            if ($lastVacancy && $lastVacancy->jod_code) {
                // Extract the numeric part from the last code
                $lastNumber = (int) str_replace('VAN', '', $lastVacancy->jod_code);
                $nextNumber = $lastNumber + 1;
            } else {
                $nextNumber = 1;
            }

            // Format with leading zeros, e.g., VAN0001
            $newJobCode = 'VAN' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $vacancy = new Vacancy;

            $vacancy->jod_code = $newJobCode;
            
            // Assign to the vacancy model
            $vacancy->job_title = Designation::where('id',$request->job_role)->value('designation_name');
            $vacancy->department_id = $request->department_id;
            $vacancy->job_role = $request->job_role;
            // $vacancy->minimum_qualification = $request->minimum_qualification;
            $vacancy->location = $request->location;
            $vacancy->number_of_vacancies = $request->number_of_vacancies;
            $vacancy->employment_type = "Full Time";
            $vacancy->experience_required = $request->experience_required;
            $vacancy->job_description = $request->job_description;
            // $vacancy->skills_required = $request->skills_required;
            $vacancy->salary_range = $request->salary_range;
            $vacancy->vacancy_generated_by_id_hr = $request->vacancy_generated_by_id_hr;
            
            $vacancy->posting_date = Carbon::now()->format('d-m-Y');  
            $vacancy->application_deadline = Carbon::now()->addDays(30)->format('d-m-Y');

            $vacancy->contact_email = "hr@alephindia.in";
            $vacancy->status = 1;

            // return $vacancy;

            $save = $vacancy->save();

            if($save){
                return response()->json(['status' => 200, 'message' => "Vacancy Added!"]);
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

        $path = public_path('assets/images/logo.webp'); // Adjust your image path
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);


        //
        $vacancy = Vacancy::where('id',$id)->first();

        $data = [
        'image' => $base64,
        'job_code' => $vacancy['jod_code'],
        'job_title' => $vacancy['job_title'],
        'department_name' => Department::where('id',$vacancy['department_id'])->value('department_name'),
        'job_role' => Designation::where('id',$vacancy['job_role'])->value('designation_name'),
        'qualification' => Qualification::where('id',$vacancy['minimum_qualification'])->value('qualification_name'),
        'location' => $vacancy['location'],
        'no_of_vacancies' => $vacancy['number_of_vacancies'],
        'employment_type' => $vacancy['employment_type'],
        'experience_required' => $vacancy['experience_required'],
        'job_description' => $vacancy['job_description'],
        'skills_required' => $vacancy['skills_required'],
        'salary_range' => $vacancy['salary_range'],
        'posting_date' => $vacancy['posting_date'],
        'deadline' => $vacancy['application_deadline'], 
        'email' => $vacancy['contact_email']
    ];

    $pdf = Pdf::loadView('admin.test-papers-and-vacancy-department.vacancy.pdf', compact('data'));
    return $pdf->stream('vacancy-details.pdf');



        // return view('admin.test-papers-and-vacancy-department.vacancy.show',$vacancy);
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
        $vacancy['department'] = Department::get();
        $vacancy['designation'] = Designation::get();
        $vacancy['qualification'] = Qualification::get();
        $vacancy['vacancy'] = Vacancy::where('id',$id)->first();
        return view('admin.test-papers-and-vacancy-department.vacancy.edit',$vacancy);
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
        ////
        // return $request->all();
        $validate = Validator::make($request->all(),[
            // 'job_title' => 'required',
            'department_id' => 'required',
            'job_role' => 'required',
            // 'minimum_qualification' => 'required',
            'location' => 'required',
            'number_of_vacancies' => 'required',
            // 'employment_type' => 'required',
            'experience_required' => 'required',
            'job_description' => 'required',
            // 'skills_required' => 'required',
            'salary_range' => 'required',
            // 'posting_date' => 'required',
            'application_deadline' => 'required',
            // 'contact_email' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{

           

            $vacancy =  Vacancy::where('id',$id)->first();

            $vacancy->jod_code = $request->jod_code;

            $vacancy->job_title = Designation::where('id',$request->job_role)->value('designation_name');
            $vacancy->department_id = $request->department_id;
            $vacancy->job_role = $request->job_role;
            // $vacancy->minimum_qualification = $request->minimum_qualification;
            $vacancy->location = $request->location;
            $vacancy->number_of_vacancies = $request->number_of_vacancies;
            $vacancy->employment_type = "Full Time";
            $vacancy->experience_required = $request->experience_required; 
            $vacancy->job_description = $request->job_description;
            // $vacancy->skills_required = $request->skills_required;
            $vacancy->salary_range = $request->salary_range;
            $vacancy->vacancy_generated_by_id_hr = $request->vacancy_generated_by_id_hr;
            
            $vacancy->posting_date = $request->posting_date;
            $vacancy->application_deadline = $request->application_deadline;

            $vacancy->contact_email = "hr@alephindia.in";
            $vacancy->status = 1;
            

            $save = $vacancy->update();

            if($save){
                return response()->json(['status' => 200, 'message' => "Vacancy Updated!"]);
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






 
    public function selectDepartment(Request $request)
    {
        // fetch designations by department_id
        $designations = Designation::where('department_id', $request->id)->get();

        $data = [];
        foreach ($designations as $designation) {
            $data[] = [
                'id' => $designation->id,
                'name' => $designation->designation_name,
            ];
        }
 
        return response()->json($data);
    }

    public function selectDesignation(Request $request)
    {
        $designation = Designation::find($request->id);

        return response()->json([
            'status' => 200,
            'data' => [
                'job_description' => $designation->job_description,
                'salary_range' => $designation->salary_range,
                'office_location' => $designation->office_location,
                'experience' => $designation->experience,
            ],
        ]);
    }





    public function vacancyNotificationlist(){
        $vacancy['vacancies'] = DB::table('vacancies')->where('status',1)->get();
        return view('admin.vacancy-notification-list',$vacancy);
    }



   public function jobVacancygeneratedbyteamleader()
    {
        $apiUrl = 'https://crm.alephindia.in/webapp/changes/api/get_user_data.php?api_key=7f2c9a1d89b0e3h5c8a4d2e7g4b1c3a9';

        $response = Http::get($apiUrl);

       if ($response->successful()) {
            $apiData = json_decode($response->body(), true);

            if (isset($apiData['data']) && is_array($apiData['data'])) {
                $vacancy['teamleader'] = $apiData['data']; // ✅ only teamleader list
            } else {
                $vacancy['teamleader'] = [];
            }
        } else {
            $vacancy['teamleader'] = [];
        }

        $vacancy['department']   = Department::all();
        $vacancy['designation']  = Designation::all();
        $vacancy['qualification'] = Qualification::all();

        return view('vacancy-generate-by-tl', $vacancy);
    }



    public function vacancyGeneratebyTL(Request $request)
    {
        $validate = Validator::make($request->all(), [ 
            'department_id' => 'required',
            'job_role' => 'required',
            'location' => 'required',
            'number_of_vacancies' => 'required',
            'experience_required' => 'required',
            'job_description' => 'required',
            'salary_range' => 'required',
            'tl_user_id' => 'required',
            'tl_user_name' => 'required',
            'tl_user_email' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json([ 
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }

        $lastVacancy = Vacancy::orderBy('id', 'desc')->first();
        if ($lastVacancy && $lastVacancy->jod_code) {
            $lastNumber = (int) str_replace('VAN', '', $lastVacancy->jod_code);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $newJobCode = 'VAN' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        $vacancy = new Vacancy;

        $vacancy->jod_code = $newJobCode;
        $vacancy->job_title = Designation::where('id',$request->job_role)->value('designation_name');
        $vacancy->department_id = $request->department_id;
        $vacancy->job_role = $request->job_role;
        $vacancy->location = $request->location;
        $vacancy->number_of_vacancies = $request->number_of_vacancies;
        $vacancy->employment_type = "Full Time";
        $vacancy->experience_required = $request->experience_required;
        $vacancy->job_description = $request->job_description;
        $vacancy->salary_range = $request->salary_range;
        $vacancy->vacancy_generated_by_id_hr = $request->vacancy_generated_by_id_hr;
        $vacancy->tl_user_id = $request->tl_user_id;
        $vacancy->tl_user_name = $request->tl_user_name;
        $vacancy->tl_user_email = $request->tl_user_email;
        $vacancy->posting_date = Carbon::now()->format('d-m-Y');  
        $vacancy->application_deadline = Carbon::now()->addDays(30)->format('d-m-Y');
        $vacancy->contact_email = "hr@alephindia.in";
        $vacancy->status = 0;

        $save = $vacancy->save();

        if ($save) {
            // ============ Send Email to Team Leader ============
            $tlMessage = "
                <p>Dear {$vacancy->tl_user_name},</p>
                <p>You have successfully created a new vacancy.</p>
                <ul>
                    <li><b>Job Code:</b> {$vacancy->jod_code}</li>
                    <li><b>Position:</b> {$vacancy->job_title}</li>
                    <li><b>Location:</b> {$vacancy->location}</li>
                    <li><b>Deadline:</b> {$vacancy->application_deadline}</li>
                </ul>
                <p>Thank you,<br>Aleph INDIA HR Team</p>
            ";

            Mail::html($tlMessage, function ($mailMessage) use ($vacancy) {
                $mailMessage->to($vacancy->tl_user_email)
                            ->subject("Vacancy Created Successfully - {$vacancy->job_title}");
            });

            // ============ Send Email to HR ============
            $hrMessage = "
                <p>Dear HR Team,</p>
                <p>A new vacancy has been created by <b>{$vacancy->tl_user_name}</b>.</p>
                <ul>
                    <li><b>Job Code:</b> {$vacancy->jod_code}</li>
                    <li><b>Position:</b> {$vacancy->job_title}</li>
                    <li><b>Location:</b> {$vacancy->location}</li>
                    <li><b>Deadline:</b> {$vacancy->application_deadline}</li>
                </ul>
                <p>Please review and proceed accordingly.</p>
                <p>Regards,<br>Aleph INDIA System</p>
            ";

            Mail::html($hrMessage, function ($mailMessage) {
                $mailMessage->to("hr@alephindia.in")
                            ->subject("New Vacancy Created - Aleph INDIA");
            });

            return response()->json(['status' => 200, 'message' => "Vacancy Generated & Emails Sent!"]);
        } else {
            return response()->json(['status' => 301, 'message' => "Error!"]);
        }
    }







    public function getTeamleaderdatafromapi(Request $request)
    {
        $apiUrl = 'https://crm.alephindia.in/webapp/changes/api/get_user_data.php?api_key=7f2c9a1d89b0e3h5c8a4d2e7g4b1c3a9';

        $response = Http::get($apiUrl);

        if ($response->successful()) {
            $apiData = json_decode($response->body(), true);

            if (isset($apiData['data']) && is_array($apiData['data'])) {
                $user = collect($apiData['data'])->firstWhere('user_id', $request->id);

                if ($user) {
                    return response()->json([
                        'success' => true,
                        'name' => $user['name'],
                        'email' => $user['email'],
                    ]);
                }
            }
        }

        return response()->json(['success' => false, 'name' => null]);
    }


}
