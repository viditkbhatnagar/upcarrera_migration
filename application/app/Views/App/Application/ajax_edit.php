<!-- Navigation breadcrumb -->
<?php if ($edit_data) { ?>
    <div class="card shadow">
        <div class="d-flex justify-content-between align-items-center m-4">
            <h4 class="text-primary mb-0"><?= $page_title ?></h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-muted">Students</a></li>
                    <li class="breadcrumb-item active text-primary" aria-current="page"><?= $page_title ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Main form card -->
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="<?= base_url('app/application/edit/') . $edit_data['application_id'] ?>" method="post">
                <div class="row g-3">

                    <!-- Name -->
                    <div class="col-lg-6">
                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" required
                            value="<?= $edit_data['name'] ?>" />
                    </div>

                    <div class="col-lg-6">
                        <label for="enrollment_date" class="form-label">Enrollment Date<span
                                class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="enrollment_date" name="enrollment_date"
                            placeholder="Enter enrollment_date" required value="<?= $edit_data['enrollment_date'] ?>" />
                    </div>

                    <!-- University -->
                    <div class="col-lg-6">
                        <label for="university" class="form-label">University <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="university" id="university"
                            onchange="getCourses(this.value)" required>
                            <option value="">Select University</option>
                            <?php foreach ($universities as $university) { ?>
                                <option value="<?= $university['id'] ?>" <?= $edit_data['university_id'] == $university['id'] ? 'selected' : '' ?>><?= $university['title'] ?></option>
                            <?php } ?>
                        </select>
                    </div>

                    <!-- Course -->
                    <div class="col-lg-6">
                        <label for="course" class="form-label">Course <span class="text-danger">*</span></label>
                        <select class="form-control select2" name="course" id="courses"
                            onchange="getSpecialisations(this.value)" required>
                            <option value="">Select Course</option>
                        </select>
                    </div>

                    <!-- Specialization -->
                    <div class="col-lg-6">
                        <label for="specialization" class="form-label">Specialization <span
                                class="text-danger">*</span></label>
                        <select class="form-control select2" name="specialisation_id" id="specialisations" required>
                            <option value="">Select Specialization</option>
                        </select>
                    </div>

                    <!-- Phone Number with Country Code -->
                    <div class="col-lg-6">
                        <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <select class="form-control" name="code" style="max-width: 130px;" required>
                                <?php foreach ($country_code as $code => $country) { ?>
                                    <option value="<?= $code ?>" <?= $edit_data['code'] == $code ? 'selected' : '' ?>><?= $code ?>
                                        - <?= $country ?></option>
                                <?php } ?>
                            </select>
                            <input type="number" name="phone" id="phone" class="form-control"
                                oninput="number_length(15, 'phone')" placeholder="Enter phone no" required
                                value="<?= $edit_data['phone'] ?>">
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="col-lg-6">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required
                            value="<?= $edit_data['email'] ?>">
                    </div>



                    <!-- Registration Fee -->
                    <hr>
                    <h5>Registration Fee Details</h5>
                    <div class="col-lg-6">
                        <label for="amount" class="form-label">Amount<span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount" name="amount" placeholder="INR" required
                            required value="<?= $edit_data['amount'] ?>">
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label for="due_date" class="form-label">Paid Date<span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="paid_date" name="paid_date" required required
                                value="<?= $edit_data['paid_date'] ?>">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <label for="payment_mode" class="form-label">Mode of Payment<span
                                class="text-danger">*</span></label>
                        <select class="form-control" id="payment_mode" name="payment_mode" required>
                            <option value="">Select Mode</option>
                            <option value="Online" <?= $edit_data['payment_mode'] == 'Online' ? 'selected' : '' ?>>Online
                            </option>
                            <option value="Cash" <?= $edit_data['payment_mode'] == 'Cash' ? 'selected' : '' ?>>Cash</option>
                            <option value="Cheque" <?= $edit_data['payment_mode'] == 'Cheque' ? 'selected' : '' ?>>Cheque
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-6">
                        <label for="payment_to" class="form-label">Payment Tos<span class="text-danger">*</span></label>
                        <select class="form-control" id="payment_to" name="payment_to" required>
                            <option value="">-- Select any --</option>
                            <option value="upCarrera" <?= $edit_data['payment_to'] == 'upCarrera' ? 'selected' : '' ?>>
                                upCarrera</option>
                            <option value="University" <?= $edit_data['payment_to'] == 'University' ? 'selected' : '' ?>>
                                University</option>
                        </select>
                    </div>
                    <div class="col-lg-6">
                        <label for="fee_receipt" class="form-label">Fee Receipt</label>
                        <input type='file' class="form-control" id="fee_receipt" name="fee_receipt">
                    </div>

                    <!-- Submit Button -->
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <script>
        function getCourses(university_id) {
            if (university_id) {
                $.ajax({
                    url: '<?= base_url("app/academic/get_courses/") ?>' + university_id,
                    type: "GET",
                    success: function (data) {
                        $('#courses').empty();
                        const preSelectedCourse = <?= isset($edit_data['course_id']) ? $edit_data['course_id'] : 'null'; ?>;
                        if (Array.isArray(data) && data.length > 0) {
                            $('#courses').append('<option value="">Choose any course</option>');
                            data.forEach(function (course) {
                                const isSelected = preSelectedCourse == course.id ? 'selected' : '';
                                $('#courses').append(`<option value="${course.id}" ${isSelected}>${course.title}</option>`);
                            });
                        } else {
                            $('#courses').append('<option disabled value="">No courses under this university</option>');
                        }
                        $('#courses').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error(`Error during AJAX request: ${status} - ${error}`);
                    }
                });
            } else {
                $('#courses').empty().append('<option disabled value="">Choose any university first</option>').trigger("change");
            }
        }

        function getSpecialisations(course_id) {
            if (course_id) {
                $.ajax({
                    url: '<?= base_url("app/academic/get_specialisations/") ?>' + course_id,
                    type: "GET",
                    success: function (data) {
                        $('#specialisations').empty();
                        const preSelectedSpecialisation = <?= isset($edit_data['specialisation_id']) ? $edit_data['specialisation_id'] : 'null'; ?>;
                        if (Array.isArray(data) && data.length > 0) {
                            $('#specialisations').append('<option value="">Choose any specialisation</option>');
                            data.forEach(function (specialisation) {
                                const isSelected = preSelectedSpecialisation == specialisation.id ? 'selected' : '';
                                $('#specialisations').append(`<option value="${specialisation.id}" ${isSelected}>${specialisation.title}</option>`);
                            });
                        } else {
                            $('#specialisations').append('<option disabled value="">No specialisation under this course</option>');
                        }
                        $('#specialisations').trigger('change');
                    },
                    error: function (xhr, status, error) {
                        console.error(`Error during AJAX request: ${status} - ${error}`);
                    }
                });
            } else {
                $('#specialisations').empty().append('<option disabled value="">Choose any course first</option>').trigger("change");
            }
        }

        function number_length(maxLength, id) {
            var input = document.getElementById(id);
            if (input.value.length > maxLength) {
                input.value = input.value.slice(0, maxLength);
            }
        }

        $(document).ready(function () {
            getCourses('<?= $edit_data['university_id'] ?>');
            getSpecialisations('<?= $edit_data['course_id'] ?>');
        });
    </script>

<?php } ?>