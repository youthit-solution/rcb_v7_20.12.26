<?php $__env->startSection('title', __('site.teams_page.title')); ?>

<?php $__env->startSection('content'); ?>
    <div class="container">
        <div class="teams-head">
            <span class="teams-headbar"></span>
            <div>
                <h1 class="teams-title"><?php echo e(__('site.teams_page.title')); ?></h1>
                <p class="teams-sub"><?php echo e(__('site.teams_page.subtitle')); ?></p>
            </div>
        </div>

        <div class="tcard-grid" id="teamsGrid">
            <?php $__currentLoopData = $teams; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('teams.profile', $team['slug'])); ?>" class="tcard">
                    <div class="tcard-logo-row">
                        <div class="tcard-logo-ring">
                            <?php if($team['logo']): ?>
                                <img loading="lazy" src="<?php echo e(asset($team['logo'])); ?>" alt="<?php echo e($team['name']); ?>" class="tcard-logo">
                            <?php else: ?>
                                <div class="tcard-logo-fallback"><?php echo e(mb_strtoupper(mb_substr($team['name'], 0, 2))); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="tcard-body">
                        <h3 class="tcard-name"><?php echo e($team['display_name']); ?></h3>
                        <?php if($team['short_name']): ?>
                            <p class="tcard-short"><?php echo e($team['short_name']); ?></p>
                        <?php endif; ?>
                        <div class="tcard-divider"></div>
                        <div class="tcard-pills">
                            <span class="tpill tpill-gray"><?php echo e($team['played']); ?> <?php echo e(__('site.matches')); ?></span>
                            <span class="tpill tpill-win"><?php echo e($team['won']); ?> <?php echo e(__('site.won')); ?></span>
                            <span class="tpill tpill-loss"><?php echo e($team['lost']); ?> <?php echo e(__('site.lost')); ?></span>
                        </div>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="tp-pagination teams-pager" id="teamsPager"
             data-showing-template="<?php echo e(__('site.teams_page.showing_teams')); ?>"
             data-page-template="<?php echo e(__('site.teams_page.page_of')); ?>" hidden>
            <div class="tp-pg-summary" id="teamsPgSummary"></div>
            <nav class="tp-pg-controls" id="teamsPgControls" aria-label="<?php echo e(__('site.pagination')); ?>"></nav>
            <div class="tp-pg-page-info" id="teamsPgPageInfo"></div>
            <form class="tp-pg-jump-form" id="teamsPgJump">
                <input type="number" class="tp-pg-jump-input" min="1" value="1" required inputmode="numeric" aria-label="<?php echo e(__('site.pagination_go_to_page')); ?>">
                <button type="submit" class="tp-pg-jump-btn"><?php echo e(__('site.pagination_go')); ?></button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var grid = document.getElementById('teamsGrid');
        var pager = document.getElementById('teamsPager');
        if (!grid || !pager) return;

        var cards = Array.prototype.slice.call(grid.querySelectorAll('.tcard'));
        var summary = document.getElementById('teamsPgSummary');
        var controls = document.getElementById('teamsPgControls');
        var pageInfo = document.getElementById('teamsPgPageInfo');
        var jumpForm = document.getElementById('teamsPgJump');
        var jumpInput = jumpForm.querySelector('.tp-pg-jump-input');
        var showingTpl = pager.getAttribute('data-showing-template') || 'Showing :from to :to of :total Teams';
        var pageTpl = pager.getAttribute('data-page-template') || <?php echo json_encode(__('site.teams_page.page_of'), 15, 512) ?>;
        var perPage = 9;
        var total = cards.length;
        var totalPages = Math.max(1, Math.ceil(total / perPage));
        var current = 1;

        if (total <= perPage) {
            pager.hidden = true;
            return;
        }

        pager.hidden = false;

        function fill(tpl, vars) {
            return tpl.replace(/:([a-z]+)/gi, function (match, key) {
                return Object.prototype.hasOwnProperty.call(vars, key) ? vars[key] : match;
            });
        }

        function pageWindow() {
            var pages = [];
            var start = Math.max(1, current - 2);
            var end = Math.min(totalPages, current + 2);

            if (start > 1) pages.push(1);
            if (start > 2) pages.push('dots');
            for (var p = start; p <= end; p++) pages.push(p);
            if (end < totalPages - 1) pages.push('dots');
            if (end < totalPages) pages.push(totalPages);

            return pages;
        }

        function makeButton(label, page, options) {
            var el = document.createElement('button');
            el.type = 'button';
            el.className = 'tp-page-btn' + (options && options.active ? ' active' : '');
            el.innerHTML = label;

            if (options && options.disabled) {
                el.disabled = true;
            } else {
                el.setAttribute('data-page', page);
            }

            return el;
        }

        function render() {
            cards.forEach(function (card, i) {
                var page = Math.floor(i / perPage) + 1;
                card.style.display = page === current ? '' : 'none';
            });

            var from = (current - 1) * perPage + 1;
            var to = Math.min(current * perPage, total);

            summary.textContent = fill(showingTpl, { from: from, to: to, total: total });
            pageInfo.textContent = fill(pageTpl, { current: current, last: totalPages });
            jumpInput.max = totalPages;
            jumpInput.value = current;

            controls.innerHTML = '';
            controls.appendChild(makeButton('&laquo;', 1, { disabled: current === 1 }));
            controls.appendChild(makeButton('&lsaquo;', current - 1, { disabled: current === 1 }));

            pageWindow().forEach(function (p) {
                if (p === 'dots') {
                    var dots = document.createElement('span');
                    dots.className = 'tp-page-dots';
                    dots.textContent = '\u2026';
                    controls.appendChild(dots);

                    return;
                }

                controls.appendChild(makeButton(String(p), p, { active: p === current }));
            });

            controls.appendChild(makeButton('&rsaquo;', current + 1, { disabled: current === totalPages }));
            controls.appendChild(makeButton('&raquo;', totalPages, { disabled: current === totalPages }));
        }

        controls.addEventListener('click', function (e) {
            var btn = e.target.closest('.tp-page-btn[data-page]');
            if (!btn) return;

            current = parseInt(btn.getAttribute('data-page'), 10);
            render();
            grid.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        jumpForm.addEventListener('submit', function (e) {
            e.preventDefault();
            current = parseInt(jumpInput.value, 10);
            render();
            grid.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });

        render();
    });
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\frontend\pages\teams.blade.php ENDPATH**/ ?>