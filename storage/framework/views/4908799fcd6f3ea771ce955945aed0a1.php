<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?php echo $__env->yieldContent('title', __('site.admin.dashboard')); ?> - <?php echo e(__('site.admin.panel')); ?></title>
    <link rel="icon" type="image/png" href="<?php echo e(asset('images/favicon.png')); ?>">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&family=Figtree:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>?v=<?php echo e(filemtime(public_path('css/app.css')) ?: time()); ?>">
    <script src="<?php echo e(asset('js/admin-table.js')); ?>?v=<?php echo e(filemtime(public_path('js/admin-table.js')) ?: time()); ?>"></script>
</head>
<body class="admin-body">
    <div class="admin-shell" id="adminShell">
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="admin-brand">
                <a href="<?php echo e(route('admin.dashboard')); ?>">
                    <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="RCB">
                    <div>
                        <span class="admin-brand-name">RCB <span><?php echo e(__('site.admin.dashboard')); ?></span></span>
                        <span class="admin-brand-sub"><?php echo e(__('site.admin.panel')); ?></span>
                    </div>
                </a>
                <button class="admin-close" onclick="closeSidebar()" aria-label="Close">&times;</button>
            </div>
            <nav class="admin-nav">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-tachometer-alt"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.dashboard')); ?></span>
                </a>

                <a href="<?php echo e(route('admin.locations.index')); ?>" class="<?php echo e(request()->routeIs('admin.locations.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-map-marker-alt"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.location')); ?></span>
                </a>

                <div class="admin-dd" id="ddUsers">
                    <button type="button" class="admin-dd-toggle <?php echo e(request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? 'open' : ''); ?>" onclick="toggleDropdown('ddUsers')">
                        <span class="admin-dd-left">
                            <span class="admin-ico"><i class="fas fa-users"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.users_and_permissions')); ?></span>
                        </span>
                        <i class="fas fa-chevron-down admin-dd-icon"></i>
                    </button>
                    <div class="admin-dd-menu <?php echo e(request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') || request()->routeIs('admin.permissions.*') ? '' : 'hidden'); ?>">
                        <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
                            <span class="admin-ico"><i class="fas fa-user"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.users')); ?></span>
                        </a>
                        <?php if($adminUser?->isSuperAdmin()): ?>
                            <a href="<?php echo e(route('admin.roles.index')); ?>" class="<?php echo e(request()->routeIs('admin.roles.*') ? 'active' : ''); ?>">
                                <span class="admin-ico"><i class="fas fa-user-tag"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.roles')); ?></span>
                            </a>
                            <a href="<?php echo e(route('admin.permissions.index')); ?>" class="<?php echo e(request()->routeIs('admin.permissions.*') ? 'active' : ''); ?>">
                                <span class="admin-ico"><i class="fas fa-key"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.permissions')); ?></span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <span class="admin-nav-label"><?php echo e(__('site.admin.group_cricket')); ?></span>
                <a href="<?php echo e(route('admin.players.index')); ?>" class="<?php echo e(request()->routeIs('admin.players.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-user-circle"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.player')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.teams.index')); ?>" class="<?php echo e(request()->routeIs('admin.teams.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-shield-alt"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.team')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.tournaments.index')); ?>" class="<?php echo e(request()->routeIs('admin.tournaments.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-trophy"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.tournament')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.matches.index')); ?>" class="<?php echo e(request()->routeIs('admin.matches.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-calendar-alt"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.match')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.squads.index')); ?>" class="<?php echo e(request()->routeIs('admin.squads.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-users-viewfinder"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.squad')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.scoreboards.index')); ?>" class="<?php echo e(request()->routeIs('admin.scoreboards.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-chart-line"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.scoreboard')); ?></span>
                </a>
                <?php if($adminUser?->isSuperAdmin() || $adminUser?->hasPermission('scoreboards.live')): ?>
                    <a href="<?php echo e(route('admin.live_scoring.index')); ?>" class="<?php echo e(request()->routeIs('admin.live_scoring.*') ? 'active' : ''); ?>">
                        <span class="admin-ico"><i class="fas fa-broadcast-tower"></i></span> <span class="admin-nav-text"><?php echo e(__('site.live_score.admin_title')); ?></span>
                        <?php if($hasLiveMatch): ?>
                            <span class="admin-nav-live"><span><?php echo e(__('site.live_score.live')); ?></span></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>

                <span class="admin-nav-label"><?php echo e(__('site.admin.group_content')); ?></span>
                <a href="<?php echo e(route('admin.gallery.index')); ?>" class="<?php echo e(request()->routeIs('admin.gallery.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-images"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.gallery')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.news.index')); ?>" class="<?php echo e(request()->routeIs('admin.news.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-newspaper"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.news')); ?></span>
                </a>

                <span class="admin-nav-label"><?php echo e(__('site.admin.group_static')); ?></span>
                <a href="<?php echo e(route('admin.pages.about.edit')); ?>" class="<?php echo e(request()->routeIs('admin.pages.about.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-info-circle"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.about_page')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.pages.contact.edit')); ?>" class="<?php echo e(request()->routeIs('admin.pages.contact.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-envelope"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.contact_page')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.applications.index')); ?>" class="<?php echo e(request()->routeIs('admin.applications.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-user-plus"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.applications')); ?></span>
                    <?php if($applicationsCount): ?>
                        <span class="admin-nav-badge"><?php echo e($applicationsCount); ?></span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.sponsors.index')); ?>" class="<?php echo e(request()->routeIs('admin.sponsors.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-handshake"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.sponsors')); ?></span>
                </a>
                <a href="<?php echo e(route('admin.faqs.index')); ?>" class="<?php echo e(request()->routeIs('admin.faqs.*') ? 'active' : ''); ?>">
                    <span class="admin-ico"><i class="fas fa-question-circle"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.faq')); ?></span>
                </a>

                <span class="admin-nav-label"><?php echo e(__('site.admin.settings')); ?></span>
                <div class="admin-dd" id="ddSettings">
                    <button type="button" class="admin-dd-toggle <?php echo e(request()->routeIs('admin.settings.*') || request()->routeIs('admin.role_icons.*') || request()->routeIs('admin.sliders.*') ? 'open' : ''); ?>" onclick="toggleDropdown('ddSettings')">
                        <span class="admin-dd-left">
                            <span class="admin-ico"><i class="fas fa-cog"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.settings')); ?></span>
                        </span>
                        <i class="fas fa-chevron-down admin-dd-icon"></i>
                    </button>
                    <div class="admin-dd-menu <?php echo e(request()->routeIs('admin.settings.*') || request()->routeIs('admin.role_icons.*') || request()->routeIs('admin.sliders.*') ? '' : 'hidden'); ?>">
                        <a href="<?php echo e(route('admin.role_icons.index')); ?>" class="<?php echo e(request()->routeIs('admin.role_icons.*') ? 'active' : ''); ?>">
                            <span class="admin-ico"><i class="fas fa-icons"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.role_icon')); ?></span>
                        </a>
                        <a href="<?php echo e(route('admin.sliders.index')); ?>" class="<?php echo e(request()->routeIs('admin.sliders.*') ? 'active' : ''); ?>">
                            <span class="admin-ico"><i class="fas fa-image"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.slider')); ?></span>
                        </a>
                        <a href="<?php echo e(route('admin.settings.edit')); ?>" class="<?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
                            <span class="admin-ico"><i class="fas fa-globe"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.site_settings')); ?></span>
                        </a>
                    </div>
                </div>
            </nav>
            <div class="admin-sidebar-footer">
                <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit"><span class="admin-ico"><i class="fas fa-sign-out-alt"></i></span> <span class="admin-nav-text"><?php echo e(__('site.admin.logout')); ?></span></button>
                </form>
            </div>
        </aside>
        <div class="admin-sidebar-backdrop" id="adminBackdrop" onclick="closeSidebar()"></div>

        <div class="admin-wrapper">
            <header class="admin-topbar" id="adminTopbar">
                <div class="admin-topbar-left">
                    <button class="admin-burger" id="adminBurger" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                        <span class="burger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>
                    <span class="admin-topbar-title"><?php echo $__env->yieldContent('title', __('site.admin.dashboard')); ?></span>
                </div>

                <div class="admin-topbar-stats">
                    <div class="stat-badge" title="<?php echo e(__('site.admin.visitors_today')); ?>">
                        <span class="admin-ico"><i class="fas fa-user"></i></span>
                        <span class="stat-badge-label"><?php echo e(__('site.admin.today')); ?></span>
                        <strong><?php echo e(number_format($visitorsToday)); ?></strong>
                    </div>
                    <div class="stat-badge" title="<?php echo e(__('site.admin.visitors_total')); ?>">
                        <span class="admin-ico"><i class="fas fa-users"></i></span>
                        <span class="stat-badge-label"><?php echo e(__('site.admin.total')); ?></span>
                        <strong><?php echo e(number_format($visitorsTotal)); ?></strong>
                    </div>
                </div>

                <div class="admin-topbar-right">
                    <a href="<?php echo e(route('home')); ?>" target="_blank" class="visit-btn">
                        <i class="fas fa-globe"></i>
                        <span><?php echo e(__('site.admin.visit_site')); ?></span>
                    </a>
                    <div class="admin-profile" id="adminProfile">
                        <button type="button" class="admin-profile-trigger" aria-expanded="false" aria-controls="adminProfileMenu">
                            <span class="admin-profile-name"><?php echo e($adminUser?->name ?? session('admin_user_name', 'Admin')); ?></span>
                            <?php if($adminUser?->avatar): ?>
                                <span class="admin-avatar"><img src="<?php echo e(asset($adminUser->avatar)); ?>" alt="<?php echo e($adminUser->name ?? 'Admin'); ?>"></span>
                            <?php else: ?>
                                <span class="admin-avatar"><?php echo e(strtoupper(substr($adminUser?->name ?? session('admin_user_name', 'Admin'), 0, 1))); ?></span>
                            <?php endif; ?>
                            <i class="fas fa-chevron-down admin-profile-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="profile-dropdown" id="adminProfileMenu">
                            <div class="pd-head">
                                <div class="pd-name"><?php echo e($adminUser?->name ?? session('admin_user_name', 'Admin')); ?></div>
                                <div class="pd-role"><?php echo e($adminUser?->role?->display_name ?? session('admin_user_role', 'Administrator')); ?></div>
                            </div>
                            <?php if($adminUser): ?>
                                <a href="<?php echo e(route('admin.users.edit', $adminUser)); ?>"><span class="admin-ico"><i class="fas fa-user-gear"></i></span> <?php echo e(__('site.admin.user_settings')); ?></a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('admin.settings.edit')); ?>"><span class="admin-ico"><i class="fas fa-cog"></i></span> <?php echo e(__('site.admin.settings')); ?></a>
                            <a href="<?php echo e(route('admin.logout')); ?>" class="logout-link" onclick="event.preventDefault(); document.getElementById('logoutFormTop').submit();"><span class="admin-ico"><i class="fas fa-sign-out-alt"></i></span> <?php echo e(__('site.admin.logout')); ?></a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="admin-main">
                <?php if(session('success')): ?>
                    <div class="admin-flash" id="adminFlash"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?> <button type="button" class="admin-flash-close" id="adminFlashClose">&times;</button></div>
                    <script>
                        (function () {
                            var flash = document.getElementById('adminFlash');
                            if (!flash) return;
                            var timer = setTimeout(dismissFlash, 4000);
                            function dismissFlash() {
                                clearTimeout(timer);
                                flash.style.transition = 'opacity .3s ease, transform .3s ease';
                                flash.style.opacity = '0';
                                flash.style.transform = 'translateY(-6px)';
                                setTimeout(function () { flash.remove(); }, 300);
                            }
                            document.getElementById('adminFlashClose').addEventListener('click', dismissFlash);
                        })();
                    </script>
                <?php endif; ?>
                <div class="admin-content">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>

            <footer class="admin-footer">
                <span>&copy; <?php echo e(date('Y')); ?> <?php echo e(__('site.admin.footer_text')); ?></span>
                <span>&bull;</span>
                <a href="<?php echo e(route('home')); ?>" target="_blank"><?php echo e(__('site.admin.view_site')); ?></a>
            </footer>
        </div>
    </div>
    <div id="adminStatusToast" class="admin-status-toast" role="status" aria-live="polite"></div>
    <form method="POST" action="<?php echo e(route('admin.logout')); ?>" id="logoutFormTop" style="display:none;"><?php echo csrf_field(); ?></form>
    <script>
        function toggleDropdown(id) {
            var menu = document.querySelector('#' + id + ' .admin-dd-menu');
            var toggle = document.querySelector('#' + id + ' .admin-dd-toggle');
            if (menu) menu.classList.toggle('hidden');
            if (toggle) toggle.classList.toggle('open');
        }
        function toggleSidebar() {
            var shell = document.getElementById('adminShell');
            var sidebar = document.getElementById('adminSidebar');
            var backdrop = document.getElementById('adminBackdrop');
            var burger = document.getElementById('adminBurger');
            var isMobile = window.innerWidth <= 1024;
            if (isMobile) {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
                if (burger) burger.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('open') ? 'hidden' : '';
            } else {
                shell.classList.toggle('collapsed');
                if (burger) burger.classList.toggle('active');
                localStorage.setItem('sidebarCollapsed', shell.classList.contains('collapsed') ? 'true' : 'false');
            }
        }
        function closeSidebar() {
            var sidebar = document.getElementById('adminSidebar');
            var backdrop = document.getElementById('adminBackdrop');
            var burger = document.getElementById('adminBurger');
            sidebar.classList.remove('open');
            backdrop.classList.remove('show');
            if (burger) burger.classList.remove('active');
            document.body.style.overflow = '';
        }
        (function () {
            var shell = document.getElementById('adminShell');
            var sidebar = document.getElementById('adminSidebar');
            var burger = document.getElementById('adminBurger');
            if (window.innerWidth > 1024 && shell && localStorage.getItem('sidebarCollapsed') === 'true') {
                shell.classList.add('collapsed');
                if (burger) burger.classList.add('active');
            }
            document.addEventListener('click', function (e) {
                if (window.innerWidth <= 1024 && sidebar && sidebar.classList.contains('open')) {
                    if (!sidebar.contains(e.target) && !(burger && burger.contains(e.target))) closeSidebar();
                }
            });
            var profile = document.getElementById('adminProfile');
            var profileTrigger = profile ? profile.querySelector('.admin-profile-trigger') : null;
            if (profile) {
                profile.addEventListener('click', function (e) {
                    if (e.target.closest('a') || e.target.closest('form')) return;
                    e.stopPropagation();
                    var isOpen = profile.classList.toggle('active');
                    if (profileTrigger) profileTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
                document.addEventListener('click', function (e) {
                    if (!profile.contains(e.target)) {
                        profile.classList.remove('active');
                        if (profileTrigger) profileTrigger.setAttribute('aria-expanded', 'false');
                    }
                });
                document.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        profile.classList.remove('active');
                        if (profileTrigger) profileTrigger.setAttribute('aria-expanded', 'false');
                    }
                });
            }
            function refreshStatusControl(input) {
                var control = input.nextElementSibling;
                var icon = control ? control.querySelector('[data-status-icon] i') : null;
                var label = control ? control.querySelector('[data-status-label]') : null;
                if (!control || !icon || !label) return;

                control.classList.toggle('is-inactive', !input.checked);
                input.setAttribute('aria-checked', input.checked ? 'true' : 'false');
                icon.className = 'fas ' + (input.checked ? 'fa-check' : 'fa-xmark');
                label.textContent = input.checked ? input.dataset.activeLabel : input.dataset.inactiveLabel;
            }
            document.addEventListener('change', function (e) {
                var input = e.target.closest('.admin-status-field-input');
                if (input) refreshStatusControl(input);
            });
            document.addEventListener('reset', function (e) {
                setTimeout(function () {
                    e.target.querySelectorAll('.admin-status-field-input').forEach(refreshStatusControl);
                }, 0);
            });
            var statusToast = document.getElementById('adminStatusToast');
            var statusToastTimer;
            function showStatusFeedback(message, isError) {
                if (!statusToast) return;
                window.clearTimeout(statusToastTimer);
                statusToast.textContent = message;
                statusToast.classList.toggle('is-error', isError);
                statusToast.classList.add('is-visible');
                statusToast.setAttribute('role', isError ? 'alert' : 'status');
                statusToast.setAttribute('aria-live', isError ? 'assertive' : 'polite');
                statusToastTimer = window.setTimeout(function () {
                    statusToast.classList.remove('is-visible');
                }, 3200);
            }
            document.addEventListener('submit', async function (e) {
                var form = e.target.closest('form.admin-status-form[data-status-toggle]');
                if (!form) return;

                var button = form.querySelector('button.admin-status-switch');
                if (!button || button.disabled) return;

                e.preventDefault();
                button.disabled = true;
                form.setAttribute('aria-busy', 'true');

                var response;
                try {
                    response = await fetch(form.action, {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    });
                } catch (error) {
                    showStatusFeedback(<?php echo json_encode(__('site.admin.status_update_failed'), 15, 512) ?>, true);
                    button.disabled = false;
                    form.removeAttribute('aria-busy');
                    return;
                }

                if (response.redirected) {
                    window.location.assign(response.url);
                    return;
                }

                var result;
                try {
                    result = await response.json();
                } catch (error) {
                    showStatusFeedback(<?php echo json_encode(__('site.admin.status_update_failed'), 15, 512) ?>, true);
                    button.disabled = false;
                    form.removeAttribute('aria-busy');
                    return;
                }

                if (!response.ok || !result || result.success !== true || typeof result.active !== 'boolean') {
                    showStatusFeedback(result && result.message ? result.message : <?php echo json_encode(__('site.admin.status_update_failed'), 15, 512) ?>, true);
                    button.disabled = false;
                    form.removeAttribute('aria-busy');
                    return;
                }

                var activeLabel = button.dataset.activeLabel;
                var inactiveLabel = button.dataset.inactiveLabel;
                var label = result.active ? activeLabel : inactiveLabel;
                var icon = button.querySelector('.admin-status-icon i');
                var text = button.querySelector('.admin-status-label');
                button.classList.toggle('is-inactive', !result.active);
                button.setAttribute('aria-pressed', result.active ? 'true' : 'false');
                button.setAttribute('aria-label', label);
                button.title = label;
                if (icon) icon.className = 'fas ' + (result.active ? 'fa-check' : 'fa-xmark');
                if (text) text.textContent = label;
                showStatusFeedback(result.message, false);
                button.disabled = false;
                form.removeAttribute('aria-busy');
            });
            window.addEventListener('resize', function () {
                if (window.innerWidth <= 1024) {
                    shell.classList.remove('collapsed');
                    closeSidebar();
                }
            });
        })();
    </script>
</body>
</html>
<?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views/backend/layout.blade.php ENDPATH**/ ?>