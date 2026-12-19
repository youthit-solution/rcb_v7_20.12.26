<?php $__env->startSection('title', __('site.admin.location')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-map-marker-alt apl-title-ico"></i> <?php echo e(__('site.admin.location')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.location')); ?></li>
        </ol>
    </nav>
</div>

<?php
    $isThana = $tab === 'thana';
    $addLabel = $isThana ? __('site.admin.add_thana') : __('site.admin.add_district');
    $addUrl = route('admin.locations.create', $isThana ? ['type' => 'thana'] : []);
?>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.locations.index')); ?>" class="apl-tab <?php echo e(!$isThana ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.districts')); ?>

        </a>
        <a href="<?php echo e(route('admin.locations.index', ['tab' => 'thana'])); ?>" class="apl-tab <?php echo e($isThana ? 'active' : ''); ?>">
            <i class="fas fa-map-pin"></i> <?php echo e(__('site.admin.thanas')); ?>

        </a>
        <a href="<?php echo e($addUrl); ?>" class="apl-tab">
            <i class="fas fa-plus-circle"></i> <?php echo e($addLabel); ?>

        </a>
    </div>
    <a href="<?php echo e($addUrl); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e($addLabel); ?>

    </a>
</div>

<div class="apl-card">
    <div class="apl-filter-row">
        <div class="apl-filters">
            <label for="locLimit" class="apl-label"><?php echo e(__('site.admin.show')); ?></label>
            <select id="locLimit" class="apl-entries-select">
                <?php $__currentLoopData = [10, 25, 50, 100]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($opt); ?>" <?php if($filterLimit == $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <span class="apl-label"><?php echo e(__('site.admin.entries')); ?></span>
            <span class="apl-divider"></span>
            <?php if($isThana): ?>
                <select id="locParent" class="apl-filter-select">
                    <option value=""><?php echo e(__('site.admin.all_districts')); ?></option>
                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($district->id); ?>" <?php if($filterParent == $district->id): echo 'selected'; endif; ?>><?php echo e($district->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            <?php endif; ?>
            <select id="locStatus" class="apl-filter-select">
                <option value=""><?php echo e(__('site.admin.all_status')); ?></option>
                <option value="1" <?php if($filterStatus === '1'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.active')); ?></option>
                <option value="0" <?php if($filterStatus === '0'): echo 'selected'; endif; ?>><?php echo e(__('site.admin.inactive')); ?></option>
            </select>
        </div>
        <div class="apl-search-wrap">
            <i class="fas fa-search"></i>
            <input type="search" id="locSearch" class="apl-search-input" placeholder="<?php echo e(__('site.admin.search_by_name')); ?>" value="<?php echo e($filterSearch); ?>">
        </div>
    </div>

    <div class="apl-scroll">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <?php if($isThana): ?>
                        <th><?php echo e(__('site.admin.thana_name_en')); ?></th>
                        <th><?php echo e(__('site.admin.thana_name_bn')); ?></th>
                        <th><?php echo e(__('site.admin.district')); ?></th>
                    <?php else: ?>
                        <th><?php echo e(__('site.admin.district_name_en')); ?></th>
                        <th><?php echo e(__('site.admin.district_name_bn')); ?></th>
                    <?php endif; ?>
                    <th><?php echo e(__('site.admin.status')); ?></th>
                    <th><?php echo e(__('site.admin.action')); ?></th>
                </tr>
            </thead>
            <tbody id="locTableBody">
                <?php if($locations->count()): ?>
                    <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $location): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($locations->firstItem() + $loop->index); ?></td>
                            <td>
                                <div class="apl-pname"><?php echo e($location->name); ?></div>
                            </td>
                            <td class="apl-muted"><?php echo e($location->name_bn ?: '—'); ?></td>
                            <?php if($isThana): ?>
                                <td class="apl-muted"><?php echo e($location->parent?->name ?? '—'); ?></td>
                            <?php endif; ?>
                            <td>
                                <?php echo $__env->make('backend.partials.status-switch', [
                                    'statusResource' => 'locations',
                                    'statusId' => $location->id,
                                    'statusActive' => (bool) $location->status,
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </td>
                            <td>
                                <div class="apl-acts">
                                    <?php if(!$isThana): ?>
                                        <a href="<?php echo e(route('admin.locations.index', ['tab' => 'thana', 'parent' => $location->id])); ?>" class="apl-act apl-act-view" title="<?php echo e(__('site.admin.thanas')); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M21 12c-2.4 4-5.4 6-9 6c-3.6 0-6.6-2-9-6c2.4-4 5.4-6 9-6c3.6 0 6.6 2 9 6"/></svg>
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?php echo e(route('admin.locations.edit', $location)); ?>" class="apl-act apl-act-edit" title="<?php echo e(__('site.admin.edit')); ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1"/><path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z"/><path d="M16 5l3 3"/></svg>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('admin.locations.destroy', $location)); ?>" class="apl-act-form" onsubmit="return confirm('<?php echo e(__('site.admin.delete_confirm')); ?>')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="apl-act apl-act-delete" title="<?php echo e(__('site.admin.delete')); ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 7l16 0"/><path d="M10 11l0 6"/><path d="M14 11l0 6"/><path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12"/><path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo e($isThana ? 6 : 5); ?>" class="apl-empty">
                            <i class="fas fa-map-marker-alt"></i>
                            <p><?php echo e(__('site.admin.no_locations')); ?></p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="apl-foot">
        <div id="locEntriesInfo">
            <p class="apl-info">
                <?php echo e(__('site.admin.showing')); ?>

                <span><?php echo e($locations->firstItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.to')); ?>

                <span><?php echo e($locations->lastItem() ?: 0); ?></span>
                <?php echo e(__('site.admin.of')); ?>

                <span><?php echo e($locations->total()); ?></span>
                <?php echo e(__('site.admin.entries')); ?>

            </p>
        </div>
        <div id="locPaginationNav">
            <?php echo $__env->make('backend.partials.pagination', ['paginator' => $locations], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>
</div>

<script>
adminLiveTable({
    search: 'locSearch',
    triggers: ['locStatus', 'locParent', 'locLimit'],
    staticParams: [['tab', '<?php echo e($tab); ?>']],
    queryParams: [['search', 'locSearch'], ['status', 'locStatus'], ['parent', 'locParent']],
    limit: 'locLimit',
    pairs: [
        ['#locTableBody', '#locTableBody'],
        ['#locPaginationNav', '#locPaginationNav'],
        ['#locEntriesInfo', '#locEntriesInfo']
    ]
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\locations\index.blade.php ENDPATH**/ ?>