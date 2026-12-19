<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <?php
        $rcbBrand = __('site.brand');
        $rcbFullTitle = trim((string) $__env->yieldContent('full_title'));
        if ($rcbFullTitle === '') {
            $rcbFullTitle = trim((string) $__env->yieldContent('title', $rcbBrand)) . ' - ' . $rcbBrand;
        }

        $rcbRouteName = request()->route()?->getName();
        $rcbMetaKeys = [
            'home' => 'home',
            'news.index' => 'news',
            'players.index' => 'players',
            'fixtures.index' => 'fixtures',
            'pages.gallery' => 'gallery',
            'pages.gallery-videos' => 'gallery',
            'pages.records' => 'records',
            'pages.teams' => 'teams',
            'teams.profile' => 'team_profile',
            'scoreboard.show' => 'match',
            'live-score.show' => 'live_match',
            'pages.about' => 'about',
            'pages.contact' => 'contact',
            'sponsors.index' => 'sponsors',
            'be-a-player.create' => 'join',
        ];
        $rcbDescription = trim(strip_tags((string) $__env->yieldContent(
            'meta_description',
            __('site.meta.' . ($rcbMetaKeys[$rcbRouteName] ?? 'default'))
        )));
        if (mb_strlen($rcbDescription) > 160) {
            $rcbDescription = mb_substr($rcbDescription, 0, 157) . '...';
        }

        $rcbOgImage = trim((string) $__env->yieldContent('og_image', asset('images/logo.png')));
        $rcbOgType = trim((string) $__env->yieldContent('og_type', 'website'));
        $rcbRobots = trim((string) $__env->yieldContent('meta_robots', 'index, follow'));
        $rcbLocale = app()->getLocale();
        $rcbAlternateQuery = request()->query();
        unset($rcbAlternateQuery['lang']);
        $rcbEnglishUrl = url()->current() . ($rcbAlternateQuery ? '?' . http_build_query($rcbAlternateQuery) : '');
        $rcbBengaliQuery = $rcbAlternateQuery;
        $rcbBengaliQuery['lang'] = 'bn';
        $rcbBengaliUrl = url()->current() . '?' . http_build_query($rcbBengaliQuery);
        $rcbCanonical = $rcbLocale === 'bn' ? $rcbBengaliUrl : $rcbEnglishUrl;

        $rcbStructuredData = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'SportsTeam',
                    '@id' => url('/') . '#team',
                    'name' => __('site.rcb_team_name'),
                    'alternateName' => 'RCB',
                    'url' => url('/'),
                    'logo' => asset('images/logo.png'),
                    'image' => asset('images/logo.png'),
                    'sport' => 'Cricket',
                    'foundingDate' => '2004',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressLocality' => 'Dhaka',
                        'addressCountry' => 'BD',
                    ],
                    'sameAs' => [
                        'https://www.facebook.com/realchallengerboys',
                        'https://x.com/rcb_2004',
                        'https://www.instagram.com/rcb.com.bd',
                        'https://www.youtube.com/@realchallengerboys',
                    ],
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => url('/') . '#website',
                    'name' => __('site.rcb_team_name'),
                    'url' => url('/'),
                    'inLanguage' => $rcbLocale,
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => [
                            '@type' => 'EntryPoint',
                            'urlTemplate' => route('search') . '?q={search_term_string}',
                        ],
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];
    ?>
    <title><?php echo e($rcbFullTitle); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/favicon.png')); ?>">
    <meta name="description" content="<?php echo e($rcbDescription); ?>">
    <meta name="keywords" content="<?php echo e(__('site.meta.keywords')); ?>">
    <meta name="robots" content="<?php echo e($rcbRobots); ?>">
    <link rel="canonical" href="<?php echo e($rcbCanonical); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo e($rcbEnglishUrl); ?>">
    <link rel="alternate" hreflang="bn" href="<?php echo e($rcbBengaliUrl); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo e($rcbEnglishUrl); ?>">
    <meta property="og:site_name" content="<?php echo e($rcbBrand); ?>">
    <meta property="og:type" content="<?php echo e($rcbOgType); ?>">
    <meta property="og:title" content="<?php echo e($rcbFullTitle); ?>">
    <meta property="og:description" content="<?php echo e($rcbDescription); ?>">
    <meta property="og:url" content="<?php echo e($rcbCanonical); ?>">
    <meta property="og:image" content="<?php echo e($rcbOgImage); ?>">
    <meta property="og:locale" content="<?php echo e($rcbLocale === 'bn' ? 'bn_BD' : 'en_US'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@rcb_2004">
    <meta name="twitter:title" content="<?php echo e($rcbFullTitle); ?>">
    <meta name="twitter:description" content="<?php echo e($rcbDescription); ?>">
    <meta name="twitter:image" content="<?php echo e($rcbOgImage); ?>">
    <script type="application/ld+json">
        <?php echo json_encode($rcbStructuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>

    </script>
    <?php echo $__env->yieldPushContent('head'); ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>?v=<?php echo e(filemtime(public_path('css/app.css')) ?: time()); ?>">
</head>
<body>
    <!-- ==================== Topbar ==================== -->
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-contact">
                <a href="tel:01674297522">
                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M2 3a1 1 0 011-1h3.28a1 1 0 01.95.68l1.52 4.55a1 1 0 01-.27 1.03l-2.1 2.1a16 16 0 006.95 6.95l2.1-2.1a1 1 0 011.03-.27l4.55 1.52a1 1 0 01.68.95V21a1 1 0 01-1 1H19c-9.39 0-17-7.61-17-17V4a1 1 0 011-1z"/></svg>
                    <span>01674297522</span>
                </a>
                <span class="topbar-divider"></span>
                <a href="mailto:info@rcb.com.bd">
                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18a2 2 0 002 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                    <span>info@rcb.com.bd</span>
                </a>
            </div>

            <div class="topbar-name"><?php echo e(__('site.brand')); ?></div>

            <div class="topbar-right">
                <div class="lang-switch">
                    <a href="<?php echo e(request()->fullUrlWithQuery(['lang' => 'en'])); ?>" class="<?php echo e(app()->getLocale() === 'en' ? 'active' : ''); ?>">ENG</a>
                    <a href="<?php echo e(request()->fullUrlWithQuery(['lang' => 'bn'])); ?>" class="<?php echo e(app()->getLocale() === 'bn' ? 'active' : ''); ?>">BAN</a>
                </div>
                <div class="socials">
                    <a href="https://www.facebook.com/realchallengerboys" target="_blank" rel="noopener" class="social-fb" aria-label="Facebook">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12a10 10 0 1 0-11.5 9.9v-7h-2v-3h2v-2.3c0-2 1.2-3.1 3-3.1.9 0 1.8.2 1.8.2v2h-1c-1 0-1.3.6-1.3 1.2V12h2.6l-.4 3h-2.2v7A10 10 0 0 0 22 12z"/></svg>
                    </a>
                    <a href="https://x.com/rcb_2004" target="_blank" rel="noopener" class="social-tw" aria-label="Twitter">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.3 4.3 0 0 0 1.88-2.37 8.59 8.59 0 0 1-2.72 1.04 4.28 4.28 0 0 0-7.29 3.9A12.14 12.14 0 0 1 3.16 4.9a4.28 4.28 0 0 0 1.33 5.7A4.24 4.24 0 0 1 2.8 10v.05a4.28 4.28 0 0 0 3.44 4.19 4.28 4.28 0 0 1-1.92.07 4.28 4.28 0 0 0 4 2.97A8.58 8.58 0 0 1 2 19.54 12.09 12.09 0 0 0 8.29 21c7.55 0 11.68-6.26 11.68-11.68 0-.18-.01-.36-.02-.54A8.36 8.36 0 0 0 22.46 6z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/rcb.com.bd" target="_blank" rel="noopener" class="social-ig" aria-label="Instagram">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.2 2 2 4.2 2 7v10c0 2.8 2.2 5 5 5h10c2.8 0 5-2.2 5-5V7c0-2.8-2.2-5-5-5H7zm10 2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3H7a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h10zm-5 3.3A4.7 4.7 0 1 0 16.7 12 4.7 4.7 0 0 0 12 7.3zm0 7.7A3 3 0 1 1 15 12a3 3 0 0 1-3 3zm4.8-7.9a1.1 1.1 0 1 1-1.1-1.1c.6 0 1.1.5 1.1 1.1z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@realchallengerboys" target="_blank" rel="noopener" class="social-yt" aria-label="YouTube">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24"><path d="M10 15l5.19-3L10 9v6zm12-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== Header (logo + search + CTA) ==================== -->
    <div class="header-row">
        <div class="container header-main">
            <button class="menu-toggle" id="menuToggle" aria-label="<?php echo e(__('site.navigation_menu')); ?>">&#9776;</button>

            <a href="<?php echo e(route('home')); ?>" class="brand">
                <img src="<?php echo e(asset('images/logo.png')); ?>" alt="<?php echo e(__('site.rcb_team_name')); ?>" class="brand-logo-img">
            </a>

            <div class="search-wrap">
                <form action="<?php echo e(route('search')); ?>" method="GET" class="search-form" role="search">
                    <span class="search-form-icon" aria-hidden="true">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </span>
                    <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.search_placeholder_short')); ?>" aria-label="<?php echo e(__('site.search_label')); ?>">
                    <button type="submit" aria-label="<?php echo e(__('site.search_label')); ?>">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
                    </button>
                </form>
                <div class="live-results" id="liveResults" data-label-players="<?php echo e(__('site.live_search.players')); ?>" data-label-teams="<?php echo e(__('site.live_search.teams')); ?>" data-label-matches="<?php echo e(__('site.live_search.matches')); ?>" data-label-news="<?php echo e(__('site.live_search.news')); ?>" data-label-gallery="<?php echo e(__('site.live_search.gallery')); ?>" data-label-sponsors="<?php echo e(__('site.live_search.sponsors')); ?>" data-label-pages="<?php echo e(__('site.live_search.pages')); ?>" data-label-empty="<?php echo e(__('site.live_search.no_results')); ?>"></div>
            </div>

            <div class="lang-switch header-lang">
                <a href="<?php echo e(request()->fullUrlWithQuery(['lang' => 'en'])); ?>" class="<?php echo e(app()->getLocale() === 'en' ? 'active' : ''); ?>">ENG</a>
                <a href="<?php echo e(request()->fullUrlWithQuery(['lang' => 'bn'])); ?>" class="<?php echo e(app()->getLocale() === 'bn' ? 'active' : ''); ?>">BAN</a>
            </div>

            <button class="search-toggle" id="searchToggle" aria-label="<?php echo e(__('site.search_label')); ?>">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
            </button>

            <a href="<?php echo e(route('be-a-player.create')); ?>" class="btn-cta">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.105 18.79l-1 .992a4.159 4.159 0 0 1 -6.038 -5.715l.157 -.166l8.282 -8.401l1.5 1.5l3.45 -3.391a2.08 2.08 0 0 1 3.057 2.815l-.116 .126l-3.391 3.45l1.5 1.5l-3.668 3.617"/><path d="M10.5 7.5l6 6"/><path d="M14 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg>
                <?php echo e(__('site.be_a_player')); ?>

            </a>
        </div>
    </div>

    <div class="mobile-search" id="mobileSearch">
        <form action="<?php echo e(route('search')); ?>" method="GET" class="search-form" role="search">
            <span class="search-form-icon" aria-hidden="true">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
            </span>
            <input type="search" name="q" value="<?php echo e(request('q')); ?>" placeholder="<?php echo e(__('site.search_placeholder')); ?>" aria-label="<?php echo e(__('site.search_label')); ?>">
            <button type="submit" aria-label="<?php echo e(__('site.search_label')); ?>">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/></svg>
            </button>
        </form>
        <div class="live-results" id="mobileLiveResults" data-label-players="<?php echo e(__('site.live_search.players')); ?>" data-label-teams="<?php echo e(__('site.live_search.teams')); ?>" data-label-matches="<?php echo e(__('site.live_search.matches')); ?>" data-label-news="<?php echo e(__('site.live_search.news')); ?>" data-label-gallery="<?php echo e(__('site.live_search.gallery')); ?>" data-label-sponsors="<?php echo e(__('site.live_search.sponsors')); ?>" data-label-pages="<?php echo e(__('site.live_search.pages')); ?>" data-label-empty="<?php echo e(__('site.live_search.no_results')); ?>"></div>
    </div>

    <!-- ==================== Navbar (sticky teal) ==================== -->
    <div class="mainnav" id="mainnav">
        <div class="container">
            <nav class="nav">
                <a href="<?php echo e(route('home')); ?>" class="nav-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>"><?php echo e(__('site.nav.home')); ?></a>
                <a href="<?php echo e(route('pages.about')); ?>" class="nav-link <?php echo e(request()->routeIs('pages.about') ? 'active' : ''); ?>"><?php echo e(__('site.nav.about')); ?></a>
                <div class="nav-dd <?php echo e(request()->routeIs('pages.gallery') || request()->routeIs('pages.gallery-videos') ? 'active' : ''); ?>">
                    <a href="<?php echo e(route('pages.gallery')); ?>" class="nav-link"><?php echo e(__('site.nav.gallery')); ?></a>
                    <button type="button" class="nav-dd-toggle" aria-label="<?php echo e(__('site.nav.gallery')); ?>" aria-expanded="false" aria-controls="gallerySubmenu">
                        <svg class="nav-dd-arrow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dd-menu" id="gallerySubmenu">
                        <a href="<?php echo e(route('pages.gallery')); ?>"><?php echo e(__('site.gallery.photo_gallery')); ?></a>
                        <a href="<?php echo e(route('pages.gallery-videos')); ?>"><?php echo e(__('site.gallery.video_gallery')); ?></a>
                    </div>
                </div>
                <a href="<?php echo e(route('news.index')); ?>" class="nav-link <?php echo e(request()->routeIs('news.*') ? 'active' : ''); ?>"><?php echo e(__('site.nav.news')); ?></a>
                <a href="<?php echo e(route('fixtures.index')); ?>" class="nav-link <?php echo e(request()->routeIs('fixtures.*') || request()->routeIs('scoreboard.*') ? 'active' : ''); ?>"><?php echo e(__('site.nav.fixtures')); ?></a>
                <a href="<?php echo e(route('players.index')); ?>" class="nav-link <?php echo e(request()->routeIs('players.*') ? 'active' : ''); ?>"><?php echo e(__('site.nav.players')); ?></a>
                <a href="<?php echo e(route('pages.teams')); ?>" class="nav-link <?php echo e(request()->routeIs('pages.teams') ? 'active' : ''); ?>"><?php echo e(__('site.nav.team')); ?></a>
                <a href="<?php echo e(route('pages.records')); ?>" class="nav-link <?php echo e(request()->routeIs('pages.records') ? 'active' : ''); ?>"><?php echo e(__('site.nav.records')); ?></a>
                <a href="<?php echo e(route('pages.contact')); ?>" class="nav-link <?php echo e(request()->routeIs('pages.contact') ? 'active' : ''); ?>"><?php echo e(__('site.nav.contact')); ?></a>
                <a href="<?php echo e(route('be-a-player.create')); ?>" class="nav-cta-mobile">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.105 18.79l-1 .992a4.159 4.159 0 0 1 -6.038 -5.715l.157 -.166l8.282 -8.401l1.5 1.5l3.45 -3.391a2.08 2.08 0 0 1 3.057 2.815l-.116 .126l-3.391 3.45l1.5 1.5l-3.668 3.617"/><path d="M10.5 7.5l6 6"/><path d="M14 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/></svg>
                    <?php echo e(__('site.be_a_player')); ?>

                </a>
            </nav>
        </div>
    </div>

    <main class="site-main">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- ==================== Footer ==================== -->
    <footer class="site-footer">
        <div class="container footer-grid">
            <div>
                <h3><?php echo e(__('site.footer.support')); ?></h3>
                <div class="support-list">
                    <a href="tel:01674297522" class="support-pill">
                        <span class="support-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M2 3a1 1 0 011-1h3.28a1 1 0 01.95.68l1.52 4.55a1 1 0 01-.27 1.03l-2.1 2.1a16 16 0 006.95 6.95l2.1-2.1a1 1 0 011.03-.27l4.55 1.52a1 1 0 01.68.95V21a1 1 0 01-1 1H19c-9.39 0-17-7.61-17-17V4a1 1 0 011-1z"/></svg>
                        </span>
                        <span>01674297522</span>
                    </a>
                    <a href="mailto:info@rcb.com.bd" class="support-pill">
                        <span class="support-icon">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18a2 2 0 002 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        </span>
                        <span>info@rcb.com.bd</span>
                    </a>
                </div>
            </div>
            <div>
                <h3><?php echo e(__('site.footer.quick_link')); ?></h3>
                <ul class="quick-links">
                    <li><a href="<?php echo e(route('pages.about')); ?>">» <?php echo e(__('site.nav.about')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.teams')); ?>">» <?php echo e(__('site.nav.team')); ?></a></li>
                    <li><a href="<?php echo e(route('fixtures.index')); ?>">» <?php echo e(__('site.nav.fixtures')); ?></a></li>
                    <li><a href="<?php echo e(route('pages.gallery')); ?>">» <?php echo e(__('site.nav.gallery')); ?></a></li>
                </ul>
            </div>
            <div>
                <h3><?php echo e(__('site.footer.facebook_page')); ?></h3>
                <div class="fb-wrap">
                    <iframe src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Frealchallengerboys&tabs=timeline&width=340&height=250&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId=776730922422337" height="250" class="fb-iframe" title="RCB Facebook Page" loading="lazy"></iframe>
                </div>
            </div>
            <div>
                <h3><?php echo e(__('site.footer.contact_us')); ?></h3>
                <ul class="contact-list">
                    <li>
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 110-5 2.5 2.5 0 010 5z"/></svg>
                        <span><?php echo e(__('site.footer.location')); ?></span>
                    </li>
                    <li>
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18a2 2 0 002 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <a href="mailto:info@rcb.com.bd">info@rcb.com.bd</a>
                    </li>
                    <li>
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M2 3h4l2 5-2 2c1 3 4 6 7 7l2-2 5 2v4c-9 0-18-9-18-18z"/></svg>
                        <a href="tel:01674297522">01674297522</a>
                    </li>
                </ul>
                <div class="footer-socials">
                    <a href="https://www.facebook.com/realchallengerboys" target="_blank" rel="noopener" class="social-circle fb" aria-label="Facebook">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 5 3.66 9.13 8.44 9.88v-6.99H8.08V12h2.36V9.79c0-2.33 1.39-3.62 3.52-3.62.99 0 2.02.18 2.02.18v2.22h-1.14c-1.12 0-1.47.7-1.47 1.42V12h2.5l-.4 2.89h-2.1v6.99C18.34 21.13 22 17 22 12z"/></svg>
                    </a>
                    <a href="https://x.com/rcb_2004" target="_blank" rel="noopener" class="social-circle tw" aria-label="Twitter">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69a4.25 4.25 0 001.88-2.34 8.52 8.52 0 01-2.7 1.03 4.24 4.24 0 00-7.3 3.87A12.05 12.05 0 013 4.8a4.25 4.25 0 001.31 5.66c-.64-.02-1.25-.2-1.77-.49v.05a4.25 4.25 0 003.4 4.16c-.48.13-.99.16-1.51.06a4.25 4.25 0 003.97 2.95A8.52 8.52 0 012 19.54a12.05 12.05 0 006.56 1.92c7.88 0 12.2-6.53 12.2-12.2 0-.19 0-.39-.01-.58A8.67 8.67 0 0022.46 6z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/rcb.com.bd" target="_blank" rel="noopener" class="social-circle ig" aria-label="Instagram">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.77 0 5-2.24 5-5V7c0-2.76-2.23-5-5-5H7zm10 2c1.66 0 3 1.34 3 3v10c0 1.66-1.34 3-3 3H7c-1.65 0-3-1.34-3-3V7c0-1.66 1.35-3 3-3h10zm-5 3a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6zm4.5-.1a1.1 1.1 0 100 2.2 1.1 1.1 0 000-2.2z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@realchallengerboys" target="_blank" rel="noopener" class="social-circle yt" aria-label="YouTube">
                        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a2.994 2.994 0 0 0-2.112-2.12C19.3 3.5 12 3.5 12 3.5s-7.3 0-9.386.566a2.994 2.994 0 0 0-2.112 2.12C0 8.3 0 12 0 12s0 3.7.502 5.814a2.994 2.994 0 0 0 2.112 2.12C4.7 20.5 12 20.5 12 20.5s7.3 0 9.386-.566a2.994 2.994 0 0 0 2.112-2.12C24 15.7 24 12 24 12s0-3.7-.502-5.814zM9.75 15.02V8.98L15.5 12l-5.75 3.02z"/></svg>
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo e(date('Y')); ?> <strong><?php echo e(__('site.brand')); ?></strong>. <?php echo e(__('site.footer.rights')); ?>

                <span class="footer-dot">•</span>
                <span><?php echo e(__('site.footer.designed_by')); ?>: <a href="https://rcb.com.bd/" target="_blank" rel="noopener" class="footer-credit">RCB</a></span></p>
            </div>
        </div>
    </footer>

    <!-- Mobile bottom navigation -->
    <nav class="mob-bottom-nav" aria-label="<?php echo e(__('site.nav.home')); ?>">
        <a href="<?php echo e(route('home')); ?>" class="mbn-item <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.5V21h13V9.5"/><path d="M9.75 21v-6h4.5v6"/></svg>
            <span><?php echo e(__('site.nav.home')); ?></span>
        </a>
        <a href="<?php echo e(route('players.index')); ?>" class="mbn-item <?php echo e(request()->routeIs('players.*') ? 'active' : ''); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.4 3.6-5.5 7-5.5s6.2 2.1 7 5.5"/></svg>
            <span><?php echo e(__('site.nav.players')); ?></span>
        </a>
        <a href="<?php echo e(route('fixtures.index')); ?>" class="mbn-item <?php echo e(request()->routeIs('fixtures.*') || request()->routeIs('scoreboard.*') ? 'active' : ''); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15.5" rx="2.5"/><path d="M8 3v4M16 3v4M3.5 10h17"/></svg>
            <span><?php echo e(__('site.nav.fixtures')); ?></span>
        </a>
        <a href="<?php echo e(route('pages.teams')); ?>" class="mbn-item <?php echo e(request()->routeIs('pages.teams') || request()->routeIs('teams.*') ? 'active' : ''); ?>">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c.7-3.2 3-5 6-5s5.3 1.8 6 5"/><path d="M16 5.6a3 3 0 0 1 0 5.6"/><path d="M17.5 15.4c1.8.6 3 2.2 3.5 4.6"/></svg>
            <span><?php echo e(__('site.nav.team')); ?></span>
        </a>
        <button type="button" class="mbn-item" id="mbnMore" aria-label="<?php echo e(__('site.more')); ?>">
            <svg fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="12" cy="19" r="1.7"/></svg>
            <span><?php echo e(__('site.more')); ?></span>
        </button>
    </nav>

    <!-- Floating WhatsApp button -->
    <a href="https://wa.link/c1y139" target="_blank" rel="noopener" class="float-btn whatsapp-btn" aria-label="WhatsApp">
        <svg fill="currentColor" viewBox="0 0 24 24"><path d="M16.72 14.47c-.27-.13-1.59-.78-1.84-.87-.25-.1-.43-.13-.62.13-.18.27-.72.87-.88 1.05-.16.18-.32.2-.59.07-.27-.13-1.13-.42-2.15-1.35-.79-.71-1.32-1.58-1.48-1.85-.15-.27-.02-.41.11-.54.12-.12.27-.32.41-.48.14-.16.18-.27.27-.45.09-.18.05-.34-.02-.47-.07-.13-.62-1.5-.85-2.05-.22-.53-.45-.46-.62-.47h-.53c-.18 0-.48.07-.73.34s-.95.93-.95 2.27 1 2.64 1.14 2.82c.14.18 1.96 3 4.75 4.2.66.29 1.18.46 1.58.59.66.21 1.26.18 1.74.11.53-.08 1.59-.65 1.81-1.28.22-.63.22-1.18.15-1.28-.06-.1-.25-.16-.52-.29z"/><path d="M20.52 3.48A11.94 11.94 0 0012 0a12 12 0 00-10.6 17.4L0 24l6.73-1.75A11.97 11.97 0 0012 24c6.63 0 12-5.37 12-12 0-3.2-1.24-6.21-3.48-8.52zM12 22a9.94 9.94 0 01-5.06-1.39l-.36-.21-4 .99 1.05-3.9-.25-.4A9.94 9.94 0 1112 22z"/></svg>
    </a>

    <!-- Scroll to top button -->
    <button id="backToTop" class="float-btn backtop-btn hidden" aria-label="<?php echo e(__('site.scroll_to_top')); ?>">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 15l7-7 7 7"/></svg>
    </button>

    <script src="<?php echo e(asset('js/app.js')); ?>?v=<?php echo e(filemtime(public_path('js/app.js')) ?: time()); ?>"></script>
    <script src="<?php echo e(asset('js/prefetch.js')); ?>?v=<?php echo e(filemtime(public_path('js/prefetch.js')) ?: time()); ?>"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views/frontend/layouts/app.blade.php ENDPATH**/ ?>