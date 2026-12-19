<?php $__env->startSection('title', __('site.admin.applications')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-user-plus apl-title-ico"></i> <?php echo e(__('site.admin.applications')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.applications')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.applications.index')); ?>" class="apl-tab active">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_registrations')); ?>

        </a>
        <a href="<?php echo e(route('be-a-player.create')); ?>" target="_blank" class="apl-tab">
            <i class="fas fa-external-link-alt"></i> <?php echo e(__('site.admin.registration_form')); ?>

        </a>
    </div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('admin.applications.export', request()->only(['search', 'role']))); ?>" class="apl-exportbtn" id="regExport">
            <i class="fas fa-download"></i> <?php echo e(__('site.admin.export_excel')); ?>

        </a>
    </div>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="regLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="regLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <select id="regRole" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_roles')); ?></option>
                <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterRole === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="regSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_name_phone_email')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo e(__('site.admin.image')); ?></th>
                    <th><?php echo e(__('site.admin.name_en')); ?></th>
                    <th><?php echo e(__('site.admin.phone')); ?></th>
                    <th><?php echo e(__('site.admin.email')); ?></th>
                    <th><?php echo e(__('site.admin.playing_role')); ?></th>
                    <th><?php echo e(__('site.admin.district')); ?></th>
                    <th><?php echo e(__('site.admin.date')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="regTableBody">
                <?php if($applications->count()): ?>
                    <?php $__currentLoopData = $applications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $application): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($applications->firstItem() + $loop->index); ?></td>
                            <td>
                                <div class="apl-avatar-wrap">
                                    <?php if($application->photo): ?>
                                        <img src="<?php echo e(asset($application->photo)); ?>" class="apl-avatar" alt="<?php echo e($application->name); ?>">
                                    <?php else: ?>
                                        <div class="apl-avatar-placeholder"><i class="fas fa-user"></i></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="apl-pname"><?php echo e($application->name); ?></div>
                                <?php if($application->jersey_size): ?>
                                    <div class="apl-psub"><?php echo e($application->jersey_size); ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="apl-muted"><a href="tel:<?php echo e($application->phone); ?>" class="reg-link"><?php echo e($application->phone); ?></a></td>
                            <td class="apl-muted"><a href="mailto:<?php echo e($application->email); ?>" class="reg-link"><?php echo e($application->email); ?></a></td>
                            <td><span class="apl-role-badge"><?php echo e($application->preferred_role ?: '—'); ?></span></td>
                            <td class="apl-muted"><?php echo e($application->presentDistrict?->name ?: '—'); ?></td>
                            <td>
                                <div class="apl-date-text"><?php echo e($application->created_at?->format('d M Y')); ?></div>
                                <div class="apl-time-text"><?php echo e($application->created_at?->format('h:i A')); ?></div>
                            </td>
                            <td>
                                <div class="apl-acts">
                                    <button type="button" class="apl-act apl-act-view" data-reg-open title="<?php echo e(__('site.admin.view')); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6-2-9-6c2.4-4 5.4-6 9-6c3.6 0 6.6 2 9 6"/></svg>
                                    </button>
                                    <form method="POST" action="<?php echo e(route('admin.applications.destroy', $application)); ?>" class="apl-act-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="apl-act apl-act-delete" title="<?php echo e(__('site.admin.delete')); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                        </button>
                                    </form>
                                </div>
                                <template class="reg-detail">
                                    <div class="reg-detail-head">
                                        <div class="reg-detail-photo">
                                            <?php if($application->photo): ?>
                                                <img src="<?php echo e(asset($application->photo)); ?>" alt="<?php echo e($application->name); ?>">
                                            <?php else: ?>
                                                <i class="fas fa-user"></i>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <h4><?php echo e($application->name); ?></h4>
                                            <p><?php echo e($application->preferred_role ?: '—'); ?><?php if($application->jersey_size): ?> • <?php echo e($application->jersey_size); ?><?php endif; ?></p>
                                            <span class="apl-status-badge active"><?php echo e(__('site.admin.registered_on')); ?>: <?php echo e($application->created_at?->format('d M Y, h:i A')); ?></span>
                                        </div>
                                    </div>
                                    <div class="reg-detail-grid">
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.phone')); ?></span><strong><?php echo e($application->phone ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.email')); ?></span><strong><?php echo e($application->email ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.dob')); ?></span><strong><?php echo e($application->dob?->format('d M Y') ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.age')); ?></span><strong><?php echo e($application->age ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.be_a_player_page.village')); ?></span><strong><?php echo e($application->present_village ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.district')); ?></span><strong><?php echo e($application->presentDistrict?->name ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.thana')); ?></span><strong><?php echo e($application->presentThana?->name ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.post_office')); ?></span><strong><?php echo e($application->present_post_office ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.be_a_player_page.village')); ?> (<?php echo e(__('site.be_a_player_page.permanent_address')); ?>)</span><strong><?php echo e($application->permanent_village ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.district')); ?> (<?php echo e(__('site.be_a_player_page.permanent_address')); ?>)</span><strong><?php echo e($application->permanentDistrict?->name ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.thana')); ?> (<?php echo e(__('site.be_a_player_page.permanent_address')); ?>)</span><strong><?php echo e($application->permanentThana?->name ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.post_office')); ?> (<?php echo e(__('site.be_a_player_page.permanent_address')); ?>)</span><strong><?php echo e($application->permanent_post_office ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.be_a_player_page.nationality')); ?></span><strong><?php echo e($application->nationality ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.religion')); ?></span><strong><?php echo e($application->religion ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.admin.blood_group')); ?></span><strong><?php echo e($application->blood_group ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.be_a_player_page.height')); ?></span><strong><?php echo e($application->height ?: '—'); ?></strong></div>
                                        <div class="reg-detail-item"><span><?php echo e(__('site.be_a_player_page.facebook_id')); ?></span><strong><?php echo e($application->facebook_id ?: '—'); ?></strong></div>
                                    </div>
                                    <?php if($application->message): ?>
                                        <div class="reg-detail-message">
                                            <span><?php echo e(__('site.be_a_player_page.message')); ?></span>
                                            <p><?php echo e($application->message); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </template>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="apl-empty">
                            <i class="fas fa-user-plus"></i>
                            <p><?php echo e(__('site.admin.no_registrations')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="regEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($applications->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($applications->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($applications->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="regPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $applications], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<div class="reg-modal" id="regModal" aria-hidden="true">
    <div class="reg-modal-backdrop" data-reg-close></div>
    <div class="reg-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="regModalTitle">
        <div class="reg-modal-head">
            <h3 id="regModalTitle"><i class="fas fa-id-card"></i> <?php echo e(__('site.admin.registration_details')); ?></h3>
            <button type="button" class="reg-modal-x" data-reg-close aria-label="<?php echo e(__('site.admin.close')); ?>">&times;</button>
        </div>
        <div class="reg-modal-body" id="regModalBody"></div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'regSearch',
    triggers: ['regRole', 'regLimit'],
    queryParams: [['search', 'regSearch'], ['role', 'regRole']],
    limit: 'regLimit',
    pairs: [
        ['#regTableBody', '#regTableBody'],
        ['#regPaginationNav', '#regPaginationNav'],
        ['#regEntriesInfo', '#regEntriesInfo']
    ],
    exportBtn: 'regExport',
    exportUrl: '<?php echo e(route('admin.applications.export')); ?>'
});

(function () {
    var modal = document.getElementById('regModal');
    var modalBody = document.getElementById('regModalBody');
    if (!modal || !modalBody) return;

    function openModal(button) {
        var row = button.closest('tr');
        var template = row ? row.querySelector('template.reg-detail') : null;
        modalBody.innerHTML = template ? template.innerHTML : '';
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        modalBody.innerHTML = '';
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function (event) {
        var opener = event.target.closest('[data-reg-open]');
        if (opener) {
            openModal(opener);
            return;
        }
        if (event.target.closest('[data-reg-close]')) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });
})();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\applications\index.blade.php ENDPATH**/ ?>