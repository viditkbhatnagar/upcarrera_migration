<form action="<?=base_url('app/leads/add')?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="title" class="form-label">Name</label>
                <input type="text" class="form-control" id="title" name="title" value="<?=$edit_data['title']?>" placeholder="Enter name" />
            </div>
        </div>
        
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
                        <input type="number" name="phone" id="phone" class="form-control" placeholder="Enter phone no" value="<?=$edit_data['phone']?>" required />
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
                <label for="course2_id" class="form-label">Course</label>
                <select class="form-control select2" name="course2_id" id="course2_id" onchange="get_subjects_teachers_students(this.value)">
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course) { ?>
                    <option value="<?= $course['id']?>"><?= $course['title']?></option>
                    <?php } ?>
                </select>
            </div>
        </div>
        
        <div id="subject_teacher_student_container" class="row g-3"></div>
        
        <div class="col-lg-12">
            <div>
                <label for="sessions" class="form-label">Sessions</label>
                <input type="text" class="form-control" id="sessions" name="sessions" value="" placeholder="Session" />
            </div>
        </div>
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Save</button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            dropdownParent: $("#ajax_modal")
        });
    });
    
    $(document).ready(function() {
        $("#course2_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#subject_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#teacher_id").select2({
            dropdownParent: $("#ajax_modal")
        });
    });


    function get_subjects_teachers_students(course_id) {
    $.ajax({
        url: '<?= base_url("app/leads/get_subjects_teachers_students_by_course") ?>',
        type: 'POST',
        data: { course_id: course_id },
        success: function(response) {
            const data = JSON.parse(response);
            console.log(data);
            let html = '';
            
            data.subjects.forEach((item, index) => {
                html += `
                    <div class="col-lg-6">
                        <label for="subject_${index}" class="form-label">Subject</label>
                        <input type="text" class="form-control" id="subject_${index}" name="subjects[${index}][name]" value="${item.subject.title}" readonly />
                    </div>
                    <div class="col-lg-6">
                        <label for="teacher_${index}" class="form-label">Teacher</label>
                        <select class="form-control select2" name="subjects[${index}][teacher_id]" id="teacher_${index}">
                            <option value="">Select Teacher</option>
                            ${item.teachers.map(teacher => `<option value="${teacher.id}">${teacher.name}</option>`).join('')}
                        </select>
                    </div>
                `;
            });

            $('#subject_teacher_student_container').html(html);
            $('.select2').select2({
                dropdownParent: $('#ajax_modal') // Ensure to reinitialize select2 within the container
            });
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
}

    
</script>
