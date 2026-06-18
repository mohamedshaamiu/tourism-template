@extends('backend.layouts.master')
@section('content')
    <div class="row mb-35">
        <div class="page-title d-flex justify-content-between align-items-center">
            <h4>{{ $page_title ?? '' }}</h4>
        </div>
    </div>
    @php
        $locale = get_setting('DEFAULT_LANGUAGE', 'en');
    @endphp
    <div class="row">
        <div class="col-12">
            <div class="table-wrapper">
                <table class="eg-table table category-table">
                    <thead>
                        <tr>
                            <th>{{ translate('S.N') }}</th>
                            <th>{{ translate('Name') }}</th>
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
                        @foreach ($pages as $key => $page)
                            <tr>
                                <td data-label="S.N">{{ ($pages->currentpage() - 1) * $pages->perpage() + $key + 1 }}</td>
                                <td data-label="Name">{{ $page->getTranslation('page_name') }}</td>
                                <td data-label="Status">
                                    <span id="statusBlock{{ $page->id }}">
                                        @if ($page->status == 1)
                                            <button class="eg-btn green-light--btn">{{ translate('Active') }}</button>
                                        @else
                                            <button class="eg-btn red-light--btn">{{ translate('Inactive') }}</button>
                                        @endif
                                    </span>
                                </td>
                                <td data-label="Published">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input flexSwitchCheckStatus" type="checkbox"
                                            data-activations-status="{{ $page->status }}"
                                            data-id="{{ $page->id }}" data-type="pages" id="flexSwitchCheckStatus{{ $page->id }}"
                                            {{ $page->status == 1 ? 'checked' : '' }}>
                                    </div>
                                </td>
                                <td data-label="Option">
                                    <div
                                        class="d-flex flex-row justify-content-md-center justify-content-end align-items-center gap-2">
                                      
                                        <a target="_blank" class="eg-btn account--btn"
                                            href="{{ $page->page_slug == 'home' ? url('/') : url($page->page_slug) }}"><i
                                                class="bi bi-box-arrow-up-right"></i></a>
                                        <a class="eg-btn add--btn" href="{{ route('page.edit', $page->id) }}"><i
                                                class="bi bi-pencil-square"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @include('backend.pages.modal')

    @push('footer')
        <div class="d-flex justify-content-center custom-pagination">
            {!! $pages->links() !!}
        </div>
    @endpush
@endsection
