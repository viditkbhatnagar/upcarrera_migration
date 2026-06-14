<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php
    if (isset($edit_data)){
        ?>
            <form action="<?=base_url('app/leads/convert_lead_to_student/'.$edit_data['id'])?>" method="post">
                <div class="row g-3">
                    <div class="col-lg-12">
                        <div>
                            <label for="title" class="form-label">Name</label>
                            <input type="text" id="customername-field" class="form-control" id="title" name="title" value="<?=$edit_data['title']?>" placeholder="Enter name"  />
                        </div>
                    </div>
                    
                    <div class="col-lg-12">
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
                    
                    <div class="col-lg-12">
                        <div>
                            <label for="email_id-field" class="form-label">Email ID</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?=$edit_data['email']?>" />
                        </div>
                    </div>
                    <hr>
                    <div class="col-lg-12">
                        <div>
                            <label for="course_id" class="form-label">Course </label>
                            <select class="form-control select2" name="course_id" id="course_id" onchange="get_subject(this.value)" >
                                <option value="">Select Course</option>
                                <?php foreach($course_list as $course) { ?>
                                <option value="<?= $course['id']?>"><?= $course['title']?></option>
                                  <?php 
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div>
                            <label for="subject_id" class="form-label">Subject </label>
                            <select class="form-control select2" name="subject_id" id="subject_id" onchange="get_teacher(this.getAttribute('data-course-id'), this.value)" data-course-id="">
                                <option value="">Choose Subject</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div>
                            <label for="teacher_id" class="form-label">Teacher </label>
                            <select class="form-control select2" name="teacher_id" id="teacher_id">
                                <option value="">Choose Teacher</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div>
                            <label for="sessions" class="form-label">Sessions</label>
                            <input type="text" id="customername-field" class="form-control" id="sessions" name="sessions" value="" placeholder="Session"  />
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
    $("#course_id").select2({
    dropdownParent: $("#ajax_modal")
    });
    $("#subject_id").select2({
    dropdownParent: $("#ajax_modal")
    });
});

function get_subject(course_id) {
    $.ajax({
        url: '<?= base_url("app/subjects/get_subject_by_course") ?>',
        type: 'POST',
        data: { course_id: course_id },
        success: function(data) {
            $('#subject_id').html(data); // Assuming 'data' contains <option> elements
            $('#subject_id').attr('data-course-id', course_id); // Set the course_id in the data attribute
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}


function get_teacher(course_id, subject_id) {
    $.ajax({
        url: '<?= base_url("app/teachers/get_teacher_by_course_and_subject") ?>',
        type: 'POST',
        data: { course_id: course_id, subject_id: subject_id },
        success: function(data) {
            $('#teacher_id').html(data);
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}

</script>
