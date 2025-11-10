<?php
$links_header = [
        ['title' => 'O Residencial', 'path' => '#residencial'],
        ['title' => 'Lazer', 'path' => '#lazer'],
        ['title' => 'Diferenciais', 'path' => '#diferenciais'],
        ['title' => 'Implatanção', 'path' => '#implantacao'],
        ['title' => 'Localização', 'path' => '#localizacao'],
        ['title' => 'Sobre nós', 'path' => '#sobre'],
];
?>

<ul class="menu links-header" role="menubar">
    <?php foreach ($links_header as $link) : ?>
        <li role="none">
            <a class="link" href="<?= htmlspecialchars($link['path']) ?>" role="menuitem">
                <?= htmlspecialchars($link['title']) ?>
            </a>
        </li>
    <?php endforeach; ?>
</ul>
