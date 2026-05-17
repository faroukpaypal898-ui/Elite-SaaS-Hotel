<?php

namespace App\Http\Controllers\Admin\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBaseArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KnowledgeBaseController extends Controller
{
    public function index(Request $request)
    {
        $articles = KnowledgeBaseArticle::search($request->search)
            ->latest()
            ->paginate(15);
        return view('admin.superadmin.knowledge-base.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.superadmin.knowledge-base.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|string|max:100',
        ]);

        KnowledgeBaseArticle::create([
            'title'        => $request->title,
            'slug'         => Str::slug($request->title),
            'content'      => $request->content,
            'category'     => $request->category,
            'sort_order'   => $request->sort_order ?? 0,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('superadmin.knowledge-base.index')->with('success', 'Article published successfully.');
    }

    public function edit(KnowledgeBaseArticle $knowledgeBase)
    {
        $article = $knowledgeBase;
        return view('admin.superadmin.knowledge-base.edit', compact('article'));
    }

    public function update(Request $request, KnowledgeBaseArticle $knowledgeBase)
    {
        $request->validate([
            'title'    => 'required|string|max:255',
            'content'  => 'required|string',
            'category' => 'required|string|max:100',
        ]);

        $knowledgeBase->update([
            'title'        => $request->title,
            'slug'         => Str::slug($request->title),
            'content'      => $request->content,
            'category'     => $request->category,
            'sort_order'   => $request->sort_order ?? 0,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('superadmin.knowledge-base.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(KnowledgeBaseArticle $knowledgeBase)
    {
        $knowledgeBase->delete();
        return redirect()->route('superadmin.knowledge-base.index')->with('success', 'Article deleted.');
    }
}
