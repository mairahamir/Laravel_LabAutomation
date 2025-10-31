<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testing;

class TestingController extends Controller
{

    //getting testing from testing model then send it to the manager dashboard file.

    public function index()
    {
       $testings = Testing::paginate(10); // No filtering
    return view('manager.testings.index', compact('testings'));
    }

    //Manager can search all the record of tetsing

    public function search(Request $request)
    {
        $query = Testing::query();

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('testing_id')) {
            $query->where('testing_id', $request->testing_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $testings = $query->paginate(10);
        return view('manager.testings.index', compact('testings'));
    }


    //it will show tests on manager dashboard


    public function show($id)
    {
        $testing = Testing::with('product')->findOrFail($id);
        return view('manager.testings.show', compact('testing'));
    }
}
