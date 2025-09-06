<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;


class ChangeStatusController extends Controller
{
    //
    public function changeStatus(Request $request){
        $tableExists = Schema::hasTable($request->table);
        if (!$tableExists) {
            return response()->json(['status' => 300, 'message' => "Table not found!"]);
        }
        $tableRow = DB::table($request->table)->where('id', $request->id)->first();
        if (!$tableRow) {
            return response()->json(['status' => 404, 'message' => "Row not found!"]);
        }
        $newStatus = $tableRow->status == 1 ? 0 : 1;
        DB::table($request->table)->where('id', $request->id)->update(['status' => $newStatus]);
        return response()->json(['status' => 200, 'message' => "Status updated", 'new_status' => $newStatus]);
    }

}