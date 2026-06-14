<form action="<?=base_url('app/demo_sessions/add')?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="session_no" class="form-label">Session No.</label>
                <input type="text" class="form-control" id="session_no" name="session_no" value="<?=$session_no?>" placeholder="Enter Session No." />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="session_title" class="form-label">Session Title</label>
                <input type="text" class="form-control" id="session_title" name="session_title" placeholder="Enter Session Title" />
            </div>
        </div>
    
        <div class="col-lg-12">
            <div>
                <label for="course_id" class="form-label">Course</label>
                <select class="form-control select2" name="course_id" id="course_id" onchange="get_subjects_teachers_students(this.value)">
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course) { ?>
                    <option value="<?= $course['id']?>"><?= $course['title']?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div id="subject_teacher_student_container" class="row g-3"></div>
        <!-- Existing form fields -->
        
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

    function get_subjects_teachers_students(course_id) {
    $.ajax({
        url: '<?= base_url("app/demo_sessions/get_subjects_teachers_students_by_course") ?>',
        type: 'POST',
        data: { course_id: course_id },
        success: function(response) {
            const data = JSON.parse(response);
            
            let html = '';

            data.forEach((item, index) => {
                html += `
                    <div class="col-lg-4">
                        <label for="subject_${index}" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject_${index}" name="subjects[${index}][name]" value="${item.subject.title}" readonly />
                    </div>
                    <div class="col-lg-4">
                        <label for="teacher_${index}" class="form-label">Teacher</label>
                        <select class="form-control select2" name="subjects[${index}][teacher_id]" id="teacher_${index}" style="posittion: absolute; z-index: 2;">
                            <option value="">Select Teacher</option>
                            ${item.teachers.map(teacher => `<option value="${teacher.id}">${teacher.name}</option>`).join('')}
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label for="student_${index}" class="form-label">Student</label>
                        <select class="form-control select2" name="subjects[${index}][student_id]" id="student_${index}">
                            <option value="">Select Student</option>
                            ${item.students.map(student => `<option value="${student.id}">${student.name}</option>`).join('')}
                        </select>
                    </div>
                `;
            });

            $('#subject_teacher_student_container').html(html);
            $('.select2').select2({
                    dropdownParent: $('#ajax_modal')
                });
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}

    function get_subjects_and_teachers(course_id) {
        $.ajax({
            url: '<?= base_url("app/demo_sessions/get_subject_by_course") ?>',
            type: 'POST',
            data: { course_id: course_id },
            success: function(data) {
                $('#subject_id').html(data);
                $('#subject_id').attr('data-course-id', course_id);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });

        $.ajax({
            url: '<?= base_url("app/demo_sessions/get_teacher_by_course") ?>',
            type: 'POST',
            data: { course_id: course_id },
            success: function(data) {
                $('#teacher_id').html(data);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function get_teachers_and_students(subject_id) {
        var course_id = $('#subject_id').data('course-id');

        $.ajax({
            url: '<?= base_url("app/demo_sessions/get_teacher_by_course_and_subject") ?>',
            type: 'POST',
            data: { course_id: course_id, subject_id: subject_id },
            success: function(data) {
                $('#teacher_id').html(data);
                get_students(); // Update student list based on selected subject and course
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function get_students() {
        var course_id = $('#subject_id').data('course-id');
        var subject_id = $('#subject_id').val();
        var teacher_id = $('#teacher_id').val();

        $.ajax({
            url: '<?= base_url("app/demo_sessions/get_students_by_course_subject_teacher") ?>',
            type: 'POST',
            data: { course_id: course_id, subject_id: subject_id, teacher_id: teacher_id },
            success: function(data) {
                $('#student_id').html(data);
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
</script>
