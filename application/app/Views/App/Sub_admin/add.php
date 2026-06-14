<form action="<?=base_url('app/sub_admin/add')?>" method="post" enctype="multipart/form-data" id="myForm">
    <div class="row">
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
                        <input class="form-control d-none" value=""
                            id="member-image-input" type="file"
                            accept="image/png, image/gif, image/jpeg" name="profile_picture">
                    </div>
                    <div class="avatar-lg">
                        <div class="avatar-title bg-light rounded-circle">
                            <img src="<?=base_url()?>assets/app/images/place-holder/profile-place-holder.jpg"
                                id="user-profile-img"
                                class="avatar-md rounded-circle h-auto" />
                        </div>
                    </div>
                </div>
                <span class="required text-danger d-none imageError">Profile image is required</span>
        </div>
        <div class="col-12 form-group p-2">
            <label for="name" class="form-label">Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="name" id="name" placeholder="Name" required>
        </div>
        <div class="col-12 form-group p-2">
            <div>
                <label for="phone" class="form-label">Phone</label>
                <div class="col-sm-12">
                    <div class="input-group">
                        <div class="col-sm-3">
                            <select class="form-control  select2" name="code" required>
                                <?php
                                    // Loop through the $country_code array
                                    foreach ($country_code as $code => $country) {
                                        $code_displayed = false;
                                
                                        // Loop through $country_code array again to display multiple countries for the same code
                                        foreach ($country_code as $c => $ctry) {
                                            if ($c === $code) {
                                                if (!$code_displayed) {
                                                    // Display the code and country for the first occurrence of the code
                                                    ?>
                                                    <option value="<?= $code ?>"><?= $code ?> - <?= $country ?></option>
                                                    <?php
                                                    $code_displayed = true;
                                                }
                                
                                                // Display other countries associated with the same code
                                                if ($ctry !== $country) {
                                                    ?>
                                                    <option value="<?= $code ?>"><?= $code ?> - <?= $ctry ?></option>
                                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <input type="text" name="phone" id="phone"  class="form-control" oninput="number_length(15, 'phone')" placeholder="Enter phone no" required />
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="col-12 form-group p-2">
            <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
            <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="username" class="form-label">Username<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="username" id="username" placeholder="Username" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="password" class="form-label">Password<span class="required text-danger">*</span></label>
            <input type="password" class="form-control" name="password" id="password" placeholder="Password" required>
        </div>
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
        </div>
    </div>
</form>
<!--profile image-->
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
        
        $('#myForm').on('submit', function (event) {
            event.preventDefault();
        
            const errorSpan = $('.imageError');
            const fileInput = $('#member-image-input').get(0);
            if (!fileInput.files || fileInput.files.length === 0) {
                 errorSpan.removeClass('d-none');
                return false; 
            }
        
            this.submit();
        });
});
</script>
