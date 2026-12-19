<?php $__env->startSection('title', $player->exists ? __('site.admin.edit') . ' — ' . $player->name : __('site.admin.add_player')); ?>

<?php $__env->startSection('content'); ?>
<div class="apl-head">
    <h2 class="apl-title"><i class="fas fa-user-plus apl-title-ico"></i> <?php echo e($player->exists ? __('site.admin.edit') : __('site.admin.add_player')); ?></h2>
    <nav>
        <ol class="apl-crumb">
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin.dashboard')); ?> /</a></li>
            <li><a class="apl-crumb-link" href="<?php echo e(route('admin.players.index')); ?>"><?php echo e(__('site.admin.players')); ?> /</a></li>
            <li class="apl-crumb-current"><?php echo e($player->exists ? __('site.admin.edit') : __('site.admin.add')); ?></li>
        </ol>
    </nav>
</div>

<div class="apl-tabs-row">
    <div class="apl-tabs">
        <a href="<?php echo e(route('admin.players.index')); ?>" class="apl-tab <?php echo e($player->exists ? 'active' : ''); ?>">
            <i class="fas fa-list"></i> <?php echo e(__('site.admin.manage_players')); ?>

        </a>
        <a href="<?php echo e(route('admin.players.create')); ?>" class="apl-tab <?php echo e($player->exists ? '' : 'active'); ?>">
            <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_player')); ?>

        </a>
    </div>
    <a href="<?php echo e(route('admin.players.create')); ?>" class="apl-addbtn">
        <i class="fas fa-plus-circle"></i> <?php echo e(__('site.admin.add_player')); ?>

    </a>
</div>

