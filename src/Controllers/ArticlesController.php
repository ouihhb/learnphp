<?php

namespace App\Controllers;

use App\Models\Article;

class ArticlesController
{
    public function index(): void
    {
        view('articles/index', ['articles' => Article::all()]);
    }

    public function create(): void
    {
        view('articles/form', ['article' => new Article(), 'errors' => []]);
    }

    public function store(): void { $this->save(new Article()); }

    public function view(): void
    {
        view('articles/view', ['article' => $this->findArticle()]);
    }

    public function edit(): void
    {
        view('articles/form', ['article' => $this->findArticle(), 'errors' => []]);
    }

    public function update(): void { $this->save($this->findArticle()); }

    public function delete(): void
    {
        require_csrf();
        $this->findArticle()->delete();
        redirect('/admin/articles');
    }

    private function findArticle(): Article
    {
        return Article::find(request_id()) ?: abort_request(404, 'Article not found.');
    }

    private function save(Article $article): void
    {
        require_csrf();
        $article->title = trim(post_value('title'));
        $article->body = post_value('body');
        if ($article->title === '' || strlen($article->title) > 255) {
            http_response_code(422);
            view('articles/form', ['article' => $article, 'errors' => ['Enter a title between 1 and 255 bytes.']]);
            return;
        }
        $article->save();
        redirect('/admin/articles');
    }
}
