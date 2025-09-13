@extends('layouts.backendlayout')
@section('content')

<div class="text-end">
    <a href="{{ route('products.create') }}" class="btn btn-primary mt-3">Add Products  +</a>
</div>
<table id="dataTable" class="table table-responsive table-bordered table-striped mt-3">
    <thead>
        <th>Sl</th>
        <th>Product</th>
        <th>Category</th>
        <th>Stock</th>
        <th>Status</th>
        <th>Price</th>
        <th>SKU</th>
        <th>Action</th>
    </thead>
    <tbody>
        @foreach ($products as $key => $product)
        <tr>
            <td>{{++$key}}</td>
            <td>
                <div class="d-flex gap-2 align-items-center">
                    <img src="{{ getImage($product->featured_img) }}" alt="" width="50px">
                    {{$product->title}}
                </div>
            </td>
            <td>{{$product->category->title ?? 'Unkown'}}</td>
            <td><button class="btn btn-sm btn-{{$product->stock ? 'success' : 'danger'}}">{{$product->stock ? 'Instock' : 'Out of stock'}}</button></td>
            <td>{!! genarelStatus($product->status, route('products.status', $product->id)) !!}</td>
            <td>
                @if($product->selling_price)
                <b>{{number_format($product->selling_price,2)}}</b> <del>{{number_format($product->price,2)}}</del>
                @endif
            </td>
            <td>{{$product->sku}}</td>
            <td><a class="btn btn-primary" href="{{route('products.edit' , $product->id)}}">Edit</a></td>
        </tr>
        @endforeach
    </tbody>
</table>


@push('js')
<script>
    new DataTable('#dataTable', {
    responsive: true
});
</script>
@endpush
@endsection