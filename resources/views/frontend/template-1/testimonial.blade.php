@php
    $testimonial_shoulder = '';
    $testimonial_title = '';
    $testimonials = [];

    if ($singelWidgetData->widget_content) {
        $widgetContent = $singelWidgetData->getTranslation('widget_content');
        $testimonial_shoulder = isset($widgetContent['testimonial_shoulder']) ? $widgetContent['testimonial_shoulder'] : '';
        $testimonial_title = isset($widgetContent['testimonial_title']) ? $widgetContent['testimonial_title'] : '';
        $testimonials = isset($widgetContent['testimonials']) ? $widgetContent['testimonials'] : '';
    }
@endphp
@if($testimonials)
<div class="testimonial-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-60">
                    <span>
                        {{$testimonial_shoulder}}
                    </span>
                    <h2>{{$testimonial_title}}</h2>
                </div>
            </div>
         </div>
    </div>
    <div class="testimonial-wrapper">
        <div class="container">
            <div class="testimonial-nav-area">
                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    @if(isset($testimonials['tripadvisor']))
                    <li class="nav-item" role="presentation">
                      <div class="nav-link {{isset($testimonials['tripadvisor']) ? 'active' : ''}}" id="tripadvisor-tab" data-bs-toggle="pill" data-bs-target="#tripadvisor" role="tab" aria-controls="tripadvisor" aria-selected="true">
                        <div class="icon">
                            <img src="{{asset('frontend/img/home1/icon/tripadvisor-logo3.svg')}}" alt="">
                        </div>
                        {{translate('Tripadvisor')}}
                    </div>
                    </li>
                    @endif
                    @if(isset($testimonials['facebook']))
                    <li class="nav-item" role="presentation">
                      <div class="nav-link {{!isset($testimonials['tripadvisor']) && isset($testimonials['facebook']) ? 'active' : ''}}" id="facebook-tab" data-bs-toggle="pill" data-bs-target="#facebook" role="tab" aria-controls="facebook" aria-selected="false">
                        <div class="icon">
                            <img src="{{asset('frontend/img/home1/icon/facebook-logo.svg')}}" alt="">
                        </div>
                        {{translate('Facebook')}}
                      </div>
                    </li>
                    @endif
                    @if(isset($testimonials['google']))
                    <li class="nav-item" role="presentation">
                      <div class="nav-link {{!isset($testimonials['tripadvisor']) && !isset($testimonials['facebook']) && isset($testimonials['google']) ? 'active' : ''}}" id="google-tab" data-bs-toggle="pill" data-bs-target="#google" role="tab" aria-controls="google" aria-selected="false">
                        <div class="icon">
                            <img src="{{asset('frontend/img/home1/icon/google-logo.svg')}}" alt="">
                        </div>
                        {{translate('Google')}}
                    </div>
                    </li>
                    @endif
                  </ul>
            </div>
        </div>
        <div class="testimonial-card-slider-area">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tab-content" id="pills-tabContent">
                            @if(isset($testimonials['tripadvisor']))
                            <div class="tab-pane fade {{isset($testimonials['tripadvisor']) ? 'show active' : ''}}" id="tripadvisor" role="tabpanel" aria-labelledby="tripadvisor-tab">
                                <div class="swiper testimonial-card-slider">
                                    <div class="swiper-wrapper">
                                        @foreach($testimonials['tripadvisor'] as $item)
                                        <div class="swiper-slide">
                                            <div class="tesimonial-card-wrapper">
                                                <div class="tesimonial-card">
                                                    <div class="testimonial-content">
                                                        <p>{{$item['review']}}</p>
                                                    </div>
                                                    <div class="testimonial-bottom">
                                                        <div class="rating-area tripadvisor">
                                                            @php
                                                                $rating = $item['rating'];
                                                            @endphp
                                                            <ul class="rating">
                                                                @foreach (range(1, 5) as $i)
                                                                    @if ($rating > 0)
                                                                        @if ($rating > 0.5)
                                                                            <li><i class="bi bi-circle-fill"></i></li>
                                                                        @else
                                                                            <li><i class="bi bi-circle-half"></i></li>
                                                                        @endif
                                                                    @else
                                                                        <li><i class="bi bi-circle"></i></li>
                                                                    @endif
                                                                    @php $rating--; @endphp
                                                                @endforeach
                                                                </ul>
                                                            <img class="d-block" src="{{asset('frontend/img/home1/icon/tripadvisor-text-logo.svg')}}" alt="">
                                                        </div>
                                                        <div class="quote">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="74" height="51" viewBox="0 0 74 51">
                                                                <g>
                                                                    <path
                                                                        d="M34.6075 16.7875C34.5735 16.4389 34.5054 16.0817 34.4202 15.733C33.6625 6.92252 26.2643 0 17.2484 0C7.72178 0 0 7.71343 0 17.2298C0 26.474 7.28758 33.9918 16.4311 34.417C14.2261 37.8953 10.676 40.7102 6.34258 42.0369L6.19785 42.0794C4.18866 42.6917 2.80095 44.6477 2.98825 46.8248C3.20109 49.3336 5.40609 51.1961 7.9261 50.9835C15.3414 50.3541 22.7567 46.5697 27.7967 40.4211C30.3252 37.3595 32.2833 33.7537 33.4752 29.8247C34.6756 25.9042 35.0843 21.669 34.6756 17.4934L34.6075 16.7875Z"/>
                                                                    <path
                                                                        d="M73.1681 16.7875C73.134 16.4389 73.0659 16.0817 72.9808 15.733C72.2231 6.92252 64.8248 0 55.809 0C46.2823 0 38.5605 7.71343 38.5605 17.2298C38.5605 26.474 45.8481 33.9918 54.9917 34.417C52.7867 37.8953 49.2365 40.7102 44.9031 42.0369L44.7584 42.0794C42.7492 42.6917 41.3615 44.6477 41.5488 46.8248C41.7616 49.3336 43.9666 51.1961 46.4866 50.9835C53.9019 50.3541 61.3172 46.5697 66.3572 40.4211C68.8858 37.3595 70.8439 33.7537 72.0358 29.8247C73.2362 25.9042 73.6448 21.669 73.2362 17.4934L73.1681 16.7875Z"/>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="date-and-time">
                                                            <p>{{date('M d, Y', strtotime($item['time']))}}</p>
                                                            <span>{{date('H:i A', strtotime($item['time']))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="author-area">
                                                    @if($item['img'])
                                                    <div class="author-img">
                                                        <img src="{{('uploads/testimonials/'.$item['img'])}}" alt="{{$item['name']}}">
                                                    </div>
                                                    @endif
                                                    <div class="author-content">
                                                        <h5>{{$item['name']}}</h5>
                                                        <span>{{$item['country']}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if(isset($testimonials['facebook']))
                            <div class="tab-pane fade {{!isset($testimonials['tripadvisor']) && isset($testimonials['facebook']) ? 'show active' : ''}}" id="facebook" role="tabpanel" aria-labelledby="facebook-tab">
                                <div class="swiper testimonial-card-slider">
                                    <div class="swiper-wrapper">
                                        @foreach($testimonials['facebook'] as $item)
                                        <div class="swiper-slide">
                                            <div class="tesimonial-card-wrapper">
                                                <div class="tesimonial-card">
                                                    <div class="testimonial-content">
                                                        <p>{{$item['review']}}</p>
                                                    </div>
                                                    <div class="testimonial-bottom">
                                                        <div class="rating-area">
                                                            @php
                                                                $rating = $item['rating'];
                                                            @endphp
                                                            <ul class="rating">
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
                                                            <img src="{{asset('frontend/img/home1/icon/facebook-text-logo.svg')}}" alt="">
                                                        </div>
                                                        <div class="quote">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="74" height="51" viewBox="0 0 74 51">
                                                                <g>
                                                                    <path
                                                                        d="M34.6075 16.7875C34.5735 16.4389 34.5054 16.0817 34.4202 15.733C33.6625 6.92252 26.2643 0 17.2484 0C7.72178 0 0 7.71343 0 17.2298C0 26.474 7.28758 33.9918 16.4311 34.417C14.2261 37.8953 10.676 40.7102 6.34258 42.0369L6.19785 42.0794C4.18866 42.6917 2.80095 44.6477 2.98825 46.8248C3.20109 49.3336 5.40609 51.1961 7.9261 50.9835C15.3414 50.3541 22.7567 46.5697 27.7967 40.4211C30.3252 37.3595 32.2833 33.7537 33.4752 29.8247C34.6756 25.9042 35.0843 21.669 34.6756 17.4934L34.6075 16.7875Z"/>
                                                                    <path
                                                                        d="M73.1681 16.7875C73.134 16.4389 73.0659 16.0817 72.9808 15.733C72.2231 6.92252 64.8248 0 55.809 0C46.2823 0 38.5605 7.71343 38.5605 17.2298C38.5605 26.474 45.8481 33.9918 54.9917 34.417C52.7867 37.8953 49.2365 40.7102 44.9031 42.0369L44.7584 42.0794C42.7492 42.6917 41.3615 44.6477 41.5488 46.8248C41.7616 49.3336 43.9666 51.1961 46.4866 50.9835C53.9019 50.3541 61.3172 46.5697 66.3572 40.4211C68.8858 37.3595 70.8439 33.7537 72.0358 29.8247C73.2362 25.9042 73.6448 21.669 73.2362 17.4934L73.1681 16.7875Z"/>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="date-and-time">
                                                            <p>{{date('M d, Y', strtotime($item['time']))}}</p>
                                                            <span>{{date('H:i A', strtotime($item['time']))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="author-area">
                                                    @if($item['img'])
                                                    <div class="author-img">
                                                        <img src="{{('uploads/testimonials/'.$item['img'])}}" alt="{{$item['name']}}">
                                                    </div>
                                                    @endif
                                                    <div class="author-content">
                                                        <h5>{{$item['name']}}</h5>
                                                        <span>{{$item['country']}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                            @if(isset($testimonials['google']))
                            <div class="tab-pane fade {{!isset($testimonials['tripadvisor']) && !isset($testimonials['facebook']) && isset($testimonials['google']) ? 'show active' : ''}}" id="google" role="tabpanel" aria-labelledby="google-tab">
                                <div class="swiper testimonial-card-slider">
                                    <div class="swiper-wrapper">
                                        @foreach($testimonials['google'] as $item)
                                        <div class="swiper-slide">
                                            <div class="tesimonial-card-wrapper">
                                                <div class="tesimonial-card">
                                                    <div class="testimonial-content">
                                                        <p>{{$item['review']}}</p>
                                                    </div>
                                                    <div class="testimonial-bottom">
                                                        <div class="rating-area">
                                                            @php
                                                                $rating = $item['rating'] ?? 0;
                                                            @endphp
                                                            <ul class="rating">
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
                                                            <img src="{{asset('frontend/img/home1/icon/google-text-logo.svg')}}" alt="">
                                                        </div>
                                                        <div class="quote">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="74" height="51" viewBox="0 0 74 51">
                                                                <g>
                                                                    <path
                                                                        d="M34.6075 16.7875C34.5735 16.4389 34.5054 16.0817 34.4202 15.733C33.6625 6.92252 26.2643 0 17.2484 0C7.72178 0 0 7.71343 0 17.2298C0 26.474 7.28758 33.9918 16.4311 34.417C14.2261 37.8953 10.676 40.7102 6.34258 42.0369L6.19785 42.0794C4.18866 42.6917 2.80095 44.6477 2.98825 46.8248C3.20109 49.3336 5.40609 51.1961 7.9261 50.9835C15.3414 50.3541 22.7567 46.5697 27.7967 40.4211C30.3252 37.3595 32.2833 33.7537 33.4752 29.8247C34.6756 25.9042 35.0843 21.669 34.6756 17.4934L34.6075 16.7875Z"/>
                                                                    <path
                                                                        d="M73.1681 16.7875C73.134 16.4389 73.0659 16.0817 72.9808 15.733C72.2231 6.92252 64.8248 0 55.809 0C46.2823 0 38.5605 7.71343 38.5605 17.2298C38.5605 26.474 45.8481 33.9918 54.9917 34.417C52.7867 37.8953 49.2365 40.7102 44.9031 42.0369L44.7584 42.0794C42.7492 42.6917 41.3615 44.6477 41.5488 46.8248C41.7616 49.3336 43.9666 51.1961 46.4866 50.9835C53.9019 50.3541 61.3172 46.5697 66.3572 40.4211C68.8858 37.3595 70.8439 33.7537 72.0358 29.8247C73.2362 25.9042 73.6448 21.669 73.2362 17.4934L73.1681 16.7875Z"/>
                                                                </g>
                                                            </svg>
                                                        </div>
                                                        <div class="date-and-time">
                                                            <p>{{date('M d, Y', strtotime($item['time']))}}</p>
                                                            <span>{{date('H:i A', strtotime($item['time']))}}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="author-area">
                                                    @if($item['img'])
                                                    <div class="author-img">
                                                        <img src="{{('uploads/testimonials/'.$item['img'])}}" alt="{{$item['name']}}">
                                                    </div>
                                                    @endif
                                                    <div class="author-content">
                                                        <h5>{{$item['name']}}</h5>
                                                        <span>{{$item['country']}}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                          </div> 
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider-btn-grp2">
                        <div class="slider-btn testimonial-card-tab-prev">
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="17" viewBox="0 0 9 17"> 
                                <path
                                    d="M8.83399 0.281832L8.72217 0.16683L0.500652 8.50016L8.72217 16.8335L8.83398 16.7185L8.83398 13.0602L4.33681 8.50016L8.83399 3.94016L8.83399 0.281832Z"/>
                            </svg>
                        </div>
                        <div class="slider-btn testimonial-card-tab-next">
                            <svg xmlns="http://www.w3.org/2000/svg" width="9" height="17" viewBox="0 0 9 17" fill="none">
                                <path
                                    d="M0.166016 16.7182L0.277828 16.8332L8.49935 8.49984L0.277828 0.166504L0.166016 0.281504V3.93984L4.66319 8.49984L0.166016 13.0598V16.7182Z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif