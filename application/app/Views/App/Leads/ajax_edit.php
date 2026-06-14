<?php
    if (isset($edit_data)){
        // log_message('error','$edit_data: '.print_r($edit_data,true));
        ?>
        <form action="<?=base_url('app/leads/edit/'.$edit_data['id'])?>" method="post">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div>
                        <label for="title" class="form-label">Name</label>
                        <input type="text" id="customername-field" class="form-control" id="title" name="title" value="<?=$edit_data['title']?>" placeholder="Enter name"  />
                    </div>
                </div>

                <div class="col-lg-12">
                    <label for="gender" class="form-label">Gender</label>
                    <div>
                        <div class="gender-options">
                            <label class="gender-option">
                                <input type="radio" name="gender" value="male"  <?= ($edit_data['gender'] == 'male') ? 'checked' : '' ?>>
                                <div class="icon-container">
                                    <div class="checkmark"></div>
                                    <img src="<?=base_url('assets/app/images/men.png')?>" alt="Male" />
                                    <span class="gender-label">Male</span>
                                </div>
                            </label>
                            <label class="gender-option">
                                <input type="radio" name="gender" value="female" <?= ($edit_data['gender'] == 'female') ? 'checked' : '' ?>>
                                <div class="icon-container">
                                    <div class="checkmark"></div>
                                    <img src="<?=base_url('assets/app/images/women.png')?>" alt="Female" />
                                    <span class="gender-label">Female</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div>
                        <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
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
                                    <input type="number" name="phone" id="phone"  class="form-control" oninput="number_length(15, 'phone')" placeholder="Enter phone no" value="<?=$edit_data['phone']?>" required />
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
                <div class="col-lg-6">
                    <div>
                        <label for="whatsapp" class="form-label">Whatsapp number</label>
                        <div class="col-sm-12">
                            <div class="input-group">
                                <div class="col-sm-3">
                                    <select class="form-control select2" name="whatsapp_code" required>
                                        <?php
                                        foreach ($country_code as $code => $country) {
                                            $code_displayed = false;
                                            foreach ($country_code as $c => $ctry) {
                                                if ($c === $code) {
                                                    if (!$code_displayed) {
                                                        // Check if the current option matches the value from the database
                                                        $selected = ($edit_data['whatsapp_code'] == $code) ? 'selected' : '';
                                                        ?>
                                                        <option value="<?= $code ?>" <?= $selected ?>><?= $code ?> - <?= $country ?></option>
                                                        <?php
                                                        $code_displayed = true;
                                                    }
                                                    if ($ctry !== $country) {
                                                        // Check if the current option matches the value from the database
                                                        $selected = ($edit_data['whatsapp_code'] == $code) ? 'selected' : '';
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
                                    <input type="number" name="whatsapp" id="whatsapp"  class="form-control" oninput="number_length(15, 'whatsapp')" placeholder="Enter Whatsapp number" value="<?=$edit_data['whatsapp']?>" required />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-12">
                    <div>
                        <label for="email_id-field" class="form-label">Email ID</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?=$edit_data['email']?>" />
                    </div>
                </div>
                <div class="col-lg-12">
                    <div>
                        <label for="qualification" class="form-label">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification" placeholder="Enter Qualification" value="<?=$edit_data['qualification']?>" />
                    </div>
                </div>

                <div class="col-lg-6">
                    <input type="hidden" id="selected_university_id" value="<?=$edit_data['university_id']?>">
                <div>
                    <label for=" " class="form-label">University</label>
                    <select class="form-control select2" name="university_id" id="university_id" onchange="fetch_course_by_university()">
                        <option value="">Select University</option>
                        <?php foreach($universities as $university){ ?>
                            <option value="<?=$university['id']?>" <?=$edit_data['university_id']== $university['id'] ? 'selected' : ''?>><?=$university['title']?></option>
                        <?php } ?>    
                    </select>
                </div>
            </div>
            <!--<div class="col-lg-6">-->
            <!--    <div>-->
            <!--        <label for="course_id" class="form-label">Institution</label>-->
            <!--        <select class="form-control select2" name="institution_id" id="institution_id" onchange="fetch_course(this.value)">-->
            <!--            <option value="">Select Institution</option>-->
            <!--        </select>-->
            <!--    </div>-->
            <!--</div>-->
                 <div class="col-lg-6">
                    <div>
                        <label for="course_id" class="form-label">Course Interested </label>
                        <select class="form-control select2" name="course_id" id="course_id_select" onchange="">
                            <option value="">Select Course</option>
                            <?php foreach($course_list as $list) { 
                                $selected_course = $list['id'] == $edit_data['course_id'] ? 'selected':'';
                                echo "<option value=\"{$list['id']}\" {$selected_course}>{$list['title']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                
                <div class="col-lg-4">
                    <div>
                        <label for="interest_status" class="form-label font-size-13 text-muted">Interest status</label>
                        <select class="form-control select2" name="interest_status" id="interest_status">
                            <option value="">Select Status</option>
                            <option value="1" <?= ($edit_data['interest_status'] == 1)? 'selected' : '';?>>Hot</option>
                            <option value="2" <?= ($edit_data['interest_status']  == 2)? 'selected' : '';?>>Warm</option>
                            <option value="3" <?= ($edit_data['interest_status']  == 3)? 'selected' : '';?>>Cold</option>
                        </select>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div>
                        <label for="lead_status_id" class="form-label font-size-13 text-muted">Lead status</label>
                        <select class="form-control select2" name="lead_status_id" id="lead_status_id">
                            <option value="">Select Lead Status</option>
                            <?php foreach($lead_status as $status) { 
                                $selected_lead_status = $status['id'] == $edit_data['lead_status_id'] ? 'selected':'';
                                echo "<option value=\"{$status['id']}\" {$selected_lead_status}>{$status['title']}</option>";
                            }
                            ?>
             
                        </select>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div>
                        <label for="lead_source_id" class="form-label font-size-13 text-muted">Lead Source</label>
                        <select class="form-control select2" name="lead_source_id" id="lead_source_id">
                            <option value="">Select Source</option>
                            <?php foreach($lead_source as $source) {
                                $selected_lead_Source = $source['id'] == $edit_data['lead_source_id'] ? 'selected' : '';
                                echo "<option value = \" {$source['id']}\" {$selected_lead_Source} > {$source['title']}</option>";
                            }
                            ?>
                     
                        </select>
                    </div>
                </div>
                
                <div class="col-lg-12">
                    <div>
                        <label for="address" class="form-label">Address </label>
                        <input type="text" class="form-control" name="address" id="address" placeholder="Enter Address " value="<?=$edit_data['address']?>" />
                    </div>
                </div>
                
                <?php if(is_telecallers()){ ?>
                    <input name="telecaller_id" value="<?= get_user_id() ?>" type="hidden"/>
                <?php } else { ?>
                    <div class="col-lg-6">
                        <div>
                            <label for="telecaller_id" class="form-label font-size-13 text-muted">Telecaller</label>
                            <select class="form-control select2" name="telecaller_id" id="telecaller_id">
                                <option value="">Select Telecaller</option>
                                <?php
                                    // Assuming $edit_data['telecaller_id'] contains the ID of the selected education manager
                                    foreach($telecallers as $telecaller){
                                        // Check if this manager is the one to be selected
                                        $selected_telecaller = $telecaller['id'] == $edit_data['telecaller_id'] ? 'selected' : '';
                                        echo "<option value=\"{$telecaller['id']}\" {$selected_telecaller}>{$telecaller['name']}</option>";
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                <?php } ?>
                <div class="col-lg-6">
                    <div>
                        <label for="country_id" class="form-label font-size-13 text-muted">Country</label>
                        <select class="form-control select2" name="country_id" id="country_id">
                            <option value="">Select Country</option>
                            <?php foreach($country_list as $list) { 
                                $selected_country = $list['id'] == $edit_data['country_id'] ? 'selected':'';
                                echo "<option value=\"{$list['id']}\" {$selected_country}>{$list['title']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <!--<div class="col-lg-4">-->
                <!--    <div>-->
                <!--        <label for="followup_date" class="form-label font-size-13 text-muted">Follow Up Date</label>-->
                <!--        <input type="date" class="form-control" id="followup_date" name="followup_date" value="<//?=$edit_data['followup_date']?>"/>-->
                <!--    </div>-->
                <!--</div>-->
                
               <div class="col-lg-12">
                    <div>
                        <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                        <input type="text" class="form-control" name="remarks" id="remarks" value="<?=$edit_data['remarks']?>">
                    </div>
                </div>
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>
<script>
    $(document).ready(function() {
        var selected_university_id = $("#selected_university_id").val(); 
        var selected_institution_id = <?=$edit_data['institution_id']?>; 
        fetch_institutions_by_university(selected_university_id,selected_institution_id)
        var selected_course_id = <?=$edit_data['course_id']?>; 
        fetch_course(selected_institution_id,selected_course_id)
    });

</script>
<script>
    $(document).ready(function() {
        $('.select2').select2(
            {
                dropdownParent: $("#ajax_modal")
            }
        ); 
    });
    function get_subject(course_id){
            
             $.ajax({
                url: '<?php echo base_url("app/subjects/get_subject_by_course"); ?>',
                type: 'POST',
                data: { course_id: course_id },
                success: function(data) {
                    // Append HTML options to select element
                    $('#subject_id').html(data);
                }
            });    
            
        }


</script>
<script>
    function fetch_institutions_by_university(university_id, selected_institution_id) {
        $.ajax({
            url: '<?= base_url("app/university/fetch_institutions_by_university"); ?>',
            type: 'POST',
            data: { university_id: university_id, selected_institution_id: selected_institution_id },
            success: function(data) {
                // Append HTML options to select element
                $('#institution_id').html(data);
            },
            error: function(xhr, status, error) {
                console.error("Error fetching institutions:", error);
            }
        });
    }
    
     function fetch_course(institution_id,selected_course_id){
        var university_id = $('#university_id').val(); 
        $.ajax({
            url: '<?php echo base_url("app/course/fetch_course"); ?>',
            type: 'POST',
            data: { institution_id: institution_id, university_id: university_id, selected_course_id: selected_course_id },
            success: function(data) {
                // Append HTML options to select element
                $('#course_id_select').html(data);
            }
        });
    }
function fetch_course_by_university(){
        var university_id = $('#university_id').val(); 
        $.ajax({
            url: '<?php echo base_url("app/leads/fetch_course"); ?>',
            type: 'POST',
            data: { university_id: university_id },
            success: function(data) {
                // Append HTML options to select element
                $('#course_id_select').html(data);
            }
        });
    }
</script>
