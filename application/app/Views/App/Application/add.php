<script>
    function submitArchiveForm(button) {
        const form = button.closest('form');
        if (!form) {
            alert("Form not found!");
            return;
        }

        // Remove any existing submit_type inputs
        const existingInput = form.querySelector('input[name="submit_type"]');
        if (existingInput) existingInput.remove();

        // Create new hidden input for archive
        const archiveInput = document.createElement('input');
        archiveInput.type = 'hidden';
        archiveInput.name = 'submit_type';
        archiveInput.value = 'archive';
        form.appendChild(archiveInput);

        // Remove 'required' attributes temporarily for archive
        form.querySelectorAll('[required]').forEach(field => {
            field.dataset.wasRequired = "true";
            field.removeAttribute('required');
        });

        // Submit the form
        form.submit();
    }
</script>


<style>
    * {
        /*outline: 1px solid red !important;*/
    }
</style>

<!-- Navigation breadcrumb -->
<div class="card shadow ">
    <div class="d-flex justify-content-between align-items-center m-4">
        <h4 class="text-primary mb-0"><?= $page_title ?></h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="#" class="text-muted">Students</a></li>
                <li class="breadcrumb-item active text-primary" aria-current="page"><?= $page_title ?></li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main form card -->
<div class="card shadow-sm">
    <div class="card-body">
        <!--<ul class="nav nav-tabs mb-3" id="formTabs">-->
        <!--  <li class="nav-item">-->
        <!--    <a class="nav-link active" href="#" onclick="setMode('save', this)">Save</a>-->
        <!--  </li>-->
        <!--  <li class="nav-item">-->
        <!--    <a class="nav-link" href="#" onclick="setMode('archive', this)">Archive</a>-->
        <!--  </li>-->
        <!--</ul>-->
        <!-- Tabs Navigation -->

        <!-- Tabs Navigation -->
        <ul class="nav nav-tabs mb-4" id="studentTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="<?= isset($edit_data['application_id']) ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=1') : base_url('app/application/ajax_add?active=1') ?>"
                    class="nav-link <?= ($activeTab == 1) ? 'active' : ''; ?>"
                    id="basic-tab"
                    aria-selected="<?= ($activeTab == 1) ? 'true' : 'false'; ?>">
                    <i class="ri-user-line me-1"></i>Basic Info
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="<?= isset($edit_data['application_id']) ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=2') : base_url('app/application/ajax_add?active=2') ?>"
                    class="nav-link <?= ($activeTab == 2) ? 'active' : ''; ?>"
                    id="course-tab"
                    aria-selected="<?= ($activeTab == 2) ? 'true' : 'false'; ?>">
                    <i class="ri-book-open-line me-1"></i>Course Details
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="<?= isset($edit_data['application_id']) ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=3') : base_url('app/application/ajax_add?active=3') ?>"
                    class="nav-link <?= ($activeTab == 3) ? 'active' : ''; ?>"
                    id="qualification-tab"
                    aria-selected="<?= ($activeTab == 3) ? 'true' : 'false'; ?>">
                    <i class="ri-graduation-cap-line me-1"></i>Qualification
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="<?= isset($edit_data['application_id']) ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=4') : base_url('app/application/ajax_add?active=4') ?>"
                    class="nav-link <?= ($activeTab == 4) ? 'active' : ''; ?>"
                    id="course-fee-tab"
                    aria-selected="<?= ($activeTab == 4) ? 'true' : 'false'; ?>">
                    <i class="ri-money-dollar-circle-line me-1"></i>Registration Fee Details
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="<?= isset($edit_data['application_id']) ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=5') : base_url('app/application/ajax_add?active=5') ?>"
                    class="nav-link <?= ($activeTab == 5) ? 'active' : ''; ?>"
                    id="documents-tab"
                    aria-selected="<?= ($activeTab == 5) ? 'true' : 'false'; ?>">
                    <i class="ri-folder-line me-1"></i>Documents
                </a>
            </li>
        </ul>



        <!-- Tabs Content -->
        <div class="tab-content" id="studentTabsContent">
            <!-- Basic Info Tab -->
            <div class="tab-pane fade <?= ($activeTab == 1) ? 'show active' : ''; ?>" id="basic" role="tabpanel">
                <?php if (isset($edit_data['application_id'])) { ?>
                    <form action="<?= base_url('app/application/edit/' . $edit_data['application_id']) ?>" method="post" enctype="multipart/form-data">
                    <?php } else { ?>
                        <form action="<?= base_url('app/application/add') ?>" method="post" enctype="multipart/form-data">
                        <?php } ?>
                        <div class="row g-3">
                            <input type="hidden" name="submit_type" id="submit_type" value="save">
                            <!-- Profile Image -->
                            <div class="text-center mb-4 pt-2">
                                <div class="position-relative d-inline-block" style="margin-top: 30px;margin-bottom: 10px;">
                                    <div class="position-absolute bottom-0 end-0">
                                        <label for="member-image-input" class="mb-0" data-bs-toggle="tooltip" data-bs-placement="right" title="Select Team Image">
                                            <div class="avatar-xs">
                                                <div class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                                    <i class="ri-image-fill"></i>
                                                </div>
                                            </div>
                                            <span class="text-danger" style="top:0;">*</span>
                                        </label>
                                        <input class="form-control d-none" id="member-image-input" type="file"
                                            accept="image/png, image/gif, image/jpeg" name="profile_picture">
                                    </div>
                                    <div class="avatar-lg">
                                        <input type="hidden" name="cropped_image" id="cropped_image" />
                                        <div class="avatar-title bg-light rounded-circle">
                                            <?php if (isset($edit_data['profile_picture'])) { ?>
                                                <img src="<?= base_url(get_file($edit_data['profile_picture'])) ?>"
                                                    id="user-profile-img"
                                                    class="avatar-md rounded-circle h-auto" />
                                            <?php } else { ?>
                                                <img src="<?= base_url() ?>assets/app/images/place-holder/profile-place-holder.jpg"
                                                    id="user-profile-img"
                                                    class="avatar-md rounded-circle h-auto" />
                                            <?php } ?>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal for Image Cropping with Larger Size -->
                            <div class="modal fade" id="image-crop-modal" tabindex="-1" aria-labelledby="image-crop-modalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" style="max-width: 80%; /* Adjust the width as needed */">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="image-crop-modalLabel">Crop Image</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="img-container" style="width: 100%; height: 500px; /* Set height for the cropper */">
                                                <img id="image-cropper" src="" alt="Selected Image" style="width: 100%;" />
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="button" id="crop-image-btn" class="btn btn-primary">Crop</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Enrollment Date -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="enrollment_date" class="form-label">Enrollment Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="enrollment_date" name="enrollment_date" required value="<?= isset($edit_data['enrollment_date']) ? $edit_data['enrollment_date'] : '' ?>" max="<?= date('Y-m-d') ?>">
                                </div>
                            </div>

                            <!-- Name -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">Full Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter student name" required value="<?= isset($edit_data['name']) ? $edit_data['name'] : '' ?>">
                                </div>
                            </div>

                            <!-- DOB -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="DOB" class="form-label">Date of Birth<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="DOB" name="DOB" required value="<?= isset($edit_data['dob']) ? $edit_data['dob'] : '' ?>">
                                </div>
                            </div>

                            <!-- Age -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="age" class="form-label">Age</label>
                                    <input type="text" class="form-control" id="age" name="age" disabled>
                                </div>
                            </div>

                            <!-- Gender -->
                            <div class="col-12 col-md-6">
                                <label for="gender" class="form-label">Gender<span class="text-danger">*</span></label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?= isset($edit_data['gender']) && $edit_data['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
                                    <option value="Female" <?= isset($edit_data['gender']) && $edit_data['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
                                    <option value="Other" <?= isset($edit_data['gender']) && $edit_data['gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>

                            <!-- Nationality -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="nationality" class="form-label">Nationality<span class="text-danger">*</span></label>
                                    <select class="form-select select2" name="nationality" id="nationality" required>
                                        <option value="0">Choose country</option>
                                        <?php foreach ($countries as $country_id => $country) {
                                            $selected = (isset($edit_data['nationality']) && $edit_data['nationality'] == $country_id) ? 'selected' : '';
                                            echo "<option value=\"{$country_id}\" {$selected}>{$country['country']}</option>";
                                        } ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter student email" required value="<?= isset($edit_data['email']) ? $edit_data['email'] : '' ?>">
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone<span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <select class="form-control" name="code" style="max-width: 130px;" required>
                                            <?php
                                            foreach ($country_code as $code => $country) {
                                                $selected = (isset($edit_data['code']) && $edit_data['code'] == $code) ? 'selected' : '';
                                                echo "<option value=\"$code\" $selected>$code - $country</option>";
                                            }
                                            ?>
                                        </select>
                                        <input type="number" name="phone" id="phone" class="form-control" required oninput="number_length(15, 'phone')" placeholder="Enter phone no" value="<?= isset($edit_data['phone']) ? $edit_data['phone'] : '' ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Second Phone -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="second_phone" class="form-label">Second Phone<span class="text-danger"></span></label>
                                    <div class="input-group">
                                        <select class="form-control" name="second_code" style="max-width: 130px;">
                                            <?php
                                            foreach ($country_code as $code => $country) {
                                                $selected = (isset($edit_data['second_code']) && $edit_data['second_code'] == $code) ? 'selected' : '';
                                                echo "<option value=\"$code\" $selected>$code - $country</option>";
                                            }
                                            ?>
                                        </select>
                                        <input type="number" name="second_phone" id="second_phone" class="form-control" oninput="number_length(15, 'second_phone')" placeholder="Enter second phone no" value="<?= isset($edit_data['second_phone']) ? $edit_data['second_phone'] : '' ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- WhatsApp No -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="whatsapp_no" class="form-label">WhatsApp No<span class="text-danger">*</span></label>
                                    <div class="d-flex">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="copy_option" id="copy_from_phone" value="phone">
                                            <label class="form-check-label" for="copy_from_phone">Same as Phone</label>
                                        </div>
                                        <div class="form-check ms-1">
                                            <input class="form-check-input ms-1" type="radio" name="copy_option" id="copy_from_second_phone" value="second_phone">
                                            <label class="form-check-label" for="copy_from_second_phone">Same as Second Phone</label>
                                        </div>
                                    </div>
                                    <input type="tel" class="form-control" id="whatsapp_no" name="whatsapp_no" required placeholder="Enter student WhatsApp No" value="<?= isset($edit_data['whatsapp_no']) ? $edit_data['whatsapp_no'] : '' ?>">
                                </div>
                            </div>

                            <!-- Country -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="country_id" class="form-label">Country<span class="text-danger">*</span></label>
                                    <select class="form-select select2" name="country_id" id="country_id" required onchange="getStates(this.options[this.selectedIndex].text)">
                                        <!--<select class="form-select select2" name="country_id" id="country_id" required onchange="handleCountryChange(this)">-->
                                        <option value="0">Choose country</option>
                                        <?php
                                        foreach ($country_code as $code => $country) {
                                            $selected = (isset($edit_data['code']) && $edit_data['code'] == $code) ? 'selected' : '';
                                            echo "<option value=\"$code\" $selected>$country</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- State & District Container -->
                            <!-- State -->
                            <div class="col-12 col-md-6" id="state-container">
                                <div class="form-group">
                                    <label for="state" class="form-label">State<span class="text-danger">*</span></label>
                                    <select id="states" name="state" class="form-select select2" onchange="getDistrictsByState(this.value)">
                                        <option value="">--Choose a country first--</option>
                                    </select>
                                </div>
                            </div>

                            <!-- District -->
                            <div class="col-12 col-md-6" id="district-container">
                                <div class="form-group">
                                    <label for="district" class="form-label">District<span class="text-danger">*</span></label>
                                    <select id="districts" name="district" class="form-select select2">
                                        <option value="">--Choose a state first--</option>
                                    </select>
                                </div>
                            </div>


                            <!-- Address -->
                            <div class="col-12 col-md-6">
                                <div class="form-group">
                                    <label for="address" class="form-label">Address<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="address" name="address" required placeholder="Enter student address" value="<?= isset($edit_data['address']) ? $edit_data['address'] : '' ?>">
                                </div>
                            </div>


                            <!-- Buttons -->
                            <div class="col-12 d-flex justify-content-end">

                                <div class="col-12 d-flex justify-content-end mt-4">
                                    <!-- Archive Button -->
                                    <button class="btn btn-secondary me-2" type="button" onclick="submitArchiveForm(this)">
                                        <i class="ri-check-fill me-1"></i> Save to Archive
                                    </button>

                                    <!-- Save & Next Button (native form submission) -->
                                    <button name="submit_type" value="save" class="btn btn-success" type="submit">
                                        <i class="ri-check-fill me-1"></i> Save & Next
                                    </button>
                                </div>
                                <!--<button class="btn btn-secondary me-1" type="submit" onclick="submitArchiveForm(this)">-->
                                <!--  <i class="ri-check-fill me-1"></i> Save to Archive-->
                                <!--</button>-->

                                <!--<button name="submit_type" value="archive" class="btn btn-secondary me-1" type="submit">-->
                                <!--    <i class="ri-check-fill me-1"></i> Save to Archive-->
                                <!--</button>-->

                                <!-- Save & Next Button -->
                                <!--<button name="submit_type" value="save" class="btn btn-success" type="submit">-->
                                <!--    <i class="ri-check-fill me-1"></i> Save & Next-->
                                <!--</button>-->
                            </div>

                        </div>
                        </form>

            </div>


            <!-- Course Details Tab -->
            <div class="tab-pane fade <?= ($activeTab == 2) ? 'show active' : ''; ?>" id="course" role="tabpanel">
                <?php if (!isset($edit_data['application_id'])) : ?>
                    <div class="alert alert-warning" role="alert">
                        Add basic info first
                    </div>
                <?php endif; ?>
                <form action="<?= isset($edit_data['application_id']) ? base_url('app/application/academic/' . $edit_data['application_id']) : '#' ?>"
                    method="post" class="row g-3">
                    <!-- University Selection -->
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="university_id" class="form-label">University Selection<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="university_id" id="university_id" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Choose any university</option>
                                <?php
                                foreach ($universities as $key => $university) {
                                    $selected = (isset($edit_data['university_id']) && ($edit_data['university_id'] == $key)) ? 'selected' : '';
                                    echo "<option value=\"$key\" $selected>$university</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- Program Selection -->
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="courses" class="form-label">Course<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="course_id" id="courses" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Choose any university first</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="specialisations" class="form-label">Specialisations<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="specialisation_id" id="specialisations" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Choose any course first</option>
                            </select>
                        </div>
                    </div>

                    <!-- Mode -->
                    <!--<div class="col-12 col-md-6">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="mode" class="form-label">Mode<span class="text-danger">*</span></label>-->
                    <!--        <select class="form-select select2" name="mode" id="mode" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>-->
                    <!--            <option value="">Select Mode</option>-->
                    <!--            <option value="online" <?= (isset($edit_data['mode']) && $edit_data['mode'] == 'online') ? 'selected' : '' ?>>Online</option>-->
                    <!--            <option value="offline" <?= (isset($edit_data['mode']) && $edit_data['mode'] == 'offline') ? 'selected' : '' ?>>Offline</option>-->
                    <!--            <option value="hybrid" <?= (isset($edit_data['mode']) && $edit_data['mode'] == 'hybrid') ? 'selected' : '' ?>>Hybrid</option>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--</div>-->


                    <!-- Session -->
                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="session" class="form-label">Session<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="session_id" id="session_id" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Select Mode</option>
                                <?php foreach ($sessions as $session) { ?>
                                    <option value="<?= $session['session_id'] ?>" <?= (isset($edit_data['session_id']) && $edit_data['session_id'] == $session['session_id']) ? 'selected' : '' ?>><?= $session['session_title'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>

                    <!-- Admisson pipeline -->
                    <div class="col-12 col-md-6 d-none">
                        <div class="form-group">
                            <label for="adm_pipeline" class="form-label">Admission Pipeline<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="adm_pipeline" id="adm_pipeline" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Select Mode</option>
                                <option value="consultant" selected>Consultant</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-md-6 d-none">
                        <div class="form-group">
                            <label for="pipeline_user" class="form-label">Pipeline User<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="pipeline_user" id="pipeline_user" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="<?= get_user_id() ?>" selected><?= get_user_id() ?></option>
                            </select>
                        </div>
                    </div>

                    <!-- Consultant Selection -->
                    <!--<div class="col-12 col-md-6">-->
                    <!--    <div class="form-group">-->
                    <!--        <label for="consultant" class="form-label">Consultant Selection<span class="text-danger">*</span></label>-->
                    <!--        <select class="form-select select2" name="consultant_id" id="consultant_id" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>-->
                    <!--            <option value="">Select Consultant</option>-->
                    <!--            <//?php-->
                    <!--            foreach ($consultants as $key => $consultant) {-->
                    <!--                $selected = (isset($edit_data['consultant_id']) && ($edit_data['consultant_id'] == $key)) ? 'selected' : '';-->
                    <!--                echo "<option value=\"$key\" $selected>$consultant</option>";-->
                    <!--            }-->
                    <!--            ?>-->
                    <!--        </select>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <!-- Source -->
                    <div class="col-12 col-md-6" id="source_section">
                        <div class="form-group">
                            <label for="source" class="form-label">Source<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="source" id="source" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Select Source</option>
                                <?php foreach ($lead_sources as $source) { ?>
                                    <option value="<?= $source['title'] ?>" <?= (isset($edit_data['source']) && $edit_data['source'] == $source['title']) ? 'selected' : '' ?>><?= $source['title'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>


                    <!-- Status Selection -->
                    <div class="col-12 col-md-6 d-none">
                        <div class="form-group">
                            <label for="status" class="form-label">Enrollment Status<span class="text-danger">*</span></label>
                            <select class="form-select select2" name="admission_status" id="admission_status" required <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <option value="">Select Status</option>
                                <option value="0" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '0') ? 'selected' : 'selected' ?>>Pending</option>
                                <option value="1" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '1') ? 'selected' : '' ?>>In Progress</option>
                                <option value="2" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '2') ? 'selected' : '' ?>>Enrolled</option>
                                <option value="3" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '3') ? 'selected' : '' ?>>Passed Out</option>
                                <option value="4" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '4') ? 'selected' : '' ?>>Dropout</option>
                                <option value="5" <?= (isset($edit_data['admission_status']) && $edit_data['admission_status'] == '5') ? 'selected' : '' ?>>Cancelled</option>
                            </select>
                        </div>
                    </div>


                    <!-- Application ID -->
                    <div class="col-12 col-md-6 d-none">
                        <div class="form-group">
                            <label for="custom_application_id" class="form-label">Application ID</label>
                            <input type="text" class="form-control" id="custom_application_id" name="custom_application_id" placeholder="Enter Application ID"
                                value="<?= isset($edit_data['custom_application_id']) ? $edit_data['custom_application_id'] : '' ?>"
                                <?= isset($edit_data['application_id']) ? '' : 'readonly' ?>>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="form-group">
                            <label for="abc_id" class="form-label">ABC ID</label>
                            <input type="text" class="form-control" id="abc_id" name="abc_id" placeholder="Enter ABC ID"
                                value="<?= isset($edit_data['abc_id']) ? $edit_data['abc_id'] : '' ?>"
                                <?= isset($edit_data['application_id']) ? '' : 'readonly' ?>>
                        </div>
                    </div>

                    <!-- Enrollment ID -->
                    <div class="col-12 col-md-6 d-none">
                        <div class="form-group">
                            <label for="enrollment_id" class="form-label">Enrollment ID</label>
                            <input type="text" class="form-control" id="enrollment_id" name="enrollment_id" placeholder="Enter Enrollment ID"
                                value="<?= isset($edit_data['enrollment_id']) ? $edit_data['enrollment_id'] : '' ?>"
                                <?= isset($edit_data['application_id']) ? '' : 'readonly' ?>>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-end">
                            <button name="submit_type" value="archive" class="btn btn-secondary me-1" type="submit">
                                <i class="ri-check-fill me-1"></i> Save to Archive
                            </button>

                            <button class="btn btn-success" type="submit" <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                <i class="ri-check-fill me-1"></i> Save & Next
                            </button>
                        </div>
                    </div>
                </form>
            </div>


            <!-- Qualification Tab -->
            <div class="tab-pane fade <?= ($activeTab == 3) ? 'show active' : ''; ?>" id="qualification" role="tabpanel">
                <?php if (!isset($edit_data['application_id'])) : ?>
                    <div class="alert alert-warning" role="alert">
                        Add basic info first
                    </div>
                <?php endif; ?>

                <form id="qualificationForm"
                    action="<?= isset($edit_data['application_id']) ? base_url('app/application/edit_qualification/' . $edit_data['application_id']) : '#' ?>"
                    method="post" enctype="multipart/form-data">

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sl No</th>
                                            <th>Qualification</th>
                                            <th>Board/University</th>
                                            <th>Percentage</th>
                                            <th>Degree Upload</th>
                                            <th>Marksheet Upload</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="qualification-rows">
                                        <?php
                                        // echo "<pre>"; var_dump($edit_data['course_level']);exit;
                                        // $qualifications = ['10th', '12th', 'Degree'];
                                        // OLD
                                        $edit_data['course_level'] = isset($edit_data['course_level']) ? $edit_data['course_level'] : false;
                                        $qualifications = $edit_data['course_level'] ? ['10th', '12th'] : ['10th', '12th', 'Degree'];

                                        // NEW
                                        $course_level = isset($edit_data['course_level']) ? $edit_data['course_level'] : false;

                                        if ($course_level == "Undergraduate") {
                                            $qualifications = ['10th', '12th'];
                                        } else {
                                            $qualifications = ['10th', '12th', 'Degree'];
                                        }

                                        // echo "<pre>"; var_dump($qualifications);exit;

                                        foreach ($qualifications as $index => $qual) :
                                            $board = isset($qualification[$index]['board']) ? $qualification[$index]['board'] : '';
                                            $percentage = isset($qualification[$index]['percentage']) ? $qualification[$index]['percentage'] : '';
                                            $certificate = isset($qualification[$index]['certificate']) ? $qualification[$index]['certificate'] : '';
                                            $marksheet = isset($qualification[$index]['marksheet']) ? $qualification[$index]['marksheet'] : '';

                                            // Skip Degree row if course is undergraduate
                                            // if ($qual == 'Degree' && !empty($edit_data['course_level'])) {
                                            //     continue;
                                            // }
                                        ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td>
                                                    <input type="hidden" name="qualification[]" value="<?= $qual ?>">
                                                    <?= $qual ?>
                                                </td>
                                                <td>
                                                    <input type="text" name="board[]" class="form-control"
                                                        value="<?= $board ?>" <?= isset($edit_data['application_id']) ? '' : 'readonly' ?>>
                                                </td>
                                                <td>
                                                    <input type="number" name="percentage[]" class="form-control"
                                                        min="0" max="100" value="<?= $percentage ?>" <?= isset($edit_data['application_id']) ? '' : 'readonly' ?>>
                                                </td>
                                                <td>
                                                    <?= !empty($certificate) ? '<a href="' . base_url(get_file($certificate)) . '" target="_blank" class="btn btn-secondary w-100 btn-sm mb-2 rounded-pill">View File</a>' : '' ?>
                                                    <input type="file" name="certificate[]" class="form-control mt-2"
                                                        accept=".pdf,.jpg,.jpeg,.png" <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                                    <?php if (empty($certificate)) : ?>
                                                        <small class="text-danger">File not uploaded</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= !empty($marksheet) ? '<a href="' . base_url(get_file($marksheet)) . '" target="_blank" class="btn btn-secondary w-100 btn-sm mb-2 rounded-pill">View File</a>' : '' ?>
                                                    <input type="file" name="marksheet[]" class="form-control"
                                                        accept=".pdf,.jpg,.jpeg,.png" <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                                    <?php if (empty($marksheet)) : ?>
                                                        <small class="text-danger">File not uploaded</small>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if (isset($edit_data['application_id'])) : ?>
                                                        <button type="button" class="btn btn-sm btn-danger delete-row"
                                                            onclick="delete_modal('<?= base_url('app/academic/delete_qualification?id=' . $edit_data['application_id'] . '&qual=' . $qual) ?>')">
                                                            Delete
                                                        </button>
                                                    <?php else : ?>
                                                        <button type="button" class="btn btn-sm btn-danger" disabled>Delete</button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="text-end">
                                <button name="submit_type" value="archive" class="btn btn-secondary me-1" type="submit">
                                    <i class="ri-check-fill me-1"></i> Save to Archive
                                </button>

                                <button class="btn btn-success" type="submit" <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>>
                                    <i class="ri-check-fill me-1"></i> Save & Next
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>


            <!-- Course Fee Tab -->
            <div class="tab-pane fade <?= ($activeTab == 4) ? 'show active' : ''; ?>" id="course_fee" role="tabpanel">
                <div class="row g-3">

                    <!-- Course Title -->
                    <?php if (isset($this->data['edit_data']['course_id']) && !empty($this->data['edit_data']['course_id'])) { ?>
                        <div class="container py-4">
                            <div class="row g-4">
                                <div class="col-12">
                                    <h3 class="text-center fw-bold mb-4"><?= $this->data['edit_data']['university_name'] ?></h3>
                                    <h3 class="text-center fw-bold mb-4"><?= $course_details['title'] ?></h3>
                                </div>

                                <!-- Fee Structure -->
                                <div class="col-12 col-lg-6 d-none">
                                    <div class="card border-0 shadow-lg rounded-4 h-100">
                                        <div class="card-header bg-success bg-gradient text-white p-3 rounded-top-4">
                                            <h5 class="mb-0 d-flex align-items-center text-white">
                                                <i class="ri-money-dollar-circle-line me-2"></i>
                                                Fee Structure
                                            </h5>
                                        </div>
                                        <ul class="list-group list-group-flush">
                                            <?php
                                            $fee_structure_list = json_decode($course_details['fee_structure'] ?? '[]', true);

                                            if (!empty($fee_structure_list) && is_array($fee_structure_list)) {
                                                foreach ($fee_structure_list as $fee_structure) { ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($fee_structure['name'] ?? 'N/A') ?></span>
                                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-5">
                                                            ₹<?= htmlspecialchars($fee_structure['amount'] ?? '0') ?>
                                                        </span>
                                                    </li>
                                                <?php }
                                            } else { ?>
                                                <li class="list-group-item text-muted">No fee structure available</li>
                                            <?php } ?>
                                        </ul>

                                    </div>
                                </div>

                                <!-- Summary Section -->
                                <div class="col-12 col-lg-6  d-none">
                                    <div class="card border-0 shadow-lg rounded-4 h-100">
                                        <div class="card-header bg-secondary bg-gradient text-white p-3 rounded-top-4">
                                            <h5 class="mb-0 d-flex align-items-center text-white">
                                                <i class="ri-file-list-3-line me-2"></i>
                                                Payment Summary
                                            </h5>
                                        </div>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                <span class="fw-semibold text-dark">Total Amount</span>
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 fs-5">
                                                    ₹<?= $course_details['total_amount'] ?>
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                <span class="fw-semibold text-dark">Paid Amount</span>
                                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fs-5">
                                                    ₹<?= $course_details['paid_amount'] ?>
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                                <span class="fw-semibold text-dark">Pending Amount</span>
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 fs-5">
                                                    ₹<?= $course_details['pending_amount'] ?>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>


                            </div>
                        </div>
                    <?php } ?>



                    <form id="courseFeeForm" method="post" enctype="multipart/form-data"
                        action="<?= isset($edit_data['application_id']) ? base_url('app/application/edit_course_fee/' . $edit_data['application_id']) : '#' ?>">
                        <h5>Registration Fee Details</h5>
                        <div class="row">
                            <?php $is_editable = isset($edit_data['application_id']); ?>

                            <!-- Amount -->
                            <div class="col-lg-6">
                                <label for="amount" class="form-label">Amount<span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="amount" name="amount" placeholder="INR" required
                                    value="<?= isset($edit_data['amount']) ? $edit_data['amount'] : '' ?>"
                                    <?= $is_editable ? '' : 'readonly' ?>>
                            </div>

                            <!-- Paid Date -->
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="paid_date" class="form-label">Paid Date<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="paid_date" name="paid_date" required
                                        value="<?= isset($edit_data['paid_date']) ? $edit_data['paid_date'] : '' ?>"
                                        <?= $is_editable ? '' : 'readonly' ?>>
                                </div>
                            </div>

                            <!-- Payment Mode -->
                            <div class="col-lg-6">
                                <label for="payment_mode" class="form-label">Mode of Payment<span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_mode" name="payment_mode" required
                                    <?= $is_editable ? '' : 'disabled' ?>>
                                    <option value="">Select Mode</option>
                                    <option value="Online" <?= isset($edit_data['payment_mode']) && $edit_data['payment_mode'] == 'Online' ? 'selected' : '' ?>>Online</option>
                                    <option value="Cash" <?= isset($edit_data['payment_mode']) && $edit_data['payment_mode'] == 'Cash' ? 'selected' : '' ?>>Cash</option>
                                    <option value="Cheque" <?= isset($edit_data['payment_mode']) && $edit_data['payment_mode'] == 'Cheque' ? 'selected' : '' ?>>Cheque</option>
                                </select>
                            </div>

                            <!-- Payment To -->
                            <div class="col-lg-6">
                                <label for="payment_to" class="form-label">Payment To<span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_to" name="payment_to" required
                                    <?= $is_editable ? '' : 'disabled' ?>>
                                    <option value="">-- Select any --</option>
                                    <option value="upCarrera" <?= isset($edit_data['payment_to']) && $edit_data['payment_to'] == 'upCarrera' ? 'selected' : '' ?>>upCarrera</option>
                                    <option value="University" <?= isset($edit_data['payment_to']) && $edit_data['payment_to'] == 'University' ? 'selected' : '' ?>>University</option>
                                </select>
                            </div>

                            <!-- Fee Receipt -->
                            <div class="col-lg-6">
                                <label for="fee_receipt" class="form-label">Fee Receipt<span class="text-danger">*</span> </label>
                                <input type='file' class="form-control" id="fee_receipt" name="fee_receipt" required
                                    <?= $is_editable ? '' : 'disabled' ?>>
                                <?php if (!empty($edit_data['fee_receipt'])): ?>
                                    <a href="<?= base_url(get_file($edit_data['fee_receipt'])) ?>" target="_blank" class="d-block mt-1">
                                        View Uploaded Receipt
                                    </a>
                                <?php endif; ?>
                            </div>

                            <!-- Submit and Next Buttons -->
                            <div class="col-12">
                                <div class="text-end">
                                    <button name="submit_type" value="archive" class="btn btn-secondary me-1" type="submit">
                                        <i class="ri-check-fill me-1"></i> Save to Archive
                                    </button>

                                    <button class="btn btn-success" type="submit" <?= $is_editable ? '' : 'disabled' ?>>
                                        <i class="ri-check-fill me-1"></i> Save & Next
                                    </button>

                                    <a class="btn btn-success ms-1" type="button"
                                        href="<?= $is_editable ? base_url('app/application/edit/' . $edit_data['application_id'] . '?active=5') : base_url('app/application/ajax_add?active=5') ?>">
                                        <i class="ri-arrow-right-line me-1"></i> Next
                                    </a>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>


            <!-- Documents Tab -->
            <div class="tab-pane fade <?= ($activeTab == 5) ? 'show active' : ''; ?>" id="documents" role="tabpanel">
                <div class="row g-3">
                    <div class="text-end d-none">
                        <a class="btn mb-2 btn-secondary <?= isset($edit_data['application_id']) ? '' : 'disabled' ?>"
                            onclick="show_ajax_modal('<?= base_url('app/application/document_add/' . (isset($edit_data['application_id']) ? $edit_data['application_id'] : '')) ?>', 'Add Document')">
                            <i class="ri-add-line"></i> Add Document
                        </a>
                    </div>

                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="data_table_basic table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sl No</th>
                                        <th>Label</th>
                                        <th>Document</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="qualification-rows">
                                    <?php if (isset($edit_data['application_id']) && !empty($documents)) : ?>
                                        <?php foreach ($documents as $index => $doc): ?>
                                            <tr>
                                                <td><?= $index + 1 ?></td>
                                                <td><?= htmlspecialchars($doc['label']); ?></td>
                                                <td>
                                                    <?= !empty($doc['file']) ? '<a href="' . base_url(get_file($doc['file'])) . '" target="_blank" class="btn btn-secondary w-100 btn-sm mb-2 rounded-pill">View File</a>' : '' ?>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-secondary"
                                                        onclick="show_ajax_modal('<?= base_url('app/application/document_edit/' . $doc['student_document_id'] . '?application_id=' . $edit_data['application_id']) ?>', 'Update Document')">
                                                        Update
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="delete_modal('<?= base_url('app/application/document_delete/' . $doc['student_document_id'] . '?application_id=' . $edit_data['application_id']) ?>')">
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <div class="alert alert-warning" role="alert">
                                            Add basic info first
                                        </div>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>

<style>
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        padding: 0.75rem 1rem;
        font-weight: 500;
    }

    .nav-tabs .nav-link.active {
        color: #006943;
        ;
        border-bottom: 2px solid #006943;
        background: none;
    }

    .nav-tabs .nav-link:hover {
        border-color: transparent;
        isolation: isolate;
    }

    .card {
        border: none;
        border-radius: 0.5rem;
    }

    .form-control,
    .form-select {
        padding: 0.5rem 0.75rem;
        border-radius: 0.375rem;
    }

    .form-label {
        margin-bottom: 0.5rem;
        font-weight: 500;
    }

    .btn-success {
        background-color: #006943;
        border-color: #006943;
    }

    .btn-success:hover {
        background-color: #006943;
        border-color: #006943;
    }
</style>


<!-- Add Cropper.js CSS -->
<link href="https://cdn.jsdelivr.net/npm/cropperjs@1.5.12/dist/cropper.min.css" rel="stylesheet" />
<!-- Add Cropper.js JS -->
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.5.12/dist/cropper.min.js"></script>

<script>
    // basic info section ////////////////////////////////////////////////
    $(document).ready(function() {
        $('.select2').select2({});

        // Set max date for DOB
        document.getElementById('DOB').max = new Date().toISOString().split('T')[0];

        let cropper;

        $('#member-image-input').change(function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $('#image-cropper').attr('src', e.target.result);
                    $('#image-crop-modal').modal('show');

                    if (cropper) {
                        cropper.destroy();
                    }

                    const image = document.getElementById('image-cropper');
                    cropper = new Cropper(document.getElementById('image-cropper'), {
                        aspectRatio: 1, // 1:1 aspect ratio (circle)
                        viewMode: 1, // Restrict the cropper to within the container
                        preview: '.img-preview', // Optionally, set a preview element
                        minContainerWidth: 500, // Minimum width for the container (increase this value)
                        minContainerHeight: 500, // Minimum height for the container (increase this value)
                        ready: function() {
                            // You can add any additional customization here
                        }
                    });
                };
                reader.readAsDataURL(file);
            }
        });

        $('#crop-image-btn').click(function() {
            const canvas = cropper.getCroppedCanvas();
            const croppedImage = canvas.toDataURL('image/jpeg');

            $('#user-profile-img').attr('src', croppedImage);

            $('#image-crop-modal').modal('hide');

            $('input[name="cropped_image"]').val(croppedImage);

        });

        //to prevent form submission 
        // $('form').submit(function(e) {
        //     const croppedImage = $('#cropped-image-input').val();

        //     if (!croppedImage) {
        //         alert('Please upload and crop an image before submitting.');
        //         e.preventDefault();
        //         return false;
        //     }
        // });

        $('input[name="copy_option"]').on('change', function() {
            const selectedOption = $(this).val();
            const sourceValue = $(`#${selectedOption}`).val();
            $('#whatsapp_no').val(sourceValue);
        });

        document.getElementById('DOB').addEventListener('input', function() {
            const dob = new Date(this.value);
            const today = new Date();
            const age = today.getFullYear() - dob.getFullYear() - (today < new Date(dob.setFullYear(today.getFullYear())) ? 1 : 0);
            document.getElementById('age').value = age >= 0 ? age : '';
        });

        // Initialize age on page load if DOB has a value
        document.getElementById('DOB').dispatchEvent(new Event('input'));

    });

    // Basic course section ////////////////////////////////////////////////

    function getCourses(university_id) {
        if (university_id) {
            $.ajax({
                url: '<?php echo base_url("app/academic/get_courses/"); ?>' + university_id,
                type: 'GET',
                success: function(data) {
                    console.log(data);

                    $('#courses').empty();

                    const preSelectedCourse = <?= isset($edit_data['course_id']) ? $edit_data['course_id'] : 'null'; ?>;

                    if (Array.isArray(data) && data.length > 0) {
                        $('#courses').append('<option value="">Choose any course</option>');

                        data.forEach(function(course) {
                            const isSelected = preSelectedCourse == course.id ? 'selected' : '';
                            $('#courses').append(
                                `<option value="${course.id}" ${isSelected}>${course.title}</option>`
                            );
                        });
                    } else {
                        $('#courses').append('<option disabled value="">No courses under this university</option>');
                    }

                    $('#courses').trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error(`Error during AJAX request: ${status} - ${error}`);
                }
            });
        } else {
            $('#courses').empty().append('<option disabled value="">Choose any university first</option>');
            $('#courses').trigger('change');
        }
    }

    function getSpecialisations(course_id) {
        if (course_id) {
            $.ajax({
                url: '<?php echo base_url("app/academic/get_specialisations/"); ?>' + course_id,
                type: 'GET',
                success: function(data) {
                    console.log(data);

                    $('#specialisations').empty();

                    const preSelectedSpe = <?= isset($edit_data['specialisation_id']) ? $edit_data['specialisation_id'] : 'null'; ?>;

                    if (Array.isArray(data) && data.length > 0) {
                        $('#specialisations').append('<option value="">Choose any specialisation</option>');

                        data.forEach(function(specialisation) {
                            const isSelected = preSelectedSpe == specialisation.id ? 'selected' : '';
                            $('#specialisations').append(
                                `<option value="${specialisation.id}" ${isSelected}>${specialisation.title}</option>`
                            );
                        });
                    } else {
                        $('#specialisations').append('<option disabled value="">No specialisation under this course</option>');
                    }

                    $('#specialisations').trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error(`Error during AJAX request: ${status} - ${error}`);
                }
            });
        } else {
            $('#specialisations').empty().append('<option disabled value="">Choose any course first</option>');
            $('#specialisations').trigger('change');
        }
    }

    $('#university_id').change(function() {
        const university_id = $(this).val();
        getCourses(university_id);
    });

    $('#courses').change(function() {
        const course_id = $(this).val();
        getSpecialisations(course_id);
    });

    <?php if (isset($edit_data['university_id'])): ?>
        getCourses(<?= $edit_data['university_id'] ?>);
    <?php endif; ?>

    const baseUrl = "<?= base_url() ?>";

    // OLD
    // function getStates(selectedCountry, selectedState = null) {
    //     const districtsDropdown = $('#districts');
    //     districtsDropdown.empty();
    //     districtsDropdown.append('<option value="">Choose district</option>');

    //     if (selectedCountry) {
    //         const statesDropdown = $('#states');
    //         statesDropdown.empty();
    //         statesDropdown.append('<option value="" disabled selected>--Processing--</option>');

    //         $.ajax({
    //             url: baseUrl + 'app/application/fetchStates', // ✅ Correct use of base URL
    //             type: 'POST',
    //             dataType: 'json', // ✅ Expect JSON response
    //             data: {
    //                 country: selectedCountry
    //             },
    //             success: function(response) {
    //                 if (response.error === false && response.states) { // ✅ Fixed property path
    //                     console.log(response);

    //                     statesDropdown.empty();
    //                     statesDropdown.append('<option value="">Choose state</option>');

    //                     response.states.forEach(function(state) {
    //                         const isSelected = selectedState == state.state_name ? 'selected' : '';
    //                         statesDropdown.append(`<option value="${state.state_name}" ${isSelected}>${state.state_name}</option>`);
    //                     });
    //                     // ✅ After setting the selected state, load the districts
    //                     if (selectedState) {
    //                         getDistrictsByState(selectedState, selectedDistrictFromServer);
    //                     }
    //                 } else {
    //                     alert('No states found for the selected country.');
    //                 }
    //             },
    //             error: function() {
    //                 alert('Error fetching states. Please try again.');
    //             }
    //         });
    //     } else {
    //         console.error("Selected country is invalid.");
    //     }
    // }


    function getStates(selectedCountry, selectedState = null) {
        const statesDropdown = $('#states');
        const districtsDropdown = $('#districts');
        const stateContainer = $('#state-container');
        const districtContainer = $('#district-container');

        // Reset both dropdowns
        statesDropdown.empty();
        // districtsDropdown.empty().append('<option value="">Choose district</option>');

        if (!selectedCountry) {
            statesDropdown.append('<option value="">--Choose a country first--</option>');
            stateContainer.show();
            districtContainer.show();
            return;
        }

        if (selectedCountry === 'INDIA') {
            // ✅ Show full field sections
            stateContainer.show();
            districtContainer.show();

            statesDropdown.append('<option value="" disabled selected>--Processing--</option>');

            $.ajax({
                url: baseUrl + 'app/application/fetchStates',
                type: 'POST',
                dataType: 'json',
                data: {
                    country: selectedCountry
                },
                success: function(response) {
                    if (response.error === false && response.states) {
                        console.clear();
                        console.log("states", response.states);
                        statesDropdown.empty().append('<option value="">Choose State</option>');
                        response.states.forEach(function(state) {
                            const isSelected = selectedState == state.state_name ? 'selected' : '';
                            statesDropdown.append(`<option value="${state.state_name}" ${isSelected}>${state.state_name}</option>`);
                        });
                    } else {
                        statesDropdown.empty().append('<option value="">No states found</option>');
                    }
                },
                error: function() {
                    statesDropdown.empty().append('<option value="">Error loading states</option>');
                }
            });
        } else {
            stateContainer.hide();
            districtContainer.hide();
        }
    }



    // Ensure the function runs after the page has loaded
    $(document).ready(function() {
        <?php if (isset($edit_data['country_id']) && $edit_data['country_id']): ?>
            getStates('<?= $country_code[$edit_data['country_id']] ?>', '<?= $edit_data['state'] ?>');
        <?php endif; ?>
    });

    //  OLD
    function getDistrictsByState(selectedState, selectedDist = null) {
        $.getJSON('<?= base_url() ?>assets/app/json/states-and-districts.json', function(data) {
            const stateData = data.states.find(state => state.state == selectedState);

            const districtsDropdown = $('#districts');
            districtsDropdown.empty();
            districtsDropdown.append('<option value="">Choose district</option>');
            stateData.districts.forEach(function(district) {
                const isSelected = selectedDist == district ? 'selected' : '';
                districtsDropdown.append(`<option value="${district}" ${isSelected}>${district}</option>`);
            });

        });
    }

    $(document).ready(function() {
        <?php if (isset($edit_data['country_id']) && $edit_data['country_id']): ?>
            const selectedCountry = '<?= $country_code[$edit_data['country_id']] ?>';
            const selectedState = '<?= $edit_data['state'] ?>';
            const selectedDistrict = '<?= $edit_data['district'] ?>';

            // Modified getStates() should accept a callback
            getStates(selectedCountry, selectedState, function() {
                if (selectedState) {
                    getDistrictsByState(selectedState, selectedDistrict);
                }
            });
        <?php endif; ?>
    });


    // Initialize on page load
    $(document).ready(function() {
        <?php if (isset($edit_data['country_id']) && $edit_data['country_id']): ?>
            getStates('<?= $country_code[$edit_data['country_id']] ?>', '<?= $edit_data['state'] ?>');
        <?php endif; ?>
    });

    <?php if (isset($edit_data['state'])): ?>
        getDistrictsByState('<?= $edit_data['state'] ?>', '<?= $edit_data['district'] ?>');
    <?php endif; ?>



    //get users based on pipeline
    $(document).ready(function() {
        function fetchUsersByPipeline(selectedPipeline, selectedUser = null) {
            if (selectedPipeline !== "") {
                $.ajax({
                    url: "<?= base_url('app/academic/get_users_by_pipeline') ?>", // Update with your endpoint
                    type: "POST",
                    data: {
                        pipeline: selectedPipeline
                    },
                    dataType: "json",
                    success: function(response) {
                        console.log("Users fetched:", response);

                        if (response.length > 0) {
                            let userOptions = '<option value="">Select User</option>';
                            response.forEach(function(user) {
                                let isSelected = selectedUser && selectedUser == user.id ? 'selected' : '';
                                userOptions += `<option value="${user.id}" ${isSelected}>${user.name}</option>`;
                            });

                            $('#pipeline_user').html(userOptions).prop('disabled', false); // Enable dropdown
                        } else {
                            $('#pipeline_user').html('<option value="">No users found</option>').prop('disabled', true);
                        }
                    },
                    error: function() {
                        alert("Error fetching users. Please try again.");
                    }
                });
            } else {
                $('#pipeline_user').html('<option value="">Select User</option>').prop('disabled', true);
            }
        }

        // On change event for adm_pipeline dropdown
        $('#adm_pipeline').change(function() {
            let selectedPipeline = $(this).val();
            fetchUsersByPipeline(selectedPipeline);
        });


        // Check if adm_pipeline has a value on page load (for edit mode)
        let initialPipeline = <?= json_encode($edit_data['adm_pipeline'] ?? '') ?>;
        let selectedUser = <?= json_encode($edit_data['pipeline_user'] ?? '') ?>;

        if (initialPipeline) {
            fetchUsersByPipeline(initialPipeline, selectedUser);
        }

    });

    //show or hide refred student  based on source type
    $(document).ready(function() {
        $('#source').change(function() {
            if ($(this).val() === 'referral') {
                $('#ref_student_section').removeClass('d-none').prop('disabled', false);
            } else {
                $('#ref_student_section').addClass('d-none').prop('disabled', true);
            }
        });

        // Trigger change event on page load if "source" is pre-selected as "referral"
        if ($('#source').val() === 'referral') {
            $('#ref_student_section').removeClass('d-none').prop('disabled', false);
        }
    });
</script>


<!--FIXED-->