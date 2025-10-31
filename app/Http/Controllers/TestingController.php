<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testing;
use App\Models\Product;
use App\Models\User;
use App\Models\Remark;

class TestingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Testing::query()
        ->join('products', 'testings.product_id', '=', 'products.id')
        ->select('testings.*', 'products.product_id as product_code');

    // 🔍 Search Filters
    if ($request->filled('product_id')) {
        $query->where('products.product_id', 'LIKE', '%' . $request->product_id . '%');
    }

    if ($request->filled('testing_id')) {
        $query->where('testings.testing_id', 'LIKE', '%' . $request->testing_id . '%');
    }

    if ($request->filled('testing_type')) {
        $query->where('testings.testing_type', 'LIKE', '%' . $request->testing_type . '%');
    }

    if ($request->filled('status')) {
        $query->where('testings.status', 'LIKE', '%' . strtolower($request->status) . '%');
    }

    // Get all testings 
$testings = $query->paginate(10)->withQueryString();
    return view('testing.index', compact('testings'));
}



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        $testers = User::where('role', 'tester')->get(); // get all testers
        return view('testing.create', compact('products','testers'));
    }

   


    public function store(Request $request)
{
    $request->validate([
        'product_id'   => 'required|exists:products,id',
        'testing_code' => 'required|string',
        'roll_number'  => 'required|numeric',
        'testing_type' => 'required|string',
    ]);

    // Fetch product to generate unique testing_id
    $product = Product::findOrFail($request->product_id);

    $testingId = str_pad(substr($product->product_code, 0, 3), 3, '0', STR_PAD_LEFT)
               . str_pad($product->revision, 2, '0', STR_PAD_LEFT)
               . str_pad(substr($request->testing_code, 0, 3), 3, '0', STR_PAD_LEFT)
               . str_pad($request->roll_number, 4, '0', STR_PAD_LEFT);

    $data = $request->only(['product_id', 'testing_code', 'roll_number', 'testing_type']);
    $data['testing_id'] = $testingId;
    $data['status']     = 'pending';   // Initial status
    $data['tested_by']  = $request->tested_by ?? null; 
    $data['remarks']    = null;        // To be filled by tester
    $data['result']     = null;        // To be filled by tester

    Testing::create($data);

    return redirect()->route('admin.testings.index')->with('success', 'Testing added successfully.');
}


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $testing = Testing::with('product')->findOrFail($id);
        return view('testing.show', compact('testing'));



        $testing = Testing::with('remarks')->findOrFail($id);
        return view('testing.show', compact('testing'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $testing = Testing::findOrFail($id);
        $products = Product::all();
        return view('testing.edit', compact('testing', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_id'   => 'required|exists:products,id',
            'testing_code' => 'required|string',
            'roll_number'  => 'required|numeric',
            'testing_type' => 'required|string',
            'tested_by'    => 'nullable|string',
            'remarks'      => 'nullable|string',
            'result'       => 'nullable|string',
            'status' => 'required|in:pending,passed,failed,sent_to_cpri,approved'
        ]);

        $product = Product::findOrFail($request->product_id);

        // Re-generate Testing ID on update
        $testingId = str_pad(substr($product->product_code, 0, 3), 3, '0', STR_PAD_LEFT)
                   . str_pad($product->revision, 2, '0', STR_PAD_LEFT)
                   . str_pad(substr($request->testing_code, 0, 3), 3, '0', STR_PAD_LEFT)
                   . str_pad($request->roll_number, 4, '0', STR_PAD_LEFT);

        $validated['testing_id'] = $testingId;

        $testing = Testing::findOrFail($id);
        $testing->update($validated);

        return redirect()->route('admin.testings.index')
                         ->with('success', 'Testing updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $testing = Testing::findOrFail($id);
        $testing->delete();

        return redirect()->route('admin.testings.index')
                         ->with('success', 'Testing deleted successfully.');
    }

   

//CPRI WORK

public function sendToCPRI($id)
{
    $testing = Testing::findOrFail($id);

    if (strtolower($testing->status) !== 'passed') {
        return back()->withErrors('Only passed tests can be sent to CPRI.');
    }

    $testing->status = 'sent_to_cpri';
    $testing->save();

    return back()->with('success', 'Test sent to CPRI successfully.');
}



//remake work

public function remake($id)
{
    $testing = Testing::findOrFail($id);

    if ($testing->status !== 'failed') {
        return back()->withErrors('Only failed tests can be sent for remake.');
    }

    $testing->status = 'pending';
    $testing->save();

    return back()->with('success', 'Test sent for Remake successfully.');
}







}
