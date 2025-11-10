<?php
/**
 * Componente reutilizável para títulos de seção.
 *
 * @var string $caption
 * @var string $title
 * @var string $sub
 * @var string $bg
 * @var string $text
 */
?>
<div class="title-section <?= ($bg === 'white') ? 'bg-white' : 'bg-dark' ?>">
    <span class="caption">
        <?= htmlspecialchars($caption, ENT_QUOTES, 'UTF-8') ?>
    </span>
    <h2>
        <span><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></span>
        <?= htmlspecialchars($sub, ENT_QUOTES, 'UTF-8'); ?>
    </h2>

    <?php if (!empty($text)): ?>
        <p><?= htmlspecialchars($text, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
</div>

