@extends('backend.layouts.master')

@section('content')

@php
use App\Models\Hotel;
use App\Models\Contact;
use App\Models\Inquiry;
use App\Models\Activities;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

// Total counts for pie chart
$hotelsCount = Hotel::count();
$activitiesCount = Activities::count();

// Get last 12 months labels
$months = [];
for ($i = 11; $i >= 0; $i--) {
    $months[] = Carbon::now()->subMonths($i)->format('M Y');
}

// Helper to get counts grouped by month for a model and date field
function getMonthlyCounts($model, $dateField = 'created_at') {
    return $model::select(
            DB::raw("DATE_FORMAT($dateField, '%b %Y') as month"),
            DB::raw("COUNT(*) as total")
        )
        ->where($dateField, '>=', Carbon::now()->subMonths(11)->startOfMonth())
        ->groupBy('month')
        ->orderBy(DB::raw("MIN($dateField)"))
        ->pluck('total', 'month')
        ->toArray();
}

$contactMonthly = getMonthlyCounts(Contact::class);
$inquiryMonthly = getMonthlyCounts(Inquiry::class);

// Fill missing months with zero for chart labels
function fillMonthsData($months, $monthlyData) {
    $filled = [];
    foreach ($months as $month) {
        $filled[] = $monthlyData[$month] ?? 0;
    }
    return $filled;
}

$contactData = fillMonthsData($months, $contactMonthly);
$inquiryData = fillMonthsData($months, $inquiryMonthly);
@endphp

<div class="row mb-35 g-4">
    <div class="col-md-6">
        <div class="page-title text-md-start">
            <h4>{{ $page_title ?? '' }}</h4>
        </div>
    </div>
</div>

<div class="container-fluid">
    <!--================ Dashboard charts  ===================-->
    <div class="row gy-4">
        <div class="col-md-6" style="padding: 20px;">
            <h5 style="font-weight:600; margin-bottom:5px;">Rooms vs Excursions</h5>
            <p style="color:#6c757d; margin-top:0; margin-bottom:15px;">Distribution of total rooms and excursions listed</p>
            <canvas id="pieChart" style="max-height:350px;"></canvas>
        </div>

        <div class="col-md-6" style="padding: 20px;">
            <h5 style="font-weight:600; margin-bottom:5px;">Contact Requests Over Last 12 Months</h5>
            <p style="color:#6c757d; margin-top:0; margin-bottom:15px;">Number of contact us messages received monthly</p>
            <canvas id="contactLineChart" style="max-height:350px;"></canvas>
        </div>

        <div class="col-md-12 mt-4" style="padding: 20px;">
            <h5 style="font-weight:600; margin-bottom:5px;">Inquiries Over Last 12 Months</h5>
            <p style="color:#6c757d; margin-top:0; margin-bottom:15px;">Number of inquiries received monthly</p>
            <canvas id="inquiryLineChart" style="max-height:400px;"></canvas>
        </div>
    </div>

    <h3 class="mt-5">NAVIGATION</h3>
    <hr>

    <div class="row">
        <div class="col">
            <div class="eg-card-two green-teal h-100">
                <a href="{{ route('activities.list') }}">
                    <h5 class="title">{{ translate('Activities') }}</h5>
                    <i class="bi bi-bicycle" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two primary h-100">
                <a href="{{ route('hotels.list') }}">
                    <h5 class="title">{{ translate('hotel_') }}</h5>
                    <i class="bi bi-door-closed" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two orange h-100">
                <a href="{{ route('inquiry.list') }}">
                    <h5 class="title">{{ translate('Inquiry') }}</h5>
                    <i class="bi bi-question-circle-fill" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two pink h-100">
                <a href="{{ route('page.list') }}">
                    <h5 class="title">{{ translate('Pages') }}</h5>
                    <i class="bi bi-file-earmark-text-fill" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col">
            <div class="eg-card-two red-teal h-100">
                <a href="{{ route('blog.list') }}">
                    <h5 class="title">{{ translate('Blogs') }}</h5>
                    <i class="bi bi-journal-text" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two skyblue h-100">
                <a href="{{ route('contact.list') }}">
                    <h5 class="title">{{ translate('Contacts') }}</h5>
                    <i class="bi bi-person-lines-fill" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two green-teal h-100">
                <a href="{{ route('backend.setting') }}">
                    <h5 class="title">{{ translate('Backend Setting') }}</h5>
                    <i class="bi bi-sliders" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
        <div class="col">
            <div class="eg-card-two skyblue h-100">
                <a href="{{ route('frontend.setting') }}">
                    <h5 class="title">{{ translate('Frontend Setting') }}</h5>
                    <i class="bi bi-brush-fill" style="position: absolute; bottom: 10px; right: 10px; font-size: 60px; opacity: 0.1; z-index: 1; color: white;"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const monthsLabels = @json($months);

new Chart(document.getElementById('pieChart').getContext('2d'), {
    type: 'pie',
    data: {
        labels: ['Rooms', 'Excursions'],
        datasets: [{
            data: [{{ $hotelsCount }}, {{ $activitiesCount }}],
            backgroundColor: ['#ff9800', '#e91e63'],
        }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

new Chart(document.getElementById('contactLineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: monthsLabels,
        datasets: [{
            label: 'Contact Us Requests',
            data: @json($contactData),
            fill: false,
            borderColor: '#2196f3',
            backgroundColor: '#2196f3',
            tension: 0.3,
            pointRadius: 4
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('inquiryLineChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: monthsLabels,
        datasets: [{
            label: 'Inquiry Requests',
            data: @json($inquiryData),
            fill: false,
            borderColor: '#4caf50',
            backgroundColor: '#4caf50',
            tension: 0.3,
            pointRadius: 4
        }]
    },
    options: { responsive: true, scales: { y: { beginAtZero: true } } }
});
</script>

@endsection
