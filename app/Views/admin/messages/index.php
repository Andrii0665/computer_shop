<h1>Messages</h1>

<?php if (empty($messages)): ?>
    <p>No messages yet.</p>
<?php else: ?>
    <div class="admin-table-wrap">
        <table>
            <tr><th>Date</th><th>From</th><th>Product</th><th>Message</th><th>Actions</th></tr>

            <?php foreach ($messages as $m): ?>
                <tr>
                    <td class="nowrap"><?= htmlspecialchars($m['created_at']) ?></td>
                    <td>
                        <?= htmlspecialchars($m['name']) ?><br>
                        <a class="text-link" href="mailto:<?= htmlspecialchars($m['email']) ?>"><?= htmlspecialchars($m['email']) ?></a>
                    </td>
                    <td>
                        <?php if ($m['product_id'] !== null): ?>
                            <a class="text-link" href="<?= htmlspecialchars($base) ?>/admin/products/edit?id=<?= (int) $m['product_id'] ?>"><?= htmlspecialchars($m['product']) ?></a>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="message-text"><?= nl2br(htmlspecialchars($m['message'])) ?></td>
                    <td>
                        <form method="post" action="<?= htmlspecialchars($base) ?>/admin/messages/delete"
                              onsubmit="return confirm('Delete this message?')">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
<?php endif; ?>
