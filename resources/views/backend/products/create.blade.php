@extends('layouts.backendlayout')
@section('content')
@push('css')
   <link rel="stylesheet" href="{{ asset('backend/dist/css/rte_theme_default.css') }}">
   <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css"rel="stylesheet"/>
@endpush

<div class="card">
    <div class="card-header">Add Products</div>
    <div class="card-body">
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row" style="justify-content: space-between">
                <div class="col-lg-7 ">
                    <div class="form-group mb-3">
                        <label for="">Product Title <b class="text-theme-6">*</b></label>
                        <input type="text" class="form-control" name="title" placeholder="Enter Product Title">
                        @error('title')
                            <span class="text-theme-6">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="row mb-3">
                        <div class="col-lg-4">
                            <div class="form-group my-3">
                                <label for="">Price <b class="text-theme-6">*</b></label>
                                <input type="number" class="form-control" name="price" placeholder="Enter Product Title">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group my-3">
                                <label for="">Selling price</label>
                                <input type="number" class="form-control" name="selling_price" placeholder="Enter Product Title">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="form-group my-3">
                                <label for="">SKU</label>
                                <input type="text" class="form-control" name="sku" placeholder="Enter Product Title">
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-3">
                        <label for="">Short Details</label>
                        <textarea name="short_detail" id="short_detail"></textarea>
                    </div>
                      <div class="form-group mb-3">
                        <label for="">Long Details</label>
                        <textarea name="long_detail" id="long_detail"></textarea>
                    </div>
                      <div class="form-group mb-3">
                        <label for="">Additional info</label>
                        <textarea name="additional_info" id="additional_info"></textarea>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="form-group">
                        <label for="">
                            Category
                        </label>
                       <select name="category_id" class="form-control">
                           <option disabled selected>Select a Category</option>
                             @foreach($categories as $category)
                                 <option value="{{ $category->id }}">{{ $category->title }}</option>
                             @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="">
                            Feature Images
                        </label>
                        <input type="file" name="featuredImg" class="filepond">
                         @error('featureImg')
                            <span class="text-theme-6">{{ $message }}</span>
                        @enderror
                    </div>
                     <div class="form-group">
                       <label for="">Gallery Images</label>
                       <input type="file" name="gallImg[]" class="filepondGallery" multiple>
                        @error('gallImg.*')
                            <span class="text-theme-6">{{ $message }}</span>
                        @enderror
                     </div>
                     <button class="btn btn-primary w-full">Add Product</button>
                </div>
            </div>
        </form>
    </div>
</div>
@push('js')
    <script src="{{ asset('backend/dist/js/rte.js') }}"></script>
    <script sec="{{ asset('backend/dist/js/all_plugins.js') }}"></script>
    <script>
        var editor1 = new RichTextEditor("#short_detail");
        var editor1 = new RichTextEditor("#long_detail");
        var editor1 = new RichTextEditor("#additional_info");
    </script>
@endpush 
@push('js')
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
 <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
<script src="https://unpkg.com/jquery-filepond/filepond.jquery.js"></script>
<script>
    FilePond.registerPlugin(FilePondPluginImagePreview);
    $('.filepond').filepond({
        storeAsFile: true,
    });
$('.filepondGallery').filepond({
    name:"gallImg[]",
    allowMultiple: true,
    storeAsFile: true
});
</script>
@endpush
@endsection