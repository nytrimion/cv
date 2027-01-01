<?php
/**
 * Page layout: toolbar, then the entry template of the selected position and language.
 *
 * @var string $lang
 * @var string $title
 */
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>David OURY - <?= $title ?></title>
    <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
<?php $this->render('partials/toolbar') ?>

<?php $this->render("cv-{$lang}") ?>
</body>
</html>
