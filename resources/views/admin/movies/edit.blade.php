<x-admin-layout title="Edit Movie">
    <h1 class="mb-4">Edit Movie</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title (UA) *</label>
                        <input type="text" name="title_uk" class="form-control @error('title_uk') is-invalid @enderror" value="{{ old('title_uk', $movie->title_uk) }}" required>
                        @error('title_uk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title (EN) *</label>
                        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en', $movie->title_en) }}" required>
                        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Description (UA)</label>
                        <textarea name="description_uk" class="form-control" rows="4">{{ old('description_uk', $movie->description_uk) }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Description (EN)</label>
                        <textarea name="description_en" class="form-control" rows="4">{{ old('description_en', $movie->description_en) }}</textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="show" {{ $movie->status === 'show' ? 'selected' : '' }}>Show</option>
                            <option value="hide" {{ $movie->status === 'hide' ? 'selected' : '' }}>Hide</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Release Year</label>
                        <input type="number" name="release_year" class="form-control" value="{{ old('release_year', $movie->release_year) }}" min="1900" max="2100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">YouTube Video ID</label>
                        <input type="text" name="youtube_video_id" class="form-control" value="{{ old('youtube_video_id', $movie->youtube_video_id) }}">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">View Start Date</label>
                        <input type="datetime-local" name="view_start_at" class="form-control" value="{{ old('view_start_at', $movie->view_start_at?->format('Y-m-d\TH:i')) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">View End Date</label>
                        <input type="datetime-local" name="view_end_at" class="form-control" value="{{ old('view_end_at', $movie->view_end_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poster</label>
                    @if($movie->poster)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $movie->poster) }}" class="img-thumbnail" style="max-width: 200px;">
                        </div>
                    @endif
                    <input type="file" name="poster" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current poster</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Add Screenshots</label>
                    <input type="file" name="screenshots[]" class="form-control" accept="image/*" multiple>

                    @if($movie->screenshots->count() > 0)
                        <div class="mt-3">
                            <strong>Current Screenshots:</strong>
                            <div class="row mt-2">
                                @foreach($movie->screenshots as $screenshot)
                                    <div class="col-md-2 mb-2">
                                        <img src="{{ asset('storage/' . $screenshot->path) }}" class="img-thumbnail">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-select" multiple size="5">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}" {{ $movie->tags->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name_uk }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Directors</label>
                        <select name="directors[]" class="form-select" multiple size="4">
                            @foreach($directors as $director)
                                <option value="{{ $director->id }}" {{ $movie->directors->contains($director->id) ? 'selected' : '' }}>
                                    {{ $director->name_uk }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Actors</label>
                        <select name="actors[]" class="form-select" multiple size="4">
                            @foreach($actors as $actor)
                                <option value="{{ $actor->id }}" {{ $movie->actors->contains($actor->id) ? 'selected' : '' }}>
                                    {{ $actor->name_uk }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
