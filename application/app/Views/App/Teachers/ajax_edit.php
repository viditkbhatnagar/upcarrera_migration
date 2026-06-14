<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/teachers/edit/'.$edit_data['id'])?>" method="post" enctype="multipart/form-data">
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
                                    <?php if(valid_file($edit_data['profile_picture'])){ ?>
                                            <img src="<?=base_url(get_file($edit_data['profile_picture']))?>" class="avatar-md rounded-circle h-auto" />
                                    <?php }else{ ?>
                                            <img src="<?=base_url()?>assets/app/images/place-holder/profile-place-holder.jpg" id="user-profile-img" class="avatar-md rounded-circle h-auto" />
                                    <?php } ?>
                                    
                                </div>
                            </div>
                        </div>
                </div>
                <div class="col-12 form-group p-2">
                    <label for="name" class="form-label">Name<span class="required text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" id="name"  value="<?=$edit_data['name']?>" required>
                </div>
                <!--<div class="col-12 form-group p-2">-->
                <!--    <label for="register_number" class="form-label">Register Number<span class="required text-danger">*</span></label>-->
                <!--    <input type="text" class="form-control" name="register_number" id="register_number"  value="<?//=$edit_data['register_number']?>" required>-->
                <!--</div>-->
                <div class="col-12 form-group p-2">
                    <div>
                        <label for="phone" class="form-label">Phone</label>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <div class="col-sm-3">
                                    <select class="form-control select2" name="code" required>
                                        <?php
                                        foreach ($country_code as $code => $country) {
                                            $code_displayed = false;
                                            foreach ($country_code as $c => $ctry) {
                                                if ($c === $code) {
                                                    if (!$code_displayed) {
                                                        // Check if the current option matches the value from the database
                                                        $selected = ($edit_data['code'] == $code) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?= $code ?>" <?= $selected ?>><?= $code ?> - <?= $country ?></option>
                                                        <?php
                                                        $code_displayed = true;
                                                    }
                                                    if ($ctry !== $country) {
                                                        // Check if the current option matches the value from the database
                                                        $selected = ($edit_data['code'] == $code) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?= $code ?>" <?= $selected ?>><?= $code ?> - <?= $ctry ?></option>
                                                        <?php
                                                    }
                                                }
                                            }
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-sm-9">
                                    <input type="text" name="phone" id="phone"  class="form-control" oninput="number_length(15, 'phone')" value="<?=$edit_data['phone']?>" placeholder="Enter phone no" required />
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="col-12 form-group p-2">
                    <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" id="email"  value="<?=$edit_data['email']?>" required>
                </div>
                <!-- <div class="col-6 form-group p-2">-->
                <!--    <label for="zoom_id" class="form-label">Zoom Id<span class="required text-danger">*</span></label>-->
                <!--    <input type="text" class="form-control" name="zoom_id" id="zoom_id" placeholder="Zoom ID" value="<?//=$edit_data['zoom_id']?>" required>-->
                <!--</div>-->
                <!--<div class="col-6 form-group p-2">-->
                <!--    <label for="zoom_email" class="form-label">Zoom Email<span class="required text-danger">*</span></label>-->
                <!--    <input type="email" class="form-control" name="zoom_email" id="zoom_email" placeholder="Zoom Email" value="<?//=$edit_data['zoom_email']?>" required>-->
                <!--</div>-->
                <!--<div class="col-12 form-group p-2">-->
                <!--    <label for="zoom_password" class="form-label">Zoom Password<span class="required text-danger">*</span></label>-->
                <!--    <input type="text" class="form-control" name="zoom_password" id="zoom_password" value="<?//=$edit_data['zoom_password']?>" placeholder="Zoom Password" required>-->
                <!--</div>-->
                <!-- <div class="col-12 form-group p-2">-->
                <!--    <label for="meeting_link" class="form-label">Permanent Google Meet Link<span class="required text-danger">*</span></label>-->
                <!--    <input type="text" class="form-control" name="meeting_link" id="meeting_link" placeholder="Permanent Google meet link" value="<?//=$edit_data['meeting_link']?>" required>-->
                <!--</div>-->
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
});
</script>
        
        <?php
    }
?>