<?php if (!empty($flashes)): ?>
    <div class="alerts container">
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= ($flash['type'] ?? '') === 'error' ? 'error' : 'success' ?>">
                <?= e($flash['message'] ?? '') ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
