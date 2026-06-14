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
                    <div class="col-12">
                        <h5 class="card-title mb-0"><?= $page_title ?? '' ?></h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                            <div class="col-xxl-2 col-sm-3">
                                <div class="input-light">
                                    <label for="from_date" class="form-label">From date</label>
                                    <input type="date" class="form-control" name="from_date" id="from_date" value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-3">
                                <div class="input-light">
                                    <label for="to_date" class="form-label">To date</label>
                                    <input type="date" class="form-control" name="to_date" id="to_date" value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-3">
                                <label for="university_id" class="form-label">University</label>
                                <select class="form-control select2" name="university_id" id="university_id">
                                    <option value="">Select any university</option>
                                    <?php foreach ($universities as $university) {
                                        if (isset($_GET['university_id']) && $_GET['university_id'] == $university['id']) {
                                            echo "<option value='" . $university['id'] . "' selected>" . $university['title'] . "</option>";
                                        } else {
                                            echo "<option value='" . $university['id'] . "'>" . $university['title'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-3">
                                <label for="course_id" class="form-label">Course</label>
                                <select class="form-control select2" name="course_id" id="course_id">
                                    <option value="">Select any course</option>
                                    <?php foreach ($courses as $course) {
                                        if (isset($_GET['course_id']) && $_GET['course_id'] == $course['id']) {
                                            echo "<option value='" . $course['id'] . "' selected>" . $course['title'] . "</option>";
                                        } else {
                                            echo "<option value='" . $course['id'] . "'>" . $course['title'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-3">
                                <label for="session_id" class="form-label">Session</label>
                                <select class="form-control select2" name="session_id" id="session_id">
                                    <option value="">Select any session</option>
                                    <?php foreach ($sessions as $session) {
                                        if (isset($_GET['session_id']) && $_GET['session_id'] == $session['session_id']) {
                                            echo "<option value='" . $session['session_id'] . "' selected>" . $session['session_title'] . "</option>";
                                        } else {
                                            echo "<option value='" . $session['session_id'] . "'>" . $session['session_title'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-3">
                                <label for="consultant_id" class="form-label">Consultant</label>
                                <select class="form-control select2" name="consultant_id" id="consultant_id">
                                    <option value="">Select any consultant</option>
                                    <?php foreach ($consultants as $consultant) {
                                        if (isset($_GET['consultant_id']) && $_GET['consultant_id'] == $consultant['id']) {
                                            echo "<option value='" . $consultant['id'] . "' selected>" . $consultant['name'] . "</option>";
                                        } else {
                                            echo "<option value='" . $consultant['id'] . "'>" . $consultant['name'] . "</option>";
                                        }
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-3">
                                <label for="admission_status" class="form-label">Admission Status</label>
                                <select class="form-control select2" name="admission_status" id="admission_status">
                                    <option value="">Select Status</option>
                                    <option value="0" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '0') ? 'selected' : '' ?>>Pending</option>
                                    <option value="1" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '1') ? 'selected' : '' ?>>In Progress</option>
                                    <option value="2" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '2') ? 'selected' : '' ?>>Enrolled</option>
                                    <option value="3" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '3') ? 'selected' : '' ?>>Passed Out</option>
                                    <option value="4" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '4') ? 'selected' : '' ?>>Dropout</option>
                                    <option value="5" <?= (isset($_GET['admission_status']) && $_GET['admission_status'] === '5') ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <a href="<?= base_url('app/enrollment/all_enrollments') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card p-3 overflow-auto">

            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link py-3 All <?= !isset($_GET['admission_status']) ? 'active' : '' ?>"
                        id="All" href="<?= base_url('app/enrollment/all_enrollments') ?>" role="tab" aria-selected="true">
                        All
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 Pending <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '0') ? 'active' : '' ?>"
                        id="Pending" href="<?= base_url('app/enrollment/all_enrollments?admission_status=0') ?>">
                        Pending
                        <span class="badge bg-warning align-middle ms-1">
                            <?= $pending_count ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link py-3 Progress <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '1') ? 'active' : '' ?>"
                        id="Progress" href="<?= base_url('app/enrollment/all_enrollments?admission_status=1') ?>">
                        In Progress
                        <span class="badge bg-info align-middle ms-1">
                            <?= $progress_count ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link py-3 Enrolled <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '2') ? 'active' : '' ?>"
                        id="Enrolled" href="<?= base_url('app/enrollment/all_enrollments?admission_status=2') ?>">
                        Enrolled
                        <span class="badge bg-success align-middle ms-1">
                            <?= $enrolled_count ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link py-3 Passout <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '3') ? 'active' : '' ?>"
                        id="Passout" href="<?= base_url('app/enrollment/all_enrollments?admission_status=3') ?>">
                        Passed Out
                        <span class="badge bg-secondary align-middle ms-1">
                            <?= $passout_count ?>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 Dropout <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '4') ? 'active' : '' ?>"
                        id="Dropout" href="<?= base_url('app/enrollment/all_enrollments?admission_status=4') ?>">
                        Dropout
                        <span class="badge bg-danger align-middle ms-1">
                            <?= $dropout_count ?>
                        </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 Cancelled <?= (isset($_GET['admission_status']) && $_GET['admission_status'] == '5') ? 'active' : '' ?>"
                        id="Cancelled" href="<?= base_url('app/enrollment/all_enrollments?admission_status=5') ?>">
                        Cancelled
                        <span class="badge bg-info align-middle ms-1">
                            <?= $cancelled_count ?>
                        </span>
                    </a>
                </li>
            </ul>

            <table class="data_table_basic table table-borderless table-nowrap bg-white rounded">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>University</th>
                        <th>Course</th>
                        <th>Session</th>
                        <th>Consultant</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($enrollments)) {
                        foreach ($enrollments as $key => $enrollment) {
                            $enrollment_id = $enrollment['id'];

                            switch ($enrollment['admission_status']) {
                                case 0:
                                    $status = '<span class="badge badge1-warning mb-2">Pending</span>';
                                    break;
                                case 1:
                                    $status = '<span class="badge badge1-info mb-2">In Progress</span>';
                                    break;
                                case 2:
                                    $status = '<span class="badge badge1-success mb-2">Enrolled</span>';
                                    break;
                                case 3:
                                    $status = '<span class="badge badge1-secondary mb-2">Passed Out</span>';
                                    break;
                                case 4:
                                    $status = '<span class="badge badge1-danger mb-2">Dropout</span>';
                                    break;
                                case 5:
                                    $status = '<span class="badge badge1-info mb-2">Cancelled</span>';
                                    break;
                                default:
                                    $status = '<span class="badge badge1-warning mb-2">Unknown</span>';
                            }
                    ?>
                            <tr>
                                <td><b><?= ++$key ?></b></td>
                                <td><?= 'UPC00' . $enrollment['student_id'] ?? '' ?></td>
                                <td><?= $enrollment['name'] ?></td>
                                <?php if (!empty($enrollment['profile_picture'])) { ?>
                                    <td>
                                        <img src="<?= base_url(get_file($enrollment['profile_picture'])) ?>"
                                            class="img-thumbnail rounded-circle"
                                            alt="Profile Image"
                                            style="max-width: 50px;">
                                    </td>
                                <?php } else { ?> <td> N/A </td> <?php } ?>
                                <td><?= $enrollment['university_name'] ?></td>
                                <td><?= $enrollment['course_name'] ?></td>
                                <td><?= $enrollment['session_title'] ?? 'N/A' ?></td>
                                <td><?= $enrollment['consultant_name'] ?? 'N/A' ?></td>
                                <td><?= !empty($enrollment['enrollment_date']) ? date('d M Y', strtotime($enrollment['enrollment_date'])) : 'N/A' ?></td>
                                <td><?= $status ?></td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-transprent btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle fs-4"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <?php if (has_permission('students/view')) { ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?= base_url('app/students/view/' . $enrollment['id']) ?>">
                                                        <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                    </a>
                                                </li>
                                            <?php } ?>
                                            <?php if (has_permission('students/edit')) { ?>
                                                <li>
                                                    <a href="<?= base_url('app/students/edit/' . $enrollment['id']) ?>" class="dropdown-item edit-item-btn">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>

        </div>

    </div>
</div><!--end row-->

<style>
    .badge {
        color: white;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        border-radius: 0.2rem;
        text-align: center;
        display: inline-block;
        white-space: nowrap;
        vertical-align: baseline;
    }

    .badge1-success {
        background-color: #28a745;
    }

    .badge1-danger {
        background-color: #dc3545;
    }

    .badge1-warning {
        background-color: #ffc107;
        color: #212529;
    }

    .badge1-info {
        background-color: #17a2b8;
    }

    .badge1-secondary {
        background-color: #6c757d;
    }

    .data_table_basic tbody tr:hover {
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>