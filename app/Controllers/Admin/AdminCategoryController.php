<?php

class AdminCategoryController
{
    public function index(): void
    {
        View::render('admin/categories/index', [
            'title'      => 'Categories',
            'categories' => Category::allWithCount(),
        ], 'layout_admin');
    }

    public function form(): void
    {
        $id       = Request::getId();
        $category = $id ? Category::find($id) : [];

        if ($category === null) {
            View::notFound();
            return;
        }

        $this->showForm($category);
    }

    public function save(): void
    {
        Csrf::check('/admin/categories');

        $id       = Request::postId();
        $category = $id ? Category::find($id) : [];

        if ($category === null) {
            View::notFound();
            return;
        }

        $name = Request::post('name');
        $slug = Slug::make($name);

        $errors = Validator::validate(['name' => $name], ['name' => ['required', 'min:2', 'max:100']]);

        if (!$errors && $slug === '') {
            $errors['name'] = 'Use latin letters or digits.';
        }

        if (!$errors && Category::exists($name, $slug, (int) $id)) {
            $errors['name'] = 'This category already exists.';
        }

        if ($errors) {
            $this->showForm($category, $errors, ['name' => $name]);
            return;
        }

        $isNew = $id === null;

        if ($isNew) {
            $id = Category::create($name, $slug);
        } else {
            Category::update($id, $name, $slug);
        }

        AdminLog::write($isNew ? 'create' : 'update', 'category', $id, $name);
        Flash::redirect('/admin/categories', 'success', 'Category saved.');
    }

    public function delete(): void
    {
        Csrf::check('/admin/categories');

        $id       = Request::postId();
        $category = $id ? Category::find($id) : null;

        if ($category === null) {
            View::notFound();
            return;
        }

        $count = Category::productCount($id);

        if ($count > 0) {
            Flash::redirect('/admin/categories', 'error', "Cannot delete: $count products use this category.");
        }

        Category::delete($id);

        AdminLog::write('delete', 'category', $id, $category['name']);
        Flash::redirect('/admin/categories', 'success', 'Category deleted.');
    }

    private function showForm(array $category, array $errors = [], ?array $old = null): void
    {
        View::render('admin/categories/form', [
            'title'    => $category ? 'Edit category' : 'New category',
            'category' => $category,
            'values'   => $old ?? $category,
            'errors'   => $errors,
        ], 'layout_admin');
    }
}