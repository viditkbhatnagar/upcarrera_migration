<form action="<?= base_url('app/demo_sessions/edit/'.$edit_data['id']) ?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="session_no" class="form-label">Session No.</label>
                <input type="text" class="form-control" id="session_no" name="session_no" value="<?= $edit_data['session_no'] ?>" placeholder="Enter Session No." readonly />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="session_title" class="form-label">Session Title<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="session_title" name="session_title" value="<?= $edit_data['session_title'] ?>" placeholder="Enter Session Title" required />
            </div>
        </div>
        <div class="col-lg-6">
            <div>
                <label for="course_id" class="form-label">Course<span class="text-danger">*</span></label>
                <select class="form-control select2" name="course_id" id="course_id" onchange="get_subject(this.value)" required>
                    <option value="">Select Course</option>
                    <?php foreach ($course_list as $course) { ?>
                        <option value="<?= $course['id'] ?>" <?= ($course['id'] == $edit_data['course_id']) ? 'selected' : '' ?>>
                            <?= $course['title'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div>
                <label for="subject_id" class="form-label">Subject<span class="text-danger">*</span></label>
                <select class="form-control select2" name="subject_id" id="subject_id" onchange="get_teacher(<?//= $course_id ?>, this.value)" required>
                    <option value="">Select Subject</option>
                    <?php foreach($subjects_list as $subject) { ?>
                        <option value="<?= $subject['id'] ?>" <?= ($subject['id'] == $edit_data['subject_id']) ? 'selected' : '' ?>><?= $subject['title'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="teacher_id" class="form-label">Teacher<span class="text-danger">*</span></label>
                <select class="form-control select2" name="teacher_id" id="teacher_id" required>
                    <option value="">Select Teacher</option>
                    <?php foreach($teachers_list as $teacher) { ?>
                        <option value="<?= $teacher['id'] ?>" <?= ($teacher['id'] == $edit_data['teacher_id']) ? 'selected' : '' ?>><?= $teacher['name'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        
        <div class="col-lg-6">
            <div>
                <label for="lead_id" class="form-label">Lead<span class="text-danger">*</span></label>
                <select class="form-control select2" name="lead_id" id="lead_id" required>
                    <option value="">Select Lead</option>
                    <?php foreach ($leads_list as $leads) { ?>
                        <option value="<?= $leads['id'] ?>" <?= ($leads['id'] == $edit_data['lead_id']) ? 'selected' : '' ?>>
                            <?= $leads['title'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="scheduled_date" class="form-label">Scheduled Date<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="scheduled_date" name="scheduled_date" value="<?= $edit_data['scheduled_date'] ?>" required />
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="from_time" class="form-label">From Time<span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="from_time" name="from_time" value="<?= $edit_data['from_time'] ?>" required />
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="to_time" class="form-label">To Time<span class="text-danger">*</span></label>
                <input type="time" class="form-control" id="to_time" name="to_time" value="<?= $edit_data['to_time'] ?>" required />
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
   
        $("#course_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#subject_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#teacher_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#lead_id").select2({
            dropdownParent: $("#ajax_modal")
        });
  

        // Populate subjects based on the selected course
        $("#course_id").change(function() {
            var courseId = $(this).val();
            get_subject(courseId);
        });

        // Populate teachers based on the selected course and subject
        $("#subject_id").change(function() {
            var courseId = $('#course_id').val();
            var subjectId = $(this).val();
            get_teacher(courseId, subjectId);
        });

        // Populate students based on the selected course, subject, and teacher
        $("#teacher_id").change(function() {
            var courseId = $('#course_id').val();
            var subjectId = $('#subject_id').val();
            var teacherId = $(this).val();
            get_students(courseId, subjectId, teacherId);
        });
    });

    function get_subject(course_id) {
        $.ajax({
            url: '<?= base_url("app/subjects/get_subject_by_course") ?>',
            type: 'POST',
            data: { course_id: course_id },
            success: function(data) {
                $('#subject_id').html(data); // Assuming 'data' contains <option> elements
                $('#subject_id').val('<?= $edit_data['subject_id'] ?>'); // Set selected value
                $('#subject_id').trigger('change'); // Trigger change event to populate teachers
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
                $('#teacher_id').val('<?= $edit_data['teacher_id'] ?>'); // Set selected value
                $('#teacher_id').trigger('change'); // Trigger change event to populate students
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
                $('#students_id').html(data);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
</script>
