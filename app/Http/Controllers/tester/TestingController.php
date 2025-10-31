<?php

namespace App\Http\Controllers\tester;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Testing;

class TestingController extends Controller
{
    /**
     * Show all testings assigned to the logged-in tester.
     */
    public function index()
    {
        $user = Auth::user();

        $testings = Testing::where(function ($query) use ($user) {
            $query->where('tested_by', $user->name)
                  ->orWhereNull('tested_by');
        })->with('product')->paginate(10);

        return view('tester.index', compact('testings'));
    }

    /**
     * Update testing status, result, and remarks (by assigned tester).
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,passed,failed',
            'result'  => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        $testing = Testing::findOrFail($id);

        // Assign current tester if not already assigned
        if (!$testing->tested_by) {
            $testing->tested_by = Auth::user()->name;
        } 
        // Block if someone else tries to update
        elseif ($testing->tested_by !== Auth::user()->name) {
            abort(403, 'Unauthorized action.');
        }

        $testing->status  = $request->status;   // Pass / Fail / Pending
        $testing->result  = $request->result;   
        $testing->remarks = $request->remarks;
        $testing->save(); // DB update

        return redirect()->route('tester.testings.index')
                         ->with('success', 'Test updated successfully.');
    }

    /**
     * Search filter for testings.
     */
    public function search(Request $request)
    {
        $user = Auth::user();

        $query = Testing::with('product')->where(function ($q) use ($user) {
            $q->where('tested_by', $user->name)
              ->orWhereNull('tested_by');
        });

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('testing_id')) {
            $query->where('testing_id', $request->testing_id);
        }
        if ($request->filled('testing_type')) {
            $query->where('testing_type', 'like', '%' . $request->testing_type . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $testings = $query->paginate(10);

        return view('tester.index', compact('testings'));
    }


    public function edit($id)
{
     
    //tester can edit test results

    $testing = Testing::findOrFail($id);
    return view('tester.edit', compact('testing'));
}
}
