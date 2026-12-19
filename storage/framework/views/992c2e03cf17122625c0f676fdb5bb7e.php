<?php $__env->startSection('title', __('site.be_a_player')); ?>

<?php $__env->startSection('full_title', 'Player Registration | RCB'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $phoneDigits = preg_replace('/\D+/', '', (string) old('phone', ''));
        if (str_starts_with($phoneDigits, '88') && strlen($phoneDigits) === 13) {
            $phoneDigits = substr($phoneDigits, 2);
        }
        $phoneDigits = substr($phoneDigits, 0, 11);
        $phoneDisplay = strlen($phoneDigits) > 7
            ? substr($phoneDigits, 0, 4) . ' ' . substr($phoneDigits, 4, 3) . ' ' . substr($phoneDigits, 7)
            : (strlen($phoneDigits) > 4 ? substr($phoneDigits, 0, 4) . ' ' . substr($phoneDigits, 4) : $phoneDigits);
    ?>
    <section class="pr-section">
        <div class="pr-blob pr-blob-1" aria-hidden="true"></div>
        <div class="pr-blob pr-blob-2" aria-hidden="true"></div>

        <div class="pr-wrap">
            <div class="pr-title">
                <span class="pr-eyebrow">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?php echo e(__('site.be_a_player_page.eyebrow')); ?>

                </span>
                <h1><span class="pr-gradient"><?php echo e(__('site.be_a_player_page.lets_play')); ?></span></h1>
            </div>

            <div class="pr-layout pr-layout-centered">
                <div class="pr-card">
                    <?php if(session('success')): ?>
                        <div class="pr-alert success">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('be-a-player.store')); ?>" enctype="multipart/form-data" class="pr-form">
                        <?php echo csrf_field(); ?>

                        <div class="pr-upload-row">
                            <label for="photo" class="pr-upload-area">
                                <span class="pr-upload-ico">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                                </span>
                                <span class="pr-upload-text"><?php echo e(__('site.be_a_player_page.click_upload')); ?></span>
                                <span class="pr-upload-hint"><?php echo e(__('site.be_a_player_page.supported')); ?></span>
                                <input type="file" name="photo" id="photo" accept="image/*">
                            </label>
                            <div class="pr-preview-col">
                                <div class="pr-preview">
                                    <img src="<?php echo e(is_string(old('photo')) ? asset(old('photo')) : asset('images/user_profile.webp')); ?>" alt="Preview" id="imagePreview">
                                </div>
                                <p class="pr-preview-label"><?php echo e(__('site.be_a_player_page.preview')); ?></p>
                            </div>
                        </div>

                        <div class="pr-sec">
                            <span class="pr-sec-num">01</span>
                            <h3><?php echo e(__('site.be_a_player_page.personal_info')); ?></h3>
                        </div>
                        <div class="pr-grid">
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.full_name')); ?> <em>*</em></label>
                                <div class="pr-input-ico">
                                    <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 0115 0"/></svg></span>
                                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.email')); ?> <span class="pr-optional">(Optional)</span></label>
                                <div class="pr-input-ico">
                                    <span><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/></svg></span>
                                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" pattern="[^@\s]+@[Gg][Mm][Aa][Ii][Ll]\.com" title="<?php echo e(__('site.be_a_player_page.email_format_error')); ?>">
                                </div>
                                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.phone')); ?> <em>*</em></label>
                                <div class="pr-phone-control">
                                    <span class="pr-phone-prefix" aria-label="Bangladesh country code">
                                        <span class="pr-bd-flag" aria-hidden="true"></span>
                                        <span>+88</span>
                                    </span>
                                    <input type="tel" name="phone" id="phone" value="<?php echo e($phoneDisplay); ?>" placeholder="0171 234 5678" inputmode="tel" autocomplete="tel-national" pattern="01[0-9]{2}\s?[0-9]{3}\s?[0-9]{4}" maxlength="16" title="<?php echo e(__('site.be_a_player_page.phone_format_error')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.dob')); ?> <em>*</em></label>
                                <input type="date" name="dob" value="<?php echo e(old('dob')); ?>" required>
                                <?php $__errorArgs = ['dob'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.preferred_role')); ?> <em>*</em></label>
                                <select name="preferred_role" required>
                                    <option value=""><?php echo e(__('site.select')); ?></option>
                                    <?php $__currentLoopData = ['Batsman', 'Bowler', 'All-rounder', 'Wicketkeeper']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($role); ?>" <?php if(old('preferred_role') === $role): echo 'selected'; endif; ?>><?php echo e(__('site.roles.' . str_replace(['-', ' '], '_', strtolower($role)))); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['preferred_role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.jersey_size')); ?> <em>*</em></label>
                                <select name="jersey_size" required>
                                    <option value=""><?php echo e(__('site.be_a_player_page.select_jersey')); ?></option>
                                    <?php $__currentLoopData = ['S/36', 'M/38', 'L/40', 'XL/42', 'XXL/44']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $size): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($size); ?>" <?php if(old('jersey_size') === $size): echo 'selected'; endif; ?>><?php echo e($size); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['jersey_size'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="pr-sec">
                            <span class="pr-sec-num">02</span>
                            <h3><?php echo e(__('site.be_a_player_page.present_address')); ?></h3>
                        </div>
                        <div class="pr-grid">
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.village')); ?> <em>*</em></label>
                                <input type="text" name="present_village" id="present_village" value="<?php echo e(old('present_village')); ?>">
                                <?php $__errorArgs = ['present_village'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.district')); ?> <em>*</em></label>
                                <select name="present_district_id" id="present_district" required>
                                    <option value=""><?php echo e(__('site.admin.select_district')); ?></option>
                                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($district->id); ?>" <?php if(old('present_district_id') == $district->id): echo 'selected'; endif; ?>><?php echo e($district->display_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['present_district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.thana')); ?> <em>*</em></label>
                                <select name="present_thana_id" id="present_thana" required disabled>
                                    <option value=""><?php echo e(__('site.admin.select_thana')); ?></option>
                                    <?php $__currentLoopData = $thanas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $thana): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($thana->id); ?>" data-district="<?php echo e($thana->parent_id); ?>" <?php if(old('present_thana_id') == $thana->id): echo 'selected'; endif; ?>><?php echo e($thana->display_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['present_thana_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.post_office')); ?> <em>*</em></label>
                                <input type="text" name="present_post_office" value="<?php echo e(old('present_post_office')); ?>">
                            </div>
                        </div>

                        <div class="pr-sec pr-sec-permanent">
                            <div class="pr-sec-permanent-heading">
                                <span class="pr-sec-num">03</span>
                                <h3><?php echo e(__('site.be_a_player_page.permanent_address')); ?></h3>
                            </div>
                            <label class="pr-same-check">
                                <input type="checkbox" id="sameAsPresent" name="same_as_present" value="1" <?php if(old('same_as_present')): echo 'checked'; endif; ?>>
                                <span><?php echo e(__('site.be_a_player_page.same_as_present')); ?></span>
                            </label>
                        </div>
                        <div class="pr-grid" id="permanentGrid">
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.village')); ?> <em>*</em></label>
                                <input type="text" name="permanent_village" id="permanent_village" value="<?php echo e(old('permanent_village')); ?>">
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.district')); ?> <em>*</em></label>
                                <select name="permanent_district_id" id="permanent_district">
                                    <option value=""><?php echo e(__('site.admin.select_district')); ?></option>
                                    <?php $__currentLoopData = $districts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($district->id); ?>" <?php if(old('permanent_district_id') == $district->id): echo 'selected'; endif; ?>><?php echo e($district->display_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.thana')); ?> <em>*</em></label>
                                <select name="permanent_thana_id" id="permanent_thana" disabled>
                                    <option value=""><?php echo e(__('site.admin.select_thana')); ?></option>
                                    <?php $__currentLoopData = $thanas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $thana): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($thana->id); ?>" data-district="<?php echo e($thana->parent_id); ?>" <?php if(old('permanent_thana_id') == $thana->id): echo 'selected'; endif; ?>><?php echo e($thana->display_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['permanent_thana_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="pr-error"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.post_office')); ?> <em>*</em></label>
                                <input type="text" name="permanent_post_office" id="permanent_post_office" value="<?php echo e(old('permanent_post_office')); ?>">
                            </div>
                        </div>

                        <div class="pr-sec">
                            <span class="pr-sec-num">04</span>
                            <h3><?php echo e(__('site.be_a_player_page.other_info')); ?></h3>
                        </div>
                        <div class="pr-grid">
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.nationality')); ?> <em>*</em></label>
                                <select name="nationality">
                                    <option value="Bangladeshi"><?php echo e(__('site.be_a_player_page.bangladeshi')); ?></option>
                                </select>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.religion')); ?> <em>*</em></label>
                                <select name="religion">
                                    <?php $__currentLoopData = ['Islam', 'Hinduism', 'Christianity', 'Buddhism', 'Other']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt); ?>" <?php if(old('religion', 'Islam') === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.admin.blood_group')); ?> <em>*</em></label>
                                <select name="blood_group">
                                    <option value=""><?php echo e(__('site.admin.select_blood_group')); ?></option>
                                    <?php $__currentLoopData = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($opt); ?>" <?php if(old('blood_group') === $opt): echo 'selected'; endif; ?>><?php echo e($opt); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="pr-field">
                                <label><?php echo e(__('site.be_a_player_page.height')); ?> <em>*</em></label>
                                <input type="text" name="height" value="<?php echo e(old('height')); ?>" placeholder="e.g. 5'8&quot;">
                            </div>
                            <div class="pr-field pr-span2">
                                <label><?php echo e(__('site.be_a_player_page.facebook_id')); ?></label>
                                <div class="pr-input-ico">
                                    <span class="pr-fb-ico"><svg fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg></span>
                                    <input type="text" name="facebook_id" value="<?php echo e(old('facebook_id')); ?>" placeholder="Facebook ID">
                                </div>
                            </div>
                            <div class="pr-field pr-span2">
                                <label><?php echo e(__('site.be_a_player_page.message')); ?></label>
                                <textarea name="message" rows="4"><?php echo e(old('message')); ?></textarea>
                            </div>
                        </div>

                        <div class="pr-submit">
                            <button type="submit">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <?php echo e(__('site.be_a_player_page.submit')); ?>

                            </button>
                            <div class="pr-note-row">
                                <span><?php echo e(__('site.be_a_player_page.required_note')); ?></span>
                                <span><?php echo e(__('site.be_a_player_page.privacy_note')); ?></span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        document.getElementById('photo').addEventListener('change', function (e) {
            var file = e.target.files[0];
            var preview = document.getElementById('imagePreview');
            if (file) {
                var reader = new FileReader();
                reader.onload = function (event) { preview.src = event.target.result; };
                reader.readAsDataURL(file);
            }
        });

        document.getElementById('phone').addEventListener('input', function () {
            var digits = this.value.replace(/\D/g, '');
            if (digits.indexOf('88') === 0 && digits.length === 13) digits = digits.slice(2);
            digits = digits.slice(0, 11);
            this.value = digits.length > 7
                ? digits.slice(0, 4) + ' ' + digits.slice(4, 7) + ' ' + digits.slice(7)
                : (digits.length > 4 ? digits.slice(0, 4) + ' ' + digits.slice(4) : digits);
        });

        function filterThanasByDistrict(districtId, targetId, preserveSelection) {
            var target = document.getElementById(targetId);
            if (!target) return;
            var selectedValue = preserveSelection ? target.value : '';
            var selectionIsValid = false;
            target.disabled = !districtId;
            Array.prototype.forEach.call(target.options, function (opt) {
                if (!opt.value) return;
                var belongsToDistrict = districtId && opt.getAttribute('data-district') === String(districtId);
                opt.hidden = !belongsToDistrict;
                opt.disabled = !belongsToDistrict;
                if (belongsToDistrict && opt.value === selectedValue) selectionIsValid = true;
            });
            target.value = selectionIsValid ? selectedValue : '';
        }

        document.getElementById('present_district').addEventListener('change', function () {
            filterThanasByDistrict(this.value, 'present_thana', false);
        });
        document.getElementById('permanent_district').addEventListener('change', function () {
            filterThanasByDistrict(this.value, 'permanent_thana', false);
        });

        var permanentFields = ['permanent_village', 'permanent_district', 'permanent_thana', 'permanent_post_office'];
        function lockPermanent(lock) {
            permanentFields.forEach(function (id) {
                var el = document.getElementById(id);
                if (el) el.disabled = lock;
            });
        }

        function copyPresentToPermanent() {
            document.getElementById('permanent_village').value = document.getElementById('present_village').value;
            document.getElementById('permanent_district').value = document.getElementById('present_district').value;
            filterThanasByDistrict(document.getElementById('present_district').value, 'permanent_thana', false);
            document.getElementById('permanent_thana').value = document.getElementById('present_thana').value;
            document.getElementById('permanent_post_office').value = document.querySelector('input[name="present_post_office"]').value;
            lockPermanent(true);
        }

        document.getElementById('sameAsPresent').addEventListener('change', function (e) {
            if (e.target.checked) {
                copyPresentToPermanent();
            } else {
                lockPermanent(false);
                document.querySelector('input[name="permanent_village"]').value = '';
                document.getElementById('permanent_district').value = '';
                filterThanasByDistrict('', 'permanent_thana', false);
                document.querySelector('input[name="permanent_post_office"]').value = '';
            }
        });

        (function () {
            var presentDistrict = document.getElementById('present_district');
            var permanentDistrict = document.getElementById('permanent_district');
            var sameAsPresent = document.getElementById('sameAsPresent');
            filterThanasByDistrict(presentDistrict.value, 'present_thana', true);
            filterThanasByDistrict(permanentDistrict.value, 'permanent_thana', true);
            if (sameAsPresent.checked) copyPresentToPermanent();
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('frontend.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\rajah\Downloads\rcb_corrected_v2\resources\views/frontend/be-a-player/create.blade.php ENDPATH**/ ?>