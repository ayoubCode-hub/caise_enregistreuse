<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with(['article', 'user'])->latest();

        if ($request->filled('article_id')) {
            $query->where('article_id', $request->integer('article_id'));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        $mouvements = $query->paginate(50)->withQueryString();
        $articles = \App\Models\Article::orderBy('nom')->get(['id', 'nom']);
        $types = StockMovement::select('type')->distinct()->pluck('type');

        return view('stock_movements.index', compact('mouvements', 'articles', 'types'));
    }
}
