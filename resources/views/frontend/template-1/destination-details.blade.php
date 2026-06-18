@extends('frontend.template-' . $templateId . '.partials.master')
@section('content')
    @include('frontend.template-' . $templateId . '.breadcrumb.breadcrumb')

    <div class="destination-details-wrap mb-120 pt-120">
        <div class="container">
            <div class="row g-lg-4 gy-5">
                <div class="col-lg-12">
                    <h2>{{ $destinations->getTranslation('title') }}</h2>
                    <p>{{ $destinations->short_desc }}</p>

                    <div class="destination-gallery mb-40 mt-40">
                        <div class="row g-4">
                            <div class="col-lg-4 col-sm-6">
                                <div class="gallery-img-wrap">
                                    @if (fileExists('uploads/destination/features/', $destinations->features_image) != false &&
                                            $destinations->features_image != null)
                                        <img src="{{ asset('uploads/destination/features/' . $destinations->features_image) }}"
                                            alt="{{ $destinations->title }}">
                                        <a data-fancybox="gallery-01"
                                            href="{{ asset('uploads/destination/features/' . $destinations->features_image) }}"><i
                                                class="bi bi-eye"></i>{{ $destinations->destination }}</a>
                                    @else
                                        <img src="{{ asset('uploads/author-cover-placeholder.webp') }}" alt="">
                                        <a data-fancybox="gallery-01"
                                            href="{{ asset('uploads/author-cover-placeholder.webp') }}"><i
                                                class="bi bi-eye"></i> {{ $destinations->destination }}</a>
                                    @endif
                                </div>
                            </div>

                            @foreach ($galleries->take(6) as $images)
                                <div class="col-lg-4 col-md-6">
                                    <div class="gallery-img-wrap">
                                        <img src="{{ asset('uploads/destination/gallery/' . $images->image) }}" alt="Gallery Image" class="img-fluid rounded">
                                        <a data-fancybox="gallery-01" href="{{ asset('uploads/destination/gallery/' . $images->image) }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p>{!! $destinations->getTranslation('content') !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
