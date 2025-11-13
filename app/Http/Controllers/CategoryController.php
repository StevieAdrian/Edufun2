<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function getCategory($id){
        $articles = Article::where('category_id', $id)->with('writer')->get();

        $category = Category::findOrFail($id);

        return view('category.index', compact('articles', 'category'));
    }
}
