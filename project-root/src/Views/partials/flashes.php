<?php if ($flashes !== []): ?>
    <div class="flash-list" aria-live="polite">
        <?php foreach ($flashes as $flash): ?>
            <?php
            $type = ($flash['type'] ?? '') === 'success' ? 'success' : 'error';
            $message = (string) ($flash['message'] ?? '');
            ?>
            <div class="flash flash-<?= $type ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
                <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
