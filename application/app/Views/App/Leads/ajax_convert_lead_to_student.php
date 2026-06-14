<form action="<?= base_url('app/leads/convert_lead_to_student/'.$edit_data['id']) ?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= $edit_data['title'] ?>" placeholder="Enter name" />
            </div>
        </div>
        <!--<div class="col-lg-12">-->
        <!--    <div>-->
        <!--        <label for="register_number" class="form-label">Register Number</label>-->
        <!--        <input type="text" class="form-control" id="register_number" name="register_number" value="<?//= $edit_data['register_number'] ?? '' ?>" placeholder="Enter register number" />-->
        <!--    </div>-->
        <!--</div>-->
        
        <div class="col-lg-12">
            <div>
                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="col-sm-3">
                        <select class="form-control select2" name="code" required>
                            <?php foreach ($country_code as $code => $country) {
                                $selected = ($edit_data['code'] == $code) ? 'selected' : ''; ?>
                                <option value="<?= $code ?>" <?= $selected ?>><?= $code ?> - <?= $country ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-9">
                        <input type="number" name="phone" id="phone" class="form-control" placeholder="Enter phone no" value="<?= $edit_data['phone'] ?>" required />
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="email" class="form-label">Email ID</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?= $edit_data['email'] ?>" />
            </div>
        </div>
        <hr>
        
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

        <div id="subject_teacher_student_container" class="row g-3"></div>

        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Approve</button>
        </div>
    </div>
</form>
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
<script>
$(document).ready(function() {
    $('.select2').select2({
        dropdownParent: $("#ajax_modal")
    });

    const initialCourseId = $('#course2_id').val();
    const initialSubjects = <?= json_encode($edit_data['subject_id']) ?>;

    if (initialCourseId) {
        get_subjects(initialCourseId, initialSubjects);
    }

});

</script>
