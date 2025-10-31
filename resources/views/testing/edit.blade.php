@extends('layouts.app')
@section('content')
<br>
<h2  style="color:white;font-weight:400">EDIT TESTING</h2>
<br>
<form method="POST" action="{{ route('admin.testings.update', $testing->id) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label style="color:white">Testing ID (Auto Generated)</label>
        <input type="text" class="form-control" value="{{ $testing->testing_id }}" readonly style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Select Product</label>
        <select name="product_id" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
            @foreach($products as $p)
                <option value="{{ $p->id }}" @if($p->id == $testing->product_id) selected @endif>
                    {{ $p->product_id }} - {{ $p->product_type }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label style="color:white">Testing Code</label>
        <input type="text" name="testing_code" class="form-control" value="{{ $testing->testing_code }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Roll Number</label>
        <input type="number" name="roll_number" class="form-control" value="{{ $testing->roll_number }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Testing Type</label>
        <input type="text" name="testing_type" class="form-control" value="{{ $testing->testing_type }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3">
        <label style="color:white">Tested By</label>
        <input type="text" name="tested_by" class="form-control" value="{{ $testing->tested_by }}">
    </div>

    <div class="mb-3">
        <label style="color:white">Remarks</label>
        <textarea name="remarks" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $testing->remarks }}</textarea>
    </div>

    <div class="mb-3">
        <label style="color:white">Result</label>
        <input type="text" name="result" class="form-control" value="{{ $testing->result }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

  <div class="mb-3">
    <label style="color:white">Status</label>
    <select name="status" class="form-control">
        <option value="pending"   @selected($testing->status === 'pending')>Pending</option>
        <option value="passed"    @selected($testing->status === 'passed')>Passed</option>
        <option value="failed"    @selected($testing->status === 'failed')>Failed</option>
        <option value="sent_to_cpri" @selected($testing->status === 'sent_to_cpri')>Sent to CPRI</option>
        <option value="approved"  @selected($testing->status === 'approved')>Approved</option>
    </select>
</div>

<button class="btn" style="background: white;color:#197278">Update</button>
</form>
<br>
@endsection
