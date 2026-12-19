document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('menuToggle');
    var nav = document.querySelector('.nav');

    function closeMenu() {
        if (!toggle || !nav) { return; }
        nav.classList.remove('open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.classList.remove('is-open');
        toggle.textContent = '\u2630';
        setNavDd(false);
    }

    if (toggle && nav) {
        toggle.setAttribute('aria-expanded', 'false');
        toggle.addEventListener('click', function () {
            var isOpen = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            toggle.classList.toggle('is-open', isOpen);
            toggle.textContent = isOpen ? '\u2715' : '\u2630';
            if (isOpen) {
                syncMenuOffset();
                nav.scrollTop = 0;
            } else {
                setNavDd(false);
            }
        });

        document.addEventListener('click', function (e) {
            if (!nav.classList.contains('open')) { return; }
            if (nav.contains(e.target) || toggle.contains(e.target)) { return; }
            closeMenu();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { closeMenu(); }
        });
    }

    var navDd = document.querySelector('.nav-dd');
    var navDdToggle = document.querySelector('.nav-dd-toggle');

    function syncMenuOffset() {
        if (!nav) { return; }
        var headerRow = document.querySelector('.header-row');
        if (!headerRow) { return; }
        var top = headerRow.offsetHeight;
        var mobileSearch = document.getElementById('mobileSearch');
        if (mobileSearch && mobileSearch.classList.contains('open')) {
            top += mobileSearch.offsetHeight;
        }
        nav.style.setProperty('--mnav-top', top + 'px');
    }

    function setNavDd(open) {
        if (!navDd || !navDdToggle) { return; }
        navDd.classList.toggle('open', open);
        navDdToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (navDd && navDdToggle) {
        navDd.addEventListener('click', function (e) {
            if (e.target.closest('.nav-link') || e.target.closest('.nav-dd-menu')) { return; }
            e.preventDefault();
            setNavDd(!navDd.classList.contains('open'));
        });

        document.addEventListener('click', function (e) {
            if (!navDd.contains(e.target)) { setNavDd(false); }
        });
    }

    window.addEventListener('resize', syncMenuOffset);

    var slider = document.getElementById('heroSlider');
    if (slider) {
        var track = document.getElementById('heroTrack');
        var realSlides = Array.prototype.slice.call(track.querySelectorAll('.hero-slide'));
        var total = realSlides.length;
        var dots = slider.querySelectorAll('.hero-dot');
        var index = 0;
        var pos = 1;
        var timer;
        var drag = null;

        if (total < 2) {
            var heroDots = slider.querySelector('.hero-dots');
            if (heroDots) { heroDots.style.display = 'none'; }
        }

        if (total > 1) {
            var lastClone = realSlides[total - 1].cloneNode(true);
            var firstClone = realSlides[0].cloneNode(true);
            lastClone.setAttribute('aria-hidden', 'true');
            firstClone.setAttribute('aria-hidden', 'true');
            track.insertBefore(lastClone, realSlides[0]);
            track.appendChild(firstClone);
        }

        function setPos(p) {
            track.style.transform = 'translateX(-' + (p * 100) + '%)';
        }

        function updateDots() {
            dots.forEach(function (dot, i) {
                dot.classList.toggle('active', i === index);
            });
        }

        function jump(p) {
            track.style.transition = 'none';
            pos = p;
            setPos(p);
            void track.offsetHeight;
            track.style.transition = '';
        }

        function move(delta) {
            if (total < 2) { return; }
            pos += delta;
            index = (index + delta + total) % total;
            updateDots();
            setPos(pos);
        }

        function stop() {
            clearInterval(timer);
            timer = null;
        }

        function play() {
            stop();
            timer = setInterval(function () { move(1); }, 5000);
        }

        track.addEventListener('transitionend', function (e) {
            if (e.target !== track || e.propertyName !== 'transform') { return; }
            if (pos > total) {
                jump(1);
            } else if (pos < 1) {
                jump(total);
            }
        });

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                stop();
                index = parseInt(this.getAttribute('data-slide'), 10);
                pos = index + 1;
                updateDots();
                setPos(pos);
                play();
            });
        });

        slider.addEventListener('pointerdown', function (e) {
            if (total < 2) { return; }
            if (e.target.closest('.hero-dot')) { return; }
            if (e.pointerType === 'mouse' && e.button !== 0) { return; }

            if (pos > total) { jump(1); }
            else if (pos < 1) { jump(total); }

            drag = { id: e.pointerId, x: e.clientX, y: e.clientY, dx: 0, horizontal: false };
            stop();
            slider.classList.add('dragging');

            if (slider.setPointerCapture) {
                try { slider.setPointerCapture(e.pointerId); } catch (err) {}
            }
        });

        slider.addEventListener('pointermove', function (e) {
            if (!drag || e.pointerId !== drag.id) { return; }

            var dx = e.clientX - drag.x;
            var dy = e.clientY - drag.y;

            if (!drag.horizontal && Math.abs(dx) > Math.abs(dy)) {
                drag.horizontal = true;
            }
            if (!drag.horizontal) { return; }

            drag.dx = dx;
            track.style.transform = 'translate3d(calc(' + (-pos * 100) + '% + ' + dx + 'px), 0, 0)';
        });

        function endDrag(e) {
            if (!drag || (e.pointerId !== undefined && e.pointerId !== drag.id)) { return; }

            var dx = drag.dx;
            var delta = (drag.horizontal && Math.abs(dx) >= 40) ? (dx < 0 ? 1 : -1) : 0;

            drag = null;
            slider.classList.remove('dragging');

            if (delta) {
                move(delta);
            } else {
                setPos(pos);
            }

            play();
        }

        slider.addEventListener('pointerup', endDrag);
        slider.addEventListener('pointercancel', endDrag);

        if (total > 1) {
            jump(1);
            updateDots();
            play();
        } else {
            setPos(0);
        }
    }

    document.querySelectorAll('.match-grid--swipe').forEach(function (grid) {
        var swipeDrag = null;
        var swipeMoved = false;

        function snapSwipeGrid() {
            var rect = grid.getBoundingClientRect();
            var cards = Array.prototype.slice.call(grid.children);
            if (!cards.length) { return; }

            var nearest = grid.scrollLeft;
            var best = Infinity;
            cards.forEach(function (card) {
                var offset = card.getBoundingClientRect().left - rect.left + grid.scrollLeft;
                var distance = Math.abs(offset - grid.scrollLeft);
                if (distance < best) {
                    best = distance;
                    nearest = offset;
                }
            });

            var max = grid.scrollWidth - grid.clientWidth;
            nearest = Math.max(0, Math.min(nearest, max));
            if (grid.scrollTo) {
                grid.scrollTo({ left: nearest, behavior: 'smooth' });
            } else {
                grid.scrollLeft = nearest;
            }
        }

        grid.addEventListener('dragstart', function (e) { e.preventDefault(); });

        grid.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'touch') { return; }
            if (e.pointerType === 'mouse' && e.button !== 0) { return; }
            if (grid.scrollWidth <= grid.clientWidth + 1) { return; }

            swipeDrag = { id: e.pointerId, x: e.clientX, scroll: grid.scrollLeft };
            swipeMoved = false;
            grid.classList.add('is-dragging');
        });

        grid.addEventListener('pointermove', function (e) {
            if (!swipeDrag || e.pointerId !== swipeDrag.id) { return; }

            var dx = e.clientX - swipeDrag.x;
            if (!swipeMoved && Math.abs(dx) < 6) { return; }

            swipeMoved = true;
            if (grid.setPointerCapture) {
                try { grid.setPointerCapture(e.pointerId); } catch (err) {}
            }
            e.preventDefault();
            grid.scrollLeft = swipeDrag.scroll - dx;
        });

        function endSwipe(e) {
            if (!swipeDrag || (e.pointerId !== undefined && e.pointerId !== swipeDrag.id)) { return; }

            swipeDrag = null;
            grid.classList.remove('is-dragging');

            if (!swipeMoved) { return; }

            grid.dataset.dragMoved = '1';
            window.setTimeout(function () { delete grid.dataset.dragMoved; }, 300);
            snapSwipeGrid();
        }

        window.addEventListener('pointerup', endSwipe);
        window.addEventListener('pointercancel', endSwipe);

        grid.addEventListener('click', function (e) {
            if (grid.dataset.dragMoved === '1') {
                e.preventDefault();
                e.stopPropagation();
                delete grid.dataset.dragMoved;
            }
        }, true);
    });

    function enableHorizontalDrag(el) {
        var drag = null;
        var moved = false;
        var bowlBlock = el.classList.contains('bowl-scroll') ? el.closest('.bowl-block') : null;

        function updateScrollHint() {
            if (!bowlBlock) { return; }
            var remaining = el.scrollWidth - el.clientWidth - el.scrollLeft;
            bowlBlock.classList.toggle('can-scroll-right', el.scrollWidth > el.clientWidth + 1 && remaining > 6);
        }

        function refresh() {
            if (!el.clientWidth) { return; }
            el.classList.toggle('is-scrollable', el.scrollWidth > el.clientWidth + 1);
            updateScrollHint();
        }

        refresh();
        window.addEventListener('resize', refresh);
        el.addEventListener('pointerenter', refresh);
        el.addEventListener('scroll', updateScrollHint, { passive: true });
        el.addEventListener('scrollend', updateScrollHint);
        if (window.ResizeObserver) {
            new ResizeObserver(refresh).observe(el);
        }

        el.addEventListener('dragstart', function (e) { e.preventDefault(); });

        el.addEventListener('pointerdown', function (e) {
            if (e.pointerType === 'touch') { return; }
            if (e.pointerType === 'mouse' && e.button !== 0) { return; }
            if (el.scrollWidth <= el.clientWidth + 1) { return; }

            refresh();
            drag = { id: e.pointerId, x: e.clientX, y: e.clientY, scroll: el.scrollLeft };
            moved = false;
        });

        el.addEventListener('pointermove', function (e) {
            if (!drag || e.pointerId !== drag.id) { return; }

            var dx = e.clientX - drag.x;
            var dy = e.clientY - drag.y;

            if (!moved) {
                if (Math.abs(dx) < 6) { return; }
                if (Math.abs(dx) <= Math.abs(dy)) {
                    drag = null;
                    return;
                }
                moved = true;
                el.classList.add('is-dragging');
                if (el.setPointerCapture) {
                    try { el.setPointerCapture(e.pointerId); } catch (err) {}
                }
            }

            e.preventDefault();
            el.scrollLeft = drag.scroll - dx;
        });

        function endDrag(e) {
            if (!drag || (e.pointerId !== undefined && e.pointerId !== drag.id)) { return; }

            var wasMoved = moved;
            drag = null;
            moved = false;
            el.classList.remove('is-dragging');

            if (wasMoved) {
                el.dataset.dragMoved = '1';
                window.setTimeout(function () { delete el.dataset.dragMoved; }, 350);
            }
        }

        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);

        el.addEventListener('click', function (e) {
            if (el.dataset.dragMoved === '1') {
                e.preventDefault();
                e.stopPropagation();
                delete el.dataset.dragMoved;
            }
        }, true);
    }

    document.querySelectorAll('.bowl-scroll, .bat-scroll, .table-scroll').forEach(enableHorizontalDrag);

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.sb-tab-btn, .score-subtab-btn, .squad-subtab-btn, .overs-subtab-btn')) { return; }
        window.setTimeout(function () { window.dispatchEvent(new Event('resize')); }, 80);
    });

    var playerTrack = document.getElementById('playerTrack');
    var playerPrev = document.getElementById('playerPrev');
    var playerNext = document.getElementById('playerNext');

    if (playerTrack && playerPrev && playerNext) {
        function playerStep() {
            var slide = playerTrack.querySelector('.player-slide');
            if (!slide) { return 300; }
            var next = slide.nextElementSibling;
            if (next) {
                return Math.round(next.getBoundingClientRect().left - slide.getBoundingClientRect().left);
            }
            return Math.round(slide.getBoundingClientRect().width);
        }

        playerPrev.addEventListener('click', function () {
            playerTrack.scrollBy({ left: -playerStep(), behavior: 'smooth' });
        });
        playerNext.addEventListener('click', function () {
            playerTrack.scrollBy({ left: playerStep(), behavior: 'smooth' });
        });

        var autoScroll = null;

        function startAutoScroll() {
            if (autoScroll) return;
            autoScroll = setInterval(function () {
                if (playerTrack.scrollLeft + playerTrack.clientWidth >= playerTrack.scrollWidth - 4) {
                    playerTrack.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    playerTrack.scrollBy({ left: playerStep(), behavior: 'smooth' });
                }
            }, 4000);
        }

        function stopAutoScroll() {
            clearInterval(autoScroll);
            autoScroll = null;
        }

        startAutoScroll();

        playerTrack.addEventListener('mouseenter', stopAutoScroll);
        playerTrack.addEventListener('mouseleave', startAutoScroll);
        playerTrack.addEventListener('touchstart', stopAutoScroll, { passive: true });
        playerTrack.addEventListener('touchend', function () {
            setTimeout(startAutoScroll, 2500);
        }, { passive: true });
        playerPrev.addEventListener('click', function () {
            stopAutoScroll();
            startAutoScroll();
        });
        playerNext.addEventListener('click', function () {
            stopAutoScroll();
            startAutoScroll();
        });
    }

    var backToTop = document.getElementById('backToTop');
    if (backToTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 200) {
                backToTop.classList.remove('hidden');
            } else {
                backToTop.classList.add('hidden');
            }
        });

        backToTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var tabButtons = document.querySelectorAll('.sb-tab-btn');
    if (tabButtons.length) {
        tabButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tabButtons.forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.sb-tab-content').forEach(function (c) { c.classList.remove('active'); });
                btn.classList.add('active');
                var panel = document.getElementById('sb-tab-' + btn.dataset.tab);
                if (panel) { panel.classList.add('active'); }
            });
        });
    }

    var tabsCard = document.querySelector('.sb-tabs-card');
    if (tabsCard) {
        var headerRow = document.querySelector('.header-row');
        var mainnav = document.querySelector('.mainnav');

        var syncStickyOffset = function () {
            var headerSticky = headerRow && getComputedStyle(headerRow).position === 'sticky';
            var offset = headerSticky
                ? headerRow.offsetHeight
                : (mainnav ? mainnav.offsetHeight : 0);

            tabsCard.style.setProperty('--sb-tabs-top', offset + 'px');
        };

        syncStickyOffset();
        window.addEventListener('resize', syncStickyOffset);
        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(syncStickyOffset);
        }
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var tprofTabs = document.querySelectorAll('.tprof-tab');
    if (tprofTabs.length) {
        tprofTabs.forEach(function (btn) {
            btn.addEventListener('click', function () {
                tprofTabs.forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.tprof-panel').forEach(function (p) { p.classList.remove('active'); });
                btn.classList.add('active');
                var panel = document.getElementById('tp-tab-' + btn.dataset.tab);
                if (panel) { panel.classList.add('active'); }
            });
        });
    }

    var statTabs = document.querySelectorAll('.tprof-stat-tab');
    if (statTabs.length) {
        statTabs.forEach(function (btn) {
            btn.addEventListener('click', function () {
                statTabs.forEach(function (b) {
                    var active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                document.querySelectorAll('.tprof-stat-panel').forEach(function (p) {
                    p.classList.toggle('active', p.dataset.statpanel === btn.dataset.statpanel);
                });
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var searchToggle = document.getElementById('searchToggle');
    var mobileSearch = document.getElementById('mobileSearch');
    if (searchToggle && mobileSearch) {
        searchToggle.addEventListener('click', function () {
            mobileSearch.classList.toggle('open');
            if (mobileSearch.classList.contains('open')) {
                var input = mobileSearch.querySelector('input');
                if (input) { input.focus(); }
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var squadBtns = document.querySelectorAll('.squad-subtab-btn');
    if (squadBtns.length) {
        squadBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                squadBtns.forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.squad-content').forEach(function (p) { p.classList.remove('active'); });
                btn.classList.add('active');
                var panel = document.getElementById('squad-' + btn.dataset.squad);
                if (panel) { panel.classList.add('active'); }
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var subtabs = document.querySelectorAll('.score-subtab-btn');
    if (subtabs.length) {
        subtabs.forEach(function (btn) {
            btn.addEventListener('click', function () {
                subtabs.forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.scorecard-innings').forEach(function (p) { p.classList.remove('active'); });
                btn.classList.add('active');
                var panel = document.getElementById('innings-' + btn.dataset.innings);
                if (panel) { panel.classList.add('active'); }
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-href]').forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.closest('a')) { return; }
            window.location.href = card.getAttribute('data-href');
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var inputs = document.querySelectorAll('.search-form input[name="q"]');

    function esc(s) {
        var d = document.createElement('div');
        d.textContent = s == null ? '' : String(s);
        return d.innerHTML;
    }

    inputs.forEach(function (input) {
        var wrap = input.closest('.search-wrap') || input.closest('.mobile-search');
        if (!wrap) { return; }
        var panel = wrap.querySelector('.live-results');
        if (!panel) { return; }

        var labels = {
            players: panel.getAttribute('data-label-players') || 'Players',
            teams: panel.getAttribute('data-label-teams') || 'Teams',
            matches: panel.getAttribute('data-label-matches') || 'Matches',
            news: panel.getAttribute('data-label-news') || 'News',
            gallery: panel.getAttribute('data-label-gallery') || 'Gallery',
            sponsors: panel.getAttribute('data-label-sponsors') || 'Sponsors',
            pages: panel.getAttribute('data-label-pages') || 'Pages',
            empty: panel.getAttribute('data-label-empty') || 'No results found'
        };

        var timer = null;

        function render(data) {
            var html = '';

            if (data.players.length) {
                html += '<div class="live-group">' + labels.players + '</div>';
                data.players.forEach(function (p) {
                    var img = p.photo
                        ? '<img src="' + p.photo + '" alt="">'
                        : '<span class="live-fallback">' + esc(p.name.charAt(0)) + '</span>';
                    html += '<a class="live-item" href="' + p.url + '">' + img + '<span>' + esc(p.name) + '</span><small>' + esc(p.role) + '</small></a>';
                });
            }

            if (data.teams.length) {
                html += '<div class="live-group">' + labels.teams + '</div>';
                data.teams.forEach(function (t) {
                    var img = t.logo
                        ? '<img src="' + t.logo + '" alt="">'
                        : '<span class="live-fallback">' + esc(t.name.charAt(0)) + '</span>';
                    html += '<a class="live-item" href="' + t.url + '">' + img + '<span>' + esc(t.name) + '</span><small>' + esc(t.short_name) + '</small></a>';
                });
            }

            if (data.matches.length) {
                html += '<div class="live-group">' + labels.matches + '</div>';
                data.matches.forEach(function (m) {
                    html += '<a class="live-item" href="' + m.url + '"><span class="live-fallback">M</span><span>' + esc(m.label) + '</span><small>' + esc(m.date) + '</small></a>';
                });
            }

            if (data.news.length) {
                html += '<div class="live-group">' + labels.news + '</div>';
                data.news.forEach(function (n) {
                    html += '<a class="live-item" href="' + n.url + '"><span class="live-fallback">N</span><span>' + esc(n.title) + '</span><small>' + esc(n.date) + '</small></a>';
                });
            }

            if (data.gallery.length) {
                html += '<div class="live-group">' + labels.gallery + '</div>';
                data.gallery.forEach(function (g) {
                    html += '<a class="live-item" href="' + g.url + '"><span class="live-fallback">G</span><span>' + esc(g.title) + '</span><small>' + esc(g.date) + '</small></a>';
                });
            }

            if (data.sponsors.length) {
                html += '<div class="live-group">' + labels.sponsors + '</div>';
                data.sponsors.forEach(function (s) {
                    html += '<a class="live-item" href="' + s.url + '"><span class="live-fallback">S</span><span>' + esc(s.name) + '</span><small></small></a>';
                });
            }

            if (data.pages.length) {
                html += '<div class="live-group">' + labels.pages + '</div>';
                data.pages.forEach(function (p) {
                    html += '<a class="live-item" href="' + p.url + '"><span class="live-fallback">&rarr;</span><span>' + esc(p.title) + '</span><small></small></a>';
                });
            }

            if (!html) {
                html = '<div class="live-empty">' + labels.empty + '</div>';
            }

            panel.innerHTML = html;
            panel.classList.add('open');
        }

        input.addEventListener('input', function () {
            var q = input.value.trim();
            clearTimeout(timer);
            if (q.length < 2) {
                panel.classList.remove('open');
                panel.innerHTML = '';
                return;
            }
            timer = setTimeout(function () {
                fetch('/search/live?q=' + encodeURIComponent(q), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                    .then(function (r) { return r.json(); })
                    .then(render)
                    .catch(function () {});
            }, 250);
        });

        input.addEventListener('focus', function () {
            if (panel.innerHTML) { panel.classList.add('open'); }
        });

        input.addEventListener('blur', function () {
            setTimeout(function () { panel.classList.remove('open'); }, 180);
        });

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') { panel.classList.remove('open'); }
        });
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var bio = document.getElementById('playerBioText');
    var toggle = document.getElementById('playerBioToggle');

    if (bio && toggle) {
        var more = toggle.querySelector('.bio-more');
        var less = toggle.querySelector('.bio-less');

        if (bio.scrollHeight > bio.clientHeight + 4) {
            toggle.hidden = false;
        }

        toggle.addEventListener('click', function () {
            var expanded = bio.classList.toggle('expanded');
            toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            if (more) { more.hidden = expanded; }
            if (less) { less.hidden = !expanded; }
            if (!expanded) {
                bio.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var overBtns = document.querySelectorAll('.overs-subtab-btn');
    if (overBtns.length) {
        overBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                overBtns.forEach(function (b) { b.classList.remove('active'); });
                document.querySelectorAll('.overs-content').forEach(function (p) { p.classList.remove('active'); });
                btn.classList.add('active');
                var panel = document.getElementById('overs-' + btn.dataset.over);
                if (panel) { panel.classList.add('active'); }
            });
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var aboutBody = document.getElementById('aboutBody');
    var aboutBtn = document.getElementById('aboutMoreBtn');

    if (aboutBody && aboutBtn) {
        var label = aboutBtn.querySelector('span');
        var copy = aboutBody.closest('.about-hero-copy');
        var heading = copy ? copy.querySelector('h2') : null;
        var media = document.querySelector('.about-hero-media img');

        var fitAboutHeight = function () {
            if (!aboutBody.classList.contains('is-collapsed') || !media || !heading || window.innerWidth <= 860) {
                aboutBody.style.maxHeight = '';
                return;
            }

            var imgH = media.getBoundingClientRect().height;
            var headStyle = getComputedStyle(heading);
            var headH = heading.getBoundingClientRect().height + (parseFloat(headStyle.marginBottom) || 0);
            var btnH = aboutBtn.getBoundingClientRect().height + (parseFloat(getComputedStyle(aboutBtn).marginTop) || 0);
            var available = Math.max(120, imgH - headH - btnH);

            aboutBody.style.maxHeight = available + 'px';
        };

        var setAboutState = function (open) {
            aboutBody.classList.toggle('is-collapsed', !open);
            aboutBtn.classList.toggle('is-open', open);
            aboutBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (label) { label.textContent = open ? aboutBtn.dataset.less : aboutBtn.dataset.more; }
            fitAboutHeight();
        };

        if (aboutBody.scrollHeight > 125) {
            setAboutState(false);
        } else {
            aboutBtn.style.display = 'none';
        }

        aboutBtn.addEventListener('click', function () {
            setAboutState(aboutBody.classList.contains('is-collapsed'));
        });

        if (media) {
            if (media.complete) {
                fitAboutHeight();
            } else {
                media.addEventListener('load', fitAboutHeight);
            }
        }

        var aboutResizeTimer;
        window.addEventListener('resize', function () {
            clearTimeout(aboutResizeTimer);
            aboutResizeTimer = setTimeout(fitAboutHeight, 150);
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    var grid = document.querySelector('.tp-player-grid');
    if (!grid) { return; }

    var touchLike = window.matchMedia('(hover: none)');
    var lastPointerType = '';

    grid.addEventListener('pointerdown', function (e) { lastPointerType = e.pointerType || ''; });

    function clearRevealed(except) {
        grid.querySelectorAll('.pcard.is-revealed').forEach(function (card) {
            if (card !== except) { card.classList.remove('is-revealed'); }
        });
    }

    grid.addEventListener('click', function (e) {
        var card = e.target.closest('.pcard');
        if (!card) { return; }

        if (card.classList.contains('is-revealed')) {
            card.classList.remove('is-revealed');
            if (e.target.closest('.pcard-viewbtn')) { return; }
            e.preventDefault();
            return;
        }

        if (!touchLike.matches && lastPointerType !== 'touch') { return; }

        e.preventDefault();
        clearRevealed(card);
        card.classList.add('is-revealed');
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.tp-player-grid .pcard')) { clearRevealed(null); }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    var moreBtn = document.getElementById('mbnMore');
    var menuToggle = document.getElementById('menuToggle');
    var nav = document.querySelector('.mainnav .nav, nav.nav');
    if (!moreBtn) { return; }

    if (!menuToggle || !nav) {
        moreBtn.style.display = 'none';
        return;
    }

    moreBtn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();

        var willOpen = !nav.classList.contains('open');
        nav.classList.toggle('open', willOpen);
        menuToggle.classList.toggle('is-open', willOpen);
        menuToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        menuToggle.textContent = willOpen ? '\u2715' : '\u2630';
        if (willOpen) { nav.scrollTop = 0; }
        moreBtn.classList.toggle('mbn-item--on', willOpen);
    });

    var observer = new MutationObserver(function () {
        moreBtn.classList.toggle('mbn-item--on', nav.classList.contains('open'));
    });
    observer.observe(nav, { attributes: true, attributeFilter: ['class'] });
});
