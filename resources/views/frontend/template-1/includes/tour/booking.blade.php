<div class="booking-form-wrap mb-30">
    <h4>{{ translate('Reserve Your Activity') }}</h4>
    <p>{{ translate('Secure your spot for an unforgettable nature adventure now') }}!</p>
    <div class="nav nav-pills mb-40" role="tablist">
        <button class="nav-link active show" id="v-pills-contact-tab" data-bs-toggle="pill" data-bs-target="#v-pills-contact"
            type="button" role="tab" aria-controls="v-pills-contact"
            aria-selected="false">{{ translate('Inquiry Form') }}</button>
    </div>
    <div class="tab-content" id="v-pills-tabContent2">
        <div class="tab-pane fade active show" id="v-pills-contact" role="tabpanel" aria-labelledby="v-pills-contact-tab">
            <div class="sidebar-booking-form">
                @include('frontend.template-1.includes.booking_form')
            </div>
        </div>
    </div>
</div>
@push('js')
    <script src="{{asset('frontend/js/tour.js')}}"></script>
@endpush
