<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KnowledgeBaseArticle;

class KnowledgeBaseController extends Controller
{
    public function index()
    {
        $articles = KnowledgeBaseArticle::published()->orderBy('sort_order')->orderBy('title')->get()->groupBy('category');
        return view('admin.knowledge-base.index', compact('articles'));
    }

    public function show(KnowledgeBaseArticle $article)
    {
        if (!$article->is_published) {
            abort(404);
        }
        return view('admin.knowledge-base.show', compact('article'));
    }
}
