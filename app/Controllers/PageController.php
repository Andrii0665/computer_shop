<?php
class PageController
{

    private array $routes = [];
    public function home(): void
    {
        View::render('pages/home', ['title' => 'Home']);
    }

    public function gallery(): void
    {
        View::render('pages/gallery', ['title' => 'Gallery']);
    }

    public function promotions(): void
    {
        View::render('pages/promotions', ['title' => 'Promotions']);
    }

    public function catalog(): void
    {
        View::render('pages/catalog', ['title' => 'Catalog']);
    }
}