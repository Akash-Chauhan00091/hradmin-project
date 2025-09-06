<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DeleteRowController extends Controller
{
    //

    public function deleteRow(Request $request){
        // Validate allowed tables to prevent SQL injection
        // $allowedTables = ['admins', 'departments'];
        // if (!in_array($request->table, $allowedTables)) {
        //     return response()->json(['status' => 403, 'message' => "Unauthorized table"]);
        // }
        $tableExists = Schema::hasTable($request->table);
        if (!$tableExists) {
            return response()->json(['status' => 300, 'message' => "Table not found!"]);
        }
        $deleted = DB::table($request->table)->where('id', $request->id)->delete();
        if ($deleted) {
            return response()->json(['status' => 200, 'message' => "Data deleted successfully"]);
        } else {
            return response()->json(['status' => 404, 'message' => "Data not found or already deleted"]);
        }
    }
}
