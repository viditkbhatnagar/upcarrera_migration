<form action="<?= base_url('app/academic/edit/' . $edit_data['id']) ?>" method="post">
    <div class="row">

        <!-- Enrollment ID -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="enrollment_id" class="form-label">Enrollment ID<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="enrollment_id" name="enrollment_id" placeholder="Enter enrollment ID" required value="<?= $edit_data['enrollment_id'] ?>">
        </div>

        <!-- Enrollment ID -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="application_id" class="form-label">Application ID<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="application_id" name="application_id" placeholder="Enter enrollment ID" required value="<?= $edit_data['application_id'] ?>">
        </div>

        <!-- University Selection -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="university_id" class="form-label">Choose University<span class="required text-danger">*</span></label>
            <select class="form-control" name="university_id" id="university_id" onchange="getCourses(this.value)">
                <option value="">Select University</option>
                <?php
                foreach ($universities as $key => $university) {
                    $selected = ($edit_data['university_id'] == $key) ? 'selected' : '';
                    echo "<option value=\"$key\" $selected>$university</option>";
                }
                ?>
            </select>
        </div>

        <!-- Consultant Selection -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="consultant_id" class="form-label">Choose Consultant</label>
            <select class="form-control" name="consultant_id" id="consultant_id">
                <option value="">Choose any consultant</option>
                <?php
                foreach ($consultants as $key => $consultant) {
                    $selected = ($edit_data['consultant_id'] == $key) ? 'selected' : '';
                    echo "<option value=\"$key\" $selected>$consultant</option>";
                }
                ?>
            </select>
        </div>

        <!-- Courses Selection -->

        <div class="col-12 form-group p-2">
            <label for="courses" class="form-label">Choose Courses<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="courses[]" id="courses" multiple required>
                <option disabled value="">Choose any university first</option>

            </select>
        </div>

        <div class="row">
            <?php foreach ($courses as $courseId => $course) {
                // Safe decoding for the 'courses' array
                $decodedCourses = is_string($edit_data['courses']) ? json_decode($edit_data['courses'], true) : [];
                $courseStatusArray = is_string($edit_data['course_status']) ? json_decode($edit_data['course_status'], true) : [];
                $attendanceArray = is_string($edit_data['attendance']) ? json_decode($edit_data['attendance'], true) : [];
                $midtermGradesArray = is_string($edit_data['midtermGrades']) ? json_decode($edit_data['midtermGrades'], true) : [];
                $finalGradesArray = is_string($edit_data['finalGrades']) ? json_decode($edit_data['finalGrades'], true) : [];
                $paymentStatusArray = is_string($edit_data['paymentStatus']) ? json_decode($edit_data['paymentStatus'], true) : [];

                // Check if the course is selected
                $courseDisplayStyle = in_array($courseId, $decodedCourses) ? 'display: block;' : 'display: none;';
            ?>

                <div class="col-12 form-group p-3 course-details border border-primary mb-4 ms-2" id="course-<?= $courseId ?>" style="<?= $courseDisplayStyle ?>">
                    <label for="courses" class="form-label w-100"><?= htmlspecialchars($course) ?> Details</label>

                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label for="course_status-<?= $courseId ?>" class="form-label">Status</label>
                            <?php
                            $currentStatus = isset($courseStatusArray[$courseId]) ? $courseStatusArray[$courseId] : '';
                            ?>
                            <select class="form-control" name="course_status[<?= $courseId ?>]" id="course_status-<?= $courseId ?>">
                                <option value="">Choose Course Status</option>
                                <option value="in-progress" <?= ($currentStatus === 'in-progress') ? 'selected' : '' ?>>In Progress</option>
                                <option value="pass" <?= ($currentStatus === 'pass') ? 'selected' : '' ?>>Pass</option>
                                <option value="fail" <?= ($currentStatus === 'fail') ? 'selected' : '' ?>>Fail</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="attendance-<?= $courseId ?>" class="form-label">Attendance</label>
                            <?php
                            $currentAttendance = isset($attendanceArray[$courseId]) ? $attendanceArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="attendance[<?= $courseId ?>]"
                                value="<?= htmlspecialchars($currentAttendance) ?>" placeholder="Enter attendance">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="grades-<?= $courseId ?>" class="form-label">Grades</label>
                            <?php
                            $currentMidtermGrades = isset($midtermGradesArray[$courseId]) ? $midtermGradesArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="midtermGrades[<?= $courseId ?>]"
                                value="<?= htmlspecialchars($currentMidtermGrades) ?>" placeholder="Enter midterm grades">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="finalGrades-<?= $courseId ?>" class="form-label">Final Grades</label>
                            <?php
                            $currentFinalGrades = isset($finalGradesArray[$courseId]) ? $finalGradesArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="finalGrades[<?= $courseId ?>]"
                                value="<?= htmlspecialchars($currentFinalGrades) ?>" placeholder="Enter final grades">
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="paymentStatus-<?= $courseId ?>" class="form-label">Payment Status<span class="required text-danger">*</span></label>
                            <?php
                            $paymentStatus = isset($paymentStatusArray[$courseId]) ? $paymentStatusArray[$courseId] : '';
                            ?>
                            <select class="form-control" name="paymentStatus[<?= $courseId ?>]" id="paymentStatus-<?= $courseId ?>">
                                <option value="">Choose any</option>
                                <option value="paid" <?= ($paymentStatus === 'paid') ? 'selected' : '' ?>>Paid</option>
                                <option value="pending" <?= ($paymentStatus === 'pending') ? 'selected' : '' ?>>Pending</option>
                                <option value="overdue" <?= ($paymentStatus === 'overdue') ? 'selected' : '' ?>>Overdue</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>


        <div class="col-12 col-md-6 form-group p-2">
            <label for="admission_status" class="form-label">Choose Admission Status<span class="required text-danger">*</span></label>
            <select class="form-control" name="admission_status" id="admission_status">
                <option value="">Select any status</option>
                <option value="0" <?= ($edit_data['admission_status'] == 0) ? 'selected' : '' ?>>Pending</option>
                <option value="1" <?= ($edit_data['admission_status'] == 1) ? 'selected' : '' ?>>In Progress</option>
                <option value="2" <?= ($edit_data['admission_status'] == 2) ? 'selected' : '' ?>>Enrolled</option>
                <option value="3" <?= ($edit_data['admission_status'] == 3) ? 'selected' : '' ?>>Passed Out</option>
                <option value="4" <?= ($edit_data['admission_status'] == 4) ? 'selected' : '' ?>>Dropout</option>
                <option value="5" <?= ($edit_data['admission_status'] == 5) ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Update
            </button>
        </div>

    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            dropdownParent: $("#ajax_modal")
        });

        function toggleCourseDetails() {
            const selectedCourses = Array.from(document.getElementById('courses').selectedOptions).map(option => option.value);
            <?php foreach ($courses as $courseId => $courseName) { ?>
                const courseElement<?= $courseId ?> = document.getElementById('course-<?= $courseId ?>');
                if (selectedCourses.includes('<?= $courseId ?>')) {
                    courseElement<?= $courseId ?>.style.display = 'block';
                } else {
                    courseElement<?= $courseId ?>.style.display = 'none';
                }
            <?php } ?>
        }

        toggleCourseDetails();

        $('#courses').on('change', function() {
            const selectedCourses = Array.from(this.selectedOptions).map(option => option.value);

            document.querySelectorAll('.course-details').forEach(detail => {
                const courseId = detail.id.replace('course-', '');
                if (selectedCourses.includes(courseId)) {
                    detail.style.display = 'block';
                    detail.querySelectorAll('input, select').forEach(field => {
                        field.setAttribute('required', 'required');
                    });
                } else {
                    detail.style.display = 'none';
                    detail.querySelectorAll('input, select').forEach(field => {
                        field.removeAttribute('required');
                    });
                }
            });
        });

    });

    function getCourses(university_id) {
        if (university_id) {
            $.ajax({
                url: '<?php echo base_url("app/academic/get_courses/"); ?>' + university_id,
                type: 'GET',
                success: function(data) {
                    console.log(data);

                    // Clear existing options
                    $('#courses').empty();

                    // Pre-selected courses from the server
                    const preSelectedCourses = <?php echo json_encode(is_string($edit_data['courses']) ? json_decode($edit_data['courses'], true) : []); ?>;

                    // Populate options dynamically
                    if (data.length > 0) {
                        data.forEach(function(course) {
                            const isSelected = preSelectedCourses.includes(course.id) ? 'selected' : '';
                            $('#courses').append('<option value="' + course.id + '" ' + isSelected + '>' + course.title + '</option>');
                        });
                    } else {
                        $('#courses').append('<option disabled value="">No courses under this university</option>');
                    }

                    // Re-initialize Select2 to refresh the dropdown
                    $('#courses').trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error('Error during AJAX request: ' + status + ' ' + error);
                }
            });
        } else {
            $('#courses').empty().append('<option disabled value="">Choose any university first</option>');
            $('#courses').trigger('change');
        }
    }

    <?php if ($edit_data['university_id']) { ?>
        getCourses(<?= $edit_data['university_id'] ?>);
        console.log("selected", <?= $edit_data['university_id'] ?>)
    <?php } ?>
</script>