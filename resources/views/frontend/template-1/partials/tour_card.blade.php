<div class="package-card">
    <div class="package-card-img-wrap">
        <a href="{{ route('tour.details', $item->slug) }}" class="card-img">
            @if ($item->features_image)
                <img src="{{ asset('uploads/tour/features/' . $item->features_image) }}" alt="{{ $item->title }}">
            @else
                <img src="{{ asset('uploads/placeholder.jpg') }}" alt="{{ $item->title }}">
            @endif
        </a>
        
        <div class="batch">
            <?php
            if($item->enable_fixed_dates == 1 && $item->fixed_dates){
                $dates = json_decode($item->fixed_dates);
                foreach ($dates as $key=>$date){
                    if ($key == 1){
                        $start_date =  new DateTime($date->start_date);
                        $end_date =  new DateTime($date->end_date);
                    }
                }

                $interval = $start_date->diff($end_date);
                $days = $interval->days;
                $nights = $days - 1;
            }else{
                $start_date = null;
                $end_date = null;
                $interval = null;
            }
            ?>
            @if($start_date && $end_date)
            <span class="date">{{ $days }} {{translate('Days')}} / {{ $nights }} {{translate('Night')}}</span>
            @endif
            <div class="location">
                <i class="bi bi-geo-alt" style="font-size: 18px; color: inherit;"></i>
                @if($item->destinations)
                <ul class="location-list">
                    <li><a href="{{route('destination.details',$item->destinations?->slug)}}">{{ $item->destinations?->getTranslation('destination') }}</a></li>
                </ul>
                @endif
            </div>
        </div>
    </div>
    <div class="package-card-content">
        <div class="card-content-top">
            <h5><a href="{{ route('tour.details', ['slug' => $item->slug]) }}">{{ $item->getTranslation('title') }}</a>
            </h5>
            @if (isset($item->sub_destination) && count($item?->sub_destination) > 0)
            <div class="location-area">
                <ul class="location-list scrollTextAni">
                    @foreach ($item->sub_destination as $key => $sub_des)
                    <li><a href="{{$item->destinations ? route('destination.details',$item->destinations?->slug) : '#'}}">{{$sub_des}}</a></li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        <div class="card-content-bottom">
            <div class="price-area">
                @if ($item->shoulder)
                    <h5>{{ $item->shoulder }}</h5>
                @endif
            </div>
            <a href="{{ route('tour.details', $item->slug) }}" class="primary-btn2">{{ translate('Book a Trip') }}
            </a>
        </div>
    </div>
</div>
