<?php
/**
 * Web-only toolbar, hidden when printing.
 * Section links are shown on small screens only.
 *
 * @var string $lang
 */
$labels = [
    'fr' => [
        'profile' => 'Profil',
        'skills' => 'Compétences',
        'experiences' => 'Expériences',
        'print' => 'Imprimer',
    ],
    'en' => [
        'profile' => 'Profile',
        'skills' => 'Skills',
        'experiences' => 'Experience',
        'print' => 'Print',
    ],
][$lang];
?>
<nav class="toolbar">
    <div class="toolbar-tabs">
        <a href="#profile" class="toolbar-tab"><?= $labels['profile'] ?></a>
        <a href="#skills" class="toolbar-tab"><?= $labels['skills'] ?></a>
        <a href="#experiences" class="toolbar-tab"><?= $labels['experiences'] ?></a>
    </div>
    <button type="button" class="toolbar-button" onclick="window.print()" aria-label="<?= $labels['print'] ?>" title="<?= $labels['print'] ?>">
        <span class="toolbar-icon"><?php $this->render('icons/printer') ?></span>
        <span class="toolbar-label"><?= $labels['print'] ?></span>
    </button>
</nav>
<script src="/assets/toolbar.js" defer></script>
