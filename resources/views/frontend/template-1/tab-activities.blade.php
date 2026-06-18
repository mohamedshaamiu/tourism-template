@php
    $tabs = '';
    $title = 'Explore Your Activities';
    $shoulder = 'Are you ready to travel?';

    if (!empty($singelWidgetData->widget_content)) {
        $widgetContent = $singelWidgetData->getTranslation('widget_content');
        $shoulder = isset($widgetContent['shoulder']) ? $widgetContent['shoulder'] : '';
        $title = isset($widgetContent['title']) ? $widgetContent['title'] : '';
        $tabs = isset($widgetContent['tabs']) ? $widgetContent['tabs'] : '';
    }
@endphp

@if (!empty($tabs))
        <div class="verticle-tab-section pt-120 mb-120">
            <img src="{{asset('frontend/img/home1/section-vector1.png')}}" alt="" class="section-vector1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="section-title text-center mb-60">
                            <span>
                                {{ $shoulder }}
                            </span>
                            <h2>{{ $title }}</h2>
                        </div>
                    </div>
                </div>
                <div class="verticle-tab-wrapper">
                    <div class="row g-xl-4 gy-5 ">
                        <div class="col-xl-5">
                            <div class="verticle-tab-sidebar">
                                <ul class="nav nav-pills" id="pills-tab5" role="tablist">
                                    @foreach ($tabs as $key=>$menu)
                                    <li class="nav-item" role="presentation">
                                        <div class="nav-link {{$loop->first ? 'active' : ''}}" id="nature-tab{{$key}}" data-bs-toggle="pill"
                                            data-bs-target="#nature{{$key}}" role="tab" aria-controls="nature{{$key}}"
                                            aria-selected="true">
                                            @if(isset($menu['tab_img']))
                                            <div class="icon">
                                                <img src="{{asset('uploads/tabs/'.$menu['tab_img'])}}" width="70">
                                            </div>
                                            @endif
                                            <h6>{{ isset($menu['tab_title']) ? $menu['tab_title'] : '' }}</h6>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="col-xl-7 d-flex justify-content-xl-start justify-content-center">
                            <div class="tab-content" id="pills-tab5Content">
                                @foreach ($tabs as $key=>$tab)
                                <div class="tab-pane fade {{$loop->first ? 'show active' : ''}}" id="nature{{$key}}" role="tabpanel"
                                    aria-labelledby="nature-tab">
                                    <div class="verticle-tab-content-wrap">
                                        <div class="verticle-tab-content">
                                            <div class="eg-tag2">
                                                <span>{{ isset($tab['label']) ? $tab['label'] : '' }}</span>
                                            </div>
                                            <h2>{{ isset($tab['main_title']) ? $tab['main_title'] : '' }}</h2>
                                            <p>{{ isset($tab['description']) ? $tab['description'] : '' }}</p>

                                            @if (isset($tab['include']) && $tab['include'] && is_array($tab['include']))
                                                <ul>
                                                    @foreach ($tab['include'] as $items)
                                                    <li>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="9"
                                                            height="9" viewBox="0 0 9 9">
                                                            <circle cx="4.5" cy="4.5" r="4.5" />
                                                        </svg>
                                                        {{ $items['item'] }}
                                                    </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            <div class="content-bottom-area">
                                                @if(isset($tab['button_link']) && isset($tab['button_text']) )
                                                <a href="{{ isset($tab['button_link']) ? $tab['button_link'] : '' }}"
                                                    class="primary-btn1">{{ isset($tab['button_text']) ? $tab['button_text'] : '' }}</a>
                                                    @endif
                                                    @if(isset($tab['video_text']) && isset($tab['video_link']))
                                                <a data-fancybox="popup-video" href="{{ isset($tab['video_link']) ? $tab['video_link'] : '#' }}"
                                                    class="video-area">
                                                    <div class="icon">
                                                        <svg class="video-circle" xmlns="http://www.w3.org/2000/svg"
                                                            xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                                            width="51px" viewBox="0 0 206 206"
                                                            style="enable-background:new 0 0 206 206;"
                                                            xml:space="preserve">
                                                            <circle class="circle" stroke-miterlimit="10" cx="103"
                                                                cy="103" r="100"></circle>
                                                            <path class="circle-half top-half" stroke-width="4"
                                                                stroke-miterlimit="10"
                                                                d="M16.4,53C44,5.2,105.2-11.2,153,16.4s64.2,88.8,36.6,136.6">
                                                            </path>
                                                            <path class="circle-half bottom-half" stroke-width="4"
                                                                stroke-miterlimit="10"
                                                                d="M189.6,153C162,200.8,100.8,217.2,53,189.6S-11.2,100.8,16.4,53">
                                                            </path>
                                                        </svg>
                                                        <i class="bi bi-play"></i>
                                                    </div>
                                                    <h6>{{ isset($tab['video_text']) ? $tab['video_text'] : '' }}</h6>
                                                </a>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="verticle-tab-img">
                                            <div class="verticle-tab-img1 mb-25 text-end">
                                                @if (isset($tab['img']) && !empty($tab['img']))
                                                    <img src="{{ asset('uploads/tabs/' . $tab['img']) }}" width="170"
                                                        alt="image 1">
                                                @endif
                                            </div>
                                            <div class="verticle-tab-img2 text-end">
                                                @if (isset($tab['img2']) && !empty($tab['img2']))
                                                    <img src="{{ asset('uploads/tabs/' . $tab['img2']) }}" width="170"
                                                        alt="image 2">
                                                @endif
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endif
