@extends('layouts.frontendlayout')
@section('title', $product->title ?? 'Product Page')
@section('main')

@push('css')
<link rel="stylesheet" href="{{ asset('frontend/css/product.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/productresponcive.css') }}">
@endpush
@push('js')
<script src="{{ asset('frontend/js/product.js') }}"></script>
@endpush

  <!-- Breadcrumbs End Hear -->
    <section class="mainProduct">
      <div class="container">
        <div class="row align-items-center justify-content-between">
          <div class="col-lg-6 productImg ">
            <div class="row justify-content-center align-items-center">
              <div class="position-relative d-lg-block d-none col-lg-3">
                <div class="minibannerSlider mt-5">
                @if($product->featured_img)
                <div class="slide">
                    <div class="row align-items-center h-100">
                      <div class="">
                        <div class="bannerImg">
                          <img class="img-fluid" src="{{getImage($product->featured_img)}}" alt="{{$product->title}}">
                        </div>
                      </div>
                    </div>

                  </div>
                @endif
                </div>
        @if(count(json_decode($product->gall_img ?? '[]')) > 0)
          @foreach(json_decode($product->gall_img) as $gallImg)
            <div class="slide">
              <div class="row align-items-center h-100">
                <div class="">
                  <div class="bannerImg">
                    <img class="img-fluid" src="{{ getImage($gallImg) }}" alt="{{ $product->title }}">
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @endif
                <div class="lh-0 slick-prev ">
                  <i class='bx bx-chevron-up bx-fade-down'></i>
                </div>
                <div class="lh-0 slick-next ">
                  <i class='bx bx-chevron-down bx-fade-down'></i>  
                </div>
              </div>
              <div class="col-lg-9">
                <div class="bannerSlider">
                   @if($product->featured_img)
                  <div class="slide">
                    <div class="row align-items-center h-100">
                      <div class="">
                        <div class="bannerImg">
                          <img class="img-fluid" src="{{getImage($product->featured_img)}}" alt="{{$product->title}}">
                        </div>
                      </div>
                    </div>

                  </div>
                  @endif
         @if(count(json_decode($product->gall_img ?? '[]')) > 0)
          @foreach(json_decode($product->gall_img) as $gallImg)
                  <div class="slide">
                    <div class="row align-items-center h-100">
                      <div class="">
                        <div class="bannerImg">
                          <img class="img-fluid" src="{{getImage($gallImg)}}" alt="{{$product->title}}">
                        </div>
                      </div>
                    </div>

                  </div>
          @endforeach
         @endif
                    <div class="row align-items-center h-100">
                      <div class="">
                        <div class="bannerImg">
                          <img class="img-fluid" src="./img/sliderimg.jpg" alt="Banner Image">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <!-- // Product Details Section -->
          <div class="col-lg-6 productCnt">
            <!-- Product Heading -->
            <div class="productHeading d-flex align-items-center mb-2">
              <h2 class="mb-0 me-2">{{$product->title}}</h2>
              <span class="{{$product->stock ? 'in-stock':'outOfStock'}}">{{$product->stock ? 'in Stock':'out of Stock'}}</span>
            </div>
            <!-- Review Section -->
            <div class="productRating d-flex mb-2">
              <div class="rating-stars">
                <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                <span class="reviews">4 Reviews</span>
              </div>
              <span>.</span>
              <small class="text-muted">SKU:{{$product->sku}}</small>
            </div>
            <!-- Price Section -->
            <div class="productPrice mb-3">
              @if($product->selling_price)
              <span class="original-price">{{number_format($product->price,2)}}</span>
              <span class="current-price ms-2">{{number_format($product->selling_price,2)}}</span>
              @else
              <span class="current-price">{{number_format($product->price,2)}}</span>
              @endif
              @if($product->selling_price)
              <span class="discount-badge ms-2">{{ ceil((100/$product->price) * ($product->price - $product->selling_price))}}%OFF</span>
              @endif
            </div>
            <!-- Navigation and Social Icons -->
            <div class="mb-3 navigation row">
              <div class="col-6 d-flex align-items-center">
                <span class="me-2">Brand:</span>
                <a href=""><img class="img-fluid" src="./img/Group 19.png"></a>
              </div>
              <div class="col-6 social-icons text-end">
                <a href="https://www.facebook.com/rafikul20"><iconify-icon icon="ri:facebook-fill" width="20"
                    height="20"></iconify-icon></a>
                <a href="https://x.com/rafikul20r"><iconify-icon icon="ri:twitter-fill" width="20"
                    height="20"></iconify-icon></a>
                <a href="https://www.pinterest.com/rafikul20/"><iconify-icon icon="jam:pinterest" width="20"
                    height="20"></iconify-icon></a>
                <a href="https://www.instagram.com/rafikul_20/"><iconify-icon icon="mdi:instagram" width="20"
                    height="20"></iconify-icon></a>
              </div>
            </div>
            <!-- Product Description -->
            <div class="text mb-4">
               {!!$product->short_details!!}
            </div>

            <!-- Cart Button  -->
            <div class="cartBtn mb-4 ">
              <div class="d-flex align-items-center">
                <!-- <div class="quantity-selector me-3">
                  <button class="quantity-btn decrease-btn">-</button>
                  <input type="text" class="quantity-input" value="1" readonly>
                  <button class="quantity-btn increase-btn">+</button>
                </div> -->
                <div class="quantity-control">
                  <button class="quantity-btn decrease-btn quantityDecrement">-</button>
                  <input type="number" class="quantity-input" value="1">
                  <button class="quantity-btn increase-btn quantityIncrement">+</button>
                </div>

                <a href="cart.html"
                 class="add-to-cart-btn justify-content-center gap-4 btn flex-grow-1 me-2">
                  Add to Cart <iconify-icon class="d-none d-lg-block" icon="gala:bag" width="20"
                    height="20"></iconify-icon>
              </a>

                <button class="wishlist-btn">
                  <iconify-icon icon="iconamoon:heart" width="23" height="23"></iconify-icon>
                </button>
              </div>
            </div>
            <!-- Tag and Category -->
            <div class="category mb-3">
              <div>Category: <a href="#" class="">Vegetables</a></div>
              <div>
                Tag:
                <a href="#" class="">Vegetables</a>
                <a href="#" class="">Healthy</a>
                <a href="#" class="">Chinese Cabbage</a>
                <a href="#" class="">Green Cabbage</a>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>
    </section>
    <section class="productDetail">
      <div class="container">
        <div class="col-lg-12 ">
          <ul class="navigation justify-content-center nav nav-tabs mb-4" id="productTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description"
                type="button" role="tab" aria-controls="description" aria-selected="true">Descriptions</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional"
                type="button" role="tab" aria-controls="additional" aria-selected="false">Additional
                Information</button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="feedback-tab" data-bs-toggle="tab" data-bs-target="#feedback" type="button"
                role="tab" aria-controls="feedback" aria-selected="false">Customer
                Feedback</button>
            </li>
          </ul>
          <!-- navigation tab -->
          <div class="tab-content" id="productTabsContent" class="productTabsContent">
            <div class="tab-pane fade show active" id="description" role="tabpanel" aria-labelledby="description-tab">

              <div class="row content">
                <div class="description col-md-7">
                  {!!$product->long_details!!}
                </div>

              

                  <div class="promo row mt-4 m-auto">
                    <div class="col-md-6">
                      <div class="promo-badge d-flex align-items-center">
                        <div class="promo-icon">
                          <i class='bx bxs-discount bx-rotate-90'></i>
                        </div>
                        <div>
                          <div class="promoCnt">64% Discount</div>
                          <div class="promoCntp">Save your money with us</div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="promo-badge d-flex align-items-center">
                        <div class="promo-icon">
                          <i class='bx bx-leaf'></i>
                        </div>
                        <div>
                          <div class="promoCnt">100% Organic</div>
                          <div class="promoCntp">100% Organic Vegetables</div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="additional" role="tabpanel" aria-labelledby="additional-tab">
              <div class="row">
                <div class="col-md-6">
                 {!!$product->additional_info!!}
                </div>
                <div class="col-md-6">
                  <h5>Storage Information</h5>
                  <p>Store in the refrigerator in a plastic bag for up to 1 week. For best results, wrap
                    the cabbage in a damp paper towel before placing it in a perforated plastic bag.</p>

                  <h5 class="mt-4">Origin</h5>
                  <p>Our Chinese cabbage is sourced from local organic farms using sustainable farming
                    practices.</p>

                  <h5 class="mt-4">Certifications</h5>
                  <ul>
                    <li>USDA Organic Certified</li>
                    <li>Non-GMO Project Verified</li>
                    <li>Sustainably Grown</li>
                  </ul>
                </div>
              </div>
            </div>
            <div class="tab-pane fade" id="feedback" role="tabpanel" aria-labelledby="feedback-tab">
              <div class="row">
                <div class="col-md-8">
                  <div class="mb-4">
                    <h5>Customer Reviews (4)</h5>
                  </div>

                  <!-- Review 1 -->
                  <div class="card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between mb-2">
                        <div>
                          <h6 class="mb-0">Sarah Johnson</h6>
                          <div class="rating-stars">
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                          </div>
                        </div>
                        <small class="text-muted">2 days ago</small>
                      </div>
                      <p>Very fresh and crisp! I used it in my stir fry and it was perfect. Will
                        definitely buy again.</p>
                    </div>
                  </div>

                  <!-- Review 2 -->
                  <div class="card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between mb-2">
                        <div>
                          <h6 class="mb-0">Michael Chen</h6>
                          <div class="rating-stars">
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                          </div>
                        </div>
                        <small class="text-muted">1 week ago</small>
                      </div>
                      <p>Good quality cabbage, but it was slightly smaller than I expected. Still, the
                        taste was excellent.</p>
                    </div>
                  </div>

                  <!-- Review 3 -->
                  <div class="card mb-3">
                    <div class="card-body">
                      <div class="d-flex justify-content-between mb-2">
                        <div>
                          <h6 class="mb-0">Emily Rodriguez</h6>
                          <div class="rating-stars">
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                          </div>
                        </div>
                        <small class="text-muted">2 weeks ago</small>
                      </div>
                      <p>I love how fresh this cabbage is! It's perfect for my kimchi recipe and stays
                        crisp for a long time in the fridge.</p>
                    </div>
                  </div>

                  <!-- Review 4 -->
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex justify-content-between mb-2">
                        <div>
                          <h6 class="mb-0">David Wilson</h6>
                          <div class="rating-stars">
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                            <iconify-icon icon="twemoji:star" width="15" height="16"></iconify-icon>
                          </div>
                        </div>
                        <small class="text-muted">1 month ago</small>
                      </div>
                      <p>The cabbage was okay, but it had some brown spots when it arrived. Customer
                        service was great about it though.</p>
                    </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="card">
                    <div class="card-body">
                      <h5 class="card-title">Write a Review</h5>
                      <form id="review-form">
                        <div class="mb-3">
                          <label for="reviewName" class="form-label">Your Name</label>
                          <input type="text" class="form-control" id="reviewName" required>
                        </div>
                        <div class="mb-3">
                          <label for="reviewEmail" class="form-label">Email</label>
                          <input type="email" class="form-control" id="reviewEmail" required>
                        </div>
                        <div class="mb-3">
                          <label class="form-label">Rating</label>
                          <div class="rating-select">
                            <i class='bx bxs-star' data-rating="1"></i>
                            <i class='bx bxs-star' data-rating="2"></i>
                            <i class='bx bxs-star' data-rating="3"></i>
                            <i class='bx bxs-star' data-rating="4"></i>
                            <i class='bx bxs-star' data-rating="5"></i>
                          </div>
                          <input type="hidden" id="rating-value" value="0">
                        </div>
                        <div class="mb-3">
                          <label for="reviewText" class="form-label">Your Review</label>
                          <textarea class="form-control" id="reviewText" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Submit Review</button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </section>
    <!-- Related Products Slider Starts -->
    <section class="featuredProductsSlider">
      <div class="container">
        <h2 class="heading">Related Products</h2>
        <div class="featureSlider">
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/mango.png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image.png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (1).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (2).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (3).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (4).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (6).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (4).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
          <div class="productCard col-lg-3 col-md-4 col-6 ">
            <div class="thumbnail">
              <a href="#"><img src="./img/Product Image (5).png" alt="Image 1" class="img-fluid"></a>
              <ul class="quickLinks">
                <li><a href="#"><iconify-icon icon="prime:heart" width="24" height="24"></iconify-icon></a></li>
                <li><a href="#"><iconify-icon icon="proicons:eye" width="24" height="24"></iconify-icon></a></li>
              </ul>
            </div>
            <div class="content">
              <a href="#">Surjapur Mango</a>
              <strong>$14.99 <span>$20.99</span></strong>
              <span class=""></span>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="fullStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              <iconify-icon class="halfStar" icon="material-symbols:star-rounded" width="18" height="18"></iconify-icon>
              </span>
              <a class="addToCart" href="#"><iconify-icon icon="heroicons:shopping-bag" width="24"
                  height="24"></iconify-icon></a>
            </div>
          </div>
        </div>
        <div class="lh-0  leftArrow"><iconify-icon icon="mdi-light:arrow-left" width="24" height="24"></iconify-icon>
        </div>
        <div class="lh-0  rightArrow"><iconify-icon icon="mdi-light:arrow-right" width="24" height="24"></iconify-icon>
        </div>
      </div>
    </section>
    <!-- Related Products Slider Ends-->
  @endsection