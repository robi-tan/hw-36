<?php


function getProfileImg($name = null ){
    $name = $name ?? auth()->user()->name; 
    return "https://api.dicebear.com/9.x/initials/svg?seed=$name";
}
function getActiveLink($routeName){
    return request()->routeIs($routeName) ? 'side-menu--active side-menu--open' : '';
}
function breadCrump(){
    $url = request()->url();
    $urlArray = str($url)->explode('backend/');
    $path =ucwords( str($urlArray[1])->replace('/','-'));
    return $path;
}
function genarelStatus($status , $href="#"){
    if($status ==0){
        return '<a href="'.$href.'" class="btn btn-danger btn-sm">In-Active</a>';      
    }else if ($status == 1){
        return '<a href="'.$href.'" class="btn btn-success btn-sm">Active</a>';
    }
}
function getImage($src){

    if ($src){
        return asset('storage/'.$src);
    }else{
        return asset('frontend/img/placeholder-image.png');
    }
}
   