<x-layout :title="__('Movies')">
    <div class="container">
        <!-- Header Section -->
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold text-primary mb-3">
                <i class="bi bi-film me-3"></i>{{ __('Movies') }}
            </h1>
            <p class="lead text-muted">{{ __('Discover amazing movies') }}</p>
            <div class="border-bottom border-primary mx-auto" style="width: 100px; height: 3px;"></div>
        </div>

        <!-- Movies Grid -->
        @if($movies->count() > 0)
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
                @foreach($movies as $movie)
                    <div class="col">
                        <div class="card movie-card h-100 shadow-sm">
                            <!-- Poster -->
                            @if($movie->poster)
                                <img src="{{ asset('storage/' . $movie->poster) }}"
                                     class="card-img-top movie-poster"
                                     alt="{{ $movie->{'title_' . app()->getLocale()} }}"
                                     loading="lazy">
                            @else
                                <div class="card-img-top poster-placeholder">
                                    <i class="bi bi-camera-reels text-white" style="font-size: 5rem; opacity: 0.7;"></i>
                                </div>
                            @endif

                            <!-- Card Body -->
                            <div class="card-body d-flex flex-column">
                                <!-- Title -->
                                <h5 class="card-title mb-3">
                                    {{ $movie->{'title_' . app()->getLocale()} }}
                                </h5>

                                <!-- Year Badge -->
                                @if($movie->release_year)
                                    <div class="mb-3">
                                        <span class="year-badge">
                                            <i class="bi bi-calendar-event me-1"></i>
                                            {{ $movie->release_year }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Description Preview -->
                                @if($movie->{'description_' . app()->getLocale()})
                                    <p class="card-text text-muted small mb-3" style="line-height: 1.6;">
                                        {{ Str::limit($movie->{'description_' . app()->getLocale()}, 80) }}
                                    </p>
                                @endif

                                <!-- Tags -->
                                @if($movie->tags->count() > 0)
                                    <div class="mb-3">
                                        @foreach($movie->tags->take(3) as $tag)
                                            <span class="badge bg-light text-dark me-1 mb-1">
                                                {{ $tag->{'name_' . app()->getLocale()} }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- View Button -->
                                <a href="{{ LaravelLocalization::localizeUrl('/movies/' . $movie->id) }}"
                                   class="btn btn-primary w-100 mt-auto">
                                    <i class="bi bi-play-circle me-2"></i>{{ __('View Details') }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($movies->hasPages())
                <div class="d-flex justify-content-center mt-4 mb-5">
                    <nav aria-label="Movie pagination">
                        {{ $movies->links() }}
                    </nav>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="bi bi-film text-muted" style="font-size: 5rem; opacity: 0.3;"></i>
                </div>
                <h3 class="text-muted mb-3">{{ __('No movies found') }}</h3>
                <p class="text-muted">{{ __('Check back later for new content') }}</p>
            </div>
        @endif
    </div>
</x-layout>
