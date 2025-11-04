<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMovieRequest;
use App\Http\Requests\UpdateMovieRequest;
use App\Models\Movie;
use App\Models\Person;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with(['tags'])
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);

        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name_uk')->get();
        $directors = Person::directors()->orderBy('name_uk')->get();
        $screenwriters = Person::ofType('screenwriter')->orderBy('name_uk')->get();
        $actors = Person::actors()->orderBy('name_uk')->get();
        $composers = Person::ofType('composer')->orderBy('name_uk')->get();

        return view('admin.movies.create', compact('tags', 'directors', 'screenwriters', 'actors', 'composers'));
    }

    public function store(StoreMovieRequest $request)
    {
        $data = $request->validated();

        // Handle poster upload
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        // Create movie
        $movie = Movie::create($data);

        // Handle screenshots upload
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $path = $screenshot->store('screenshots', 'public');
                $movie->screenshots()->create(['path' => $path]);
            }
        }

        // Attach tags
        if ($request->has('tags')) {
            $movie->tags()->attach($request->tags);
        }

        // Attach people with roles
        $this->attachPeople($movie, $request);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie created successfully');
    }

    public function edit(Movie $movie)
    {
        $movie->load(['tags', 'people', 'screenshots']);

        $tags = Tag::orderBy('name_uk')->get();
        $directors = Person::directors()->orderBy('name_uk')->get();
        $screenwriters = Person::ofType('screenwriter')->orderBy('name_uk')->get();
        $actors = Person::actors()->orderBy('name_uk')->get();
        $composers = Person::ofType('composer')->orderBy('name_uk')->get();

        return view('admin.movies.edit', compact('movie', 'tags', 'directors', 'screenwriters', 'actors', 'composers'));
    }

    public function update(UpdateMovieRequest $request, Movie $movie)
    {
        $data = $request->validated();

        // Handle poster upload
        if ($request->hasFile('poster')) {
            if ($movie->poster) {
                Storage::disk('public')->delete($movie->poster);
            }
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        $movie->update($data);

        // Handle screenshots upload
        if ($request->hasFile('screenshots')) {
            foreach ($request->file('screenshots') as $screenshot) {
                $path = $screenshot->store('screenshots', 'public');
                $movie->screenshots()->create(['path' => $path]);
            }
        }

        // Sync tags
        if ($request->has('tags')) {
            $movie->tags()->sync($request->tags);
        } else {
            $movie->tags()->detach();
        }

        // Sync people with roles
        $movie->people()->detach();
        $this->attachPeople($movie, $request);

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie updated successfully');
    }

    public function destroy(Movie $movie)
    {
        // Delete poster
        if ($movie->poster) {
            Storage::disk('public')->delete($movie->poster);
        }

        // Delete screenshots
        foreach ($movie->screenshots as $screenshot) {
            Storage::disk('public')->delete($screenshot->path);
        }

        $movie->delete();

        return redirect()
            ->route('admin.movies.index')
            ->with('success', 'Movie deleted successfully');
    }

    private function attachPeople(Movie $movie, $request)
    {
        if ($request->has('directors')) {
            foreach ($request->directors as $directorId) {
                $movie->people()->attach($directorId, ['role' => 'director']);
            }
        }

        if ($request->has('screenwriters')) {
            foreach ($request->screenwriters as $writerId) {
                $movie->people()->attach($writerId, ['role' => 'screenwriter']);
            }
        }

        if ($request->has('actors')) {
            foreach ($request->actors as $actorId) {
                $movie->people()->attach($actorId, ['role' => 'actor']);
            }
        }

        if ($request->has('composers')) {
            foreach ($request->composers as $composerId) {
                $movie->people()->attach($composerId, ['role' => 'composer']);
            }
        }
    }
}
