<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Userdocument;
use App\Models\jobApplication;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class UserdocumentController extends Controller
{
    // 

    public function userDocumentssubmittion($id,$aid){
        // return $id;
        $user['user'] = User::where('id',$id)->first();
        $user['application_id'] = jobApplication::where('id',$aid)->first();
        return view('user.document-upload-page',$user);
    } 
  
    public function userDocumentsupload(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'user_id' => 'required',
            'application_id' => 'required',
            'bank_name' => 'nullable',
            'account_number' => 'nullable',
            'ifsc_code' => 'nullable',
            'passport_size_photograph' => 'required|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'aadhar_card_front_back' => 'required|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'pan_card' => 'required|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'medical_fitness_certificate' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'address_proof_if_different_from_aadhar' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            '10th_certificate' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            '12th_certificate' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'graduation_certificate' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'post_graduation_certificate' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'experience_letters' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'relieving_letter_from_last_employer' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'salary_slips_1' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'salary_slips_2' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'salary_slips_3' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'cancelled_cheque_or_bank_passbook_copy' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:600',
            'uan_account_number' => 'nullable|numeric|digits:12',
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }

        $user = User::where('id', $request->user_id)->value('name');
        $userFolder = public_path('upload/documents/' . $user . '/');
        if (!file_exists($userFolder)) { 
            mkdir($userFolder, 0777, true);
        } 

        $userdocument = Userdocument::firstOrNew(['user_id' => $request->user_id]);

        $userdocument->bank_name = $request->bank_name;
        $userdocument->account_number = $request->account_number;
        $userdocument->ifsc_code = $request->ifsc_code;
        $userdocument->application_id = $request->application_id;
        $userdocument->is_have_uan_account = $request->is_have_uan_account;
        $userdocument->uan_account_number = $request->uan_account_number;

        $user_details = User::where('id', $request->user_id)->first();
        $docmessage = "
            <p>Dear HR,</p>
            <p>User has uploaded the required documents. Please verify them.</p>
            <p><strong>User Details:</strong></p>
            <ul>
                <li><strong>Name:</strong> {$user_details->name}</li>
                <li><strong>Email:</strong> {$user_details->email}</li>
            </ul>
            <p>Thank you,</p>
            <p>Aleph INDIA Portal</p>
        ";

        $userdocument->document_verification_mail_by_user_to_hr = $request->docmessage;


        Mail::html($docmessage, function ($docmailMessage) use ($user) {
            $docmailMessage->to('akashchauhan00091@gmail.com') // HR email here
                ->subject('New Document Upload - Verification Required');
        });



        $documentFields = [
            'passport_size_photograph',
            'aadhar_card_front_back',
            'pan_card',
            'medical_fitness_certificate',
            'address_proof_if_different_from_aadhar',
            '10th_certificate',
            '12th_certificate',
            'graduation_certificate',
            'post_graduation_certificate',
            'experience_letters',
            'relieving_letter_from_last_employer',
            'salary_slips_1',
            'salary_slips_2',
            'salary_slips_3',
            'cancelled_cheque_or_bank_passbook_copy',
        ];

        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($userFolder, $filename);
                $userdocument->$field = 'upload/documents/' . $user . '/' . $filename;
            }
        }
        
        $application = jobApplication::where('id', $request->application_id)->update(['is_document_submitted' => 1]);

        



        if ($userdocument->save()) {
            return response()->json([
                'status' => 200,
                'message' => 'Documents uploaded successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 301,
                'message' => 'Failed to upload documents.'
            ]);
        }
    }

  
    

    public function userDocumentsrecodeUpdate(Request $request, $id)
    {
        // Validate required inputs
        $validate = Validator::make($request->all(), [
            'user_id' => 'required',
            'application_id' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }

        // Fetch user document record
        $userdocument = Userdocument::find($id);

        if (!$userdocument) {
            return response()->json(['status' => 404, 'message' => 'User document not found.']);
        }

        $user = User::find($request->user_id);
        if (!$user) {
            return response()->json(['status' => 404, 'message' => 'User not found.']);
        }

        $application = JobApplication::find($request->application_id);
        if (!$application) {
            return response()->json(['status' => 404, 'message' => 'Application not found.']);
        }

        // Handle new checkboxes
        $askCandidatePending = $request->has('ask_candidate_pending_document') ? 1 : 0;
        $documentVerified = $request->has('document_verification_completed') ? 1 : 0;

        $userdocument->ask_candidate_pending_document = $askCandidatePending;
        $userdocument->document_verification_completed = $documentVerified;
        $application->document_verification_completed = $documentVerified;

        $pendingDocuments = []; 

        // Document fields list
        $documentFields = [
            'is_bank_details_verified',
            'is_cancelled_cheque_or_bank_passbook_copy_verified',
            'is_passport_size_photograph_verified',
            'is_aadhar_card_front_back_verified',
            'is_pan_card_verified',
            'is_medical_fitness_certificate_verified',
            'is_address_proof_if_different_from_aadhar_verified',
            'is_10th_certificate_verified',
            'is_12th_certificate_verified',
            'is_graduation_certificate_verified',
            'is_post_graduation_certificate_verified',
            'is_experience_letters_verified',
            'is_relieving_letter_from_last_employer_verified',
            'is_salary_slips_1_verified',
            'is_salary_slips_2_verified',
            'is_salary_slips_3_verified',
            'is_uan_account_number_verified',
        ];

        foreach ($documentFields as $field) {
            $userdocument->$field = $request->$field;

            if (empty($request->$field)) {
                // Clean up name for email
                $readable = str_replace(['is_', '_verified'], '', $field);
                $readable = ucwords(str_replace('_', ' ', $readable));
                $pendingDocuments[] = $readable;
            }
        }

        $save = $userdocument->update();

        // Handle email and status update only if "ask_candidate_pending_document" is selected
        if ($askCandidatePending && count($pendingDocuments) > 0) {
            $pendingList = '<ul>';
            foreach ($pendingDocuments as $doc) {
                $pendingList .= "<li class=\"pending_message_li\">$doc</li>";
            }
            $pendingList .= '</ul>';

            $message = "
                <p>Dear {$user->name},</p>
                <p>We have reviewed your uploaded documents. Please upload the following missing or unverified documents at the earliest:</p>
                $pendingList
                <br>
                <p>Thank you,<br>HR Team</p>
            ";

            Mail::html($message, function ($mailMessage) use ($user) {
                $mailMessage->to($user->email)
                    ->subject('Pending Document Verification');
            });

            $application->is_document_pending = 1;
            $application->is_document_pending_message = $message;
        } else {
            // Either no pending documents or verification marked completed
            $application->is_document_pending = 0;
            $application->is_document_pending_message = null;
        }

        $application->update();

        if ($save) {
            return response()->json(['status' => 200, 'message' => "Documents updated successfully."]);
        } else {
            return response()->json(['status' => 301, 'message' => "Failed to update documents."]);
        }
    }



    public function userDocumentsUpdatepage($id, $aid){
        // return $aid;
        $userdocument['userdocument'] = Userdocument::where(['user_id' => $id, 'application_id' => $aid])->first();
        return view('user.document-update-page',$userdocument);
 
    } 
 
    public function userDocumentsUpdateData(Request $request, $id){
        // return $id;
        // $userdocument = Userdocument::where('id',$id)->first();

        $user = User::where('id', $request->user_id)->value('name');
        $userFolder = public_path('upload/documents/' . $user . '/');
        if (!file_exists($userFolder)) {
            mkdir($userFolder, 0777, true);
        }

        $userdocument = Userdocument::firstOrNew(['user_id' => $request->user_id, 'id' => $id]);

        $userdocument->bank_name = $request->bank_name;
        $userdocument->account_number = $request->account_number;
        $userdocument->ifsc_code = $request->ifsc_code;
        $userdocument->application_id = $request->application_id;
        $userdocument->is_have_uan_account = $request->is_have_uan_account;
        $userdocument->uan_account_number = $request->uan_account_number;
        $userdocument->uan_account_generate_steps_mail_sent = 0;

        $user_details = User::where('id', $request->user_id)->first();
        $docmessage = "
            <p>Dear HR,</p>
            <p>User has uploaded the required documents. Please verify them.</p>
            <p><strong>User Details:</strong></p>
            <ul>
                <li><strong>Name:</strong> {$user_details->name}</li>
                <li><strong>Email:</strong> {$user_details->email}</li>
            </ul>
            <p>Thank you,</p>
            <p>Aleph INDIA Portal</p>
        ";
         

        $userdocument->document_verification_mail_by_user_to_hr = $request->docmessage;

        Mail::html($docmessage, function ($docmailMessage) use ($user) {
            $docmailMessage->to('akashchauhan00091@gmail.com') // HR email here
                ->subject('New Document Upload - Verification Required');
        });

        $documentFields = [
            'passport_size_photograph',
            'aadhar_card_front_back', 
            'pan_card',
            'medical_fitness_certificate',
            'address_proof_if_different_from_aadhar',
            '10th_certificate',
            '12th_certificate',
            'graduation_certificate',
            'post_graduation_certificate',
            'experience_letters',
            'relieving_letter_from_last_employer',
            'salary_slips_1',
            'salary_slips_2',
            'salary_slips_3',
            'cancelled_cheque_or_bank_passbook_copy',
        ];

        foreach ($documentFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move($userFolder, $filename);
                $userdocument->$field = 'upload/documents/' . $user . '/' . $filename;
            }
        }
        
        $application = jobApplication::where('id', $request->application_id)->update(['is_document_submitted' => 1, 'is_document_pending' => 0, 'is_document_pending_message' => ""]);

        if ($userdocument->save()) {
            return response()->json([
                'status' => 200,
                'message' => 'Documents uploaded successfully.'
            ]);
        } else {
            return response()->json([
                'status' => 301,
                'message' => 'Failed to upload documents.'
            ]);
        }
    }




    public function userPfaccounttutorialMailsent(Request $request, $id){
        // return $request->all();
        $validate = Validator::make($request->all(),[
            'user_id_pf' => 'required',
            'application_id_pf' => 'required',
            'uan_account_generate_steps_mail' => 'required',
        ]);
        if($validate->fails()){
            return response()->json([
                "status" => 300,
                "message" => $validate->messages(),
            ]);
        }else{
            //  return $request->all();

          $userdocument  = Userdocument::where('id', $id)->first();
          $user = User::where('id',$request->user_id_pf)->first();

            if (!$userdocument) {
                return response()->json(['status' => 404, 'message' => "user document not found"]);
            }

            
            $userdocument->uan_account_generate_steps_mail = $request->uan_account_generate_steps_mail;

             Mail::html($request->uan_account_generate_steps_mail, function ($uanmailMessage) use ($user) {
                $uanmailMessage->to($user->email) // HR email here
                    ->subject('PF & UAN Registration Link');
            });
            
            $userdocument->uan_account_generate_steps_mail_sent = 1;

            $userUpdate = $userdocument->update();

                if($userUpdate){
                    return response()->json(['status' => 200, 'message' => "Link Sent"]);
                }else{
                    return response()->json(['status' => 301, 'message' => "Error!"]);
                }

           

        }
    }



}
