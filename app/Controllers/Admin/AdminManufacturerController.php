<?php

class AdminManufacturerController
{
    public function index(): void
    {
        View::render('admin/manufacturers/index', [
            'title'         => 'Manufacturers',
            'manufacturers' => Manufacturer::allWithCount(),
        ], 'layout_admin');
    }

    public function form(): void
    {
        $id           = Request::getId();
        $manufacturer = $id ? Manufacturer::find($id) : [];

        if ($manufacturer === null) {
            View::notFound();
            return;
        }

        $this->showForm($manufacturer);
    }

    public function save(): void
    {
        Csrf::check('/admin/manufacturers');

        $id           = Request::postId();
        $manufacturer = $id ? Manufacturer::find($id) : [];

        if ($manufacturer === null) {
            View::notFound();
            return;
        }

        $values = ['name' => Request::post('name'), 'country' => Request::post('country')];

        $errors = Validator::validate($values, [
            'name'    => ['required', 'min:2', 'max:100'],
            'country' => ['max:60'],
        ]);

        if (!$errors && Manufacturer::exists($values['name'], (int) $id)) {
            $errors['name'] = 'This manufacturer already exists.';
        }

        if ($errors) {
            $this->showForm($manufacturer, $errors, $values);
            return;
        }

        $country = $values['country'] !== '' ? $values['country'] : null;
        $isNew   = $id === null;

        if ($isNew) {
            $id = Manufacturer::create($values['name'], $country);
        } else {
            Manufacturer::update($id, $values['name'], $country);
        }

        AdminLog::write($isNew ? 'create' : 'update', 'manufacturer', $id, $values['name']);
        Flash::redirect('/admin/manufacturers', 'success', 'Manufacturer saved.');
    }

    public function delete(): void
    {
        Csrf::check('/admin/manufacturers');

        $id           = Request::postId();
        $manufacturer = $id ? Manufacturer::find($id) : null;

        if ($manufacturer === null) {
            View::notFound();
            return;
        }

        $count = Manufacturer::productCount($id);

        if ($count > 0) {
            Flash::redirect('/admin/manufacturers', 'error', "Cannot delete: $count products use this manufacturer.");
        }

        Manufacturer::delete($id);

        AdminLog::write('delete', 'manufacturer', $id, $manufacturer['name']);
        Flash::redirect('/admin/manufacturers', 'success', 'Manufacturer deleted.');
    }

    private function showForm(array $manufacturer, array $errors = [], ?array $old = null): void
    {
        View::render('admin/manufacturers/form', [
            'title'        => $manufacturer ? 'Edit manufacturer' : 'New manufacturer',
            'manufacturer' => $manufacturer,
            'values'       => $old ?? $manufacturer,
            'errors'       => $errors,
        ], 'layout_admin');
    }
}