<?php
$featuresContent = '';
$featuresTitle = 'Demo Title';
$featuresSubTitle = 'Demo Sub Title';
if (isset($singelWidgetData->widget_content)) {
    $featuresContent = $singelWidgetData->getTranslation('widget_content');
    $featuresTitle = isset($featuresContent['features_main_title']) ? $featuresContent['features_main_title'] : '';
    $featuresSubTitle = isset($featuresContent['features_sub_title']) ? $featuresContent['features_sub_title'] : '';
    $featuresContent = isset($featuresContent['features']) ? $featuresContent['features'] : '';
}
?>

@if($featuresContent)
<!-- Start Feature Card section -->
<div class="feature-card-section mb-100 mt-100">
        <img src="{{asset('frontend/img/home1/section-vector4.png')}}" alt="" class="section-vector4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title text-center mb-60">
                        <span>
                            {{$featuresTitle}}
                        </span>
                        <h2>{{$featuresSubTitle}}</h2>
                    </div>
                </div>
             </div>
             <div class="row g-md-4 gy-5">
                @foreach($featuresContent as $key => $content)
                <div class="col-xl-4 col-md-6">
                    <div class="feature-card @if($key % 3 === 2) two @elseif ($key % 3 === 0) three @endif">
                        @if(isset($content['img']))
                        <div class="feature-card-icon" style="overflow: hidden;">
                            <img src="{{asset('uploads/features/'.$content['img'])}}" alt="image">
                        </div>
                        @endif
                        <div class="feature-card-content">
                            <h6>{{isset($content['name']) ? $content['name'] : ''}}</h6>
                            <p>{{isset($content['descriptions']) ? $content['descriptions'] : ''}}</p>
                        </div>
                    </div>
                </div>
                @endforeach
             </div>
        </div>
    </div>
    <!-- End Feature Card section -->
@endif