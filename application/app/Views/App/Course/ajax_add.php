<form action="<?= base_url('app/course/add') ?>" method="post" onsubmit="submitFeeStructure()" enctype="multipart/form-data">
    <div class="row">
        <!-- University Selection -->
        <?php if ($university_id) { ?>
            <input type="text" class="d-none" name="university_id" id="university_id" value="<?= $university_id ?>">
        <?php } else { ?>
            <div class="col-12 col-md-6 form-group p-2">
                <label for="university_id" class="form-label">Associated University<span class="required text-danger">*</span></label>
                <select class="form-control" name="university_id" id="university_id" required>
                    <option value="">-- Choose university --</option>
                    <?php foreach ($universities as $university) { ?>
                        <option value="<?= $university['id'] ?>"><?= $university['title'] ?></option>
                    <?php } ?>
                </select>
            </div>
        <?php } ?>

        <!-- Course Photo -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="photo" class="form-label">Course Photo</label>
            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
        </div>

        <!-- Level of Study -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="level_of_study" class="form-label">Level of Study<span class="required text-danger">*</span></label>
            <select class="form-control" id="level_of_study" name="level" required>
                <option value="">Choose Level</option>
                <option value="Undergraduate">Undergraduate</option>
                <option value="Postgraduate">Postgraduate</option>
                <option value="Doctoral">Doctoral</option>
                <option value="Certificate">Certificate</option>
                <option value="Diploma">Diploma</option>
                <option value="PG Diploma">PG Diploma</option>
            </select>
        </div>

        <!-- Short Name -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="short_name" class="form-label">Short Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="short_name" name="short_name" placeholder="Enter Short Name" required>
        </div>

        <!-- Full Name -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="title" class="form-label">Full Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter Full Name" required>
        </div>

        <!-- Stream -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="stream" class="form-label">Stream<span class="required text-danger">*</span></label>
            <select class="form-control" id="stream" name="stream" required>
                <option value="">Choose Stream</option>
                <option value="Engineering">Engineering</option>
                <option value="Medicine">Medicine</option>
                <option value="Management">Management</option>
                <option value="Arts">Arts</option>
                <option value="Science">Science</option>
                <option value="Other">Other</option>
            </select>
        </div>

        <!-- Mode of Study -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="study_mode" class="form-label">Mode of Study<span class="required text-danger">*</span></label>
            <select class="form-control" id="study_mode" name="study_mode" required>
                <option value="">Choose Mode</option>
                <option value="Regular">Regular</option>
                <option value="Online">Online</option>
                <option value="Distance">Distance</option>
                <option value="FTL">FTL</option>
            </select>
        </div>

        <!-- Duration -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="duration" class="form-label">Duration<span class="required text-danger">*</span></label>
            <select class="form-control" id="duration" name="duration" required>
                <option value="Year">Year</option>
                <option value="Semester">Semester</option>
            </select>
        </div>

        <!-- Total Duration -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="total_duration" class="form-label">Total Duration<span class="required text-danger">*</span></label>
            <input type="number" class="form-control" id="total_duration" name="total_duration" placeholder="Enter Total Duration" required>
        </div>

        <div class="col-12 form-group p-2">
            <label for="eligibility_criteria" class="form-label">Eligibility Criteria<span class="required text-danger">*</span></label>
            <div id="eligibility_criteria_editor" style="height: 200px;"></div>
            <input type="hidden" name="eligibility_criteria" id="eligibility_criteria" required>
        </div>


        <!-- Subjects -->
        <!--<div class="col-12 form-group p-2">-->
        <!--    <label for="subjects" class="form-label">Subjects<span class="required text-danger">*</span></label>-->
        <!--    <textarea class="form-control" id="subjects" name="subjects" rows="3" placeholder="Enter Subjects" required></textarea>-->
        <!--</div>-->

        <!-- Assessment Methods -->
        <!--<div class="col-12 form-group p-2">-->
        <!--    <label for="assessment_methods" class="form-label">Assessment Methods<span class="required text-danger">*</span></label>-->
        <!--    <select class="form-control" id="assessment_methods" name="assessment_methods" required>-->
        <!--        <option value="" disabled selected>Select an Assessment Method</option>-->
        <!--        <option value="exams">Exams</option>-->
        <!--        <option value="projects">Projects</option>-->
        <!--        <option value="assignments">Assignments</option>-->
        <!--        <option value="practical work">Practical Work</option>-->
        <!--        <option value="other">Other</option>-->
        <!--    </select>-->
        <!--</div>-->

        <!-- Payment Mode -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="payment_mode" class="form-label">Payment Mode</label>
            <input type="text" class="form-control" id="payment_mode" name="payment_mode" placeholder="Enter Payment Mode (e.g., Credit, Debit, Installments)">
        </div>

        <!-- EMI Facility -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="emi_facility" class="form-label">EMI Facility</label>
            <select class="form-control" id="emi_facility" name="emi_facility">
                <option value="1">Yes</option>
                <option value="0">No</option>
            </select>
        </div>

        <div class="col-12 form-group text-end">
            <button type="submit" class="btn btn-success">Save Course</button>
        </div>
    </div>
</form>


<script>
    // document.addEventListener('DOMContentLoaded', function() {
    var eligibility_criteria_editor = new Quill('#eligibility_criteria_editor', {
        theme: 'snow',
        placeholder: 'Describe Eligibility Criteria',
    });

    // });

    function submitFeeStructure() {
        try {
            if (!eligibility_criteria_editor) {
                alert("Quill editors are not initialized. Please reload the page.");
                return false;
            }

            document.getElementById('eligibility_criteria').value = eligibility_criteria_editor.root.innerHTML.trim();

            console.log("Form data prepared successfully!");
        } catch (error) {
            console.error("Error in submitFeeStructure:", error);
            alert("An error occurred while preparing the form data. Please try again.");
            return false;
        }
    }
</script>