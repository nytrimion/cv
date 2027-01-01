<?php
/**
 * Web-only toolbar, hidden when printing.
 *
 * @var string $lang
 */
$labels = [
    'fr' => [
        'print' => 'Imprimer',
    ],
    'en' => [
        'print' => 'Print',
    ],
][$lang];
?>
<nav class="toolbar">
    <button type="button" class="toolbar-button" onclick="window.print()">
        <span class="toolbar-icon"><?php $this->render('icons/printer') ?></span>
        <?= $labels['print'] ?>
    </button>
</nav>
