@extends('backend.layouts.master')
@section('content')
    <div class="row d-flex jusify-content-center g-4 pb-3">
        <div class="col-lg-6 col-sm-3">
            <div class="eg-card-two orange">
                <h5 class="title">{{ translate('Total Activities') }}</h5>
                <h2 class="number">{{ $data['total_activities'] ?? 00 }}</h2>
                <i class="bi bi-compass-fill" 
   style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;">
</i>
            </div>
        </div>

        <div class="col-lg-6 col-sm-3">
            <div class="eg-card-two primary">
                <h5 class="title">{{ translate('Total Active Activities') }}</h5>
                <h2 class="number">{{ $data['total_active'] ?? 00 }}</h2>
                <i class="bi bi-compass-fill" 
   style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;">
</i>
            </div>
        </div>
    </div>
    <div class="row mb-35 g-4">
        <div class=" col-md-3">
            <div class="page-title text-md-start">
                <h4>{{ $page_title ?? '' }}</h4>
            </div>
        </div>
        <div
            class="col-md-9 text-md-end text-center d-flex justify-content-md-end justify-content-center flex-row align-items-center flex-wrap gap-4">
            <form action="" method="get">
                <div class="input-with-btn d-flex jusify-content-start align-items-strech">
                    <input type="text" name="search" placeholder="{{ translate('Search your activities') }}...">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
            <a href="{{ route('activities.create') }}" class="eg-btn btn--primary back-btn"><img
                    src="{{ asset('backend/images/icons/add-new.svg') }}" alt="{{ translate('Add New') }}">
                {{ translate('Add New') }}</a>
            @admin
            <a href="{{ route('activities.attribute.list') }}" class="eg-btn btn--green back-btn"><img
                    src="{{ asset('backend/images/icons/back.svg') }}" alt="{{ translate('Attribute') }}">
                {{ translate('Attribute') }}</a>
            @endadmin
        </div>
    </div>
    @php
        $locale = get_setting('DEFAULT_LANGUAGE', 'en');
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="table-wrapper">
                <table class="eg-table table">
                    <thead>
                        <tr>
                            <th>{{ translate('S.N') }}</th>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Price') }}</th>
                            @admin
                            <th>{{translate('Reviews')}}</th>
                            @endadmin
                            <th>{{ translate('Status') }}</th>
                            <th>
                                @foreach (\App\Models\Language::all() as $key => $language)
                                    <img src="{{ asset('assets/img/flags/' . $language->code . '.png') }}" class="mr-2">
                                @endforeach
                            </th>
                            <th>{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($activities->count() > 0)
                            @foreach ($activities as $key => $activity)
                                <tr>
                                    <td data-label="S.N">
                                        {{ ($activities->currentpage() - 1) * $activities->perpage() + $key + 1 }}</td>
                                    <td data-label="Name"> <a href="{{url('activity/' . $activity->slug)}}" target="_blank" ><strong>{{ $activity->getTranslation('title') }}</strong></a></td>
                                    <td data-label="Price">@if($activity->sale_price)<del class="text-danger"><strong>{{currency_symbol().$activity->price}}</strong></del> <strong>{{currency_symbol().$activity->sale_price}}</strong> @else <strong>{{ currency_symbol().$activity->price }}</strong> @endif <br> <strong>{{$activity->child_price ? translate('Child:').currency_symbol().$activity->child_price : ''}}</strong></td>
                                    @admin
                                    <td data-label="Reviews"><a href="{{ route('activities.review', $activity->id) }}"
                                        title="{{ translate('Review') }}" class="eg-btn primary-light--btn">{{$activity->reviews?->whereNotNull('author_id')->count()}}</a></td>
                                    @endadmin
                                    <td data-label="Status">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input flexSwitchCheckStatus" type="checkbox"
                                                data-activations-status="{{ $activity->status }}"
                                                data-id="{{ $activity->id }}"
                                                data-type="activities"
                                                id="flexSwitchCheckStatus{{ $activity->id }}"
                                                {{ $activity->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td data-label="Language">
                                        @foreach (\App\Models\Language::all() as $key => $language)
                                            @if ($locale == $language->code)
                                                <i class="text-success bi bi-check-lg"></i>
                                            @else
                                                <a
                                                    href="{{ route('activities.edit', ['id' => $activity->id, 'lang' => $language->code]) }}"><i
                                                        class="text--primary bi bi-pencil-square"></i></a>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td data-label="Action">
                                        <div
                                            class="d-flex flex-row justify-content-md-center justify-content-end align-items-center gap-2">
                                            @admin
                                                @if ($activity->status == 3)
                                                    <form method="POST"
                                                        action="{{ route('activities.approve', $activity->id) }}">
                                                        @csrf
                                                        <input name="_method" type="hidden" value="PATCH">
                                                        <button type="submit" class="eg-btn account--btn" data-toggle="tooltip"
                                                            title="{{ translate('Approve') }}"><i
                                                                class="fa fa-check"></i></button>
                                                    </form>
                                                @endif
                                            @endadmin
                                            <a target="_blank" class="eg-btn account--btn"
                                            href="{{ route('activities.details', $activity->slug) }}"><i
                                                class="bi bi-box-arrow-up-right"></i></a>
                                            <a class="eg-btn orange--btn"
                                                href="{{ route('activities.review', $activity->id) }}"
                                                title="{{ translate('Review') }}"><i class="bi bi-star"></i></a>
                                            <a class="eg-btn add--btn"
                                                href="{{ route('activities.edit', ['id' => $activity->id, 'lang' => get_setting('DEFAULT_LANGUAGE', 'en')]) }}"
                                                title="{{ translate('Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                            <form method="POST" action="{{ route('activities.delete', $activity->id) }}">
                                                @csrf
                                                <input name="_method" type="hidden" value="DELETE">
                                                <button type="submit" class="eg-btn delete--btn show_confirm"
                                                    data-toggle="tooltip" title="{{ translate('Delete') }}"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="@if(Auth::user()->role == 2) 7 @else 9 @endif" data-label="Not Found">
                                    <h5 class="data-not-found">{{ translate('No Data Found') }}</h5>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('footer')
        <div class="d-flex justify-content-center custom-pagination">
            {!! $activities->withQueryString()->links() !!}
        </div>
    @endpush
@endsection
