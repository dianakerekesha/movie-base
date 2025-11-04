<x-admin-layout title="Create Movie">
    <h1 class="mb-4">Create Movie</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.movies.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title (UA) *</label>
                        <input type="text" name="title_uk" class="form-control @error('title_uk') is-invalid @enderror" value="{{ old('title_uk') }}" required>
                        @error('title_uk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title (EN) *</label>
                        <input type="text" name="title_en" class="form-control @error('title_en') is-invalid @enderror" value="{{ old('title_en') }}" required>
                        @error('title_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Description (UA)</label>
                        <textarea name="description_uk" class="form-control" rows="4">{{ old('description_uk') }}</textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Description (EN)</label>
                        <textarea name="description_en" class="form-control" rows="4">{{ old('description_en') }}</textarea>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="show">Show</option>
                            <option value="hide">Hide</option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label">Release Year</label>
                        <input type="number" name="release_year" class="form-control" value="{{ old('release_year') }}" min="1900" max="2100">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">YouTube Video ID</label>
                        <input type="text" name="youtube_video_id" class="form-control" value="{{ old('youtube_video_id') }}" placeholder="dQw4w9WgXcQ">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">View Start Date</label>
                        <input type="datetime-local" name="view_start_at" class="form-control" value="{{ old('view_start_at') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">View End Date</label>
                        <input type="datetime-local" name="view_end_at" class="form-control" value="{{ old('view_end_at') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Poster</label>
                    <input type="file" name="poster" class="form-control" accept="image/*">
                </div>

                <div class="mb-3">
                    <label class="form-label">Screenshots</label>
                    <input type="file" name="screenshots[]" class="form-control" accept="image/*" multiple>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-select" multiple size="5">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}">{{ $tag->name_uk }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Directors</label>
                        <select name="directors[]" class="form-select" multiple size="4">
                            @foreach($directors as $director)
                                <option value="{{ $director->id }}">{{ $director->name_uk }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Actors</label>
                        <select name="actors[]" class="form-select" multiple size="4">
                            @foreach($actors as $actor)
                                <option value="{{ $actor->id }}">{{ $actor->name_uk }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
