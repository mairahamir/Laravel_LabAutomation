<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Remark;
use App\Models\Testing;

class RemarksController extends Controller
{


public function index()
{

    //getting all the reamrks.
    $testings = Remark::all();
    return view('tester', compact('testings'));
}


    
public function create($testing_id) {
    return view('tester.remark', compact('testing_id'));
}



    // Store the remark in database
    public function store(Request $request)
    {
        $request->validate([
            'testing_id' => 'required',
            'criteria' => 'required|string|max:255',
            'expected_output' => 'required|string|max:255',
            'actual_output' => 'required|string|max:255',
            'result' => 'required|in:Pass,Fail',
            'comments' => 'nullable|string',
        ]);

        Remark::create($request->all());

        return redirect()->back()->with('success', 'Remark added successfully!');
    }


public function addRemark(Request $request, $id)
{
    $user = Auth::user(); // Logged-in tester
    $testing = Testing::findOrFail($id);

    // Security check: sirf apne assigned testing pe hi remark add kar sakta hai
    if ($testing->tested_by !== $user->name) {
        abort(403, 'Unauthorized action.');
    }

    $request->validate([
        'remarks' => 'required|string|max:1000',
    ]);

    $testing->remarks = $request->remarks;
    $testing->save();

    return back()->with('success', 'Remark added successfully');
}
}
