<form action="<?=base_url('app/students/add')?>" method="post">
    <div class="row">
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="name" class="form-label">Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter student name" required>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="title" class="form-label">Enrollment ID<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="enrollment_id" name="enrollment_id" placeholder="Enter enrollment ID" required>
        </div>
        
        <div class="col-12 col-md-6">
            <label for="gender" class="form-label">Gender</label>
            <div class="hstack gap-2 flex-wrap">
                <input type="radio" class="btn-check" name="gender" id="gender-male"  value="Male">
                <label class="btn btn-outline-primary" for="gender-male">Male</label>
            
                <input type="radio" class="btn-check" name="gender" id="gender-female" value="Female">
                <label class="btn btn-outline-primary" for="gender-female">Female</label>
            </div>
        </div>
        
        <div class="col-12 col-md-6">
            <div>
                <label for="phone" class="form-label">Phone<span class="required text-danger">*</span></label>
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
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="BOB" class="form-label">Date of birth<span class="required text-danger">*</span></label>
            <input type="date" class="form-control" id="DOB" name="DOB"  placeholder=" " required>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email"  placeholder="Enter student email" required>
        </div>
        
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Address<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="address" name="address"  placeholder="Enter student address" required>
        </div>
        
         <div class="col-12 col-md-6 form-group p-2">
            <label for="university_id" class="form-label">Choose University<span class="required text-danger">*</span></label>
            <select class="form-control " name="university_id" id="university_id">
                <option value="">Select University</option>
                <?php
                    foreach($universities as $key => $university){
                ?>
                     <option value="<?= $key ?>"><?= $university ?></option>   
                <?php } ?>
            </select>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="consultant_id" class="form-label">Choose Consultant<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="consultant_id" id="consultant_id">
                <option value="">Choose any consultant</option>
                <?php
                    foreach($consultants as $key => $consultant){
                ?>
                     <option value="<?= $key ?>"><?= $consultant ?></option>   
                <?php } ?>
            </select>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="referred_by" class="form-label">Referred by<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="referred_by" id="referred_by">
                <option value="0">Choose client</option>
                <?php
                    foreach($clients as $key => $client){
                ?>
                     <option value="<?= $key ?>"><?= $client ?></option>   
                <?php } ?>
            </select>
        </div>

        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="fee" class="form-label">Fee<span class="required text-danger">*</span></label>
            <input type="number" class="form-control" id="fee" name="fee" placeholder="Enter student fee" required>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="enrollment_status" class="form-label">Choose Enrollment Status<span class="required text-danger">*</span></label>
            <select class="form-control" name="enrollment_status" id="enrollment_status">
                 <option value="">Select any status</option>
                 <option value="0">Dropped</option>  
                 <option value="1">Deferred </option>
                 <option value="2">Enrolled</option>
                 <option value="3">Graduated</option>
            </select>
        </div>
        
        <span class="row fs-5 text-primary mt-2">Student Academic Information</span>
        
        <div class="col-12 form-group p-2">
            <label for="courses" class="form-label">Choose Courses<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="courses[]" id="courses" multiple>
                <option value="">Choose courses</option>
                <?php
                    foreach($courses as $courseId => $courseName){
                ?>
                    <option value="<?= $courseId ?>"><?= $courseName ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- Course Detail Sections -->
        <div class="row">
            <?php foreach($courses as $courseId => $courseName) { ?>
                <div class="col-12 form-group p-3 course-details border border-primary mb-4 ms-2" id="course-<?= $courseId ?>" style="display: none;">
                    <label for="courses" class="form-label w-100 fw-bold">Details for <?= htmlspecialchars($courseName) ?></label>
                    <div class="row">
                        <!-- Status Field -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="course_status-<?= $courseId ?>" class="form-label">Status<span class="required text-danger">*</span></label>
                            <select class="form-control" name="course_status[<?= $courseId ?>]" id="course_status-<?= $courseId ?>">
                                <option value="">Choose Course Status</option>
                                <option value="pass">Pass</option>
                                <option value="fail">Fail</option>
                            </select>
                        </div>
                        <!-- Attendance Field -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="attendance-<?= $courseId ?>" class="form-label">Attendance Percentage<span class="required text-danger">*</span></label>
                            <input 
                                type="number" 
                                class="form-control" 
                                name="attendance[<?= $courseId ?>]" 
                                id="attendance-<?= $courseId ?>" 
                                placeholder="Enter attendance percentage" 
                                min="0" 
                                max="100" 
                                >
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="midtermGrades-<?= $courseId ?>" class="form-label">Midterm Grades<span class="required text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="midtermGrades[<?= $courseId ?>]" 
                                id="midtermGrades-<?= $courseId ?>" 
                                placeholder="Enter midtermGrades percentage" 
                                >
                        </div>

                        <div class="col-12 col-md-6 mb-3">
                            <label for="finalGrades-<?= $courseId ?>" class="form-label"> Final Grades<span class="required text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="finalGrades[<?= $courseId ?>]" 
                                id="finalGrades-<?= $courseId ?>" 
                                placeholder="Enter midtermGrades percentage" 
                                >
                        </div>
                        
                        <div class="col-12 col-md-6 mb-3">
                            <label for="paymentStatus-<?= $courseId ?>" class="form-label">Payment Status<span class="required text-danger">*</span></label>
                            <select
                                class="form-control" 
                                name="paymentStatus[<?= $courseId ?>]" 
                                id="paymentStatus-<?= $courseId ?>" 
                                >
                                <option value="">Choose any</option>
                                <option value="paid">Paid</option>
                                <option value="pending">Pending</option>
                                <option value="overdue">Overdue</option>
                            </select>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>



        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="creditHours" class="form-label">Credit Hours<span class="required text-danger">*</span></label>
            <input type="number" class="form-control" id="creditHours" name="creditHours" placeholder="Enter total credit hours" required>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="semester_details" class="form-label">Semester/Term Details<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="semester_details" name="semester_details" placeholder="Enter semester details" required>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="gpa" class="form-label">Overall GPA/CGPA<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="gpa" name="gpa" placeholder="Enter GPA/CGPA" required>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="admission_status" class="form-label">Choose Admission Status<span class="required text-danger">*</span></label>
            <select class="form-control" name="admission_status" id="admission_status">
                <option value="">Select any status</option>
                <option value="0">Dropped</option>
                <option value="1">Pending</option>
                <option value="2">Enrolled</option>
                <option value="3">Completed</option>
            </select>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</<form>
<script>
    $(document).ready(function() {
    $('.select2').select2({
        dropdownParent: $("#ajax_modal")
    });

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