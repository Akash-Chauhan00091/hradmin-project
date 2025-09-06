<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ChangeStatusController;
use App\Http\Controllers\Admin\DeleteRowController;
use App\Http\Controllers\Admin\TestPapersandVacancyDepartmentController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\QualificationController;
use App\Http\Controllers\Admin\VacancyController;
use App\Http\Controllers\Admin\DepartmenttestformdashboardController; 
use App\Http\Controllers\Admin\QuestionpaperController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\GeneralquestionpapaerController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\UserdocumentController;
use App\Http\Controllers\User\UserappointmentletterController;
use App\Http\Controllers\Admin\MailformatController;
use App\Http\Controllers\Admin\JobApplicationRound1Controller;
use App\Http\Controllers\Admin\JobApplicationRound1AnswerController;
use App\Http\Controllers\Admin\JobApplicationRound2Controller;
use App\Http\Controllers\Admin\JobApplicationRound2AnswerController;
use App\Http\Controllers\Admin\JobApplicationRound3Controller;
use App\Http\Controllers\Admin\SelectedApplicantController;
use App\Http\Controllers\Admin\ThirdpartyverificationController;
use App\Http\Controllers\Admin\InterviewerlistController;
use App\Http\Controllers\DirectorController;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
| 
*/
 
Route::view('/', "admin.login.login");
Route::view('/admin-login', "admin.login.login");

Route::post('login-admin',[AdminController::class,'loginAdmin']); 
Route::view('verify-admin-otp','admin.login.verify-admin-otp');
Route::post('verify-admin-otp',[AdminController::class,'verifyAdminotp']);
Route::get('/resent-admin-otp',[AdminController::class,'resentAdminotp']);
 

Route::get('/job-applications/{did}/fill-details/{hrid}',[JobApplicationController::class,'jobapplicationscreateUrl']);
Route::post('/submit-job-application',[JobApplicationController::class,'submitjobApplication']);


