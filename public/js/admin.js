(function () {
    'use strict';

    // ============================================================
    // Admin Sidebar & Dropdown Controls
    // ============================================================

    // Toggle sidebar (mobile) / Collapse sidebar (desktop)
    window.toggleSidebar = function () {
        var shell = document.getElementById('adminShell');
        var backdrop = document.getElementById('adminBackdrop');
        if (!shell) return;

        var isMobile = window.innerWidth < 992;

        var burger = document.getElementById('adminBurger');
        if (isMobile) {
            // Mobile: slide sidebar in/out with backdrop
            var isOpen = shell.classList.toggle('sidebar-open');
            if (backdrop) {
                backdrop.classList.toggle('show', isOpen);
            }
            document.body.style.overflow = isOpen ? 'hidden' : '';
            if (burger) {
                burger.classList.toggle('active', isOpen);
            }
        } else {
            // Desktop: collapse/expand sidebar (no backdrop)
            var isCollapsed = shell.classList.toggle('collapsed');
            if (burger) {
                burger.classList.toggle('active', isCollapsed);
            }
        }
    };

    // Close sidebar (mobile only)
    window.closeSidebar = function () {
        var shell = document.getElementById('adminShell');
        var backdrop = document.getElementById('adminBackdrop');
        if (shell) {
            shell.classList.remove('sidebar-open');
        }
        if (backdrop) {
            backdrop.classList.remove('show');
        }
        document.body.style.overflow = '';
    };

    // Toggle sidebar dropdowns (Users & Permissions, Settings)
    window.toggleDropdown = function (dropdownId) {
        var dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        var toggle = dropdown.querySelector('.admin-dd-toggle');
        var menu = dropdown.querySelector('.admin-dd-menu');

        if (toggle && menu) {
            var isOpen = toggle.classList.contains('open');
            toggle.classList.toggle('open', !isOpen);
            menu.classList.toggle('hidden', isOpen);
            toggle.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
        }
    };

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function () {
        // ============================================================
        // Admin Profile Dropdown (Topbar)
        // ============================================================
        var profileTrigger = document.querySelector('.admin-profile-trigger');
        var profileDropdown = document.getElementById('adminProfileMenu');
        var profileContainer = document.getElementById('adminProfile');

        if (profileTrigger && profileDropdown && profileContainer) {
            // Toggle on click
            profileTrigger.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = profileContainer.classList.contains('active') || profileDropdown.classList.contains('show');
                // Close all other dropdowns first
                closeAllProfileDropdowns();
                if (!isOpen) {
                    profileContainer.classList.add('active');
                    profileDropdown.classList.add('show');
                    profileTrigger.setAttribute('aria-expanded', 'true');
                }
            });

            // Close when clicking outside
            document.addEventListener('click', function (e) {
                if (!profileContainer.contains(e.target)) {
                    closeAllProfileDropdowns();
                }
            });

            // Close on Escape key
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeAllProfileDropdowns();
                }
            });
        }

        function closeAllProfileDropdowns() {
            var allDropdowns = document.querySelectorAll('.profile-dropdown');
            allDropdowns.forEach(function (dd) {
                dd.classList.remove('show');
            });
            var allContainers = document.querySelectorAll('.admin-profile');
            allContainers.forEach(function (container) {
                container.classList.remove('active');
            });
            var allTriggers = document.querySelectorAll('.admin-profile-trigger');
            allTriggers.forEach(function (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            });
        }

        // ============================================================
        // Sidebar Dropdown Auto-close
        // ============================================================
        // Close sidebar dropdowns when clicking a link inside them (for mobile UX)
        var sidebarLinks = document.querySelectorAll('.admin-dd-menu a');
        sidebarLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                // On mobile, close sidebar after navigation
                if (window.innerWidth < 992) {
                    closeSidebar();
                }
            });
        });

        // ============================================================
        // Status Switch (AJAX Toggle) - instant, no page reload / no popup
        // ============================================================
        function bindStatusToggle(form) {
            var btn = form.querySelector('.admin-status-switch');
            if (!btn || btn.dataset.bound === '1') return;
            btn.dataset.bound = '1';

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (btn.disabled) return;

                // Optimistic UI update - instant visual feedback, no shake
                var wasActive = !btn.classList.contains('is-inactive');
                var activeLabel = btn.getAttribute('data-active-label') || 'Active';
                var inactiveLabel = btn.getAttribute('data-inactive-label') || 'Inactive';
                var indicator = btn.querySelector('.admin-status-indicator');
                var labelEl = btn.querySelector('.admin-status-label');

                btn.disabled = true;
                form.setAttribute('aria-busy', 'true');

                function paint(active) {
                    btn.classList.toggle('is-inactive', !active);
                    btn.setAttribute('aria-pressed', active ? 'true' : 'false');
                    var text = active ? activeLabel : inactiveLabel;
                    btn.setAttribute('aria-label', text);
                    btn.title = text;
                    if (labelEl) labelEl.textContent = text;
                    if (indicator) {
                        var icon = indicator.querySelector('i');
                        if (!icon) {
                            icon = document.createElement('i');
                            icon.className = 'fas';
                            indicator.appendChild(icon);
                        }
                        icon.className = 'fas ' + (active ? 'fa-check' : 'fa-xmark');
                    }
                }

                paint(!wasActive);

                var action = form.getAttribute('action');
                fetch(action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    credentials: 'same-origin'
                })
                    .then(function (r) { return r.json().catch(function () { return null; }).then(function (data) { return { ok: r.ok, data: data }; }); })
                    .then(function (res) {
                        var data = res.data;
                        if (data && data.success) {
                            paint(Boolean(data.active));
                        } else {
                            paint(wasActive); // revert on failure
                        }
                    })
                    .catch(function () {
                        paint(wasActive); // revert on network error
                    })
                    .then(function () {
                        btn.disabled = false;
                        form.removeAttribute('aria-busy');
                    });
            });
        }

        document.querySelectorAll('form.admin-status-form[data-status-toggle]').forEach(bindStatusToggle);

        // ============================================================
        // Confirmation Dialogs
        // ============================================================
        var confirmForms = document.querySelectorAll('form[data-confirm]');
        confirmForms.forEach(function (form) {
            form.addEventListener('submit', function (e) {
                var message = form.getAttribute('data-confirm') || 'Are you sure?';
                if (!window.confirm(message)) {
                    e.preventDefault();
                }
            });
        });

        // ============================================================
        // Flash Message Auto-dismiss
        // ============================================================
        var flash = document.getElementById('adminFlash');
        var flashClose = document.getElementById('adminFlashClose');
        if (flash) {
            var timer = setTimeout(dismissFlash, 4000);
            function dismissFlash() {
                clearTimeout(timer);
                flash.style.transition = 'opacity .3s ease, transform .3s ease';
                flash.style.opacity = '0';
                flash.style.transform = 'translateY(-6px)';
                setTimeout(function () { flash.remove(); }, 300);
            }
            if (flashClose) {
                flashClose.addEventListener('click', dismissFlash);
            }
        }

        var flashErr = document.getElementById('adminFlashErr');
        var flashErrClose = document.getElementById('adminFlashErrClose');
        if (flashErr && flashErrClose) {
            flashErrClose.addEventListener('click', function () {
                flashErr.remove();
            });
        }

        // ============================================================
        // Window Resize - Close mobile sidebar on desktop
        // ============================================================
        var resizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                var shell = document.getElementById('adminShell');
                if (!shell) return;
                if (window.innerWidth >= 992) {
                    // On desktop, just ensure mobile sidebar is closed
                    shell.classList.remove('sidebar-open');
                    var backdrop = document.getElementById('adminBackdrop');
                    if (backdrop) {
                        backdrop.classList.remove('show');
                    }
                } else {
                    // On mobile, ensure collapsed state is not stuck
                    shell.classList.remove('collapsed');
                }
            }, 150);
        });
    });
})();