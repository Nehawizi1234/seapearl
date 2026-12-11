<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Single page — list + modals.
     */
    public function index()
    {
        $pages = Page::withCount('sections')
            ->orderBy('sort_order')
            ->get();

        return view('backend.pages.pages.index', compact('pages'));
    }

    /**
     * Load content editor for a page (AJAX — modal ke andar dikhega).
     */
    public function editContent(Page $page)
    {
        $page->load('sections.fields');

        return response()->json([
            'page' => [
                'id'   => $page->id,
                'name' => $page->name,
                'slug' => $page->slug,
            ],
            'sections' => $page->sections->map(function ($s) {
                return [
                    'id'     => $s->id,
                    'key'    => $s->key,
                    'name'   => $s->name,
                    'fields' => $s->fields->map(function ($f) {
                        return [
                            'id'            => $f->id,
                            'key'           => $f->key,
                            'label'         => $f->label,
                            'type'          => $f->type,
                            'value'         => $f->value,
                            'default_value' => $f->default_value,
                        ];
                    }),
                ];
            }),
        ]);
    }

    /**
     * Store new page.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|unique:pages,slug|alpha_dash',
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        Page::create($data);

        return redirect()->route('backend.pages.index')
            ->with('success', 'Page created successfully.');
    }

    /**
     * Update existing page (meta info).
     */
    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:255',
            'slug'             => 'required|string|max:255|alpha_dash|unique:pages,slug,' . $page->id,
            'meta_title'       => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        $page->update($data);

        return redirect()->route('backend.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    /**
     * Delete page.
     */
    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('backend.pages.index')
            ->with('success', 'Page deleted successfully.');
    }

    /**
     * Save content — sections + fields (from content editor modal).
     */
    public function saveContent(Request $request, Page $page)
    {
        $page->load('sections.fields');

        foreach ($page->sections as $section) {
            foreach ($section->fields as $field) {
                // Image upload
                if ($field->type === 'image' && $request->hasFile("fields.{$field->id}")) {
                    $request->validate([
                        "fields.{$field->id}" => 'image|mimes:png,jpg,jpeg,webp,svg|max:4096',
                    ]);

                    $path = $request->file("fields.{$field->id}")
                        ->store('uploads/pages/' . $page->slug, 'public');

                    $field->update(['value' => $path]);
                    continue;
                }

                // Text fields
                if ($request->has("fields.{$field->id}")) {
                    $field->update(['value' => $request->input("fields.{$field->id}")]);
                }
            }
        }

        return redirect()->route('backend.pages.index')
            ->with('success', 'Content saved successfully.');
    }
}
