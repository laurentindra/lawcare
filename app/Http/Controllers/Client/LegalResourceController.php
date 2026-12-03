<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\LegalArticle;
use App\Models\SavedItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LegalResourceController extends Controller
{
    public function library(Request $request)
    {
        return $this->renderList($request, 'library');
    }

    public function news(Request $request)
    {
        return $this->renderList($request, 'news');
    }

    private function renderList(Request $request, string $type)
    {
        $query = LegalArticle::where('type', $type);

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('summary', 'like', "%{$q}%")->orWhere('reference_code', 'like', "%{$q}%"));
        }

        $articles = $query->latest('published_at')->get();
        $categories = LegalArticle::where('type', $type)->distinct()->pluck('category');

        $savedIds = Auth::check()
            ? SavedItem::where('user_id', Auth::id())->where('item_type', $type)->pluck('item_id')->toArray()
            : [];

        return view('client.resources.index', compact('articles', 'categories', 'type', 'savedIds'));
    }

    public function show(string $slug)
    {
        $article = LegalArticle::where('slug', $slug)->firstOrFail();

        $isSaved = Auth::check()
            ? SavedItem::where('user_id', Auth::id())->where('item_type', $article->type)->where('item_id', $article->id)->exists()
            : false;

        $related = LegalArticle::where('type', $article->type)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('client.resources.show', compact('article', 'isSaved', 'related'));
    }
}