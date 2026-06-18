@extends('backend.layouts.master')
@section('content')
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
                    <input type="text" name="search" placeholder="{{ translate('Search your inquiry') }}...">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </div>
            </form>

        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="table-wrapper">
                <table class="eg-table table customer-table">
                    <thead>
                        <tr>
                            <th>{{ translate('S.N') }}</th>
                            <th>{{ translate('Name') }}</th>
                            <th>{{ translate('Type') }}</th>
                            <th>{{ translate('Email') }}</th>
                            <th>{{ translate('Status') }}</th>
                            <th>{{ translate('Option') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($inquiry->count() > 0)
                            @foreach ($inquiry as $key => $inq)
                                <tr>
                                    <td data-label="S.N">
                                        {{ ($inquiry->currentPage() - 1) * $inquiry->perPage() + $key + 1 }}
                                    </td>
                                    <td data-label="Title">{{ $inq->name }}</td>
@php
    $typeLower = strtolower(trim($inq->type ?? ''));
    $displayType = $typeLower === 'hotel' ? 'Room' : ($typeLower === 'tour' ? 'Excursions' : $inq->type);
@endphp
<td data-label="Type">{{ $displayType }}</td>                                    <td data-label="email">{{ $inq->email }}</td>
                                    <td data-label="status" class="status_type">
                                        @if ($inq->status == 1)
                                            <span class="badge bg-warning rounded-pill px-4">{{ translate('Received') }}</span>
                                        @else
                                            <span class="badge bg-success rounded-pill px-4">{{ translate('Feedback ')}}</span>
                                        @endif
                                    </td>
                                    <td data-label="Action">
                                        <div
                                            class="d-flex flex-row justify-content-md-center justify-content-end align-items-center gap-2">
                                            <button class="eg-btn add--btn editBtn"
                                                data-author="{{ $inq->users?->fname . ' ' . $inq->users?->lname }}"
                                                data-country="{{ $inq->countries?->name }}"
                                                data-type="{{ $inq->visa_types?->name }}"
                                                data-inquiry="{{ $inq }}" data-inquiry-img="{{ $inq->galleries }}" title="{{ translate('Details') }}"><i
                                                    class="bi bi-eye"></i></button>
                                            <form method="POST" action="{{ route('inquiry.delete', $inq->id) }}">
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
                            <td colspan="6" data-label="Not Found">
                                <h5 class="data-not-found">{{ translate('No Data Found') }}</h5>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.inquiry.modal')
    @push('footer')
        <div class="d-flex justify-content-center custom-pagination">
            {!! $inquiry->withQueryString()->links() !!}
        </div>
    @endpush
@endsection
@push('js')
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        (function($) {
            "use strict";

            let editModal = $("#editModal");
            $('.editBtn').on('click', function() {
                let info = $(this).data('inquiry');
                let images = $(this).data('inquiry-img');
                let country = $(this).data('country');
                let visa_type = $(this).data('type');
                let id = info.id;

                $.ajax({
                    type: 'POST',
                    url: '/dashboard/inquiry/change/status',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response == 'success') {
                            editModal.find('.cus_name').text(info.name);
                            editModal.find('.cus_email').text(info.email);
                            editModal.find('.cus_phone').text(info.phone);
                            console.log('Type from info:', info.type);
let lowerType = (info.type || '').trim().toLowerCase();
let typeText = lowerType === 'hotel' ? 'Room' : (lowerType === 'tour' ? 'Excursions' : info.type);
editModal.find('.type').text(typeText);
                            editModal.find('.visa_types').text(visa_type);
                            editModal.find('.country').text(country);
                            editModal.find('.message').text(info.message);
                            editModal.find('#image-container').empty();
                            $.each(images, function (key, value) {
                                editModal.find('#image-container').append('<a href="/uploads/inquiry/'+value.image+'" download><img class="inquiry-modal-img m-2" src="/uploads/inquiry/'+value.image+'" alt="Inquiry Image" width="80"></a>');
                            });
    

                            if (info.type == 'visa') {
                                editModal.find('.visa_type').show();
                            } else {
                                editModal.find('.visa_type').hide();
                            }

                            editModal.modal("show");
                            editModal.parent().parent().parent().find('.status_type').empty();
                            editModal.parent().parent().parent().find('.status_type').append(
                                '<span class="badge bg-success rounded-pill px-4">Feedback</span>'
                            );
                        }
                    },
                    error: function(xhr, status, error) {
                        // Handle errors if needed
                        console.error(xhr.responseText);
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
