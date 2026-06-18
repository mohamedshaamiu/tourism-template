<div class="activity-card">
    @if ($item->feature_img)
        <img src="{{ asset('uploads/activities/features/' . $item->feature_img) }}" alt="{{ $item->title }}">
    @else
        <img src="{{ asset('uploads/placeholder.jpg') }}" alt="{{ $item->title }}">
    @endif
    {{-- <a href="{{ route('activities.details', $item->slug) }}" class="country-name">
        @if ($item->country_id)
            <img src="{{ asset('assets/img/flags/'.$item['countries']['country_code'].'.png') }}" alt="{{ $item->title }}">
        @else
            <img src="{{ asset('uploads/placeholder.jpg') }}" alt="{{ $item->title }}">
        @endif

        {{ $item['countries']['name'] }}
    </a> --}}
    <div class="activity-card-content-wrapper">
        <div class="activity-card-content">

            <div class="content">
                <h6><a href="{{ route('activities.details', $item->slug) }}">{{ $item->getTranslation('title') }}</a></h6>
            </div>
        </div>
    </div>
</div>
