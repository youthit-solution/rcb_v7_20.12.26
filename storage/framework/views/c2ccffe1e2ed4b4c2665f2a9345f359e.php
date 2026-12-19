<?php $__env->startSection('title', $post->exists ? __('site.admin.edit') . ' — ' . $post->title : __('site.admin.add_news')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-newspaper apl-title-ico"></i> <?php echo e($post->exists ? __('site.admin.edit') : __('site.admin.add_news')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.news.index')); ?>"><?php echo e(__('site.admin.news')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($post->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.news.index')); ?>" class="apl-tab <?php echo e($post->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_news')); ?>

        </a>
        <a href="<?php echo e(route('admin.news.create')); ?>" class="apl-tab <?php echo e($post->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_news')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.news.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_news')); ?>

    </a>
</div>

<form method="POST" enctype="multipart/form-data" class="apf-form"
      action="<?php echo e($post->exists ? route('admin.news.update', $post) : route('admin.news.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($post->exists): ?>
        <?php echo method_field('PUT'); ?>
    <?php endif; ?>

    <div class="apf-card">
        <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.news_information')); ?></h3>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.title')); ?> <span class="apf-required">*</span></label>
                <input type="text" name="title" value="<?php echo e(old('title', $post->title)); ?>" placeholder="<?php echo e(__('site.admin.title')); ?>" required>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.title_bn')); ?></label>
                <input type="text" name="title_bn" value="<?php echo e(old('title_bn', $post->title_bn)); ?>" placeholder="<?php echo e(__('site.admin.title_bn')); ?>">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.image')); ?></label>
                <div class="apf-upload">
                    <div class="apf-upload-btn-wrap">
                        <div class="apf-upload-btn">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span><?php echo e(__('site.admin.choose_image')); ?></span>
                        </div>
                        <input type="file" name="image" id="newsImage" accept="image/*" onchange="previewNewsImage(event)">
                    </div>
                    <div class="apf-preview-wrap">
                        <img id="newsImagePreview" src="<?php echo e($post->image ? asset($post->image) : ''); ?>" alt="" class="apf-preview apf-preview-wide" <?php if(! $post->image): ?> style="display:none" <?php endif; ?>>
                        <div class="apf-preview-empty" id="newsImageEmpty" <?php if($post->image): ?> style="display:none" <?php endif; ?>>
                            <i class="fas fa-image"></i>
                        </div>
                    </div>
                </div>
                <div class="apf-file-name" id="newsImageName"></div>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.published_at')); ?> <span class="apf-required">*</span></label>
                <input type="date" name="published_at" value="<?php echo e(old('published_at', $post->published_at?->format('Y-m-d'))); ?>" required>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.excerpt')); ?></label>
                <textarea name="excerpt" rows="3"><?php echo e(old('excerpt', $post->excerpt)); ?></textarea>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.excerpt_bn')); ?></label>
                <textarea name="excerpt_bn" rows="3"><?php echo e(old('excerpt_bn', $post->excerpt_bn)); ?></textarea>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.key_information')); ?></label>
                <div class="apf-hint" style="margin:0 0 10px;"><?php echo e(__('site.admin.key_information_hint')); ?></div>

                <?php
                    $detailRows = old('details', $post->details ?: [
                        ['label' => 'Result', 'value' => ''],
                        ['label' => 'Man of the Match', 'value' => ''],
                        ['label' => 'Date', 'value' => ''],
                        ['label' => 'Time', 'value' => ''],
                        ['label' => 'Venue', 'value' => ''],
                        ['label' => 'Toss', 'value' => ''],
                    ]);
                ?>
                <div class="nw-detail-rows" id="newsDetailRows">
                    <?php $__currentLoopData = $detailRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="nw-detail-row">
                            <input type="text" name="details[<?php echo e($i); ?>][label]" value="<?php echo e($row['label'] ?? ''); ?>" placeholder="<?php echo e(__('site.admin.label')); ?>">
                            <span class="nw-detail-colon">:</span>
                            <input type="text" name="details[<?php echo e($i); ?>][value]" value="<?php echo e($row['value'] ?? ''); ?>" placeholder="<?php echo e(__('site.admin.value')); ?>">
                            <button type="button" class="nw-detail-remove" onclick="removeDetailRow(this)" aria-label="<?php echo e(__('site.admin.remove')); ?>">&times;</button>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <button type="button" class="nw-detail-add" onclick="addDetailRow()">
                    <i class="fas fa-plus"></i> <?php echo e(__('site.admin.add_row')); ?>

                </button>
            </div>
        </div>
    </div>

    <div class="apf-card apf-card-spaced">
        <h3 class="apf-heading"><i class="fas fa-align-left apf-heading-ico"></i> <?php echo e(__('site.admin.content')); ?></h3>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.content')); ?> (English)</label>
                <textarea name="content" rows="14" class="apf-textarea-lg"><?php echo e(old('content', $post->content)); ?></textarea>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.content_bn')); ?></label>
                <textarea name="content_bn" rows="14" class="apf-textarea-lg"><?php echo e(old('content_bn', $post->content_bn)); ?></textarea>
            </div>
        </div>

        <div class="apf-actions">
            <a href="<?php echo e(route('admin.news.index')); ?>" class="apf-cancel">
                <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

            </a>
            <button type="reset" class="apf-reset">
                <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

            </button>
            <button type="submit" class="apf-submit">
                <i class="fas fa-save"></i> <?php echo e(__('site.admin.save')); ?>

            </button>
        </div>
    </div>
</form>

<script>
function previewNewsImage(event) {    var file = event.target.files && event.target.files[0];
    if (!file) return;

    var preview = document.getElementById('newsImagePreview');
    var empty = document.getElementById('newsImageEmpty');
    var name = document.getElementById('newsImageName');

    var reader = new FileReader();
    reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = '';
        if (empty) empty.style.display = 'none';
    };
    reader.readAsDataURL(file);

    if (name) name.textContent = 'Selected: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
}

var newsDetailSeq = 0;

function newsDetailRow(label, value) {
    var wrap = document.getElementById('newsDetailRows');
    if (!wrap) return;

    newsDetailSeq += 1;
    var index = 'n' + newsDetailSeq + Date.now();

    var row = document.createElement('div');
    row.className = 'nw-detail-row';
    row.innerHTML =
        '<input type="text" name="details[' + index + '][label]" placeholder="<?php echo e(__('site.admin.label')); ?>">' +
        '<span class="nw-detail-colon">:</span>' +
        '<input type="text" name="details[' + index + '][value]" placeholder="<?php echo e(__('site.admin.value')); ?>">' +
        '<button type="button" class="nw-detail-remove" onclick="removeDetailRow(this)" aria-label="<?php echo e(__('site.admin.remove')); ?>">&times;</button>';

    row.querySelector('[name$="[label]"]').value = label || '';
    row.querySelector('[name$="[value]"]').value = value || '';
    wrap.appendChild(row);
}

function addDetailRow() {
    newsDetailRow('', '');
}

function removeDetailRow(button) {
    var row = button.closest('.nw-detail-row');
    if (row) row.remove();
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\news\form.blade.php ENDPATH**/ ?>