<?php foreach (Flash::all() as $f): ?>
    <p class="flash flash-<?= htmlspecialchars($f['type']) ?>"><?= htmlspecialchars($f['message']) ?></p>
<?php endforeach; ?>