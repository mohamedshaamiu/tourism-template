@php
    $mainTitle = 'Demo Title';
    $mainShoulder = 'Demo Description';
    $limit = 5;
    $orderBy = 'desc';
    $offerTitle = '';
    $offerText = '';
    $btn_text = '';
    $btn_link = '';
    if (isset($singelWidgetData->widget_content)) {
        $widgetContent = $singelWidgetData->getTranslation('widget_content');
        $mainTitle = $widgetContent['title'] ? $widgetContent['title'] : '';
        $mainShoulder = $widgetContent['shoulder'] ? $widgetContent['shoulder'] : '';
        $offerTitle = $widgetContent['offer_title'] ? $widgetContent['offer_title'] : '';
        $offerText = $widgetContent['offer_text'] ? $widgetContent['offer_text'] : '';
        $btn_text = $widgetContent['btn_text'] ? $widgetContent['btn_text'] : '';
        $btn_link = $widgetContent['btn_link'] ? $widgetContent['btn_link'] : '';
        $orderBy = $widgetContent['order_by'] ? $widgetContent['order_by'] : 'desc';
    }

    $destinations = destinations($limit, '', $orderBy);
@endphp
@if($destinations)
<div class="home1-destination-section mb-120">
    <img src="{{asset('frontend/img/home1/section-vector2.png')}}" alt="destinations" class="section-vector2">
    <div class="container">
         <div class="row">
            <div class="col-lg-12">
                <div class="section-title text-center mb-40">
                    <span>
                        {{$mainShoulder}}
                    </span>
                    <h2>{{$mainTitle}}</h2>
                </div>
            </div>
         </div>
         <div class="row g-4">
            @foreach($destinations as $key=>$destination)
            @if($key == 0 || $key == 4)
            <div class="col-lg-3 col-sm-6">
                <div class="destination-card">
                   <img src="{{asset('uploads/destination/features/'.$destination->features_image)}}" alt="{{$destination->title}}">
                   <div class="overlay"></div>
                   <div class="card-title">
                        <h4>{{$destination->getTranslation('destination')}}</h4>
                   </div>
                   <div class="content">
                        <h4><a href="{{route('destination.details',$destination->slug)}}">{{$destination->getTranslation('destination')}}</a></h4>
                        <div class="eg-tag">
                            <span>
                                {{$destination->tours?->count()}} {{translate('Tour')}}
                            </span>
                        </div>
                   </div>
                </div>
            </div>
            @elseif($key == 1 || $key == 3)
            <div class="col-lg-5 col-sm-6">
                <div class="destination-card">
                    <img src="{{asset('uploads/destination/features/'.$destination->features_image)}}" alt="{{$destination->title}}">
                    <div class="overlay"></div>
                    <div class="card-title">
                         <h4>{{$destination->getTranslation('destination')}}</h4>
                    </div>
                    <div class="content">
                         <h4><a href="{{route('destination.details',$destination->slug)}}">{{$destination->getTranslation('destination')}}</a></h4>
                         <div class="eg-tag">
                             <span>
                                {{$destination->tours?->count()}} {{translate('Tour')}}
                             </span>
                         </div>
                    </div>
                 </div>
            </div>
            @elseif($key == 2)
            <div class="col-lg-4 col-sm-6">
                <div class="destination-card">
                    <img src="{{asset('uploads/destination/features/'.$destination->features_image)}}" alt="{{$destination->title}}">
                    <div class="overlay"></div>
                    <div class="card-title">
                         <h4>{{$destination->getTranslation('destination')}}</h4>
                    </div>
                    <div class="content">
                         <h4><a href="{{route('destination.details',$destination->slug)}}">{{$destination->getTranslation('destination')}}</a></h4>
                         <div class="eg-tag">
                             <span>
                                {{$destination->tours?->count()}} {{translate('Tour')}}
                             </span>
                         </div>
                    </div>
                 </div>
            </div>
            @endif
            @endforeach
            <div class="col-lg-4 col-sm-6">
                <div class="destination-banner">
                    <div class="destination-banner-content">
                        <div class="batch">
                            <span>
                                {{$offerText}}
                            </span>
                        </div>
                        <h2>{{$offerTitle}}</h2>
                        @if($btn_text && $btn_link)
                        <a href="{{$btn_link}}" class="primary-btn1">{{$btn_text}}</a>
                        @endif
                    </div>
                </div>
            </div>
         </div>
    </div>
</div>
@endif
