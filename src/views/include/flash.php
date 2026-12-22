<?php foreach (['success', 'error'] as $kind): ?>
    <?php if (isset($_SESSION[$kind])): ?>
        <p class="<?= $kind ?>"><?= e($_SESSION[$kind]) ?></p>
        <?php unset($_SESSION[$kind]); ?>
    <?php endif; ?>
<?php endforeach; ?>
