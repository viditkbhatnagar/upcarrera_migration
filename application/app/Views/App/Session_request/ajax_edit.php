<form action="<?=base_url('app/demo_sessions/edit'.$session_detail['id'])?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="session_no" class="form-label">Session No.</label>
                <input type="text" class="form-control" id="session_no" name="session_no" value="<?= $session_detail['session_no'] ?? '' ?>" placeholder="Enter Session No." />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="session_title" class="form-label">Session Title</label>
                <input type="text" class="form-control" id="session_title" name="session_title" value="<?= $session_detail['session_title'] ?? '' ?>" placeholder="Enter Session Title" />
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="course_id" class="form-label">Course</label>
                <select class="form-control select2" name="course_id" id="course_id" onchange="get_subject(this.value)">
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course) { ?>
                        <option value="<?= $course['id'] ?>" <?= ($course['id'] == $session_detail['course_id']) ? 'selected' : '' ?>><?= $course['title'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="subject_id" class="form-label">Subject</label>
                <select class="form-control select2" name="subject_id" id="subject_id" onchange="get_teacher(this.getAttribute('data-course-id'), this.value)">
                    <option value="">Select Subject</option>
                    <?php foreach($subjects_list as $subject) { ?>
                        <option value="<?= $subject['id'] ?>" <?= ($subject['id'] == $session_detail['subject_id']) ? 'selected' : '' ?>><?= $subject['title'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="teacher_id" class="form-label">Teacher</label>
                <select class="form-control select2" name="teacher_id" id="teacher_id" onchange="get_students($('#subject_id').data('course-id'), $('#subject_id').val(), this.value)">
                    <option value="">Select Teacher</option>
                    <?php foreach($teachers_list as $teacher) { ?>
                        <option value="<?= $teacher['id'] ?>" <?= ($teacher['id'] == $session_detail['teacher_id']) ? 'selected' : '' ?>><?= $teacher['name'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="student_id" class="form-label">Student</label>
                <select class="form-control select2" name="student_id" id="student_id">
                    <option value="">Select Student</option>
                    <?php foreach($users_list as $users) { ?>
                        <option value="<?= $users['id'] ?>" <?= ($users['id'] == $session_detail['student_id']) ? 'selected' : '' ?>><?= $users['name'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="scheduled_date" class="form-label">Scheduled Date</label>
                <input type="date" class="form-control" id="scheduled_date" name="scheduled_date" value="<?= $session_detail['scheduled_date'] ?? '' ?>" />
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="from_time" class="form-label">From Time</label>
                <input type="time" class="form-control" id="from_time" name="from_time" value="<?= $session_detail['from_time'] ?? '' ?>" />
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="to_time" class="form-label">To Time</label>
                <input type="time" class="form-control" id="to_time" name="to_time" value="<?= $session_detail['to_time'] ?? '' ?>" />
            </div>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Save</button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2(); 
    });

    $(document).ready(function() {
        $("#course_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#subject_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#teacher_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#student_id").select2({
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
                // Call get_students to update the student list
                get_students(course_id, subject_id, $('#teacher_id').val());
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function get_students(course_id, subject_id, teacher_id) {
        $.ajax({
            url: '<?= base_url("app/students/get_students_by_course_subject_teacher") ?>',
            type: 'POST',
            data: { course_id: course_id, subject_id: subject_id, teacher_id: teacher_id },
            success: function(data) {
                $('#student_id').html(data); // Assuming 'data' contains <option> elements
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
</script>
