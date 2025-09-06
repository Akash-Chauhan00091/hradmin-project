<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Questionpaper;

class DepartmenttestformdashboardController extends Controller
{

    public function departmenttestformDashboard(){
        $test['department'] = Department::get();
        return view('admin.test-papers-and-vacancy-department.department-test-form-dashboard.list',$test);
    }

}
