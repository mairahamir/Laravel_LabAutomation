@extends('layouts.app')
@section('content')
<br>
<h2 style="color:white;font-weight:400">EDIT PRODUCT</h2>
<br>
<form method="POST" action="{{ route('admin.products.update', $product->id) }}">
    @csrf @method('PUT')

    <div class="mb-3"><label style="color:white">Product ID (Auto Generated)</label>
        <input type="text" class="form-control" value="{{ $product->product_id }}" readonly  style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>

    <div class="mb-3"><label style="color:white" >Product Code</label>
        <input type="text" name="product_code" class="form-control" value="{{ $product->product_code }}" style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white" >Product Type</label>
        <input type="text" name="product_type" class="form-control" value="{{ $product->product_type }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white" >Revision</label>
        <input type="number" name="revision" class="form-control" value="{{ $product->revision }}" required style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
    </div>
    <div class="mb-3"><label style="color:white" >Description</label>
        <textarea name="description" class="form-control"  style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $product->description }}</textarea>
    </div>
    <button class="btn " style="background: white;color:197278;">Update</button>
</form>
<br><br>
@endsection