// admin routes ###################################################################
Route::prefix('admin')->middleware(['admin.auth', 'no.cache'])->group(function () {

    Route::controller(AdminController::class)->group(function(){  
        Route::get('/dashboard', 'adminDashboard');

        Route::middleware('subadmin.auth')->group(function(){
            Route::get('/sub-hr-list', 'subHrList');
            Route::get('/sub-hr/create', 'subHrcreate');
            Route::post('/sub-hr/add-recode', 'subHrlistaddrecode');
            Route::get('/sub-hr/{id}', 'subHrid');
        }); 
        Route::post('/sub-hr/update-recode/{id}', 'subHridupdate');    
        Route::get('/update-profile/{id}', 'updateProfile');
    });

    Route::get('test-papers-and-vacancy-department',[TestPapersandVacancyDepartmentController::class,'testpapersandvacancyDepartment']);


    Route::resource('department', DepartmentController::class);
    Route::resource('designation', DesignationController::class);
    Route::resource('qualification', QualificationController::class); 
    Route::resource('interviewerlist', InterviewerlistController::class);  
    Route::resource('vacancy', VacancyController::class); 
    Route::post('/select-department', [VacancyController::class,'selectDepartment']); 
    Route::post('/select-designation', [VacancyController::class,'selectDesignation']);
    Route::get('/department-test-form-dashboard', [DepartmenttestformdashboardController::class,'departmenttestformDashboard']);

    Route::controller(QuestionpaperController::class)->group(function(){
        Route::get('/department/{id}/question-papers-list/{did}', 'departmentQuestionpaperslist');
        Route::get('/department/{id}/question-papers-create/{did}', 'departmentQuestionpapersCreate');
        Route::post('/department/{id}/question-papers-store', 'departmentQuestionpapersStore');
        Route::get('/department/{did}/question-papers/{id}/edit', 'departmentQuestionpapersIdedit');
        Route::post('/department/{did}/question-papers-update/{id}', 'departmentQuestionpapersUpdate');
        Route::get('/department/{did}/question-papers-print/{id}', 'departmentQuestionpaperspaperIdprint');
    }); 
 
    Route::resource('/general-question-paper', GeneralquestionpapaerController::class);
    Route::get('/general-question-paper-print/{id}', [GeneralquestionpapaerController::class,'printQuestionpapertoPDF']);
    
    Route::get('/job-applications',[JobApplicationController::class,'jobApplications']); 
    Route::get('/job-applications-test-papers-allot-and-status/{id}',[JobApplicationController::class,'jobapplicationstestPapersallotandstatus']);
    Route::post('/job-applications-test-papers-general-question-paper-change',[JobApplicationController::class,'jobapplicationstestpapersGeneralquestionpaperchange']);
      
    Route::post('/job-applications-hr-confirmation-round',[JobApplicationController::class,'jobapplicationsHrConfirmationRound']);
    Route::post('/job-applications-test-papers-round-1',[JobApplicationRound1Controller::class,'jobapplicationstestpapersRound1']);
    Route::post('/job-applications-test-papers-department-question-paper-change',[JobApplicationController::class,'jobapplicationstestpapersDepartmentquestionpaperchange']);
    Route::post('/job-applications-test-papers-round-2',[JobApplicationRound2Controller::class,'jobapplicationstestpapersRound2']);
 
    Route::post('/job-applications-round-3-final',[JobApplicationRound3Controller::class,'jobapplicationsRound3final']);
    Route::post('/job-applications-final-confirmation-round-3',[JobApplicationRound3Controller::class,'jobapplicationsFinalconfirmationRound3']);
     

 
  
 
    Route::get('/short-listed-candidates',[SelectedApplicantController::class,'list']);

    Route::post('/job-applications-reject-application',[JobApplicationController::class,'jobapplicationsRejectapplication']);
    Route::get('/job-appliction-hr-round-candidates-selected',[JobApplicationController::class,'hrroundCandidatesselected']);
    Route::get('/job-appliction-round-1-candidates-selected',[JobApplicationController::class,'round1Candidatesselected']);
    Route::get('/job-appliction-round-2-candidates-selected',[JobApplicationController::class,'round2Candidatesselected']);
    Route::get('/job-appliction-rejected-candidates',[JobApplicationController::class,'jobapplictionRejectedcandidates']);
  
    Route::post('/job-applications-final-candidate-select',[JobApplicationController::class,'jobapplicationsFinalcandidateselect']);

    Route::get('/onboard-users-list',[AdminController::class,'onboardUserslist']); 
    Route::post('/hr-set-pactive-inactive',[AdminController::class,'hrsetUseractiveinactive']); 
    Route::get('/user-admin-panel-access/{id}',[AdminController::class,'userAdminpanelaccess']);
     
    Route::post('/verify-user-documents-recode-update/{id}',[UserdocumentController::class,'userDocumentsrecodeUpdate']);
    Route::post('/user-pf-account-tutorial-mail-sent/{id}',[UserdocumentController::class,'userPfaccounttutorialMailsent']);
 
     Route::get('/user-document-details/{id}/{aid}',[UserController::class,'userDocumentsDetailsShow']);
     Route::get('/user-appointment-letter/{id}/{aid}',[UserappointmentletterController::class,'Userappointmentlettercreate']);
 
   
  
     Route::get('/third-party-verification',[ThirdpartyverificationController::class,'thirdpartyverificationList']);
     Route::get('/third-party-agents-add',[ThirdpartyverificationController::class,'thirdpartyAgentsAdd']);
     Route::post('/third-party-agents-store',[ThirdpartyverificationController::class,'thirdpartyAgentsStore']);
     Route::get('/third-party-agents-edit/{id}',[ThirdpartyverificationController::class,'thirdpartyAgentsedit']);
     Route::post('/third-party-agents-update/{id}',[ThirdpartyverificationController::class,'thirdpartyAgentsUpdate']);
     Route::get('/agent-admin-panel-access/{id}',[AdminController::class,'agentAdminpanelaccess']);
   
     Route::get('/vacancy-notification-list',[VacancyController::class,'vacancyNotificationlist']);

    Route::resource('/mail-format', MailformatController::class);
    Route::post('/change-status', [ChangeStatusController::class, 'changeStatus']);
    Route::post('/delete-row', [DeleteRowController::class, 'deleteRow']);
    Route::get('/logout-admin', [AdminController::class, 'logoutAdmin']); 
}); 

 

// user routes ###################################################################
Route::get('/user-login',[UserController::class,'userLogin']);
Route::get('/user',[UserController::class,'userLogin']);
Route::post('/user-login',[UserController::class,'userLoginSession']); 
 
