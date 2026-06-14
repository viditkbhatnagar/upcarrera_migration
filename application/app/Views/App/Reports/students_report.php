<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?= $page_title ?? '' ?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('app/dashboard/index') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?= $page_title ?? '' ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?= $page_title ?? '' ?></h5>
                    </div>
                    <div class="col-4">
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                            <div class="col-xxl-2 col-sm-4">
                                <label for="enrollment_status" class="form-label">Enrollment Status</label>
                                <select class="form-control select2" name="enrollment_status" id="enrollment_status">
                                    <option value="">Select Enrollment Status</option>
                                    <option value="1" <?= (isset($_GET['enrollment_status']) && $_GET['enrollment_status'] === '1') ? 'selected' : '' ?>>Deferred </option>
                                    <option value="0" <?= (isset($_GET['enrollment_status']) && $_GET['enrollment_status'] === '0') ? 'selected' : '' ?>>Dropout</option>
                                    <option value="2" <?= (isset($_GET['enrollment_status']) && $_GET['enrollment_status'] === '2') ? 'selected' : '' ?>>Enrolled</option>
                                    <option value="3" <?= (isset($_GET['enrollment_status']) && $_GET['enrollment_status'] === '3') ? 'selected' : '' ?>>Graduated</option>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="admission_status" class="form-label">Admission Status</label>
                                <select class="form-control select2" name="admission_status" id="admission_status">
                                    <option value="">Select Admission Status</option>
                                    <option value="0" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '0') ? 'selected' : '' ?>>Pending</option>
                                    <option value="1" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '1') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="2" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '2') ? 'selected' : '' ?>>Enrolled</option>
                                    <option value="3" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '3') ? 'selected' : '' ?>>Passed Out</option>
                                    <option value="4" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '4') ? 'selected' : '' ?>>Dropout</option>
                                    <option value="5" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '5') ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="university_id" class="form-label">University</label>
                                <select class="form-control select2" name="university_id" id="university_id">
                                    <option value="">Select University</option>
                                    <?php foreach ($universities as $key => $universty) {
                                        $selected = isset($_GET['university_id']) && $_GET['university_id'] == $universty['id'] ? 'selected' : '';
                                        echo "<option value='" . $universty['id'] . "' $selected>" . $universty['title'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="consultant" class="form-label">Consultant</label>
                                <select class="form-control select2" name="consultant" id="consultant">
                                    <option value="">Select Consultant</option>
                                    <?php foreach ($consultants as $consultant) {
                                        $selected = isset($_GET['consultant']) && $_GET['consultant'] == $consultant['id'] ? 'selected' : '';
                                        echo "<option value='" . $consultant['id'] . "' $selected>" . $consultant['name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="referred_by" class="form-label">Reffered By</label>
                                <select class="form-control select2" name="referred_by" id="referred_by">
                                    <option value="">Select Client</option>
                                    <?php foreach ($clients as $client) {
                                        $selected = isset($_GET['referred_by']) && $_GET['referred_by'] == $client['id'] ? 'selected' : '';
                                        echo "<option value='" . $client['id'] . "' $selected>" . $client['name'] . "</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <a href="<?= base_url('app/reports/students_report') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
        // Calculate counts for each admission status
        $admission_counts = [
            'dropped' => 0,
            'pending' => 0,
            'enrolled' => 0,
            'completed' => 0
        ];

        foreach ($students as $student) {
            switch ($student['admission_status']) {
                case 0:
                    $admission_counts['dropped']++;
                    break;
                case 1:
                    $admission_counts['pending']++;
                    break;
                case 2:
                    $admission_counts['enrolled']++;
                    break;
                case 3:
                    $admission_counts['completed']++;
                    break;
            }
        }
        ?>
        <div class="row">
            <!-- Total Students Card -->
            <div class="col-12 col-md-6 col-lg-3 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL STUDENTS</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    <span class="counter-value" data-target="<?= count($students) ?? 0 ?>">0</span>
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                        <i class="ri-group-line text-info"></i> <!-- Updated icon -->
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dropped Students Card -->
            <div class="col-12 col-md-6 col-lg-3 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">DROPPED STUDENTS</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    <span class="counter-value" data-target="<?= $admission_counts['dropped'] ?>">0</span>
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-danger-subtle rounded-circle fs-2">
                                        <i class="ri-user-unfollow-line text-danger"></i> <!-- Updated icon -->
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Students Card -->
            <div class="col-12 col-md-6 col-lg-3 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">PENDING STUDENTS</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    <span class="counter-value" data-target="<?= $admission_counts['pending'] ?>">0</span>
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-warning-subtle rounded-circle fs-2">
                                        <i class="ri-time-line text-warning"></i> <!-- Updated icon -->
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Students Card -->
            <div class="col-12 col-md-6 col-lg-3 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">ENROLLED STUDENTS</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    <span class="counter-value" data-target="<?= $admission_counts['enrolled'] ?>">0</span>
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle rounded-circle fs-2">
                                        <i class="ri-user-follow-line text-primary"></i> <!-- Updated icon -->
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Completed Students Card -->
            <div class="col-12 col-md-6 col-lg-3 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">COMPLETED STUDENTS</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">
                                    <span class="counter-value" data-target="<?= $admission_counts['completed'] ?>">0</span>
                                </h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded-circle fs-2">
                                        <i class="ri-check-line text-success"></i> <!-- Updated icon -->
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_report table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Dob</th>
                                <th>Gender</th>
                                <th>Enrollment ID</th>
                                <th>Phone</th>
                                <th>E-mail</th>
                                <th>Address</th>
                                <th>University</th>
                                <th>Fee</th>
                                <th>Academic Summaries</th>
                                <th>Enrollment Status</th>
                                <th>Admission Status</th>
                                <th>Cunsultant</th>
                                <?php if (!is_client()) { ?>
                                    <th>Referred by</th>
                                <?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($students)) {
                                foreach ($students as $key => $student) {
                                    $student_id = $student['id'];
                                    if ($student['enrollment_status'] == 0) {
                                        $status = '<span class="badge badge1-danger   mb-2">Dropped</span>';
                                    } else if ($student['enrollment_status'] == 2) {
                                        $status = '<span class="badge badge1-success   mb-2">Enrolled </span>';
                                    } else if ($student['enrollment_status'] == 3) {
                                        $status = '<span class="badge badge1-warning text-black  mb-2">Graduated</span>';
                                    } else {
                                        $status = '<span class="badge badge1-info   mb-2">Deferred </span>';
                                    }

                                    if ($student['admission_status'] == 0) {
                                        $adm_status = '<span class="badge border bg-warning-subtle text-warning mb-2">Pending</span>';
                                    } else if ($student['admission_status'] == 1) {
                                        $adm_status = '<span class="badge border bg-info-subtle text-info mb-2">In Progress</span>';
                                    } else if ($student['admission_status'] == 2) {
                                        $adm_status = '<span class="badge border bg-success-subtle text-success mb-2">Enrolled</span>';
                                    } else if ($student['admission_status'] == 3) {
                                        $adm_status = '<span class="badge border bg-secondary-subtle text-secondary mb-2">Passed Out</span>';
                                    } else if ($student['admission_status'] == 4) {
                                        $adm_status = '<span class="badge border bg-danger-subtle text-danger mb-2">Dropout</span>';
                                    } else if ($student['admission_status'] == 5) {
                                        $adm_status = '<span class="badge border bg-info-subtle text-info mb-2">Cancelled</span>';
                                    } else {
                                        $adm_status = '<span class="badge border bg-info-subtle text-info mb-2">Pending </span>';
                                    }
                            ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $student['name'] ?></td>
                                        <td><?= $student['dob'] ? date('d-m-Y', strtotime($student['dob'])) : '' ?></td>
                                        <td><?= $student['gender'] ?></td>
                                        <td><?= $student['enrollment_id'] ?? '' ?></td>
                                        <td><?= '+' . $student['code'] . ' ' . $student['phone'] ?></td>
                                        <td><?= $student['email'] ?></td>
                                        <td><?= $student['address'] ?></td>
                                        <td><?= $student['university_name']; ?></td>
                                        <td><?= $student['fee']; ?></td>
                                        <td><?= $student['academic_summaries']; ?></td>
                                        <td><?= $status ?></td>
                                        <td><?= $adm_status; ?></td>
                                        <td><?= $student['cunsultant_name']; ?></td>
                                        <?php if (!is_client()) { ?>
                                            <td><?= $student['referred_by_client'] ?? '' ?></td>
                                        <?php } ?>
                                    </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->

<style>
    .badge {
        color: white;
        /* White text */
        padding: 0.25em 0.4em;
        /* Padding around the badge */
        font-size: 75%;
        /* Slightly smaller font size */
        font-weight: 700;
        /* Bold text */
        border-radius: 0.2rem;
        /* Rounded corners */
        text-align: center;
        /* Center the text */
        display: inline-block;
        /* Ensure the badge is inline */
        white-space: nowrap;
        /* Prevent text from wrapping */
        vertical-align: baseline;
        /* Align with baseline of text */
    }

    .badge1-success {
        background-color: #28a745;
    }

    .badge1-danger {
        background-color: #dc3545;
        /* Red background */
    }

    .badge1-warning {
        background-color: #ffff00;
        /* Yellow background */
    }

    .badge1-info {
        background-color: #0080ff;
        /* Blue background */
    }
</style>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>