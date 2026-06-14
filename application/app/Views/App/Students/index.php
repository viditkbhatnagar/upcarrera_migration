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
                    <?php if (has_permission('students/add')) { ?>
                        <div class="col-4">
                            <a href="<?= base_url('app/students/ajax_add/') ?>" class="btn btn-md btn-primary float-end">
                                <i class="mdi mdi-plus"></i>
                                Create <?= $page_title ?? '' ?>
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                            <div class="col-xxl-1 col-sm-2">
                                <div class="input-light">
                                    <label for="from_date" class="form-label">From date</label>
                                    <input type="date" class="form-control" name="from_date" id="from_date" value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-xxl-1 col-sm-2">
                                <div class="input-light">
                                    <label for="to_date" class="form-label">To date</label>
                                    <input type="date" class="form-control" name="to_date" id="to_date" value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="university_id" class="form-label">University</label>
                                <select class="form-control select2" name="university_id" id="client_id">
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

                            <div class="col-xxl-2 col-sm-4">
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

                            <!--<div class="col-xxl-2 col-sm-4">-->
                            <!--    <label for="consultant_id" class="form-label">Consultant</label>-->
                            <!--    <select class="form-control select2" name="consultant_id" id="consultant_id">-->
                            <!--        <option value="">Select any consultant</option>-->
                            <!--        </?php foreach ($consultants as $consultant) {-->
                            <!--            if (isset($_GET['consultant_id']) && $_GET['consultant_id'] == $consultant['id']) {-->
                            <!--                echo "<option value='" . $consultant['id'] . "' selected>" . $consultant['name'] . "</option>";-->
                            <!--            } else {-->
                            <!--                echo "<option value='" . $consultant['id'] . "'>" . $consultant['name'] . "</option>";-->
                            <!--            }-->
                            <!--        }-->
                            <!--        ?>-->
                            <!--    </select>-->
                            <!--</div>-->

                            <div class="col-xxl-2 col-sm-4">
                                <label for="consultant_id" class="form-label">Session</label>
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

                            <div class="col-xxl-2 col-sm-4">
                                <label for="source" class="form-label">Sourse</label>

                                <select class="form-control select2" name="source" id="source">
                                    <option value="">Select Source</option>
                                    <option value="referral" <?= (isset($_GET['source']) && $_GET['source'] == 'referral') ? 'selected' : '' ?>>Referral</option>
                                    <option value="website" <?= (isset($_GET['source']) && $_GET['source'] == 'website') ? 'selected' : '' ?>>Website</option>
                                    <option value="social media" <?= (isset($_GET['source']) && $_GET['source'] == 'social media') ? 'selected' : '' ?>>Social Media</option>
                                    <option value="client" <?= (isset($_GET['source']) && $_GET['source'] == 'client') ? 'selected' : '' ?>>Client</option>
                                    <option value="other" <?= (isset($_GET['source']) && $_GET['source'] == 'other') ? 'selected' : '' ?>>Other</option>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="stud_status" class="form-label">Status</label>
                                <select class="form-control select2" name="status" id="stud_status">
                                    <option value="">Select Status</option>
                                    <option value="1" <?= (isset($_GET['status']) && $_GET['status'] === '1') ? 'selected' : '' ?>>Active </option>
                                    <option value="0" <?= (isset($_GET['status']) && $_GET['status'] === '0') ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                <a href="<?= base_url('app/students/index') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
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
                    <a class="nav-link py-3 All <?= !isset($_GET['list_student_status']) ? 'active' : '' ?>"
                        id="All" href="<?= base_url('app/students/index') ?>" role="tab" aria-selected="true">
                        All
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 New <?= (isset($_GET['list_student_status']) && $_GET['list_student_status'] == '1') ? 'active' : '' ?>"
                        id="New" href="<?= base_url('app/students/index?list_student_status=1') ?>">
                        Active
                        <span class="badge bg-danger align-middle ms-1">
                            <?= $active_count ?>
                        </span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link py-3 Pending <?= (isset($_GET['list_student_status']) && $_GET['list_student_status'] == '0') ? 'active' : '' ?>"
                        id="Pending" href="<?= base_url('app/students/index?list_student_status=0') ?>">
                        Inactive
                        <span class="badge bg-danger align-middle ms-1">
                            <?= $inactive_count ?>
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
                        <!--<th>Admission Pipeline</th>-->
                        <!--<th>Pipeline User</th>-->
                        <th>Status</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($students)) {
                        foreach ($students as $key => $student) {
                            $student_id = $student['id'];
                            if ($student['status'] == 0) {
                                $status = '<span class="badge badge1-danger   mb-2">Inactive</span>';
                            } else {
                                $status = '<span class="badge badge1-success   mb-2">Active</span>';
                            }
                    ?>
                            <tr>
                                <td><b><?= ++$key ?></b></td>
                                <td><?= 'UPC00' . $student['student_id'] ?? '' ?></td>
                                <td><?= $student['name'] ?></td>
                                <?php if (!empty($student['profile_picture'])) { ?>
                                    <td>
                                        <img src="<?= base_url(get_file($student['profile_picture'])) ?>"
                                            class="img-thumbnail rounded-circle"
                                            alt="Profile Image"
                                            style="max-width: 50px;">
                                    </td>
                                <?php } else { ?> <td> N/A </td> <?php } ?>
                                <td><?= $student['university_name'] ?></td>
                                <td><?= $student['course_name'] ?></td>
                                <!--<td></?= $student['adm_pipeline'] ?></td>-->
                                <!--<td></?= $student['pipeline_name'] ?></td>-->
                                <td><?= $status ?></td>
                                <td>
                                    <?php if (!is_client() || $student['referred_by_client'] == get_user_id()): ?>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-transprent btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle fs-4"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <?php if (has_permission('students/view')) { ?>
                                                    <li>
                                                        <a class="dropdown-item" href="<?= base_url('app/students/view/' . $student['id']) ?>">
                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                                <?php if (has_permission('students/edit')) { ?>
                                                    <li>
                                                        <a href="<?= base_url('app/students/edit/' . $student['id']) ?>" class="dropdown-item edit-item-btn">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                        </a>
                                                    </li>
                                                <?php } ?>

                                                <?php if (is_admin()) {
                                                    if (has_permission('students/username-password')) { ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item edit-item-btn"
                                                                onclick="show_small_modal('<?= base_url('app/students/ajax_edit_password/' . $student['id']) ?>', 'Edit Username and Password')">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Change Username/Password
                                                            </a>
                                                        </li>
                                                    <?php
                                                    }
                                                    if (has_permission('students/delete')) { ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?= base_url('app/students/delete/' . $student['id']) ?>')">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                            </a>
                                                        </li>
                                                <?php }
                                                } ?>

                                            </ul>
                                        </div>
                                    <?php endif; ?>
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

    .data_table_basic tbody tr:hover {
        box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });
</script>