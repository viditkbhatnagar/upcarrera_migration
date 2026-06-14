<?php
if (isset($edit_data)) {
    ?>
    <form action="<?= base_url('app/clients/edit/' . $edit_data['id']) ?>" method="post" enctype="multipart/form-data">
        <div class="row">
            <!-- Profile Picture -->
            <div class="text-center mb-4 mt-n5 pt-2">
                <div class="position-relative d-inline-block" style="margin-top: 30px; margin-bottom: 10px;">
                    <div class="position-absolute bottom-0 end-0">
                        <label for="member-image-input" class="mb-0" data-bs-toggle="tooltip" data-bs-placement="right" title="Select Team Image">
                            <div class="avatar-xs">
                                <div class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                    <i class="ri-image-fill"></i>
                                </div>
                            </div>
                        </label>
                        <input class="form-control d-none" id="member-image-input" type="file" accept="image/png, image/gif, image/jpeg" name="profile_picture">
                    </div>
                    <div class="avatar-lg">
                        <div class="avatar-title bg-light rounded-circle">
                            <?php if (valid_file($edit_data['profile_picture'])) { ?>
                                <img src="<?= base_url(get_file($edit_data['profile_picture'])) ?>" class="avatar-md rounded-circle h-auto" />
                            <?php } else { ?>
                                <img src="<?= base_url() ?>assets/app/images/place-holder/profile-place-holder.jpg" id="user-profile-img" class="avatar-md rounded-circle h-auto" />
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Full Name -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="name" class="form-label">Full Name<span class="required text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="name" value="<?= $edit_data['name'] ?>" required>
            </div>

            <!-- Business Name -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="business_name" class="form-label">Business Name</label>
                <input type="text" class="form-control" name="business_name" id="business_name" value="<?= $edit_data['business_name'] ?>">
            </div>

            <!-- Consultant Type -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="consultant_type" class="form-label">Consultant Type</label>
                <select class="form-control select2" name="consultant_type">
                    <option value="">Select Type</option>
                    <option value="B2B" <?= ($edit_data['consultant_type'] == 'B2B') ? 'selected' : '' ?>>B2B</option>
                    <option value="B2C" <?= ($edit_data['consultant_type'] == 'B2C') ? 'selected' : '' ?>>B2C</option>
                </select>
            </div>

            <!-- Business Category -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="business_category" class="form-label">Business Category</label>
                <select class="form-control select2" name="business_category">
                    <option value="">Select Category</option>
                    <option value="Education" <?= ($edit_data['business_category'] == 'Education') ? 'selected' : '' ?>>Education</option>
                    <option value="Marketing" <?= ($edit_data['business_category'] == 'Marketing') ? 'selected' : '' ?>>Marketing</option>
                    <option value="IT" <?= ($edit_data['business_category'] == 'IT') ? 'selected' : '' ?>>IT</option>
                    <option value="Legal" <?= ($edit_data['business_category'] == 'Legal') ? 'selected' : '' ?>>Legal</option>
                    <option value="HR" <?= ($edit_data['business_category'] == 'HR') ? 'selected' : '' ?>>HR</option>
                    <option value="Finance" <?= ($edit_data['business_category'] == 'Finance') ? 'selected' : '' ?>>Finance</option>
                </select>
            </div>

            <!-- Office Location -->
            <div class="row border ms-2 p-2">
                <label for="office_location" class="form-label fw-bold fs-5 p-0">Office Location</label>

                <!-- City -->
                <div class="col-12 col-md-6 form-group p-2">
                    <label for="city" class="form-label">City</label>
                    <input type="text" class="form-control" name="city" id="city" value="<?= $edit_data['city'] ?>">
                </div>

                <!-- State -->
                <div class="col-12 col-md-6 form-group p-2">
                    <label for="state" class="form-label">State</label>
                    <input type="text" class="form-control" name="state" id="state" value="<?= $edit_data['state'] ?>">
                </div>

                <!-- Country -->
                <div class="col-12 col-md-6 form-group p-2">
                    <label for="country" class="form-label">Country</label>
                    <select class="form-control select2" name="country" id="country">
                        <option value="">Select Country</option>
                        <?php foreach ($countries as $country) { ?>
                            <option value="<?= $country['country_id'] ?>" <?= ($edit_data['country_id'] == $country['country_id']) ? 'selected' : '' ?>><?= $country['country'] ?></option>
                        <?php } ?>
                    </select>
                </div>

                <!-- Address -->
                <div class="col-12 col-md-6 form-group p-2">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" name="address" id="address" value="<?= $edit_data['address'] ?>">
                </div>
            </div>

            <!-- Languages Spoken -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="languages" class="form-label">Languages Spoken</label>
                <input type="text" class="form-control" name="languages" id="languages" value="<?= $edit_data['languages'] ?>">
            </div>

            <!-- Phone Number -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="phone" class="form-label">Phone Number</label>
                <div class="input-group">
                    <div class="col-sm-3">
                        <select class="form-control" name="code" required>
                            <?php foreach ($country_code as $code => $country) { ?>
                                <option value="<?= $code ?>" <?= ($edit_data['code'] == $code) ? 'selected' : '' ?>><?= $code ?> - <?= $country ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-9">
                        <input type="text" name="phone" id="phone" class="form-control" oninput="number_length(15, 'phone')" value="<?= $edit_data['phone'] ?>" required>
                    </div>
                </div>
            </div>

            <!-- Whatsapp Number -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="whatsapp" class="form-label">Whatsapp Number</label>
                <input type="text" class="form-control" name="whatsapp" id="whatsapp" value="<?= $edit_data['whatsapp'] ?>">
            </div>

            <!-- Email -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
                <input type="email" class="form-control" name="email" id="email" value="<?= $edit_data['email'] ?>" required>
            </div>

            <!-- Website -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="website" class="form-label">Website</label>
                <input type="url" class="form-control" name="website" id="website" value="<?= $edit_data['website'] ?>">
            </div>

            <!-- Commission Model -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="commission_model" class="form-label">Commission Model</label>
                <input type="text" class="form-control" name="commission_model" id="commission_model" value="<?= $edit_data['commission_model'] ?>">
            </div>

            <!-- Assign Universities -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="university" class="form-label">Assign Universities<span class="required text-danger">*</span></label>
                <select class="form-control select2" name="university[]" multiple required>
                    <option value="" disabled>Select Universities</option>
                    <?php foreach ($universities as $university) { ?>
                        <option value="<?= $university['id'] ?>" <?= in_array($university['id'], json_decode($edit_data['university'])) ? 'selected' : '' ?>><?= $university['title'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- Assign Courses -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="course" class="form-label">Assign Courses<span class="required text-danger">*</span></label>
                <select class="form-control select2" name="course[]" multiple required>
                    <option value="" disabled>Select Courses</option>
                    <?php foreach ($courses as $course) { ?>
                        <option value="<?= $course['id'] ?>" <?= in_array($course['id'], json_decode($edit_data['course'])) ? 'selected' : '' ?>><?= $course['title'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- Start Date -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="start_date" class="form-label">Start Date</label>
                <input type="date" class="form-control" name="start_date" id="start_date" value="<?= $edit_data['start_date'] ?>">
            </div>

            <!-- End Date -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="end_date" class="form-label">End Date</label>
                <input type="date" class="form-control" name="end_date" id="end_date" value="<?= $edit_data['end_date'] ?>">
            </div>

            <!-- Agreement Attachment -->
            <div class="col-12 form-group p-2">
                <label for="agreement" class="form-label">Agreement (Attachment)</label>
                <input type="file" class="form-control" name="agreement" id="agreement" accept=".pdf,.doc,.docx">
                <?= !empty($edit_data['agreement']) ? '<a href="' . base_url(get_file($edit_data['agreement'])) . '" target="_blank" class="btn btn-secondary w-100 btn-sm my-2 rounded-pill">View File</a>' : '' ?>
            </div>

            <!-- Submit Button -->
            <div class="col-12 p-2">
                <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Save</button>
            </div>
        </div>
    </form>
    <script>
        $(document).ready(function () {
            $('#member-image-input').change(function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        $('#user-profile-img').attr('src', e.target.result);
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('.select2').select2({
                dropdownParent: $("#ajax_modal")
            });
        });
    </script>
    <?php
}
