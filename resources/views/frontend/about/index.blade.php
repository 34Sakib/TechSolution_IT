@extends('frontend.layouts.master')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/about.css') }}">
@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">About Us</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">Learn more about our story,
                        mission, and values</p>
                </div>
            </div>
        </div>
    </section>

   <!-- About Hero Section -->
    @if ($hero)
        <section class="about-hero"
            @if ($hero->background_image) style="background-image: url('{{ asset('storage/' . $hero->background_image) }}'); background-size: cover; background-position: center;" @endif>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0 fade-in">
                        <h2 class="section-title">{{ $hero->title }}</h2>
                        <p class="lead">{{ $hero->description }}</p>
                        <div class="hero-content">{!! nl2br(e($hero->content)) !!}</div>
                        @if ($hero->button_text && $hero->button_link)
                            <a href="{{ route($hero->button_link, [], false) }}" class="btn btn-primary mt-3">
                                {{ $hero->button_text }}
                            </a>
                        @endif
                    </div>
                    <div class="col-lg-6 fade-in">
                        @if ($hero->image)
                            <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->title }}"
                                class="img-fluid rounded shadow">
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif


    <!-- Mission Vision Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center mb-5">
                    <h2 class="section-title">Our Mission & Vision</h2>
                    <p class="text-muted">What drives us forward</p>
                </div>
            </div>
            <div class="row g-4">
                @php
                    $items = collect([$mission, $vision])->filter();
                    $additionalItems = $missionVision->whereNotIn('id', $items->pluck('id'))->take(1);
                    $allItems = $items->merge($additionalItems);
                @endphp

                @foreach ($allItems as $item)
                    <div class="col-lg-4 col-md-6 mb-4 fade-in">
                        <div class="value-item">
                            <div class="value-icon">
                                <i class="{{ $item->icon }}"></i>
                            </div>
                            <h4>{{ $item->title }}</h4>
                            <p>{{ $item->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Meet Our Team</h2>
                    <p class="text-muted">The talented professionals behind our success</p>
                </div>
            </div>

            <div class="row">
                @forelse($teamMembers as $member)
                    <div class="col-lg-3 col-md-6 mb-4 fade-in">
                        <div class="team-card h-100">
                            @if ($member->image)
                                <img src="{{ asset('storage/' . $member->image) }}" alt="{{ $member->name }}"
                                    class="img-fluid w-100"
                                    style="height: 250px; object-fit: cover; border-radius: 8px 8px 0 0;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=random&size=300"
                                    alt="{{ $member->name }}" class="img-fluid w-100"
                                    style="height: 250px; object-fit: cover; border-radius: 8px 8px 0 0;">
                            @endif
                            <div class="card-body p-4 d-flex flex-column">
                                <h4 class="card-title h5 mb-2">{{ $member->name }}</h4>
                                <p class="text-primary mb-3">{{ $member->position }}</p>
                                @if ($member->bio)
                                    <p class="card-text flex-grow-1">{{ Str::limit($member->bio, 100) }}</p>
                                @endif
                                <div class="social-links mt-3">
                                    @if ($member->linkedin)
                                        <a href="{{ $member->linkedin }}" target="_blank" rel="noopener noreferrer"
                                            class="text-decoration-none me-2" title="LinkedIn">
                                            <i class="fab fa-linkedin-in"></i>
                                        </a>
                                    @endif
                                    @if ($member->twitter)
                                        <a href="{{ $member->twitter }}" target="_blank" rel="noopener noreferrer"
                                            class="text-decoration-none me-2" title="Twitter">
                                            <i class="fab fa-twitter"></i>
                                        </a>
                                    @endif
                                    @if ($member->facebook)
                                        <a href="{{ $member->facebook }}" target="_blank" rel="noopener noreferrer"
                                            class="text-decoration-none me-2" title="Facebook">
                                            <i class="fab fa-facebook"></i>
                                        </a>
                                    @endif
                                    @if ($member->instagram)
                                        <a href="{{ $member->instagram }}" target="_blank" rel="noopener noreferrer"
                                            class="text-decoration-none" title="Instagram">
                                            <i class="fab fa-instagram"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Close and open a new row after every 4 members --}}
                    @if (($loop->index + 1) % 4 === 0 && !$loop->last)
            </div>
            <div class="row">
                @endif
            @empty
                <div class="col-12 text-center">
                    <p>No team members found.</p>
                </div>
                @endforelse
            </div>
        </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Values</h2>
                    <p class="text-muted">The principles that guide everything we do</p>
                </div>
            </div>
            <div class="row">
                @forelse($values as $value)
                    <div class="col-lg-4 col-md-6 mb-4 fade-in">
                        <div class="value-item">
                            <div class="value-icon">
                                <i class="{{ $value->icon }}"></i>
                            </div>
                            <h4>{{ $value->title }}</h4>
                            <p>{{ $value->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>No values found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title d-inline-block">Our Journey</h2>
                    <p class="lead">A timeline of our company's growth and achievements</p>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    @if($timelineEvents->count() > 0)
                        <div class="timeline">
                            @foreach($timelineEvents as $event)
                                <div class="timeline-item fade-in">
                                    <div class="timeline-content">
                                        <span class="year-badge">{{ $event->year }}</span>
                                        <h4>{{ $event->title }}</h4>
                                        <p>{{ $event->description }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            No timeline events available at the moment. Please check back later.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                @forelse($stats as $stat)
                    <div class="col-lg-3 col-md-6 mb-4 fade-in">
                        <div class="stat-item">
                            @if ($stat->icon)
                                <div class="stat-icon mb-2">
                                    <i class="{{ $stat->icon }} fa-2x"></i>
                                </div>
                            @endif
                            <div class="stat-number" data-count="{{ $stat->count }}">0</div>
                            <p>{{ $stat->title }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center">No stats available at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h3 class="mb-3">Want to Join Our Team?</h3>
                    <p class="mb-0">We're always looking for talented individuals who share our passion for technology
                        and innovation.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('career.index') }}" class="btn btn-primary btn-lg">View Open Positions</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('frontend/js/about.js') }}"></script>
@endpush
