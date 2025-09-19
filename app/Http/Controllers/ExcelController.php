<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExcelController extends Controller
{
    public function index()
    {
        return view('excel_form');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'file' => 'required|mimes:xlsx,xls'
        ]);

        // store the file
        $path = $request->file('file')->store('excel_uploads');

        // read all sheets
        $sheets = Excel::toArray([], storage_path('app/' . $path));
        dd($sheets[0][0][0]);

        return response()->json([
            'category' => $request->category,
            'sheets'   => $sheets   // all sheets as array of rows/columns
        ]);
    }
}
