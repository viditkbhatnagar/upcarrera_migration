<form action="<?=base_url('app/leads/add')?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="title" class="form-label">Name</label>
                <input type="text"  class="form-control" id="title" name="title" placeholder="Enter name"  required/>
            </div>
        </div>
        
        <div class="col-lg-12">
            <label for="gender" class="form-label">Gender</label>
            <div>
                <div class="gender-options">
                    <label class="gender-option">
                        <input type="radio" name="gender" value="male">
                        <div class="icon-container">
                            <div class="checkmark"></div>
                            <img src="<?=base_url('assets/app/images/men.png')?>" alt="Male" />
                            <span class="gender-label">Male</span>
                        </div>
                    </label>
                    <label class="gender-option">
                        <input type="radio" name="gender" value="female">
                        <div class="icon-container">
                            <div class="checkmark"></div>
                            <img src="<?=base_url('assets/app/images/women.png')?>" alt="Female" />
                            <span class="gender-label">Female</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>
        
        <!--<div class="col-lg-4  d-none">-->
        <!--    <div>-->
        <!--        <label for="class" class="form-label">Class </label>-->
        <!--        <select class="form-control select2" name="class" id="class">-->
        <!--            <option value="">Select Class</option>-->
        <!--            <option value="early_learning">Early Learning</option>-->
        <!--            <option value="kg1">KG1</option>-->
        <!--            <option value="kg2">KG2</option>-->
        <!--            <option value="1">1</option>-->
        <!--            <option value="2">2</option>-->
        <!--            <option value="3">3</option>-->
        <!--            <option value="4">4</option>-->
        <!--            <option value="5">5</option>-->
        <!--            <option value="6">6</option>-->
        <!--            <option value="7">7</option>-->
        <!--            <option value="8">8</option>-->
        <!--            <option value="9">9</option>-->
        <!--            <option value="10">10</option>-->
        <!--            <option value="+1">+1</option>-->
        <!--            <option value="+2">+2</option>-->
        <!--        </select>-->
        <!--    </div>-->
        <!--</div>-->
        <!--<div class="col-lg-4 d-none">-->
        <!--    <div>-->
        <!--        <label for="syllabus" class="form-label">Syllabus</label>-->
        <!--        <select class="form-control select2" name="syllabus" id="syllabus">-->
        <!--            <option value="">Select Syllabus</option>-->
        <!--            <option value="state">State</option>-->
        <!--            <option value="cbse">CBSE</option>-->
        <!--            <option value="icse">ICSE</option>-->
        <!--            <option value="igcse">IGCSE</option>-->
        <!--        </select>-->
        <!--    </div>-->
        <!--</div>-->
        <!--<div class="col-lg-3">-->
        <!--    <div>-->
        <!--        <label for="age" class="form-label">Age </label>-->
        <!--        <input type="number" class="form-control" placeholder="Enter Age" id="age" name="age" oninput="number_length(3, 'age')" />-->
        <!--    </div>-->
        <!--</div>-->
        <!--<div class="col-lg-6">-->
        <!--    <div>-->
        <!--        <label for="place" class="form-label">Place</label>-->
        <!--        <input type="text" class="form-control" placeholder="Enter Place" id="place" name="place" />-->
        <!--    </div>-->
        <!--</div>-->
        <!--<div class="col-lg-11"></div>-->
        <div class="col-lg-6">
            <div>
                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                <div class="col-sm-12">
                    <div class="input-group">
                        <div class="col-sm-3">
                            <select class="form-control " name="code">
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
                            <input type="number" name="phone" id="phone"  class="form-control" oninput="number_length(15, 'phone')" placeholder="Enter phone no" required />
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
                            <select class="form-control " name="whatsapp_code" required>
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
                            <input type="number" name="whatsapp" id="whatsapp"  class="form-control" oninput="number_length(15, 'whatsapp')" placeholder="Enter Whatsapp number" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="email_id-field" class="form-label">Email ID </label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email"  />
            </div>
        </div>
        <div class="col-lg-12">
            <div>
                <label for="qualification" class="form-label">Qualification</label>
                <input type="text" class="form-control" id="qualification" name="qualification" placeholder="Enter Qualification" />
            </div>
        </div>
        <!--<div class="col-lg-6">-->
        <!--    <div>-->
        <!--        <label for="country_id" class="form-label font-size-13 text-muted">Which country you wish to migrate</label>-->
        <!--        <select class="form-control select2" name="country_id" id="country_id">-->
        <!--            <option value="">Select Country</option>-->
                    <?php //foreach($country_list as $list) { ?>
                    <!--<option value="<?//= $list['id']?>"><?//= $list['title'] ?></option>-->
                       <?php 
                        //}
                    ?>
                    
                
            <!--    </select>-->
            <!--</div>-->
        <!--</div>-->
        <div class="col-lg-6">
            <div>
                <label for=" " class="form-label">University</label>
                <select class="form-control select2" name="university_id" id="university_id" onchange="fetch_course_by_university()">
                    <option value="">Select University</option>
                    <?php foreach($universities as $university){ ?>
                        <option value="<?=$university['id']?>"><?=$university['title']?></option>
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
                <label for="course_id" class="form-label">Interested Course </label>
                <select class="form-control select2" name="course_id" id="course_id_select">
                    <option value="">Select Course</option>
                </select>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div>
                <label for="interest_status" class="form-label font-size-13 text-muted">Interest status</label>
                <select class="form-control select2" name="interest_status" id="interest_status">
                    <option value="">Select Status</option>
                    <option value="1">Hot</option>
                    <option value="2">Warm</option>
                    <option value="3">Cold</option>
                </select>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div>
                <label for="lead_status_id" class="form-label font-size-13 text-muted">Lead status</label>
                <select class="form-control select2" name="lead_status_id" id="lead_status_id" required>
                    <option value="">Select Lead Status</option>
                    <?php foreach($lead_status as $status) {  ?>
                    <option value="<?= $status['id']?>"><?= $status['title']?> </option>
                      <?php 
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
                    <?php foreach($lead_source as $source) { ?>
                    <option value="<?= $source['id']?>"><?= $source['title']?></option>
                      <?php 
                        }
                    ?>
             
                </select>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="address" class="form-label">Address </label>
                <input type="text" class="form-control" name="address" id="address" placeholder="Enter Address " required/>
            </div>
        </div>
        
        <?php if(is_telecallers()){ ?>
            <input name="telecaller_id" value="<?= get_user_id() ?>" type="hidden"/>
        <?php } elseif(is_admin()) { ?>
            <div class="col-lg-4">
                <div>
                    <label for="telecaller_id" class="form-label font-size-13 text-muted">Telecallers</label>
                    <select class="form-control select2" name="telecaller_id" id="telecaller_id" required>
                        <option value="">Select Telecallers</option>
                        <?php
                            foreach($telecallers as $telecaller){
                        ?>
                            <option value="<?=$telecaller['id']?>"><?=$telecaller['name']?></option>
                        <?php 
                            }
                        ?>
                        
                    </select>
                </div>
            </div>
        <?php } else { ?>
        <input name="telecaller_id" value="" type="hidden"/>
        <input name="institution_id" value="<?= get_user_id() ?>" type="hidden"/>
        <?php } ?>
        <div class="col-lg-4">
            <div>
                <label for="country_list" class="form-label font-size-13 text-muted">Country</label>
                <select class="form-control select2" name="country_list" id="country_list">
                    <option value="">Select Country</option>
                    <?php
                        foreach($country_list as $country){
                    ?>
                        <option value="<?=$country['id']?>"><?=$country['title']?></option>
                    <?php 
                        }
                    ?>
                    
                </select>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div>
                <label for="followup_date" class="form-label font-size-13 text-muted">Follow Up Date</label>
                <input type="date" class="form-control" id="followup_date" name="followup_date" />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                <input type="text" class="form-control" name="remarks" id="remarks">
            </div>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
        </div>
    </div>
</form>
<script>
     function fetch_institutions_by_university(university_id){
        $.ajax({
            url: '<?php echo base_url("app/university/fetch_institutions_by_university"); ?>',
            type: 'POST',
            data: { university_id: university_id },
            success: function(data) {
                // Append HTML options to select element
                $('#institution_id').html(data);
            }
        });
    }
    
     function fetch_course(institution_id){
        var university_id = $('#university_id').val(); 
        $.ajax({
            url: '<?php echo base_url("app/course/fetch_course"); ?>',
            type: 'POST',
            data: { institution_id: institution_id, university_id: university_id },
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
<script>
    $(document).ready(function() {
        $('.select2').select2(
            {
                dropdownParent: $("#ajax_modal")
            }
        ); 
    });

</script>
<script>
    // Get today's date in YYYY-MM-DD format
    const today = new Date().toISOString().split('T')[0];
    // Set the 'min' attribute of the date input to today's date
    document.getElementById('followup_date').setAttribute('min', today);
</script>
