<x-admin-layout title="People">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>People</h1>
        <a href="{{ route('admin.people.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Person
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Name (UA)</th>
                        <th>Type</th>
                        <th>Tags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($people as $person)
                    <tr>
                        <td>
                            @if($person->photo)
                                <img src="{{ asset('storage/' . $person->photo) }}"
                                     class="rounded-circle"
                                     style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 50px; height: 50px;">
                                    <i class="bi bi-person text-white"></i>
                                </div>
                            @endif
                        </td>
                        <td>{{ $person->name_uk }}</td>
                        <td>
                            <span class="badge bg-info">{{ ucfirst($person->type) }}</span>
                        </td>
                        <td>
                            @foreach($person->tags as $tag)
                                <span class="badge bg-light text-dark">{{ $tag->name_uk }}</span>
                            @endforeach
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('admin.people.edit', $person) }}" class="btn btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.people.destroy', $person) }}" method="POST" onsubmit="return confirm('Delete?')">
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
                        <td colspan="5" class="text-center text-muted">No people</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $people->links() }}
    </div>
</x-admin-layout>
