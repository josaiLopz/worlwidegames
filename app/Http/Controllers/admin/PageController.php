<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
public function show($slug)
{
    $page = Page::where('slug', $slug)
        ->where('is_active', true)
        ->with(['contentBlocks' => function($q) {
            $q->where('is_active', true)->orderBy('order');
        }])
        ->firstOrFail();

    $blocks = $page->contentBlocks;

    return view('pages.show', compact('page', 'blocks'));
}

public function index()
    {
        $pages = Page::orderBy('order')->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        Page::create($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Página creada');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:255',
            'route' => 'nullable|string|max:255',
            'order' => 'nullable|integer',
        ]);

        $page->update($request->all());

        return redirect()->route('admin.pages.index')->with('success', 'Página actualizada');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.pages.index')->with('success', 'Página eliminada');
    }
}
