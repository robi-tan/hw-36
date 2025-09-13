@extends('layouts.backendlayout')
@section('content')

<div class="text-end">
    <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#basic-modal-preview">Add Category  +</button>
</div>
 @error('title')
        <div class="alert alert-danger mt-3">{{ $message }}</div>
    @enderror
    @error('icon')
        <div class="alert alert-danger mt-3">{{ $message }}</div>
 @enderror


<table id="dataTable" class="table table-responsive table-bordered table-striped mt-3">
    <thead>
        <th>Sl</th>
        <th>Title</th>
        <th>status</th>
        <th>Action</th>
    </thead>
    <tbody>
         @foreach($categories as $key => $category)
          <tr>
            <td>{{ ++$key }}</td>
            <td>
                <div clas="row d-flex align-items-center gap-4">
                    <img  width="40px" src="{{ getImage($category->icon) }}" alt="">
                     {{ $category->title }}   
                </div>
            </td>
            <td>{!! genarelStatus($category->status, route('category.status',$category->id)) !!}</td>
            <td>Edit</td>
          </tr>
         @endforeach
    </tbody>
</table>
 <div id="basic-modal-preview" class="modal fade" tabindex="-1" aria-hidden="true">
     <div class="modal-dialog">
         <div class="modal-content">
            <div class="modal-header">
                 <h2 class="fw-medium fs-base me-auto">Add Category</h2> 
                 <div class="dropdown d-sm-none"> <a class="dropdown-toggle w-5 h-5 d-block" href="javascript:;" role="button" aria-expanded="false" data-bs-toggle="dropdown"> <i data-feather="more-horizontal" class="w-5 h-5 text-gray-600 dark-text-gray-600"></i> </a>
                 </div>
             </div>
             <div class="modal-body p-4"> 
                <form action="{{ route('category.store') }}" method="POST" enctype="multipart/form-data">

                @csrf
                <div class="form-group">
                    <label for="title" class="form-label">Category Title</label>
                    <input name="title" type="text" id="title" class="form-control mb-3">
                </div>
                 <div class="form-group">
                    <label for="icon" class="form-label">Category Icon</label>
                    <input name="icon" type="file" id="icon" class="form-control mt-3">
                </div>
                <button class="btn btn-primary w-full mt-3">Save</button>
                </form>
            </div>
         </div>
     </div>
 </div> <!-- END: Modal Content -->

@push('js')
<script>
    new DataTable('#dataTable', {
    responsive: true
});
</script>
@endpush
@endsection