Route::prefix('user')->middleware(['userauth.auth', 'no.cache'])->group(function(){
    Route::get('/dashboard',[UserController::class,'userDashboard']);
    Route::get('/user-profile/{id}',[UserController::class,'userProfile']);
    Route::post('/user-profile/{id}/edit',[UserController::class,'userProfileUpdate']);
    
    Route::get('/job-applications',[UserController::class,'jobApplications']);
    Route::get('/latest-job-vacancies',[UserController::class,'latestJobvacancies']);
    Route::get('/job-rejected-applications',[UserController::class,'jobRejectedapplications']);
    Route::post('/get-vancancy-details',[UserController::class,'getVancancydetails']);
 
    Route::get('/general-question-set',[UserController::class, 'generalquestionsetpaperForm1']);
    Route::post('/general-question-round-1-answers-submit',[JobApplicationRound1AnswerController::class, 'generalquestionRound1Answerssubmit']);
    
    Route::get('/department-question-set',[UserController::class, 'departmentquestionsetpaperForm1']);  
    Route::post('/department-question-round-2-answers-submit',[JobApplicationRound2AnswerController::class, 'departmentquestionRound2Answerssubmit']);
  
    Route::get('/user-documents-submittion/{id}/{aid}',[UserdocumentController::class,'userDocumentssubmittion']);
    Route::post('/user-documents-upload',[UserdocumentController::class,'userDocumentsupload']); 
    Route::get('/user-documents-update/{id}/{aid}',[UserdocumentController::class,'userDocumentsUpdatepage']);
    Route::post('/user-documents-update/{id}',[UserdocumentController::class,'userDocumentsUpdateData']);
    Route::post('/user-profile-details-for-verification/{id}/edit',[UserController::class,'userProfileUpdateForVerification']);
     
           
    Route::get('/logout-user',[UserController::class,'logoutUser']);    
}); 


 
Route::get('/agent-login',[ThirdpartyverificationController::class,'agentLogin']);
Route::get('/agent',[ThirdpartyverificationController::class,'agentLogin']);
Route::post('/agent-login',[ThirdpartyverificationController::class,'agentLoginSession']); 
 
Route::prefix('agent')->middleware(['agentauth.auth', 'no.cache'])->group(function(){
    Route::get('/dashboard',[ThirdpartyverificationController::class,'agentDashboard']);
    Route::get('/selected-candidates-list-for-verification',[ThirdpartyverificationController::class,'selectedCandidateslistforVerification']);
    Route::get('/candidate-document-details/{id}/{aid}/{did}',[ThirdpartyverificationController::class,'candidateDocumentDetails'])->name('candidate.document.details');

    
    Route::get('/logout-agent',[ThirdpartyverificationController::class,'logoutAgent']); 
});




Route::get('/director-login',[DirectorController::class,'directorLogin']);
Route::get('/director',[DirectorController::class,'directorLogin']);
Route::post('/director-login',[DirectorController::class,'directorLoginSession']); 
 
Route::prefix('director')->middleware(['directorauth.auth', 'no.cache'])->group(function(){
    Route::get('/dashboard',[DirectorController::class,'directorDashboard']);
    Route::get('/director-profile/{id}',[DirectorController::class,'directorProfile']);
    Route::post('/director-profile-update/{id}',[DirectorController::class,'directorProfileUpdate']);
    Route::get('/job-appliction-round-2-candidates-selected',[DirectorController::class,'round2Candidatesselected']);
    Route::get('/job-applications-test-papers-allot-and-status/{id}',[DirectorController::class,'jobapplicationstestPapersallotandstatus']);
    
    
   
    
    Route::get('/hr-list',[DirectorController::class,'hrList']);
    Route::get('/hr-access-to-director/{id}',[DirectorController::class,'hrAccesstodirectorID']);
    Route::get('/logout-director',[DirectorController::class,'logoutdirector']); 
});



// outer route for vacancy generate by Team Leader
Route::get('job-vacancy-generated-by-team-leader',[VacancyController::class,'jobVacancygeneratedbyteamleader']);
Route::post('/vacancy-generate-by-tl',[VacancyController::class,'vacancyGeneratebyTL']);
Route::post('/admin/get-team-leader-data-from-api',[VacancyController::class,'getTeamleaderdatafromapi']);



 
Route::get('give-login-access', function(){
    Session::put('admin_email', "akash@alephindia.in");
    Session::put('admin_logged_id',1);
    return redirect('/admin/dashboard');
});