<x-admin-layout title="Create Person">
    <h1 class="mb-4">Create Person</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.people.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Select type...</option>
                        <option value="director" {{ old('type') === 'director' ? 'selected' : '' }}>Director</option>
                        <option value="screenwriter" {{ old('type') === 'screenwriter' ? 'selected' : '' }}>Screenwriter</option>
                        <option value="actor" {{ old('type') === 'actor' ? 'selected' : '' }}>Actor</option>
                        <option value="composer" {{ old('type') === 'composer' ? 'selected' : '' }}>Composer</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name (UA) *</label>
                        <input type="text"
                               name="name_uk"
                               class="form-control @error('name_uk') is-invalid @enderror"
                               value="{{ old('name_uk') }}"
                               required>
                        @error('name_uk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name (EN) *</label>
                        <input type="text"
                               name="name_en"
                               class="form-control @error('name_en') is-invalid @enderror"
                               value="{{ old('name_en') }}"
                               required>
                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo</label>
                    <input type="file"
                           name="photo"
                           class="form-control @error('photo') is-invalid @enderror"
                           accept="image/*">
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-select" multiple size="6">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}"
                                {{ collect(old('tags'))->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name_uk }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.people.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
