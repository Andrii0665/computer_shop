<h1>Users</h1>

<form method="get" action="<?= htmlspecialchars($base) ?>/admin/users">
    <label for="username">Username</label>
    <input id="username" name="username" value="<?= htmlspecialchars($filters['username']) ?>">

    <label for="email">Email</label>
    <input id="email" name="email" value="<?= htmlspecialchars($filters['email']) ?>">

    <label for="role">Role</label>
    <select id="role" name="role">
        <option value="">All roles</option>
        <option value="user"  <?= $filters['role'] === 'user'  ? 'selected' : '' ?>>user</option>
        <option value="admin" <?= $filters['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
    </select>

    <button type="submit">Filter</button>
    <a href="<?= htmlspecialchars($base) ?>/admin/users">Reset</a>
</form>

<?php if (empty($users)): ?>
    <p>No users found.</p>
<?php else: ?>
    <table>
        <tr>
            <th>ID</th><th>Username</th><th>Email</th><th>Role</th>
            <th>Blocked</th><th>Created At</th><th>Actions</th>
        </tr>

        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
                <td><?= $u['is_blocked'] ? 'Yes' : 'No' ?></td>
                <td><?= htmlspecialchars($u['created_at']) ?></td>
                <td>
                    <?php if ((int) $u['id'] === $currentId): ?>
                        (you)
                    <?php else: ?>
                        <form method="post" action="<?= htmlspecialchars($base) ?>/admin/users/role">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <select name="role">
                                <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>user</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                            </select>
                            <button type="submit">Save</button>
                        </form>

                        <form method="post" action="<?= htmlspecialchars($base) ?>/admin/users/block">
                            <?= Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <input type="hidden" name="blocked" value="<?= $u['is_blocked'] ? '0' : '1' ?>">
                            <button type="submit"><?= $u['is_blocked'] ? 'Unblock' : 'Block' ?></button>
                        </form>

                        <?php if ($u['role'] === 'user'): ?>
                            <form method="post" action="<?= htmlspecialchars($base) ?>/admin/users/delete"
                                  onsubmit="return confirm('Delete this user?')">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>