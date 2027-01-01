<?php
/**
 * CV layout: toolbar, shared sidebar, then the main content of the selected position and language.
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

<div class="cv-container">
    <div class="sidebar" id="profile">
        <?php $this->render('partials/profile') ?>

        <?php $this->render('partials/contact') ?>

        <?php $this->render('partials/skills') ?>

        <?php $this->render("partials/education-{$lang}") ?>
    </div>

    <div class="main-content" id="experiences">
        <?php $this->render("main-{$lang}") ?>
    </div>
</div>
</body>
</html>
