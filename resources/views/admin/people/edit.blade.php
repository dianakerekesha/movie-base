<x-admin-layout title="Edit Person">
    <h1 class="mb-4">Edit Person</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.people.update', $person) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="director" {{ $person->type === 'director' ? 'selected' : '' }}>Director</option>
                        <option value="screenwriter" {{ $person->type === 'screenwriter' ? 'selected' : '' }}>Screenwriter</option>
                        <option value="actor" {{ $person->type === 'actor' ? 'selected' : '' }}>Actor</option>
                        <option value="composer" {{ $person->type === 'composer' ? 'selected' : '' }}>Composer</option>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name (UA) *</label>
                        <input type="text"
                               name="name_uk"
                               class="form-control @error('name_uk') is-invalid @enderror"
                               value="{{ old('name_uk', $person->name_uk) }}"
                               required>
                        @error('name_uk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Name (EN) *</label>
                        <input type="text"
                               name="name_en"
                               class="form-control @error('name_en') is-invalid @enderror"
                               value="{{ old('name_en', $person->name_en) }}"
                               required>
                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo</label>

                    @if($person->photo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $person->photo) }}"
                                 class="img-thumbnail"
                                 style="max-width: 150px;">
                        </div>
                    @endif

                    <input type="file"
                           name="photo"
                           class="form-control @error('photo') is-invalid @enderror"
                           accept="image/*">
                    <small class="text-muted">Leave empty to keep current photo</small>
                    @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tags</label>
                    <select name="tags[]" class="form-select" multiple size="6">
                        @foreach($tags as $tag)
                            <option value="{{ $tag->id }}"
                                {{ $person->tags->contains($tag->id) ? 'selected' : '' }}>
                                {{ $tag->name_uk }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Hold Ctrl/Cmd to select multiple</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.people.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
