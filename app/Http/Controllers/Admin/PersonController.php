<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePersonRequest;
use App\Http\Requests\UpdatePersonRequest;
use App\Models\Person;
use App\Models\Tag;
use Illuminate\Support\Facades\Storage;

class PersonController extends Controller
{
    public function index()
    {
        $people = Person::with(['tags'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);

        return view('admin.people.index', compact('people'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name_uk')->get();
        $types = ['director', 'screenwriter', 'actor', 'composer'];

        return view('admin.people.create', compact('tags', 'types'));
    }

    public function store(StorePersonRequest $request)
    {
        $data = $request->validated();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('people', 'public');
        }

        $person = Person::create($data);

        // Attach tags
        if ($request->has('tags') && is_array($request->tags)) {
            $person->tags()->attach($request->tags);
        }

        return redirect()
            ->route('admin.people.index')
            ->with('success', 'Person created successfully');
    }

    public function edit(Person $person)
    {
        $person->load(['tags']);
        $tags = Tag::orderBy('name_uk')->get();
        $types = ['director', 'screenwriter', 'actor', 'composer'];

        return view('admin.people.edit', compact('person', 'tags', 'types'));
    }

    public function update(UpdatePersonRequest $request, Person $person)
    {
        $data = $request->validated();

        // Handle photo upload
        if ($request->hasFile('photo')) {
            if ($person->photo) {
                Storage::disk('public')->delete($person->photo);
            }
            $data['photo'] = $request->file('photo')->store('people', 'public');
        }

        $person->update($data);

        // Sync tags
        if ($request->has('tags')) {
            $person->tags()->sync($request->tags);
        } else {
            $person->tags()->detach();
        }

        return redirect()
            ->route('admin.people.index')
            ->with('success', 'Person updated successfully');
    }

    public function destroy(Person $person)
    {
        if ($person->photo) {
            Storage::disk('public')->delete($person->photo);
        }

        $person->delete();

        return redirect()
            ->route('admin.people.index')
            ->with('success', 'Person deleted successfully');
    }
}
