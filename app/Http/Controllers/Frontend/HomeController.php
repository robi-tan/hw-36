<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;

class HomeController extends Controller
{
    //Display the homepage
    public function homepage(){
        return view('frontend.index');
    }
    function about(){
        return view('frontend.about');
    }
    function shop(Request $request,$slug = null){
        $productCategories = Category::has('products')->where('status', true)->latest()->select('id','title','slug')->withCount('products')->get();
     if($slug){
         $category = Category::select('id','title')->where('slug',$slug)->first();
         $products = Product::whereHas('category',function($q) use($slug){
             $q->where('slug', $slug)->where('status', true);
         })->select('id','slug','title','price','selling_price','category_id','featured_img')->latest()->paginate(12);
     } else {
          $category = null;
          $products = Product::query();
          if($request->search){
              $products->whereLike('title', "%$request->search%");
          }
          //category filter
          if($request->category){
              $products->where('category_id', $request->category);
          }

      //product price filter
        if($request->min_price){
            $products->whereRaw('COALESCE(selling_price, price) >= ?', [$request->min_price]);
        }
        if($request->max_price){
           $products->whereRaw('COALESCE(selling_price, price) <= ?', [$request->max_price]);
        }


    $products = $products->where('status', true)->select('id','slug','title','price','selling_price','category_id','featured_img')->latest()->paginate(12);
}
 return view('frontend.shop',compact('category','products','productCategories'));
    }
    function singleProduct($slug){
        $product = Product::where('slug', $slug)->first();
        return view('frontend.product', compact('product'));
    }
function searchProducts(Request $request){
    $search = $request->search;
    $products = Product::whereLike('title', "%$search%")->select('id','title','slug')->take(10)->latest()->get();
    return $products;
  }
}