<div class="apf-card">
    <h3 class="apf-heading"><i class="fas fa-info-circle apf-heading-ico"></i> <?php echo e(__('site.admin.player_information')); ?></h3>

    <form method="POST" enctype="multipart/form-data" class="apf-form"
          action="<?php echo e($player->exists ? route('admin.players.update', $player) : route('admin.players.store')); ?>">
        <?php echo csrf_field(); ?>
        <?php if($player->exists): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.player_image')); ?></label>
                <div class="apf-upload">
                    <div class="apf-upload-btn-wrap">
                        <div class="apf-upload-btn">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span><?php echo e(__('site.admin.choose_image')); ?></span>
                        </div>
                        <input type="file" name="photo" id="photo" accept="image/*" onchange="previewImage(event)">
                    </div>
                    <div class="apf-preview-wrap">
                        <img id="imagePreview" src="<?php echo e($player->photo ? asset($player->photo) : asset('images/user_profile.png')); ?>" alt="Preview" class="apf-preview">
                    </div>
                </div>
                <div class="apf-file-name" id="photoFileName"></div>
            </div>

            <div class="apf-group">
                <label><?php echo e(__('site.admin.select_role_icon')); ?></label>
                <div class="apf-icon-grid">
                    <?php $__empty_1 = true; $__currentLoopData = $roleIcons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $icon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <label class="apf-icon-option <?php echo e(old('role_icon_id', $player->role_icon_id) == $icon->id ? 'selected' : ''); ?>">
                            <input type="radio" name="role_icon_id" value="<?php echo e($icon->id); ?>" <?php if(old('role_icon_id', $player->role_icon_id) == $icon->id): echo 'checked'; endif; ?>>
                            <span class="apf-radio"></span>
                            <span class="apf-icon-box">
                                <?php if($icon->is_image): ?>
                                    <img src="<?php echo e(asset($icon->icon)); ?>" alt="<?php echo e($icon->display_name); ?>">
                                <?php else: ?>
                                    <i class="<?php echo e($icon->icon ?: 'fas fa-user-tie'); ?>"></i>
                                <?php endif; ?>
                            </span>
                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="apf-empty-note"><?php echo e(__('site.admin.no_data')); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.first_name_en')); ?> <span class="apf-required">*</span></label>
                <input type="text" name="name" value="<?php echo e(old('name', $player->name)); ?>" placeholder="Enter first name in English" required>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.first_name_bn')); ?></label>
                <input type="text" name="name_bn" value="<?php echo e(old('name_bn', $player->name_bn)); ?>" placeholder="বাংলায় নাম লিখুন">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.district')); ?></label>
                <select name="district_id" id="districtSelect" onchange="filterThanas(this.value)">
                    <option value="">-- <?php echo e(__('site.admin.select_district')); ?> --</option>
                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($district->id); ?>" <?php if(old('district_id', $player->district_id) == $district->id): echo 'selected'; endif; ?>><?php echo e($district->display_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.thana')); ?></label>
                <select name="thana_id" id="thanaSelect">
                    <option value="">-- <?php echo e(__('site.admin.select_thana')); ?> --</option>
                    <?php $__currentLoopData = $thanas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $thana): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($thana->id); ?>" data-district="<?php echo e($thana->parent_id); ?>" <?php if(old('thana_id', $player->thana_id) == $thana->id): echo 'selected'; endif; ?>><?php echo e($thana->display_name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.village')); ?></label>
                <input type="text" name="village" value="<?php echo e(old('village', $player->village)); ?>" placeholder="Enter village name">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.post_office')); ?></label>
                <input type="text" name="post_office" value="<?php echo e(old('post_office', $player->post_office)); ?>" placeholder="Enter post office name">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.religion')); ?></label>
                <select name="religion">
                    <?php $__currentLoopData = ['Islam', 'Hinduism', 'Christianity', 'Buddhism', 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opt); ?>" <?php if(old('religion', $player->religion ?? 'Islam') === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.blood_group')); ?></label>
                <select name="blood_group">
                    <option value="">-- <?php echo e(__('site.admin.select_blood_group')); ?> --</option>
                    <?php $__currentLoopData = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opt); ?>" <?php if(old('blood_group', $player->blood_group) === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.playing_role')); ?> <span class="apf-required">*</span></label>
                <select name="role" required>
                    <?php $__currentLoopData = ['Batsman', 'Bowler', 'All-rounder', 'Wicketkeeper']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($role); ?>" <?php if(old('role', $player->role) === $role): echo 'selected'; endif; ?>><?php echo e(__('site.roles.' . str_replace(['-', ' '], '_', strtolower($role)))); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.jersey_number')); ?></label>
                <input type="number" name="jersey_number" value="<?php echo e(old('jersey_number', $player->jersey_number)); ?>">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.dob')); ?></label>
                <input type="date" name="date_of_birth" value="<?php echo e(old('date_of_birth', $player->date_of_birth?->format('Y-m-d'))); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.nationality')); ?></label>
                <input type="text" name="nationality" value="<?php echo e(old('nationality', $player->nationality ?? 'Bangladesh')); ?>" placeholder="Enter nationality">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.batting_style')); ?></label>
                <?php
                    $battingOptions = ['Right Handed', 'Left Handed'];
                    $currentBatting = old('batting_style', $player->exists ? $player->batting_style : 'Right Handed');
                ?>
                <select name="batting_style">
                    <option value="">--</option>
                    <?php $__currentLoopData = array_merge($battingOptions, ($currentBatting && ! in_array($currentBatting, $battingOptions)) ? [$currentBatting] : []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opt); ?>" <?php if($currentBatting === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.bowling_style')); ?></label>
                <?php
                    $bowlingOptions = ['Right Arm Fast', 'Right Arm Medium', 'Left Arm Fast', 'Left Arm Medium', 'Right Arm Off Break', 'Right Arm Leg Break', 'Left Arm Orthodox Spin', 'Left Arm Wrist Spin'];
                    $currentBowling = old('bowling_style', $player->bowling_style);
                ?>
                <select name="bowling_style">
                    <option value="">-- <?php echo e(__('site.admin.select_bowling_style')); ?> --</option>
                    <?php $__currentLoopData = array_merge($bowlingOptions, ($currentBowling && ! in_array($currentBowling, $bowlingOptions)) ? [$currentBowling] : []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($opt); ?>" <?php if($currentBowling === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.debut')); ?></label>
                <input type="date" name="debut" value="<?php echo e(old('debut', $player->debut?->format('Y-m-d'))); ?>">
            </div>
            <div class="apf-group">
                <label><?php echo e(__('site.admin.player_tag')); ?></label>
                <input type="text" name="player_tag" value="<?php echo e(old('player_tag', $player->player_tag)); ?>" placeholder="e.g., The Wall, Master Blaster">
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.description_en')); ?></label>
                <textarea name="bio" placeholder="Enter player description in English"><?php echo e(old('bio', $player->bio)); ?></textarea>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.description_bn')); ?></label>
                <textarea name="bio_bn" placeholder="বাংলায় প্লেয়ারের বর্ণনা লিখুন"><?php echo e(old('bio_bn', $player->bio_bn)); ?></textarea>
            </div>
        </div>

        <div class="apf-row">
            <div class="apf-group">
                <label><?php echo e(__('site.admin.status')); ?></label>
                <?php echo $__env->make('backend.partials.status-control', [
                    'statusName' => 'status',
                    'statusId' => 'playerStatus',
                    'statusActive' => (bool) old('status', $player->status ?? true),
                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <div class="apf-group">
                <label>Frontend Show <span class="apf-hint" style="display:inline;">(Not Show = will not appear on the website)</span></label>
                <div class="apf-toggle">
                    <label class="apf-toggle-option <?php echo e(old('frontend_show', $player->exists ? $player->frontend_show : false) ? 'active' : ''); ?>" id="frontendShowLabel">
                        <input type="radio" name="frontend_show" value="1" <?php if(old('frontend_show', $player->exists ? $player->frontend_show : false)): echo 'checked'; endif; ?> onchange="toggleFrontendShow(true)">
                        <span class="apf-toggle-icon">👁️</span>
                        <span>Show</span>
                    </label>
                    <label class="apf-toggle-option <?php echo e(old('frontend_show', $player->exists ? $player->frontend_show : false) ? '' : 'active'); ?>" id="frontendNotShowLabel">
                        <input type="radio" name="frontend_show" value="0" <?php if(! old('frontend_show', $player->exists ? $player->frontend_show : false)): echo 'checked'; endif; ?> onchange="toggleFrontendShow(false)">
                        <span class="apf-toggle-icon">🚫</span>
                        <span>Not</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="apf-actions">
            <a href="<?php echo e(route('admin.players.index')); ?>" class="apf-cancel">
                <i class="fas fa-arrow-left"></i> <?php echo e(__('site.admin.cancel')); ?>

            </a>
            <button type="reset" class="apf-reset">
                <i class="fas fa-undo-alt"></i> <?php echo e(__('site.admin.reset')); ?>

            </button>
            <button type="submit" class="apf-submit">
                <i class="fas fa-save"></i> <?php echo e($player->exists ? __('site.admin.save') : __('site.admin.save_player')); ?>

            </button>
        </div>
    </form>
</div>

<script>
function filterThanas(districtId) {
    var thanaSelect = document.getElementById('thanaSelect');
    if (!thanaSelect) return;
    var options = thanaSelect.querySelectorAll('option[data-district]');
    options.forEach(function (opt) {
        opt.style.display = (!districtId || opt.getAttribute('data-district') === districtId) ? '' : 'none';
    });
    if (districtId) {
        var current = thanaSelect.selectedOptions[0];
        if (current && current.getAttribute('data-district') && current.getAttribute('data-district') !== districtId) {
            thanaSelect.value = '';
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    var districtSelect = document.getElementById('districtSelect');
    if (districtSelect && districtSelect.value) filterThanas(districtSelect.value);
});

function toggleFrontendShow(show) {
    var s = document.getElementById('frontendShowLabel');
    var n = document.getElementById('frontendNotShowLabel');
    if (s) s.classList.toggle('active', show);
    if (n) n.classList.toggle('active', !show);
}

function previewImage(event) {
    var preview = document.getElementById('imagePreview');
    var fileNameDisplay = document.getElementById('photoFileName');
    var file = event.target.files[0];
    if (file) {
        var reader = new FileReader();
        reader.onload = function (e) { preview.src = e.target.result; };
        reader.readAsDataURL(file);
        if (fileNameDisplay) {
            fileNameDisplay.textContent = 'Selected: ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        }
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backend.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views\backend\players\form.blade.php ENDPATH**/ ?>