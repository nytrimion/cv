<?php
/**
 * @var string $lang
 */
$labels = [
    'fr' => [
        'title' => 'Compétences Techniques',
        'principles' => 'Principes & Méthodes',
        'artificial-intelligence' => 'Ingénierie Augmentée par IA',
    ],
    'en' => [
        'title' => 'Technical Skills',
        'principles' => 'Principles & Methods',
        'artificial-intelligence' => 'AI-Enhanced Engineering',
    ],
][$lang];
?>
<div class="skills-section" id="skills">
    <h3 class="section-title"><?= $labels['title'] ?></h3>

    <div class="skill-category">
        <h4>Backend</h4>
        <?php $this->render('skills/backend') ?>
    </div>

    <div class="skill-category">
        <h4>Frontend</h4>
        <?php $this->render('skills/frontend') ?>
    </div>

    <div class="skill-category">
        <h4>Architecture</h4>
        <?php $this->render('skills/architecture') ?>
    </div>

    <div class="skill-category">
        <h4>DevOps & Monitoring</h4>
        <?php $this->render('skills/devops') ?>
    </div>

    <div class="skill-category">
        <h4><?= $labels['principles'] ?></h4>
        <?php $this->render('skills/principles') ?>
    </div>

    <div class="skill-category">
        <h4><?= $labels['artificial-intelligence'] ?></h4>
        <?php $this->render('skills/artificial-intelligence') ?>
    </div>
</div>
