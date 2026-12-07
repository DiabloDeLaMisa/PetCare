<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ArticleController extends Controller
{
    // Список статей (видят все)
    public function index()
    {
        $articles = Article::latest()->get();
        return view('articles.index', compact('articles'));
    }

    // Просмотр одной статьи (видят все)
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // Форма создания (только админ)
    public function create()
    {
        // Проверка на админа (если не админ - 403)
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }
        
        return view('articles.create');
    }

    // Сохранение (только админ)
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $request->user()->articles()->create($validated);

        return redirect()->route('articles.index')->with('success', 'Статья опубликована!');
    }
 public function edit(Article $article){abort_unless(auth()->user()->role==='admin',403);return view('articles.edit',compact('article'));}
 public function update(Request $request,Article $article){abort_unless(auth()->user()->role==='admin',403);$article->update($request->validate(['title'=>'required|string|max:255','content'=>'required|string']));return redirect()->route('articles.show',$article)->with('success','Статья обновлена');}
 public function destroy(Article $article){abort_unless(auth()->user()->role==='admin',403);$article->delete();return redirect()->route('articles.index')->with('success','Статья удалена');}
}