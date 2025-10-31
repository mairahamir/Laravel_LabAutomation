@extends('layouts.app')
@section('content')
<br>
<h2 style="color:white;font-weight:400">ADD TESTING</h2>
<br>

<form method="POST" action="{{ route('admin.testings.store') }}">
    @csrf

    <div class="mb-3">
        <label style="color:white">Select Product</label>
        <select name="product_id" class="form-control" required >
            @foreach($products as $p)
                <option value="{{ $p->id }}">{{ $p->product_id }} - {{ $p->product_type }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label style="color:white">Testing Code</label>
        <input type="text" name="testing_code" class="form-control" required style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Roll Number</label>
        <input type="number" name="roll_number" class="form-control" required style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Testing Type</label>
        <input type="text" name="testing_type" class="form-control" required style="background: none;border:1px solid rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
    <label style="color:white">Assign Tester</label>
    <select name="tested_by" class="form-control" >
        <option value="">Select Tester</option>
        @foreach($testers as $tester)
            <option value="{{ $tester->name }}">{{ $tester->name }}</option>
        @endforeach
    </select>
</div>


    <button class="btn" style="background: white;color:#197278;">Save</button>
</form>
<br>

@endsection
