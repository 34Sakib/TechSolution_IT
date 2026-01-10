@extends('frontend.layouts.master')

@section('title', $portfolio->title . ' - Portfolio')

@push('styles')
    <link rel="stylesheet" href="{{ asset('frontend/css/portfolio.css') }}">
    <style>
        .portfolio-detail-img {
            width: 100%;
            height: 400px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 2rem;
        }
        .portfolio-meta {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
        }
        .tech-badge {
            background: #e3f2fd;
            color: #1976d2;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.875rem;
            margin: 4px;
            display: inline-block;
        }
        .related-portfolio {
            transition: transform 0.3s ease;
        }
        .related-portfolio:hover {
            transform: translateY(-5px);
        }
        .portfolio-actions {
            margin-top: 2rem;
        }
        .btn-portfolio {
            margin-right: 1rem;
            margin-bottom: 1rem;
        }
    </style>
@endpush

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('frontend.portfolio.index') }}">Portfolio</a></li>
                            <li class="breadcrumb-item active">{{ $portfolio->title }}</li>
                        </ol>
                    </nav>
                    <h1 class="display-4 fw-bold animate__animated animate__fadeInDown">{{ $portfolio->title }}</h1>
                    <p class="lead animate__animated animate__fadeInUp animate__delay-1s">
                        {{ $portfolio->category }} Project
                        @if($portfolio->is_featured)
                            <span class="badge bg-warning text-dark ms-2">
                                <i class="fas fa-star"></i> Featured
                            </span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Details Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Portfolio Image -->
                    @if($portfolio->image)
                        <img src="{{ asset('storage/' . $portfolio->image) }}" alt="{{ $portfolio->title }}" class="portfolio-detail-img">
                    @else
                        <div class="portfolio-detail-img bg-light d-flex align-items-center justify-content-center">
                            <i class="fas fa-image text-muted fa-3x"></i>
                        </div>
                    @endif

                    <!-- Portfolio Description -->
                    <div class="portfolio-description">
                        <h3 class="mb-3">Project Overview</h3>
                        <p class="lead">{{ $portfolio->description }}</p>
                    </div>

                    <!-- Technologies Used -->
                    @if($portfolio->technologies_array)
                        <div class="technologies-section">
                            <h3 class="mb-3">Technologies Used</h3>
                            <div class="technologies">
                                @foreach($portfolio->technologies_array as $tech)
                                    <span class="tech-badge">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Project Actions -->
                    <div class="portfolio-actions">
                        @if($portfolio->project_url)
                            <a href="{{ $portfolio->project_url }}" target="_blank" class="btn btn-primary btn-portfolio">
                                <i class="fas fa-external-link-alt me-2"></i>View Live Demo
                            </a>
                        @endif
                        <a href="{{ route('frontend.portfolio.index') }}" class="btn btn-outline-secondary btn-portfolio">
                            <i class="fas fa-arrow-left me-2"></i>Back to Portfolio
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Project Information -->
                    <div class="portfolio-meta">
                        <h4 class="mb-3">Project Information</h4>
                        
                        @if($portfolio->client)
                            <div class="mb-3">
                                <strong>Client:</strong><br>
                                <span>{{ $portfolio->client }}</span>
                            </div>
                        @endif

                        <div class="mb-3">
                            <strong>Category:</strong><br>
                            <span class="badge bg-info">{{ $portfolio->category }}</span>
                        </div>

                        <div class="mb-3">
                            <strong>Status:</strong><br>
                            <span class="badge bg-success">Published</span>
                        </div>

                        @if($portfolio->completion_date)
                            <div class="mb-3">
                                <strong>Completed:</strong><br>
                                <span>{{ $portfolio->completion_date->format('F j, Y') }}</span>
                            </div>
                        @endif

                        @if($portfolio->is_featured)
                            <div class="mb-3">
                                <strong>Featured:</strong><br>
                                <span class="text-warning">
                                    <i class="fas fa-star"></i> Yes
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Quick Contact -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h5 class="card-title">Interested in This Project?</h5>
                            <p class="card-text">Let's discuss how we can create something similar for your business.</p>
                            <a href="{{ route('contact.index') }}" class="btn btn-primary w-100">
                                <i class="fas fa-envelope me-2"></i>Get in Touch
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Projects Section -->
    @if($relatedPortfolios->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Related Projects</h2>
                    <p class="text-muted">More projects from {{ $portfolio->category }} category</p>
                </div>
            </div>
            
            <div class="row">
                @foreach($relatedPortfolios as $relatedPortfolio)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card related-portfolio h-100">
                        @if($relatedPortfolio->image)
                            <img src="{{ asset('storage/' . $relatedPortfolio->image) }}" 
                                 class="card-img-top" alt="{{ $relatedPortfolio->title }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-image text-muted fa-2x"></i>
                            </div>
                        @endif
                        
                        <div class="card-body">
                            <h5 class="card-title">{{ $relatedPortfolio->title }}</h5>
                            <p class="card-text">{{ Str::limit($relatedPortfolio->description, 80) }}</p>
                            <a href="{{ route('frontend.portfolio.show', $relatedPortfolio->id) }}" 
                               class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif
@endsection

@push('scripts')
    <script>
        // Add any portfolio-specific JavaScript here
        document.addEventListener('DOMContentLoaded', function() {
            // Smooth scroll animation for portfolio details
            const elements = document.querySelectorAll('.animate__animated');
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                }, index * 200);
            });
        });
    </script>
@endpush
