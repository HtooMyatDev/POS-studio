@extends('user.layouts.master')

@section('content')
    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords"
                            aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->


    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Shop Detail</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Shop Detail</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Single Product Start -->
    <div class="container-fluid py-5 mt-5">
        <div class="container py-5">
            <div class="row g-4 mb-5">
                <div class="col-lg-8 col-xl-9">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <div class="border rounded">
                                <a href="#">
                                    <img src="{{ asset('products/' . $data->photo) }}" class="img-fluid rounded w-100"
                                        alt="Image">
                                </a>
                            </div>
                            <div class="text-secondary font-weight-bold h5 my-3">
                                <i class="fa-solid fa-eye mx-1"></i> {{ $views }} <span
                                    class="text-dark h6">seen</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h4 class="fw-bold mb-3">{{ $data->name }}

                                <small class="text-danger fw-light h6">( {{ $data->stock }} stocks left )</small>
                            </h4>
                            <p class="mb-3">Category: {{ $data->category_name }}</p>
                            <h5 class="fw-bold mb-3">{{ $data->price }} mmk</h5>

                            <div class="d-flex mb-4">
                                @php $stars = number_format($ratings) @endphp

                                @for ($i = 0; $i < $stars; $i++)
                                    <i class="fa fa-star text-secondary"></i>
                                @endfor

                                @for ($j = $stars + 1; $j <= 5; $j++)
                                    <i class="fa fa-star"></i>
                                @endfor

                            </div>

                            <p class="mb-4">{{ $data->description }}</p>
                            <form action="{{ route('addToCart') }}" method="post">
                                @csrf
                                <input type="hidden" name="userId" value="{{ Auth::user()->id }}">
                                <input type="hidden" name="productId" value="{{ $data->id }}">
                                <div class="input-group quantity mb-5" style="width: 100px;">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </div>
                                    <input type="text" class="form-control form-control-sm text-center border-0"
                                        value="1" name="quantity">
                                    <div class="input-group-btn">
                                        <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="btn border border-secondary rounded-pill px-4 py-2 mb-4 text-primary"><i
                                        class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart</button>
                            </form>
                        </div>
                        <div class="col-lg-12">
                            <nav>
                                <div class="nav nav-tabs mb-3">
                                    <button class="nav-link active border-white border-bottom-0" type="button"
                                        role="tab" id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                                        aria-controls="nav-about" aria-selected="true">Description</button>
                                    <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                        id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                        aria-controls="nav-mission" aria-selected="false">Reviews
                                        <span class="btn-primary text-white btn-sm rounded">{{ count($comments) }}</span>
                                    </button>
                                </div>
                            </nav>
                            <div class="tab-content mb-5">
                                {{-- <div class="tab-pane active" id="nav-about" role="tabpanel"
                                    aria-labelledby="nav-about-tab">
                                    <div class="px-2">
                                        <div class="row g-4">
                                            <div class="col-6">
                                                <div
                                                    class="row bg-light align-items-center text-center justify-content-center py-2">
                                                    <div class="col-6">
                                                        <p class="mb-0">Weight</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="mb-0">1 kg</p>
                                                    </div>
                                                </div>
                                                <div
                                                    class="row text-center align-items-center justify-content-center py-2">
                                                    <div class="col-6">
                                                        <p class="mb-0">Country of Origin</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="mb-0">Agro Farm</p>
                                                    </div>
                                                </div>
                                                <div
                                                    class="row bg-light text-center align-items-center justify-content-center py-2">
                                                    <div class="col-6">
                                                        <p class="mb-0">Quality</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="mb-0">Organic</p>
                                                    </div>
                                                </div>
                                                <div
                                                    class="row text-center align-items-center justify-content-center py-2">
                                                    <div class="col-6">
                                                        <p class="mb-0">Сheck</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="mb-0">Healthy</p>
                                                    </div>
                                                </div>
                                                <div
                                                    class="row bg-light text-center align-items-center justify-content-center py-2">
                                                    <div class="col-6">
                                                        <p class="mb-0">Min Weight</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p class="mb-0">250 Kg</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                                <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                    @foreach ($comments as $comment)
                                        <div class="d-flex justify-content-between">

                                            <div class="d-flex">
                                                <img src="{{ asset($comment->profile == null ? 'admin/img/undraw_profile.svg' : 'profile/' . $comment->profile) }}"
                                                    class="img-fluid rounded-circle p-3"
                                                    style="width: 100px; height: 100px;" alt="">
                                                <div class="">
                                                    <p class="mb-2" style="font-size: 14px;">
                                                        {{ $comment->created_at->format('F j, Y') }}</p>
                                                    <div class="d-flex justify-content-between">
                                                        <h5>{{ $comment->name }}</h5>
                                                        {{-- <div class="d-flex mb-3">
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star text-secondary"></i>
                                                        <i class="fa fa-star"></i>
                                                    </div> --}}
                                                    </div>
                                                    <p>{{ $comment->message }} </p>


                                                </div>
                                            </div>
                                            <div class="">
                                                @if (Auth::user()->id == $comment->user_id)
                                                    <a href="{{ route('comment#delete', $comment->comment_id) }}"
                                                        class="btn btn-outline-danger btn-sm p-2 "><i
                                                            class="fa-solid fa-trash"></i></a>
                                                @endif
                                            </div>
                                        </div>
                                        <hr>
                                    @endforeach
                                </div>
                                <div class="tab-pane" id="nav-vision" role="tabpanel">
                                    <p class="text-dark">Tempor erat elitr rebum at clita. Diam dolor diam ipsum et tempor
                                        sit. Aliqu diam
                                        amet diam et eos labore. 3</p>
                                    <p class="mb-0">Diam dolor diam ipsum et tempor sit. Aliqu diam amet diam et eos
                                        labore.
                                        Clita erat ipsum et lorem et sit</p>
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('post#comment') }}" method="POST">
                            @csrf

                            <input type="hidden" name="productID" value="{{ $data->id }}">

                            <h4 class="mb-3 fw-bold text-primary">Leave a Comment</h4>
                            <div class="row g-4">
                                <div class="col-lg-12">
                                    <div class="border-bottom rounded my-4 shadow-sm">

                                        <textarea name="message" class="form-control border-0" cols="30" rows="8" placeholder="Your Message..."
                                            spellcheck="false"></textarea>

                                    </div>
                                    @error('message')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-lg-12">
                                    <div class="d-flex justify-content-between py-3 mb-5">
                                        <button type="submit"
                                            class="btn border border-secondary text-primary rounded-pill px-4 py-3"> Post
                                            Comment
                                        </button>
                                        <!-- Button trigger modal -->
                                        <button type="button" tton type="submit"
                                            class="btn border border-secondary text-primary rounded-pill px-4 py-3"
                                            data-bs-toggle="modal" data-bs-target="#exampleModal">
                                            Rate this product
                                        </button>
                        </form>
                    </div>
                </div>
            </div>
            <form action="{{ route('post#rating') }}" method="post">
                <!-- Modal -->
                @csrf

                <input type="hidden" name="productID" value="{{ $data->id }}">
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Rate this
                                    product
                                </h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">

                                <div class="rating-css">
                                    <div class="star-icon">
                                        <input type="radio" value="1" name="productRating" id="rating1">

                                        <label for="rating1" class="fa fa-star"></label>
                                        <input type="radio" value="2" name="productRating" id="rating2"
                                            checked>
                                        <label for="rating2" class="fa fa-star"></label>
                                        <input type="radio" value="3" name="productRating" id="rating3">
                                        <label for="rating3" class="fa fa-star"></label>
                                        <input type="radio" value="4" name="productRating" id="rating4">
                                        <label for="rating4" class="fa fa-star"></label>
                                        <input type="radio" value="5" name="productRating" id="rating5">
                                        <label for="rating5" class="fa fa-star"></label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary text-white"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary text-white">Save
                                    changes</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
    <div class="col-lg-4 col-xl-3">
        <div class="row g-4 fruite">
            <div class="col-lg-12">
                <div class="input-group w-100 mx-auto d-flex mb-4">
                    <input type="search" class="form-control p-3" placeholder="keywords"
                        aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
                <div class="mb-4">
                    <h4>Categories</h4>
                    <ul class="list-unstyled fruite-categorie">
                        @foreach ($categories as $category)
                            <li>
                                <div class="d-flex justify-content-between fruite-name">
                                    <a href="#">{{ $category->name }}</a>
                                    <span>(3)</span>
                                </div>
                            </li>
                        @endforeach

                    </ul>
                </div>
            </div>
            <div class="col-lg-12">
                <h4 class="mb-4">Featured products</h4>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded" style="width: 100px; height: 100px;">
                        <img src="img/featur-1.jpg" class="img-fluid rounded" alt="Image">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded" style="width: 100px; height: 100px;">
                        <img src="img/featur-2.jpg" class="img-fluid rounded" alt="">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded" style="width: 100px; height: 100px;">
                        <img src="img/featur-3.jpg" class="img-fluid rounded" alt="">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded me-4" style="width: 100px; height: 100px;">
                        <img src="img/vegetable-item-4.jpg" class="img-fluid rounded" alt="">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded me-4" style="width: 100px; height: 100px;">
                        <img src="img/vegetable-item-5.jpg" class="img-fluid rounded" alt="">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-start">
                    <div class="rounded me-4" style="width: 100px; height: 100px;">
                        <img src="img/vegetable-item-6.jpg" class="img-fluid rounded" alt="">
                    </div>
                    <div>
                        <h6 class="mb-2">Big Banana</h6>
                        <div class="d-flex mb-2">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>
                        <div class="d-flex mb-2">
                            <h5 class="fw-bold me-2">2.99 $</h5>
                            <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-center my-4">
                    <a href="#" class="btn border border-secondary px-4 py-3 rounded-pill text-primary w-100">Vew
                        More</a>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="position-relative">
                    <img src="img/banner-fruits.jpg" class="img-fluid w-100 rounded" alt="">
                    <div class="position-absolute" style="top: 50%; right: 10px; transform: translateY(-50%);">
                        <h3 class="text-secondary fw-bold">Fresh <br> Fruits <br> Banner</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <h1 class="fw-bold mb-3">Related products</h1>
    <div class="vesitable">
        <div
            class=" @if (count($productList) > 3) owl-carousel vegetable-carousel  justify-content-center @else d-flex flex-column @endif">
            @foreach ($productList as $item)
                <div class="border border-primary rounded position-relative vesitable-item mb-3">
                    <div class="vesitable-img">
                        <img src="{{ asset('products/' . $item->photo) }}"
                            class="img-fluid @if (count($productList) > 3) w-100
                                @else
                                    w-25 @endif rounded-top"
                            alt="">
                    </div>
                    <div class="text-white bg-primary px-3 py-1 rounded position-absolute"
                        style="top: 10px; right: 10px;">{{ $item->category_name }}</div>
                    <div class="p-4 pb-0 rounded-bottom">
                        <h4>{{ $item->name }}</h4>
                        <p>{{ Str::words($item->description, 15, '...') }}</p>
                        <div class="d-flex justify-content-between flex-lg-wrap">
                            <p class="text-dark fs-5 fw-bold">{{ $item->price }} mmk</p>
                            <a href="#"
                                class="btn border border-secondary rounded-pill px-3 py-1 mb-4 text-primary"><i
                                    class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
    </div>
    <!-- Single Product End -->
@endsection
