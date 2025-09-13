<?php

namespace App\Http\Controllers\Backend;

use App\Models\Produc;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Unique;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(){
        $products = Product::with('category:id,title')->select('id','title','category_id','slug','status','stock','featured_img','sku','price','selling_price')->orderBy('status','desc')->latest()->get();
        return view('backend.products.index',compact('products'));
    }

    function create(){
        $categories = Category::where('status',true)->latest()->select('id','title')->get();
        return view('backend.products.create',compact('categories'));
    }
    function edit($id){
        $product = Product::find($id);
        $categories = Category::where('status', true)->latest()->select('id', 'title')->get();
        return view('backend.products.edit', compact('product', 'categories'));
    }
    function statusUpdate($id){
        $product = Product::find($id);
        $product->status = !$product->status;
        $product->save();
        return back();
    }
    function store(Request $request){
        $request->validate([
            'title' =>'required|string|max:255|unique:products,title',
            'featuredImg' => 'required|mimes:jpg,webp,png,avif',
            'gallImg.*' => 'nullable|mimes:jpg,webp,png',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
        ],[
            'gallImg.*.mimes' => 'Gallery images must be of type jpg, webp, or png.',
        ]);
        // Handle the featured image
        $filename = str()->slug($request->title).'-'.uniqid().'.'.$request->featuredImg->extension();
        $featuredImage = $request->featuredImg->storeAs('products', $filename, 'public');

        // Handle the gallery images
        $galleryImages = [];
        if(count($request->gallImg ?? []) > 0){
            foreach ($request->gallImg as $galimage) {
                $filename = str()->slug($request->title).'-'.uniqid().'.'.$galimage->extension();
                 $galleryImages[] = $galimage->storeAs('products', $filename, 'public');
            }
        }
        // Create the product
        Product::create([
            'title' => $request->title,
            'slug' => str()->slug($request->title),
            'sku' => $request->sku,
            'featured_img' => $featuredImage ?? '',
            'gall_img' => json_encode($galleryImages ?? []),
            'price' => $request->price,
            'selling_price' => $request->selling_price,
            'short_details' => $request->short_detail,
            'long_details' => $request->long_detail,
            'additional_info' => $request->additional_info,
            'category_id' => $request->category_id
        ]);
        return to_route('products.index')->with('msg',[
            'res'=> 'Prouct Added Successfully',
        ]);


    }
    function update(Request $request, $id){
    $request->validate([
        'title' => [
            'required',
            Rule::unique('products', 'title')->ignore($id),
        ],
        'featuredImg' => 'nullable|mimes:jpg,webp,png',
        'gallImg.*' => 'nullable|mimes:jpg,webp,png',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
    ],[
        'gallImg.*.mimes' => 'Gallery images must be of type jpg, webp, or png.',
    ]);
    $product = Product::find($id);

    // Featured image update
    if($request->hasFile('featuredImg')){
        $file = $request->file('featuredImg');
        if($product->featured_img){
            Storage::disk('public')->delete($product->featured_img);
        }
        $filename = str()->slug($request->title).'-'.uniqid().'.'.$file->extension();
        $featuredImage = $file->storeAs('products', $filename, 'public');
    }

    // Gallery images update (replace old if new uploaded)
    if($request->hasFile('gallImg')){
        // Delete old gallery images
        if(count(json_decode($product->gall_img) ?? []) > 0){
            foreach (json_decode($product->gall_img) as $galImg) {
                Storage::disk('public')->delete($galImg);
            }
        }
        $galleryImages = [];
        foreach($request->file('gallImg') as $galimage){
            $filename = str()->slug($request->title).'-'.uniqid().'.'.$galimage->extension();
            $galleryImages[] = $galimage->storeAs('products', $filename, 'public');
        }
    } else {
        $galleryImages = json_decode($product->gall_img) ?? [];
    }

    $product->update([
        'title' => $request->title,
        'slug' => str()->slug($request->title),
        'sku' => $request->sku,
        'featured_img' => $request->hasFile('featuredImg') ? $featuredImage : $product->featured_img,
        'gall_img' => json_encode($galleryImages),
        'price' => $request->price,
        'selling_price' => $request->selling_price,
        'short_details' => $request->short_detail,
        'long_details' => $request->long_detail,
        'additional_info' => $request->additional_info,
        'category_id' => $request->category_id
    ]);
    return to_route('products.index')->with('msg',[
        'res'=> 'Product updated Successfully',
    ]);
}

}
