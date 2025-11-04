<x-admin-layout title="Tags">
    <h1 class="mb-4">Tags</h1>

    <div class="card mb-4">
        <div class="card-header">Add New Tag</div>
        <div class="card-body">
            <form action="{{ route('admin.tags.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-5">
                        <input type="text"
                               name="name_uk"
                               class="form-control @error('name_uk') is-invalid @enderror"
                               placeholder="Name (UA)"
                               value="{{ old('name_uk') }}"
                               required>
                        @error('name_uk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-5">
                        <input type="text"
                               name="name_en"
                               class="form-control @error('name_en') is-invalid @enderror"
                               placeholder="Name (EN)"
                               value="{{ old('name_en') }}"
                               required>
                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle"></i> Add
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name (UA)</th>
                        <th>Name (EN)</th>
                        <th>Slug</th>
                        <th>Usage Count</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tags as $tag)
                    <tr>
                        <td>{{ $tag->name_uk }}</td>
                        <td>{{ $tag->name_en }}</td>
                        <td><code>{{ $tag->slug }}</code></td>
                        <td>
                            <span class="badge bg-info">
                                {{ $tag->movies_count + $tag->people_count }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" onsubmit="return confirm('Delete this tag?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No tags</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tags->links() }}
    </div>
</x-admin-layout>
