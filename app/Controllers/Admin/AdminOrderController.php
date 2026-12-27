<?php

class AdminOrderController
{
    public function index(): void
    {
        $status = Request::get('status');
        $status = isset(Order::STATUSES[$status]) ? $status : '';

        View::render('admin/orders/index', [
            'title'  => 'Orders',
            'orders' => Order::search($status),
            'status' => $status,
        ], 'layout_admin');
    }

    public function show(): void
    {
        $id    = Request::getId();
        $order = $id ? Order::find($id) : null;

        if ($order === null) {
            View::notFound();
            return;
        }

        View::render('admin/orders/show', [
            'title' => 'Order #' . $id,
            'order' => $order,
            'items' => Order::items($id),
        ], 'layout_admin');
    }

    public function changeStatus(): void
    {
        Csrf::check('/admin/orders');

        $id     = Request::postId();
        $status = Request::post('status');

        if ($id === null || !isset(Order::STATUSES[$status])) {
            Flash::redirect('/admin/orders', 'error', 'Invalid request.');
        }

        $error = Order::changeStatus($id, $status);

        if ($error) {
            Flash::redirect('/admin/orders/view?id=' . $id, 'error', $error);
        }

        AdminLog::write('change_status', 'order', $id, "status -> $status");
        Flash::redirect('/admin/orders/view?id=' . $id, 'success', 'Order status updated.');
    }
}
