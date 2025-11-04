<x-layout :title="$movie->{'title_' . app()->getLocale()}">
    <div class="container">
        <nav class="breadcrumbs mb-5">
            <a href="{{ route('home') }}" class="breadcrumbs-link">Movie Base</a>
            <span class="breadcrumbs-separator"> / </span>
            <span class="breadcrumbs-current">{{ $movie->{'title_' . app()->getLocale()} }}</span>
        </nav>

        <!-- Movie Header -->
        <div class="row mb-5">
            <!-- Poster Column -->
            <div class="col-lg-4 mb-4 mb-lg-0">
                <div class="position-sticky" style="top: 100px;">
                    @if($movie->poster)
                        <img src="{{ asset('storage/' . $movie->poster) }}"
                             class="img-fluid rounded shadow-lg"
                             alt="{{ $movie->{'title_' . app()->getLocale()} }}"
                             style="width: 100%;">
                    @else
                        <div class="bg-gradient rounded shadow-lg d-flex align-items-center justify-content-center"
                             style="height: 500px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-camera-reels text-white" style="font-size: 6rem; opacity: 0.7;"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Info Column -->
            <div class="col-lg-8">
                <!-- Title -->
                <h1 class="display-4 fw-bold mb-3">
                    {{ $movie->{'title_' . app()->getLocale()} }}
                </h1>

                <!-- Year -->
                @if($movie->release_year)
                    <div class="mb-4">
                        <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="bi bi-calendar-event me-2"></i>{{ $movie->release_year }}
                        </span>
                    </div>
                @endif

                <!-- Tags -->
                @if($movie->tags->count() > 0)
                    <div class="mb-4">
                        <h6 class="text-muted mb-2">
                            <i class="bi bi-tags me-2"></i>{{ __('Tags') }}
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($movie->tags as $tag)
                                <span class="badge bg-light text-dark border px-3 py-2">
                                    {{ $tag->{'name_' . app()->getLocale()} }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Description -->
                @if($movie->{'description_' . app()->getLocale()})
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i class="bi bi-file-text me-2 text-primary"></i>{{ __('Description') }}
                        </h5>
                        <p class="text-muted" style="line-height: 1.8; font-size: 1.1rem;">
                            {{ $movie->{'description_' . app()->getLocale()} }}
                        </p>
                    </div>
                @endif

                <!-- Cast Section -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-people-fill me-2 text-primary"></i>{{ __('Cast & Crew') }}
                        </h5>

                        <div class="row g-3">
                            <!-- Directors -->
                            @if($movie->directors->count() > 0)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-megaphone-fill text-primary me-2 mt-1"></i>
                                        <div>
                                            <h6 class="mb-2">{{ __('Directors') }}</h6>
                                            @foreach($movie->directors as $director)
                                                <div class="d-flex align-items-center mb-2">
                                                    @if($director->photo)
                                                        <img src="{{ asset('storage/' . $director->photo) }}"
                                                            class="rounded-circle me-2"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            alt="{{ $director->{'name_' . app()->getLocale()} }}">
                                                    @endif
                                                    <span class="text-muted">{{ $director->{'name_' . app()->getLocale()} }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Screenwriters -->
                            @if($movie->screenwriters->count() > 0)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-pencil-fill text-primary me-2 mt-1"></i>
                                        <div>
                                            <h6 class="mb-2">{{ __('Screenwriters') }}</h6>
                                            @foreach($movie->screenwriters as $writer)
                                                <div class="d-flex align-items-center mb-2">
                                                    @if($writer->photo)
                                                        <img src="{{ asset('storage/' . $writer->photo) }}"
                                                            class="rounded-circle me-2"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            alt="{{ $writer->{'name_' . app()->getLocale()} }}">
                                                    @endif
                                                    <span class="text-muted">{{ $writer->{'name_' . app()->getLocale()} }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Actors -->
                            @if($movie->actors->count() > 0)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-star-fill text-primary me-2 mt-1"></i>
                                        <div>
                                            <h6 class="mb-2">{{ __('Actors') }}</h6>
                                            @foreach($movie->actors as $actor)
                                                <div class="d-flex align-items-center mb-2">
                                                    @if($actor->photo)
                                                        <img src="{{ asset('storage/' . $actor->photo) }}"
                                                            class="rounded-circle me-2"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            alt="{{ $actor->{'name_' . app()->getLocale()} }}">
                                                    @endif
                                                    <span class="text-muted">{{ $actor->{'name_' . app()->getLocale()} }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Composers -->
                            @if($movie->composers->count() > 0)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-music-note-beamed text-primary me-2 mt-1"></i>
                                        <div>
                                            <h6 class="mb-2">{{ __('Composers') }}</h6>
                                            @foreach($movie->composers as $composer)
                                                <div class="d-flex align-items-center mb-2">
                                                    @if($composer->photo)
                                                        <img src="{{ asset('storage/' . $composer->photo) }}"
                                                            class="rounded-circle me-2"
                                                            style="width: 40px; height: 40px; object-fit: cover;"
                                                            alt="{{ $composer->{'name_' . app()->getLocale()} }}">
                                                    @endif
                                                    <span class="text-muted">{{ $composer->{'name_' . app()->getLocale()} }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- YouTube Trailer Section -->
        @if($movie->youtube_video_id && $movie->can_show_video)
            <div class="mb-5">
                <h3 class="mb-4">
                    <i class="bi bi-play-circle-fill me-2 text-primary"></i>{{ __('Trailer') }}
                </h3>
                <div class="ratio ratio-16x9 shadow-lg rounded overflow-hidden">
                    <iframe
                        src="https://www.youtube.com/embed/{{ $movie->youtube_video_id }}"
                        title="Movie Trailer"
                        allowfullscreen
                        class="rounded">
                    </iframe>
                </div>
            </div>
        @endif

        <!-- Screenshots Section -->
        @if($movie->screenshots->count() > 0)
            <div class="mb-5">
                <h3 class="mb-4">
                    <i class="bi bi-images me-2 text-primary"></i>{{ __('Screenshots') }}
                </h3>
                <div class="row g-3">
                    @foreach($movie->screenshots as $screenshot)
                        <div class="col-md-4 col-sm-6">
                            <div class="screenshot-item">
                                <img src="{{ asset('storage/' . $screenshot->path) }}"
                                     class="img-fluid rounded shadow-sm"
                                     alt="Screenshot"
                                     data-bs-toggle="modal"
                                     data-bs-target="#screenshotModal{{ $screenshot->id }}"
                                     style="cursor: pointer; transition: transform 0.2s;"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>

                            <!-- Modal for Full Image -->
                            <div class="modal fade" id="screenshotModal{{ $screenshot->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content bg-transparent border-0">
                                        <div class="modal-body p-0">
                                            <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>
                                            <img src="{{ asset('storage/' . $screenshot->path) }}"
                                                 class="img-fluid rounded"
                                                 alt="Screenshot">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .screenshot-item img:hover {
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
    </style>
</x-layout>
