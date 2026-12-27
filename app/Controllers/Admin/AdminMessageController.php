<?php

class AdminMessageController
{
    public function index(): void
    {
        View::render('admin/messages/index', [
            'title'    => 'Messages',
            'messages' => Message::all(),
        ], 'layout_admin');
    }

    public function delete(): void
    {
        Csrf::check('/admin/messages');

        $id      = Request::postId();
        $message = $id ? Message::find($id) : null;

        if ($message === null) {
            View::notFound();
            return;
        }

        Message::delete($id);

        AdminLog::write('delete', 'message', $id, $message['email']);
        Flash::redirect('/admin/messages', 'success', 'Message deleted.');
    }
}
