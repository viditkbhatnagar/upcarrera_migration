<form action="<?= base_url('app/clients/add') ?>" method="post" enctype="multipart/form-data">
    <div class="row">
        <!-- Profile Picture -->
        <div class="text-center mb-4 mt-n5 pt-2">
            <div class="position-relative d-inline-block" style="margin-top: 30px;margin-bottom: 10px;">
                <div class="position-absolute bottom-0 end-0">
                    <label for="member-image-input" class="mb-0"
                        data-bs-toggle="tooltip" data-bs-placement="right"
                        title="Select Team Image">
                        <div class="avatar-xs">
                            <div class="avatar-title bg-light border rounded-circle text-muted cursor-pointer">
                                <i class="ri-image-fill"></i>
                            </div>
                        </div>
                    </label>
                    <input class="form-control d-none" id="member-image-input" type="file"
                        accept="image/png, image/gif, image/jpeg" name="profile_picture">
                </div>
                <div class="avatar-lg">
                    <div class="avatar-title bg-light rounded-circle">
                        <img src="<?= base_url() ?>assets/app/images/place-holder/profile-place-holder.jpg"
                            id="user-profile-img"
                            class="avatar-md rounded-circle h-auto" />
                    </div>
                </div>
            </div>
            <span class="required text-danger d-none imageError">Profile image is required</span>
        </div>

        <!-- Full Name -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="name" class="form-label">Full Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Full Name" required>
        </div>

        <!-- Business Name -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="business_name" class="form-label">Business Name</label>
            <input type="text" class="form-control" name="business_name" id="business_name" placeholder="Business Name">
        </div>

        <!-- Consultant Type -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="consultant_type" class="form-label">Consultant Type</label>
            <select class="form-control select2" name="consultant_type">
                <option value="">Select Type</option>
                <option value="B2B">B2B</option>
                <option value="B2C">B2C</option>
            </select>
        </div>

        <!-- Business Category -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="business_category" class="form-label">Business Category</label>
            <select class="form-control select2" name="business_category">
                <option value="">Select Category</option>
                <option value="Education">Education</option>
                <option value="Marketing">Marketing</option>
                <option value="IT">IT</option>
                <option value="Legal">Legal</option>
                <option value="HR">HR</option>
                <option value="Finance">Finance</option>
            </select>
        </div>

        <!-- Office Location -->
        <div class="row border ms-2 p-2">
            <label for="office_location" class="form-label fw-bold fs-5 p-0">Office Location</label>
            <!-- Office Location: City -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" name="city" id="city" placeholder="City">
            </div>

            <!-- Office Location: State -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-control" name="state" id="state" placeholder="State">
            </div>

            <!-- Office Location: Country -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="country" class="form-label">Country</label>
                <select class="form-control select2" name="country" id="country">
                    <option value="">Select Country</option>
                    <?php foreach ($countries as $country) { ?>
                        <option value="<?= $country['country_id'] ?>"><?= $country['country'] ?></option>
                    <?php } ?>
                </select>
            </div>

            <!-- Office Location: Address -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" name="address" id="address" placeholder="Street Address">
            </div>
        </div>

        <!-- Languages Spoken -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="languages" class="form-label">Languages Spoken</label>
            <input type="text" class="form-control" name="languages" id="languages" placeholder="E.g., English, French, Spanish">
        </div>

        <!-- Phone Number -->
        <div class="col-12 col-md-6 form-group p-2">
            <div>
                <label for="phone" class="form-label">Phone Number</label>
                <div class="col-sm-12">
                    <div class="input-group">
                        <div class="col-sm-3">
                            <select class="form-control" name="code" required>
                                <?php foreach ($country_code as $code => $country) { ?>
                                    <option value="<?= $code ?>"><?= $code ?> - <?= $country ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" name="phone" id="phone" class="form-control" oninput="number_length(15, 'phone')" placeholder="Enter phone no" required />
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Whatsapp No -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="whatsapp" class="form-label">Whatsapp No</label>
            <input type="text" name="whatsapp" id="whatsapp" class="form-control" placeholder="Whatsapp Number">
        </div>

        <!-- Email -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
        </div>

        <!-- Website URL -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="website" class="form-label">Website URL</label>
            <input type="url" class="form-control" name="website" id="website" placeholder="Website URL">
        </div>

        <!-- Commission Model -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="commission_model" class="form-label">Commission Model</label>
            <input type="text" class="form-control" name="commission_model" id="commission_model" placeholder="Commission Model">
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="university" class="form-label">Assign Universities<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="university[]" multiple required>
                <option value="" disabled>Select Universities</option>
                <?php foreach ($universities as $university) { ?>
                    <option value="<?= $university['id'] ?>"><?= $university['title'] ?></option>
                <?php } ?>
            </select>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="course" class="form-label">Assign Courses<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="course[]" multiple required>
                <option value="" disabled>Select Universities</option>
                <?php foreach ($courses as $course) { ?>
                    <option value="<?= $course['id'] ?>"><?= $course['title'] ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- Start Date -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" class="form-control" name="start_date" id="start_date">
        </div>

        <!-- End Date -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" class="form-control" name="end_date" id="end_date">
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="username" class="form-label">Username<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Username" required>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="password" class="form-label">Password<span class="required text-danger">*</span></label>
            <input type="password" class="form-control" name="password" id="password" required>
        </div>

        <!-- Agreement - Attachment -->
        <div class="col-12 form-group p-2">
            <label for="agreement" class="form-label">Agreement (Attachment)</label>
            <input type="file" class="form-control" name="agreement" id="agreement" accept=".pdf,.doc,.docx">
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