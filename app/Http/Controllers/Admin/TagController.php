<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTagRequest;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::withCount(['movies', 'people'])
                   ->orderBy('created_at', 'desc')
                   ->paginate(20);

        return view('admin.tags.index', compact('tags'));
    }

    public function store(StoreTagRequest $request)
    {
        Tag::create($request->validated());

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag created successfully');
    }

    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect()
            ->route('admin.tags.index')
            ->with('success', 'Tag deleted successfully');
    }

    // API endpoints (optional)
    public function apiIndex()
    {
        return response()->json(Tag::orderBy('name_uk')->get());
    }

    public function apiStore(StoreTagRequest $request)
    {
        $tag = Tag::create($request->validated());

        return response()->json($tag, 201);
    }
}
