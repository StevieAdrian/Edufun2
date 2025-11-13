<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class PopularController extends Controller
{
    //
    public function pageCount($id = 1) {
        $perPage = 3;
        $temp = $id;

        $articles = Article::orderBy('view_count', 'desc')
                        ->skip(($temp - 1) * $perPage)
                        ->take($perPage)
                        ->with(['writer', 'category'])
                        ->get();

        $totalArticles = Article::count();
        // dd($totalArticles);

        $totalPage = ceil($totalArticles / $perPage);


        return view('popular.index', compact('articles', 'totalPage'));

        // select * from article order by view_count desc
    }
}
