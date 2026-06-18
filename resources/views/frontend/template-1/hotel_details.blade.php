@extends('frontend.template-' . $templateId . '.partials.master')
@section('content')
    @php
        $product_id = $hotels->id;
        $product_type = 'hotel';
        $author_id = $hotels->author_id;
    @endphp
    @include('frontend.template-' . $templateId . '.breadcrumb.breadcrumb')


    <!-- Start Room Details section -->
    <div class="room-details-area pt-120 mb-120">
        <div class="container">
            <div class="row">
                <div class="co-lg-12">
                    <div class="room-img-group mb-50">
                        <div class="row g-3">
                            <div class="col-lg-6">
                                <div class="gallery-img-wrap">
                                    <img src="{{ asset('uploads/hotel/features/' . $hotels->feature_img) }}" alt="{{$hotels->title}}">
                                    <a data-fancybox="gallery-01" href="{{ asset('uploads/hotel/features/' . $hotels->feature_img) }}"><i
                                            class="bi bi-eye"></i> {{translate('View Room')}}</a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="row g-3">
                                    @php
                                        if($hotels->youtube_image && $hotels->youtube_video){
                                            $gallery = $galleries->slice(0, 3);
                                        }else{
                                            $gallery = $galleries->slice(0, 4);
                                        }
                                    @endphp
                                    @foreach ($gallery as $key=>$image)
                                    @if($hotels->youtube_video && $hotels->youtube_image == '')
                                    @if($loop->remaining == 1 && $galleries->count() > $gallery->count())
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/hotel/gallery/' . $image->image) }}" alt="gallery">
                                            <button class="StartSlideShowFirstImage"><i class="bi bi-plus-lg"></i> {{translate('View More Images')}}</button>   
                                        </div>
                                    </div>
                                    @elseif($loop->last)
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/hotel/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01"
                                                href="{{$hotels->youtube_video}}"><i
                                                    class="bi bi-play-circle"></i> {{translate('Watch Video')}}</a>   
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-6">
                                        <div class="gallery-img-wrap">
                                            <img src="{{ asset('uploads/hotel/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01" href="{{ asset('uploads/hotel/gallery/' . $image->image) }}"><i
                                                    class="bi bi-eye"></i></a>
                                        </div>
                                    </div>
                                    @endif
                                    @else
                                    @if($loop->last && $galleries->count() > $gallery->count())
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{ asset('uploads/hotel/gallery/' . $image->image) }}" alt="gallery">
                                            <button class="StartSlideShowFirstImage"><i class="bi bi-plus-lg"></i> {{translate('View More Images')}}</button>   
                                        </div>
                                    </div>
                                    @else
                                    <div class="col-6">
                                        <div class="gallery-img-wrap">
                                            <img src="{{ asset('uploads/hotel/gallery/' . $image->image) }}" alt="gallery">
                                            <a data-fancybox="gallery-01" href="{{ asset('uploads/hotel/gallery/' . $image->image) }}"><i
                                                    class="bi bi-eye"></i></a>
                                        </div>
                                    </div>
                                    @endif
                                    @endif
                                    @endforeach
                                    @if($hotels->youtube_image &&  $hotels->youtube_video)                                    
                                    <div class="col-6">
                                        <div class="gallery-img-wrap active">
                                            <img src="{{asset('uploads/hotel/youtube/'.$hotels->youtube_image)}}" alt="{{$hotels->youtube_image}}">
                                            <a data-fancybox="gallery-01"
                                                href="{{$hotels->youtube_video}}"><i
                                                    class="bi bi-play-circle"></i> {{translate('Watch Video')}}</a>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @if($galleries)
            <div class="others-image-wrap d-none"> 
                @foreach($galleries as $img)
                <a href="{{ asset('uploads/hotel/gallery/' . $img->image) }}" data-fancybox="images"><img src="{{ asset('uploads/hotel/gallery/' . $img->image) }}" alt="image"></a>   
                @endforeach
            </div> 
            @endif 
 
            <div class="row g-xl-4 gy-5">
                <div class="col-xl-8">
                    <div class="location-and-review">
                        <div class="location">
                            <p><i class="bi bi-geo-alt"></i> {{ $hotels->address }}, {{ $hotels['cities']['name'] }},
                                {{ $hotels['states']['name'] }},
                                {{ $hotels['countries']['name'] }} - <a
                                    href="#location-map">{{ translate('See Map') }}</a></p>
                        </div>
                        <div class="review-area">
                            @php
                                $total_reviews = $hotels->reviews?->count();
                                $total_rating = $hotels->reviews?->sum('rating');
                                $rating = $total_reviews > 0 && $total_rating > 0 ? $total_rating / $total_reviews : 0;
                                $rating_view = $rating;
                            @endphp
                            <ul class="star-list">
                                @foreach (range(1, 5) as $i)
                                    @if ($rating > 0)
                                        @if ($rating > 0.5)
                                            <li><i class="bi bi-star-fill"></i></li>
                                        @else
                                            <li><i class="bi bi-star-half"></i></li>
                                        @endif
                                    @else
                                        <li><i class="bi bi-star"></i></li>
                                    @endif
                                    @php $rating--; @endphp
                                @endforeach
                            </ul>
                            <span><strong>{{ $total_reviews > 0 ? $rating_view : 0 }}
                                    {{ translate('Excellent') }}</strong> {{ $total_reviews }}
                                {{ translate('reviews') }}</span>
                        </div>
                    </div>
                    <h2>{{ $hotels->getTranslation('title') }}</h2>
                    <div class="price-area" style="max-width: 300px;">

    <!-- Main Price -->
