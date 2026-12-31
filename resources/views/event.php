<?php
declare(strict_types=1);
$start = $event->starts_at->setTimezone('America/New_York');
$end = $event->ends_at->setTimezone('America/New_York');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($event->title) ?> | Florida Care Team</title>
    <link rel="stylesheet" href="<?= e(asset('style.css')) ?>">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="preview-notice" role="note">Website preview: information and features are not yet complete.</div>
<div class="crisis-notice"><div class="container">Need immediate help? In an emergency, call <a href="tel:911">911</a>. Call or text <a href="tel:988">988</a> for the Suicide &amp; Crisis Lifeline.</div></div>
<header class="site-header"><div class="container header-inner"><a class="brand" href="<?= e(url('/')) ?>">Florida <strong>Care Team</strong></a><nav aria-label="Main navigation"><a href="<?= e(url('/')) ?>">Home</a><a href="<?= e(url('/?page=about')) ?>">About Us</a><a href="<?= e(url('/?page=resources')) ?>">Resources</a><a href="<?= e(url('/?page=contact')) ?>">Contact Us</a></nav></div></header>
<main id="main">
    <section class="page-hero"><div class="container"><p class="eyebrow"><?= $event->ends_at->isPast() ? 'Past event' : 'Upcoming event' ?></p><h1><?= e($event->title) ?></h1></div></section>
    <section class="section"><div class="container prose">
        <h2>Event details</h2>
        <p><strong>Starts:</strong> <?= e($start->format('F j, Y \a\t g:i a T')) ?><br><strong>Ends:</strong> <?= e($end->format('F j, Y \a\t g:i a T')) ?></p>
        <?php if ($event->location): ?><p><strong>Location:</strong> <?= e($event->location) ?></p><?php endif; ?>
        <?php if ($event->description): ?><p><?= nl2br(e($event->description)) ?></p><?php endif; ?>
        <p><a class="text-link" href="<?= e(url('/#events')) ?>">← Back to events</a></p>
    </div></section>
</main>
<footer class="site-footer"><div class="container">Florida Care Team, Inc. · Highlands County, Florida</div></footer>
</body>
</html>
