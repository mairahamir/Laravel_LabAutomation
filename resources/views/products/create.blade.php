@extends('layouts.app')
@section('content')
<br>
<h2 style="color:white;font-weight:400">ADD PRODUCT</h2>
<br>
<form method="POST" action="{{ route('admin.products.store') }}">
    @csrf
    <div class="mb-3"><label style="color:white">Product Code</label>
        <input type="text" name="product_code" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white">Product Type</label>
        <input type="text" name="product_type" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white">Revision</label>
        <input type="number" name="revision" class="form-control" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white">Description</label>
        <textarea name="description" class="form-control" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400"></textarea>
    </div>
    <button class="btn " style="background: white;color:#197278">Save</button>
</form>
<br>
<style>
       input::placeholder {
        color: white !important;
        opacity: 0.8; /* optional: makes it softer */
    }
</style>
@endsection