<div style="margin-bottom: 10px;">
    <h6 style="display: inline; margin-right: 5px;">
        {{ currency_symbol() . number_format($hotels->price, 2) }}
    </h6>
    <span style="font-size: 14px;">
        / {{ translate('per night') }}
    </span>
</div>

    <!-- Divider -->
    <hr style="border: none; border-top: 1px solid #eee; margin: 10px 0;">

    <!-- Extra Services -->
    <h5 style="font-size: 16px; font-weight: 600; margin-bottom: 8px; color: #333;">
        {{ translate('Other Extra Services') }}
    </h5>

    <ul style="list-style: none; padding: 0; margin: 0;">
        @foreach ($services as $service)
            @if(isset($service->price))
                @php
                    $main_price = $hotels->sale_price ?? $hotels->price;
                    $price = ($service->unit == 'fixed')
                        ? $service->price
                        : ($main_price / 100) * $service->price;
                @endphp

                <li style="display: flex; justify-content: space-between; padding: 6px 0; border-bottom: 1px solid #f2f2f2;">
                    <span style="color: #555;">{{ $service->name }}</span>
                    <span style="color: #222; font-weight: 500;">
                        {{ currency_symbol() . number_format($price, 2) }}
                        @if ($service->price_type != 'one_time')
                            <small style="color: #777;">/ {{ translate('Per Person') }}</small>
                        @endif
                    </span>
                </li>
            @endif
        @endforeach
    </ul>
</div>



                    
                    
                <p>{!! $hotels->getTranslation('content') !!}</p>
                   @if ($hotels->check_in && $hotels->check_out)
                        <div class="form-check mb-25">
                            <label class="form-check-label" for="checkIn">
                                <span class="tour-date">
                                    <span class="start-date">
                                        <span>{{ translate('Check In') }}</span>
                                        <span>{{ date('h:i:sa', strtotime($hotels->check_in)) }}</span>
                                    </span>
                                    <i class="bi bi-arrow-right"></i>
                                    <span class="end-date text-end">
                                        <span>{{ translate('Check Out') }}</span>
                                        <span>{{ date('h:i:sa', strtotime($hotels->check_out)) }}</span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    @endif
                                    
                                    
                    @if ($attributes->count() > 0)
                        @foreach ($attributes as $attribute)
                            @php
                                $attributeTerms = json_decode($hotels->attribute_terms);

                                if (is_array($attributeTerms) && count($attributeTerms) > 0) {
                                    $terms = App\Models\HotelAttributeTerm::where('attribute_id', $attribute->id)
                                        ->whereIn('id', $attributeTerms)
                                        ->orderBy('name', 'asc')
                                        ->get();
                                } else {
                                    $terms = collect();
                                }

                            @endphp
                            @if ($terms->count() > 0)
                                <h4>{{ $attribute->getTranslation('name') }}</h4>
                                <ul class="room-features">
                                    @foreach ($terms as $term)
                                        <li>
                                            @if ($term->icon)
                                                <i class="{{ $term->icon }}"></i>
                                            @elseif($term->image)
                                                <img src="{{ asset('uploads/hotel/attribute/' . $term->image) }}"
                                                    alt="{{ $term->name }}">
                                            @endif
                                            {{ $term->getTranslation('name') }}
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        @endforeach
                    @endif

                    {{-- Policies --}}
                    @include('frontend.template-1.partials.policies')
                    {{-- End Policies --}}


                    @if (Auth::check() && Auth::user()->role == 1)
                        @include('frontend.template-' . $templateId . '.includes.review_area')
                    @endif
                </div>
                <div class="col-xl-4">
                    <div class="booking-form-wrap mb-30">
                        @include('frontend.template-' . $templateId . '.includes.hotel.booking')
                    </div>
                    <div class="banner2-card">
                        <!--@include('frontend.template-' . $templateId . '.includes.hotel.banner2')-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('frontend.template-' . $templateId . '.includes.review_modal')
    <!-- End Room Details section -->
@endsection
