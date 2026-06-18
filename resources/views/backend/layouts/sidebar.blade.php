<div class="sidebar-wrapper">
    <div class="sidebar">
        <div class="sidebar-menu-wrapper pb-110">
            <ul class="side-menu-list gap-3">
                <li @if (Illuminate\Support\Facades\Route::is('backend.dashboard')) class="active" @endif>
                    <a href="{{ route('backend.dashboard') }}">
                    <i class="bi bi-speedometer2" style="font-size: 30px; color: white;"></i>
                        <h6>{{ translate('Dashboard') }}</h6>
                    </a>
                </li>
                <li @if (Illuminate\Support\Facades\Route::is('hotels.list') ||
                        request()->is('dashboard/hotels/*') ||
                        Illuminate\Support\Facades\Route::is('hotel.attribute.list') ||
                        request()->is('dashboard/hotel/attribute/*') ||
                        Illuminate\Support\Facades\Route::is('hotel.attribute.term.list')) class="active" @endif>
                    <a href="{{ route('hotels.list') }}">
                    <i class="bi bi-door-closed" style="font-size: 30px; color: white;"></i>
                        <h6>{{ translate('hotel_') }}</h6>
                    </a>
                </li>
                                <li @if (Illuminate\Support\Facades\Route::is('activities.list') ||
                        request()->is('dashboard/spaces/*') ||
                        Illuminate\Support\Facades\Route::is('activities.attribute.list') ||
                        request()->is('dashboard/activities/attribute/*') ||
                        Illuminate\Support\Facades\Route::is('activities.attribute.term.list')) class="active" @endif>
                    <a href="{{ route('activities.list') }}">
                        <i class="bi bi-bicycle" style="font-size: 30px; color: white;"></i>
                        <h6>{{ translate('Activities') }}</h6>
                    </a>
                </li>

                <li @if (Illuminate\Support\Facades\Route::is('inquiry.list')) class="active" @endif>
                    <a href="{{ route('inquiry.list') }}">
                    <i class="bi bi-file-earmark-text" style="font-size: 30px; color: white;"></i>
                        <h6>{{ translate('Inquiry') }}</h6>
                    </a>
                </li>
                    <li @if (Illuminate\Support\Facades\Route::is('page.list') || request()->is('dashboard/pages/*')) class="active" @endif>
                        <a href="{{ route('page.list') }}">
                    <i class="bi bi-journal-text" style="font-size: 30px; color: white;"></i>
                            <h6>{{ translate('Pages') }}</h6>
                        </a>
                    </li>
                    <li @if (Illuminate\Support\Facades\Route::is('blog.list') || request()->is('dashboard/blogs/*')) class="active" @endif>
                        <a href="{{ route('blog.list') }}">
                    <i class="bi bi-person-lines-fill" style="font-size: 30px; color: white;"></i>
                            <h6>{{ translate('Blogs') }}</h6>
                        </a>
                    </li>
                    <li @if (Illuminate\Support\Facades\Route::is('contact.list') || request()->is('dashboard/contacts/*')) class="active" @endif>
                        <a href="{{ route('contact.list') }}">
                    <i class="bi bi-sliders" style="font-size: 30px; color: white;"></i>
                            @php
                                $unread = App\Models\Contact::where('status', 1)->count();
                            @endphp
                            @if ($unread)
                                <span class="unread">{{ $unread }}</span>
                            @endif
                            <h6>{{ translate('Contacts') }}</h6>
                        </a>
                    </li>
                    
                    <li @if (Illuminate\Support\Facades\Route::is('backend.setting')) class="active" @endif>
                        <a href="{{ route('backend.setting') }}">
                    <i class="bi bi-tools" style="font-size: 30px; color: white;"></i>

                            <h6>{{ translate('Backend Setting') }}</h6>
                        </a>
                    </li>
                    <li @if (Illuminate\Support\Facades\Route::is('frontend.setting')) class="active" @endif>
                        <a href="{{ route('frontend.setting') }}">
                    <i class="bi bi-brush-fill" style="font-size: 30px; color: white;"></i>

                            <h6>{{ translate('Frontend Setting') }}</h6>
                        </a>
                    </li>
            </ul>
        </div>



        <div class="sidebar-footer">
            <ul class="d-flex align-items-center justify-content-center flex-wrap gap-5 m-0 p-0">
                <li><a href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                            document.getElementById('logout-form').submit();"><img
                            src="{{ asset('backend/images/icons/power.svg') }}" alt=""></a></li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </ul>
        </div>
    </div>
</div>
