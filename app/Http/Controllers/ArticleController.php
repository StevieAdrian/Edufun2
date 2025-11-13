<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    //
    public function getArticles() {
        $articles = Article::with('category', 'writer')->get();
        //where

        // dd($articles);
        // var_dump($articles);
        // die();

        return view('article.home', compact('articles'));
    }

    public function getOneArticle($id) {
        $article = Article::with('category', 'writer')->findOrFail($id);

        // dd($article);
        $article->view_count++;
        $article->update();

        return view('article.details', compact('article'));
    }

    // public function searchArticle($keyword) {
    //     dd('test');
    //     $articles = Article::where('title', 'like', "%{$keyword}%")->with('writer', 'category')->get();

    //     dd($articles);

    //     return view('article.search', compact('articles', 'keyword'));
    // }

    public function searchArticle() {
        $keyword = $_GET['keyword'] ?? ' ';
        // dd($keyword);

        $articles = Article::where('title', 'like', "%{$keyword}%")->with('writer', 'category')->get();

        dd($articles);

        return view('article.search', compact('articles', 'keyword'));
    }

}
