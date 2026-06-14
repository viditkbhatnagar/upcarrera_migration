<?php
if (isset($edit_data)) {
?>
    <form autocomplete="off" action="<?= base_url('app/course/edit/' . $edit_data['id']) ?>" onsubmit="submitFeeStructure()"
        method="post" enctype="multipart/form-data">
        <div class="row">
            <!-- University Selection -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="university_id" class="form-label">Associated University<span
                        class="required text-danger">*</span></label>
                <select class="form-control" name="university_id" id="university_id" required>
                    <option value="">-- Choose university --</option>
                    <?php foreach ($universities as $university) { ?>
                        <option value="<?= $university['id'] ?>" <?= $edit_data['university_id'] == $university['id'] ? 'selected'
                                                                        : '' ?>>
                            <?= $university['title'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Course Photo -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="photo" class="form-label">Course Photo</label>
                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                <?php if (!empty($edit_data['photo'])) { ?>
                    <img src="<?= base_url(get_file($edit_data['photo'])) ?>" alt="Course Photo" class="img-thumbnail mt-2"
                        width="100">
                <?php } ?>
            </div>

            <!-- Level of Study -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="level_of_study" class="form-label">Level of Study<span
                        class="required text-danger">*</span></label>
                <select class="form-control" id="level_of_study" name="level" required>
                    <option value="">Choose Level</option>
                    <option value="Undergraduate" <?= $edit_data['level'] == 'Undergraduate' ? 'selected' : '' ?>>Undergraduate
                    </option>
                    <option value="Postgraduate" <?= $edit_data['level'] == 'Postgraduate' ? 'selected' : '' ?>>Postgraduate
                    </option>
                    <option value="Doctoral" <?= $edit_data['level'] == 'Doctoral' ? 'selected' : '' ?>>Doctoral</option>
                    <option value="Certificate" <?= $edit_data['level'] == 'Certificate' ? 'selected' : '' ?>>Certificate
                    </option>
                    <option value="Diploma" <?= $edit_data['level'] == 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                    <option value="PG Diploma" <?= $edit_data['level'] == 'PG Diploma' ? 'selected' : '' ?>>PG Diploma</option>
                </select>
            </div>

            <!-- Short Name -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="short_name" class="form-label">Short Name<span class="required text-danger">*</span></label>
                <input type="text" class="form-control" id="short_name" name="short_name" placeholder="Enter Short Name"
                    value="<?= $edit_data['short_name'] ?>" required>
            </div>

            <!-- Full Name -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="title" class="form-label">Full Name<span class="required text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Full Name"
                    value="<?= $edit_data['title'] ?>" required>
            </div>

            <!-- Stream -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="stream" class="form-label">Stream<span class="required text-danger">*</span></label>
                <select class="form-control" id="stream" name="stream" required>
                    <option value="">Choose Stream</option>
                    <option value="Engineering" <?= $edit_data['stream'] == 'Engineering' ? 'selected' : '' ?>>Engineering
                    </option>
                    <option value="Medicine" <?= $edit_data['stream'] == 'Medicine' ? 'selected' : '' ?>>Medicine</option>
                    <option value="Management" <?= $edit_data['stream'] == 'Management' ? 'selected' : '' ?>>Management
                    </option>
                    <option value="Arts" <?= $edit_data['stream'] == 'Arts' ? 'selected' : '' ?>>Arts</option>
                    <option value="Science" <?= $edit_data['stream'] == 'Science' ? 'selected' : '' ?>>Science</option>
                    <option value="Other" <?= $edit_data['stream'] == 'Other' ? 'selected' : '' ?>>Other</option>
                </select>
            </div>

            <!-- Mode of Study -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="study_mode" class="form-label">Mode of Study<span class="required text-danger">*</span></label>
                <select class="form-control" id="study_mode" name="study_mode" required>
                    <option value="">Choose Mode</option>
                    <option value="Regular" <?= $edit_data['study_mode'] == 'Regular' ? 'selected' : '' ?>>Regular</option>
                    <option value="Online" <?= $edit_data['study_mode'] == 'Online' ? 'selected' : '' ?>>Online</option>
                    <option value="Distance" <?= $edit_data['study_mode'] == 'Distance' ? 'selected' : '' ?>>Distance</option>
                    <option value="FTL" <?= $edit_data['study_mode'] == 'FTL' ? 'selected' : '' ?>>FTL</option>
                </select>
            </div>

            <!-- Duration -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="duration" class="form-label">Duration<span class="required text-danger">*</span></label>
                <select class="form-control" id="duration" name="duration" required>
                    <option value="Year" <?= $edit_data['duration'] == 'Year' ? 'selected' : '' ?>>Year</option>
                    <option value="Semester" <?= $edit_data['duration'] == 'Semester' ? 'selected' : '' ?>>Semester</option>
                </select>
            </div>

            <!-- Total Duration -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="total_duration" class="form-label">Total Duration<span
                        class="required text-danger">*</span></label>
                <input type="number" class="form-control" id="total_duration" name="total_duration"
                    placeholder="Enter Total Duration" value="<?= $edit_data['total_duration'] ?>" required>
            </div>

            <!-- Eligibility Criteria -->
            <div class="col-12 form-group p-2">
                <label for="eligibility_criteria" class="form-label">Eligibility Criteria<span
                        class="required text-danger">*</span></label>
                <div id="eligibility-criteria-editor" style="height: 200px;">
                    <?= $edit_data['eligibility_criteria'] ?>
                </div>
                <input type="hidden" id="eligibility_criteria" name="eligibility_criteria"
                    value="<?= htmlspecialchars($edit_data['eligibility_criteria'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>



            <!-- Payment Mode -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="payment_mode" class="form-label">Payment Mode</label>
                <input type="text" class="form-control" id="payment_mode" name="payment_mode"
                    placeholder="Enter Payment Mode (e.g., Credit, Debit, Installments)"
                    value="<?= $edit_data['payment_mode'] ?>">
            </div>

            <!-- EMI Facility -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="emi_facility" class="form-label">EMI Facility</label>
                <select class="form-control" id="emi_facility" name="emi_facility">
                    <option value="1" <?= $edit_data['emi_facility'] == '1' ? 'selected' : '' ?>>Yes</option>
                    <option value="0" <?= $edit_data['emi_facility'] == '0' ? 'selected' : '' ?>>No</option>
                </select>
            </div>

            <div class="col-12 form-group text-end">
                <button type="submit" class="btn btn-success">Update Course</button>
            </div>
        </div>
    </form>

    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>


    <script>
        var eligibilityCriteriaEditor = new Quill('#eligibility-criteria-editor', {
            theme: 'snow',
            placeholder: 'Enter Eligibility Criteria...',
        });

        function submitFeeStructure() {
            document.getElementById('eligibility_criteria').value = eligibilityCriteriaEditor.root.innerHTML;
        }
    </script>


<?php
}
?>