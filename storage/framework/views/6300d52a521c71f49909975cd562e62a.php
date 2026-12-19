<?php $__env->startSection('title', __('site.admin.about_page')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-info-circle apl-title-ico"></i> <?php echo e(__('site.admin.about_page')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e(__('site.admin.about_page')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.pages.about.edit')); ?>" class="apl-tab active">
            <i class="fas fa-pen-to-square"></i> <?php echo e(__('site.admin.edit')); ?>

        </a>
    </div>
    <div class="apl-tabs-actions">
        <a href="<?php echo e(route('pages.about')); ?>" target="_blank" class="apl-exportbtn">
            <i class="fas fa-arrow-up-right-from-square"></i> <?php echo e(__('site.admin.view_page')); ?>

        </a>
    </div>
</div>

<form method="POST" action="<?php echo e(route('admin.pages.about.update')); ?>" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php echo method_field('PUT'); ?>

    <?php if($errors->any()): ?>
        <div class="admin-flash admin-flash-error" role="alert">
            <i class="fas fa-circle-exclamation"></i>
            <span><?php echo e($errors->first()); ?></span>
        </div>
    <?php endif; ?>

    <div class="apf-card">
        <h3 class="apf-heading"><i class="fas fa-circle-info apf-heading-ico"></i> <?php echo e(__('site.admin.about_page')); ?></h3>
        <div class="apf-hint" style="margin:-12px 0 16px;"><?php echo e(__('site.admin.site_settings_note')); ?> <?php echo e(__('site.admin.page_content_hint')); ?></div>

        <div class="apf-group about-image-group">
            <label for="aboutImageInput"><?php echo e(__('site.admin.about_image')); ?></label>
            <div class="about-image-editor">
                <img
                    class="about-image-preview"
                    id="aboutImagePreview"
                    src="<?php echo e(asset($aboutImage)); ?>"
                    alt="<?php echo e(__('site.admin.about_image')); ?>"
                >
                <div class="about-image-controls">
                    <input type="file" id="aboutImageInput" name="about_image" accept="image/jpeg,image/png,image/webp">
                    <div class="apf-hint"><?php echo e(__('site.admin.about_image_hint')); ?></div>
                    <?php if($aboutImage !== 'images/about/about-1760654278-9326.webp'): ?>
                        <label class="about-default-image">
                            <input type="checkbox" name="remove_about_image" value="1" <?php echo e(old('remove_about_image') ? 'checked' : ''); ?>>
                            <?php echo e(__('site.admin.use_default_image')); ?>

                        </label>
                    <?php endif; ?>
                    <?php $__errorArgs = ['about_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="apf-hint apf-hint-error"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        <?php $__currentLoopData = $sections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="apf-row">
                <div class="apf-group">
                    <label><?php echo e($section['label']); ?> (EN)</label>
                    <textarea name="<?php echo e($section['key']); ?>" rows="<?php echo e($section['rows']); ?>"><?php echo e(old($section['key'], $section['en'])); ?></textarea>
                </div>
                <div class="apf-group">
                    <label><?php echo e($section['label']); ?> (BN)</label>
                    <textarea name="<?php echo e($section['key']); ?>_bn" rows="<?php echo e($section['rows']); ?>"><?php echo e(old($section['key'] . '_bn', $section['bn'])); ?></textarea>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.about.since')); ?></label>
                <input type="text" name="about_since" value="<?php echo e(old('about_since', $since)); ?>">
            </div>
        </div>

        <div class="about-custom-sections">
            <div class="about-custom-sections-head">
                <div>
                    <h4><?php echo e(__('site.admin.about_custom_sections')); ?></h4>
                    <p class="apf-hint"><?php echo e(__('site.admin.about_custom_sections_hint')); ?></p>
                </div>
                <button type="button" class="apf-add-btn" id="addAboutSection">
                    <i class="fas fa-plus"></i> <?php echo e(__('site.admin.add_about_section')); ?>

                </button>
            </div>

            <div id="aboutSections">
                <?php $__currentLoopData = old('about_custom_sections', $customSections); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $section): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="about-custom-section" data-about-section>
                        <div class="about-custom-section-head">
                            <strong><?php echo e(__('site.admin.about_section')); ?> <span data-section-number><?php echo e($loop->iteration); ?></span></strong>
                            <button type="button" class="apf-stat-del" data-remove-about-section aria-label="<?php echo e(__('site.admin.delete')); ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="apf-row">
                            <div class="apf-group">
                                <label><?php echo e(__('site.admin.about_section_title')); ?> (EN)</label>
                                <input type="text" name="about_custom_sections[<?php echo e($index); ?>][title]" value="<?php echo e($section['title'] ?? ''); ?>" maxlength="150" required>
                            </div>
                            <div class="apf-group">
                                <label><?php echo e(__('site.admin.about_section_title')); ?> (BN)</label>
                                <input type="text" name="about_custom_sections[<?php echo e($index); ?>][title_bn]" value="<?php echo e($section['title_bn'] ?? ''); ?>" maxlength="150">
                            </div>
                            <div class="apf-group">
                                <label><?php echo e(__('site.admin.about_section_body')); ?> (EN)</label>
                                <textarea name="about_custom_sections[<?php echo e($index); ?>][body]" rows="4" maxlength="5000" required><?php echo e($section['body'] ?? ''); ?></textarea>
                            </div>
                            <div class="apf-group">
                                <label><?php echo e(__('site.admin.about_section_body')); ?> (BN)</label>
                                <textarea name="about_custom_sections[<?php echo e($index); ?>][body_bn]" rows="4" maxlength="5000"><?php echo e($section['body_bn'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="apf-actions">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="apf-cancel">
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

    <template id="aboutSectionTemplate">
        <article class="about-custom-section" data-about-section>
            <div class="about-custom-section-head">
                <strong><?php echo e(__('site.admin.about_section')); ?> <span data-section-number></span></strong>
                <button type="button" class="apf-stat-del" data-remove-about-section aria-label="<?php echo e(__('site.admin.delete')); ?>">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="apf-row">
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.about_section_title')); ?> (EN)</label>
                    <input type="text" name="about_custom_sections[__INDEX__][title]" maxlength="150" required>
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.about_section_title')); ?> (BN)</label>
                    <input type="text" name="about_custom_sections[__INDEX__][title_bn]" maxlength="150">
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.about_section_body')); ?> (EN)</label>
                    <textarea name="about_custom_sections[__INDEX__][body]" rows="4" maxlength="5000" required></textarea>
                </div>
                <div class="apf-group">
                    <label><?php echo e(__('site.admin.about_section_body')); ?> (BN)</label>
                    <textarea name="about_custom_sections[__INDEX__][body_bn]" rows="4" maxlength="5000"></textarea>
                </div>
            </div>
        </article>
    </template>
</form>

<script>
    (function () {
        var imageInput = document.getElementById('aboutImageInput');
        var imagePreview = document.getElementById('aboutImagePreview');
        var sections = document.getElementById('aboutSections');
        var sectionTemplate = document.getElementById('aboutSectionTemplate');
        var nextIndex = sections ? sections.querySelectorAll('[data-about-section]').length : 0;

        if (imageInput && imagePreview) {
            imageInput.addEventListener('change', function () {
                var file = imageInput.files && imageInput.files[0];
                if (!file) return;
                imagePreview.src = URL.createObjectURL(file);
            });
        }

        function refreshSectionNumbers() {
            if (!sections) return;
            sections.querySelectorAll('[data-about-section]').forEach(function (section, index) {
                section.querySelector('[data-section-number]').textContent = String(index + 1);
            });
        }

        document.getElementById('addAboutSection').addEventListener('click', function () {
            var html = sectionTemplate.innerHTML.replace(/__INDEX__/g, String(nextIndex++));
            sections.insertAdjacentHTML('beforeend', html);
            refreshSectionNumbers();
        });

        document.addEventListener('click', function (event) {
            var removeButton = event.target.closest('[data-remove-about-section]');
            if (!removeButton) return;
            removeButton.closest('[data-about-section]').remove();
            refreshSectionNumbers();
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\pages\about.blade.php ENDPATH**/ ?>