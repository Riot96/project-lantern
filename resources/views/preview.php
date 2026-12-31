<?php
declare(strict_types=1);

$title = $pages[$page];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?> | Florida Care Team</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<div class="preview-notice" role="note">Website preview: information and features are not yet complete.</div>
<div class="crisis-notice">
    <div class="container">Need immediate help? In an emergency, call <a href="tel:911">911</a>. Call or text <a href="tel:988">988</a> for the Suicide &amp; Crisis Lifeline.</div>
</div>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="?page=home" aria-label="Florida Care Team home">
            <span class="brand-mark" aria-hidden="true">F<span>C</span></span>
            <span>Florida <strong>Care Team</strong><small>Highlands County, Florida</small></span>
        </a>
        <nav aria-label="Main navigation">
            <?php foreach ($pages as $key => $label): ?>
                <a href="?page=<?= $key ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main id="main">
<?php if ($page === 'home'): ?>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <p class="eyebrow">Together, we can make a difference</p>
                <h1>Care for those who <em>care for others.</em></h1>
                <p class="hero-copy">Florida Care Team supports mental health and suicide awareness in Highlands County, connecting first responders and veterans with care and quality-of-life support.</p>
                <div class="actions"><a class="button button-primary" href="?page=resources">Explore resources <span aria-hidden="true">→</span></a><a class="button button-outline" href="?page=about">Our mission</a></div>
            </div>
            <aside class="hero-card" aria-label="Our focus">
                <span class="card-symbol" aria-hidden="true">✦</span>
                <p class="eyebrow">Our community, our purpose</p>
                <h2>Support starts with connection.</h2>
                <p>Standing alongside first responders and veterans, and helping connect them to the resources they need.</p>
                <div class="card-rule"></div>
                <span>Highlands County <span aria-hidden="true"> / </span> Florida</span>
            </aside>
        </div>
    </section>
    <section class="section">
        <div class="container">
            <p class="eyebrow">Who we are</p>
            <div class="section-heading"><h2>Here for our community.</h2><p>We believe that awareness, connection, and compassion can help make a difference.</p></div>
            <div class="card-grid">
                <article class="info-card"><span class="number">01</span><h3>Mental health awareness</h3><p>Encouraging open conversations and raising awareness around mental health and suicide prevention.</p></article>
                <article class="info-card"><span class="number">02</span><h3>Connections to care</h3><p>Helping connect first responders and veterans with mental health professionals and other support.</p></article>
                <article class="info-card"><span class="number">03</span><h3>Stronger together</h3><p>Bringing people together through events and community partnerships in Highlands County.</p></article>
            </div>
        </div>
    </section>
    <section class="section section-muted" id="events">
        <div class="container">
            <p class="eyebrow">Come together</p>
            <div class="section-heading"><h2>Community events.</h2><p>Events bring our community together to raise awareness and support our mission.</p></div>
            <?php foreach (['Upcoming events' => $upcomingEvents, 'Past events' => $pastEvents] as $heading => $events): ?>
                <h3><?= e($heading) ?></h3>
                <?php if ($events->isEmpty()): ?>
                    <div class="empty-state"><p>No <?= e(strtolower($heading)) ?> to show yet.</p></div>
                <?php else: ?>
                    <div class="card-grid">
                        <?php foreach ($events as $event): ?>
                            <article class="info-card">
                                <h3><a href="<?= e(route('events.show', ['event' => $event->slug])) ?>"><?= e($event->title) ?></a></h3>
                                <p><?= e($event->starts_at->setTimezone('America/New_York')->format('F j, Y')) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <section class="donation">
        <div class="container donation-inner"><div><p class="eyebrow">Make an impact</p><h2>Help us continue the work.</h2><p>Your support helps strengthen our community. Donation information is coming soon.</p></div><span class="button button-light" aria-disabled="true">Donations coming soon</span></div>
    </section>
<?php elseif ($page === 'about'): ?>
    <section class="page-hero"><div class="container"><p class="eyebrow">About us</p><h1>Care, connection, <em>and community.</em></h1><p>Supporting mental health and suicide awareness in Highlands County.</p></div></section>
    <section class="section"><div class="container prose"><h2>Our mission</h2><p>Florida Care Team is a 501(c)(3) nonprofit organization dedicated to mental health and suicide awareness. Our work includes payments and connections to mental health professionals and quality-of-life needs for first responders and veterans.</p><p>More about our organization and programs will be added as information is confirmed.</p><a class="text-link" href="?page=contact">Get in touch <span aria-hidden="true">→</span></a></div></section>
<?php elseif ($page === 'resources'): ?>
    <section class="page-hero"><div class="container"><p class="eyebrow">Resources</p><h1>You don't have to <em>navigate alone.</em></h1><p>Connections to organizations and support for our community.</p></div></section>
    <section class="section"><div class="container prose"><h2>Find support</h2>
        <?php if ($resources->isEmpty()): ?><p>Our directory of partner and referral organizations is coming soon.</p>
        <?php else: ?>
            <?php foreach ($resources as $resource): ?>
                <article class="resource-callout"><h3><?= e($resource->name) ?></h3>
                    <?php if ($resource->safeUrl()): ?><p><a href="<?= e($resource->safeUrl()) ?>">Visit website</a></p><?php endif; ?>
                    <?php if ($resource->phone): ?><p><?php if ($resource->phoneUri()): ?><a href="<?= e($resource->phoneUri()) ?>"><?= e($resource->phone) ?></a><?php else: ?><?= e($resource->phone) ?><?php endif; ?></p><?php endif; ?>
                    <?php if ($resource->email && filter_var($resource->email, FILTER_VALIDATE_EMAIL)): ?><p><a href="mailto:<?= e($resource->email) ?>"><?= e($resource->email) ?></a></p><?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
        <div class="resource-callout"><h3>Need help now?</h3><p>If you or someone else is in immediate danger, call <a href="tel:911">911</a>. Call or text <a href="tel:988">988</a> for the Suicide &amp; Crisis Lifeline.</p><a class="text-link" href="https://988lifeline.org/">Visit the 988 Lifeline <span aria-hidden="true">→</span></a></div></div></section>
<?php elseif ($page === 'contact'): ?>
    <section class="page-hero"><div class="container"><p class="eyebrow">Contact us</p><h1>Let's stay <em>connected.</em></h1><p>We look forward to hearing from our community.</p></div></section>
    <section class="section"><div class="container prose"><h2>Get in touch</h2><p>Contact details and a message form will be added once they are available. This preview cannot receive messages.</p><div class="resource-callout"><h3>In a crisis?</h3><p>This website is not an emergency service. If you or someone else is in immediate danger, call <a href="tel:911">911</a>. Call or text <a href="tel:988">988</a> for the Suicide &amp; Crisis Lifeline.</p></div></div></section>
<?php else: ?>
    <section class="page-hero"><div class="container"><p class="eyebrow">404</p><h1>Page not found.</h1><p>The page you requested could not be found.</p><a class="button button-primary" href="?page=home">Return home</a></div></section>
<?php endif; ?>
</main>
<footer class="site-footer">
    <div class="container footer-inner"><div><strong>Florida Care Team</strong><p>Connecting our community with care and support.</p></div><div><p>In an emergency, call <a href="tel:911">911</a>.<br>For crisis support, call or text <a href="tel:988">988</a>.</p></div></div>
    <div class="container footer-bottom">Florida Care Team, Inc. <span>·</span> Highlands County, Florida</div>
</footer>
</body>
</html>
