@extends('layouts.app')
@section('content')
<div class="container">
    <h2>Manager Dashboard</h2>
    <div class="row">
        <div class="col-md-6">
            <a href="{{ route('manager.products.index') }}" class="btn btn-primary w-100 mb-2">View Products</a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('manager.testings.index') }}" class="btn btn-success w-100 mb-2">View Testings</a>
        </div>
    </div>
</div>
@endsection
 