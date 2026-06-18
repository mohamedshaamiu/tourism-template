@extends('backend.layouts.master')
@section('content')
    <div class="row d-flex jusify-content-center g-4 pb-3">
        <div class="col-lg-6 col-sm-3">
            <div class="eg-card-two orange">
                <h5 class="title">{{ translate('Total Tour') }}</h5>
                <h2 class="number">{{ $data['total_tour'] ?? 00 }}</h2>
            </div>
        </div>

        <div class="col-lg-6 col-sm-3">
            <div class="eg-card-two primary">
                <h5 class="title">{{ translate('Total Active Tour') }}</h5>
                <h2 class="number">{{ $data['total_active'] ?? 00 }}</h2>
            </div>
        </div>
    </div>
    <div class="row mb-35 g-4">
        <div class="col-md-2">
            <div class="page-title text-md-start">
                <h4>{{ $page_title ?? '' }}</h4>
            </div>
        </div>
        <div
            class="col-md-10 text-md-end text-center d-flex justify-content-md-end justify-content-center flex-row align-items-center flex-wrap gap-4">
            <form action="" method="get">
                <div class="input-with-btn d-flex jusify-content-start align-items-strech">
                    <input type="text" name="search" placeholder="{{ translate('Search your tour') }}...">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>
            <a href="{{ route('tours.create') }}" class="eg-btn btn--primary back-btn"><img
                    src="{{ asset('backend/images/icons/add-new.svg') }}" alt="{{ translate('Add New') }}">
                {{ translate('Add New') }}</a>
            @admin
                <a href="{{ route('tour.attribute.list') }}" class="eg-btn btn--green back-btn"><img
                        src="{{ asset('backend/images/icons/back.svg') }}" alt="{{ translate('Attribute') }}">
                    {{ translate('Attribute') }}</a>
                <a href="{{ route('tour.category.list') }}" class="eg-btn orange--btn back-btn"><img
                        src="{{ asset('backend/images/icons/back.svg') }}" alt="{{ translate('Category') }}">
                    {{ translate('Category') }}</a>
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
                            <th>{{ translate('Category') }}</th>
                            <th>{{ translate('Location') }}</th>
                            @admin
                                <th>{{ translate('Agent') }}</th>
                            @endadmin
                            <th>{{ translate('Price') }}</th>
                            @admin
                            <th>{{ translate('Reviews') }}</th>
                            @endadmin
                            <th>{{ translate('Featured') }}</th>
                            <th>{{ translate('Status') }}</th>
                            <th width="150">
                                @foreach (\App\Models\Language::all() as $key => $language)
                                    <img src="{{ asset('assets/img/flags/' . $language->code . '.png') }}" class="mr-1">
                                @endforeach
                            </th>
                            <th>{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($tours->count() > 0)
                            @foreach ($tours as $key => $tour)
                                <tr>
                                    <td data-label="S.N">
                                        {{ ($tours->currentpage() - 1) * $tours->perpage() + $key + 1 }}</td>
                                    <td data-label="Name"> <a href="{{ url('tours/' . $tour->slug) }}"
                                            target="_blank"><strong>{{ $tour->getTranslation('title') }}</strong></a></td>
                                    <td data-label="Name">{{ $tour->tour_categories->name }}</td>
                                    <td data-label="Location"> {{ $tour->countries?->name }}</td>
                                    @admin
                                        <td data-label="Author Name">{{ $tour->users?->username }}</td>
                                    @endadmin
                                    <td data-label="Price"><strong>{{ currency_symbol() . $tour->price }}</strong></td>
                                    @admin
                                    <td data-label="Reviews"><a href="{{ route('tours.review', $tour->id) }}"
                                        title="{{ translate('Review') }}" class="eg-btn primary-light--btn">{{$tour->reviews?->whereNotNull('author_id')->count()}}</a></td>
                                    @endadmin
                                    <td data-label="Status">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input flexSwitchCheckFeatured" type="checkbox"
                                                data-activations-status="{{ $tour->is_featured }}" data-id="{{ $tour->id }}" 
                                                id="flexSwitchCheckFeatured{{ $tour->id }}"
                                                {{ $tour->is_featured == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td data-label="Status">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input flexSwitchCheckStatus" type="checkbox"
                                                data-activations-status="{{ $tour->status }}"
                                                data-id="{{ $tour->id }}" data-type="tours"
                                                id="flexSwitchCheckStatus{{ $tour->id }}"
                                                {{ $tour->status == 1 ? 'checked' : '' }}>
                                        </div>
                                    </td>
                                    <td data-label="Language">
                                        @foreach (\App\Models\Language::all() as $key => $language)
                                            @if ($locale == $language->code)
                                                <i class="text-success bi bi-check-lg"></i>
                                            @else
                                                <a
                                                    href="{{ route('tours.edit', ['id' => $tour->id, 'lang' => $language->code]) }}"><i
                                                        class="text--primary bi bi-pencil-square"></i></a>
                                            @endif
                                        @endforeach
                                    </td>
                                    <td data-label="Action">
                                        <div
                                            class="d-flex flex-row justify-content-md-center justify-content-end align-items-center gap-2">
                                            @admin
                                                @if ($tour->status == 3)
                                                    <form method="POST" action="{{ route('tours.approve', $tour->id) }}">
                                                        @csrf
                                                        <input name="_method" type="hidden" value="PATCH">
                                                        <button type="submit" class="eg-btn account--btn"
                                                            data-toggle="tooltip" title="{{ translate('Approve') }}"><i
                                                                class="fa fa-check"></i></button>
                                                    </form>
                                                @endif
                                            @endadmin
                                            <a target="_blank" class="eg-btn account--btn"
                                            href="{{ route('tour.details', $tour->slug) }}"><i
                                                class="bi bi-box-arrow-up-right"></i></a>

                                            <a class="eg-btn orange--btn" href="{{ route('tours.review', $tour->id) }}"
                                                title="{{ translate('Review') }}"><i class="bi bi-star"></i></a>
                                            <a class="eg-btn add--btn"
                                                href="{{ route('tours.edit', ['id' => $tour->id, 'lang' => get_setting('DEFAULT_LANGUAGE', 'en')]) }}"
                                                title="{{ translate('Edit') }}"><i class="bi bi-pencil-square"></i></a>
                                            <form method="POST" action="{{ route('tours.delete', $tour->id) }}">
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
                                <td colspan="@if(Auth::user()->role == 2) 8 @else 10 @endif"
                                    data-label="Not Found">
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
            {!! $tours->withQueryString()->links() !!}
        </div>
    @endpush
@endsection
