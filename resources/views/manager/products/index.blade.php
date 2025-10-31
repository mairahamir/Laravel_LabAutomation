@extends('layouts.app')
@section('content')

<!-- line break -->
<br><br><br>

<h2 style="color:white">All Products</h2>
<br>

<!-- table -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Product ID</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Type</th>
            <th style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $p)
        <tr>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $p->product_id }}</td>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">{{ $p->product_type }}</td>
            <td style="background: none;border:1px solid  rgb(144, 183, 185);color:#fff;font-weight:400">
                <a href="{{ route('manager.products.show',$p->id) }}" class="btn btn-info btn-sm">View</a>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="text-center">No Products Found</td></tr>
        @endforelse
    </tbody>
</table>
<br>
{{ $products->links() }}
@endsection
