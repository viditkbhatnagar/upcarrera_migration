<form action="<?= base_url('app/course/student_edit/' . $edit_data['id']) ?>" method="post">
    <div class="row">
        

        <!-- Courses Selection -->
        
        <div class="col-12 form-group p-2">
            <label for="courses" class="form-label">Choose Courses<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="courses[]" id="courses" multiple>
                <option value="">Choose courses</option>
                <?php
                    foreach($courses as $courseId => $courseName){
                        $selected = in_array($courseId, json_decode($edit_data['courses'], true)) ? 'selected' : '';
                        echo "<option value=\"$courseId\" $selected>$courseName</option>";
                    }
                ?>
            </select>
        </div>

        <div class="row">
            <?php foreach ($courses as $courseId => $course) { ?>
                <div class="col-12 form-group p-3 course-details border border-primary mb-4 ms-2" id="course-<?= $courseId ?>" style="<?= in_array($courseId, json_decode($edit_data['courses'], true)) ? 'display: block;' : 'display: none;' ?>">
                    <label for="courses" class="form-label w-100"><?= htmlspecialchars($course) ?> Details</label>
                    
                    <div class="row">
                        <div class="col-12 col-md-6 mb-3">
                            <label for="course_status-<?= $courseId ?>" class="form-label">Status</label>
                            <?php 
                                $courseStatusArray = json_decode($edit_data['course_status'], true);
                                $currentStatus = isset($courseStatusArray[$courseId]) ? $courseStatusArray[$courseId] : '';
                            ?>
                            <select class="form-control" name="course_status[<?= $courseId ?>]" id="course_status-<?= $courseId ?>">
                                <option value="">Choose Course Status</option>
                                <option value="pass" <?= ($currentStatus === 'pass') ? 'selected' : '' ?>>Pass</option>
                                <option value="fail" <?= ($currentStatus === 'fail') ? 'selected' : '' ?>>Fail</option>
                            </select>
                        </div>
                    
                        <div class="col-12 col-md-6 mb-3">
                            <label for="attendance-<?= $courseId ?>" class="form-label">Attendance</label>
                            <?php 
                                $attendanceArray = json_decode($edit_data['attendance'], true);
                                $currentAttendance = isset($attendanceArray[$courseId]) ? $attendanceArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="attendance[<?= $courseId ?>]" 
                                   value="<?= htmlspecialchars($currentAttendance) ?>" placeholder="Enter attendance">
                        </div>
                    
                        <div class="col-12 col-md-6 mb-3">
                            <label for="grades-<?= $courseId ?>" class="form-label">Grades</label>
                            <?php 
                                $midtermGradesArray = json_decode($edit_data['midtermGrades'], true);
                                $currentMidtermGrades = isset($midtermGradesArray[$courseId]) ? $midtermGradesArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="midtermGrades[<?= $courseId ?>]" 
                                   value="<?= htmlspecialchars($currentMidtermGrades) ?>" placeholder="Enter midterm grades">
                        </div>
                    
                        <div class="col-12 col-md-6 mb-3">
                            <label for="finalGrades-<?= $courseId ?>" class="form-label">Final Grades</label>
                            <?php 
                                $finalGradesArray = json_decode($edit_data['finalGrades'], true);
                                $currentFinalGrades = isset($finalGradesArray[$courseId]) ? $finalGradesArray[$courseId] : '';
                            ?>
                            <input type="text" class="form-control" name="finalGrades[<?= $courseId ?>]" 
                                   value="<?= isset($edit_data['finalGrades']) ? htmlspecialchars($currentFinalGrades) : '' ?>" 
                                   placeholder="Enter final grades">
                        </div>
                        
                         <div class="col-12 col-md-6 mb-3">
                            <label for="paymentStatus-<?= $courseId ?>" class="form-label">Payment Status<span class="required text-danger">*</span></label>
                             <?php 
                                $paymentStatusArray = json_decode($edit_data['paymentStatus'], true);
                                $paymentStatus = isset($paymentStatusArray[$courseId]) ? $paymentStatusArray[$courseId] : '';
                            ?>
                            <select
                                class="form-control" 
                                name="paymentStatus[<?= $courseId ?>]" 
                                id="paymentStatus-<?= $courseId ?>" 
                                >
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
        <?php foreach($courses as $courseId => $courseName) { ?>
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
</script>
