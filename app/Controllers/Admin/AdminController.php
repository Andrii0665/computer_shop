<?php

class AdminController
{
    public function index(): void
    {
        View::render('admin/dashboard', [
            'title' => 'Admin panel',
            'user'  => Auth::user(),
        ], 'layout_admin');
    }
}