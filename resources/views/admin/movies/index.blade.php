<x-admin-layout title="Movies">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Movies</h1>
        <a href="{{ route('admin.movies.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Movie
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Poster</th>
                        <th>Title (UA)</th>
                        <th>Year</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movies as $movie)
                    <tr>
                        <td>
                            @if($movie->poster)
                                <img src="{{ asset('storage/' . $movie->poster) }}" style="width: 50px; height: 75px; object-fit: cover;">
                            @else
                                <div class="bg-secondary" style="width: 50px; height: 75px;"></div>
                            @endif
                        </td>
                        <td>{{ $movie->title_uk }}</td>
                        <td>{{ $movie->release_year }}</td>
                        <td>
                            <span class="badge bg-{{ $movie->status === 'show' ? 'success' : 'secondary' }}">
                                {{ $movie->status }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.movies.edit', $movie) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Delete?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No movies</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $movies->links() }}
    </div>
</x-admin-layout>
