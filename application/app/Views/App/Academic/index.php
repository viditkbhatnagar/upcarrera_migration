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
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                            <div class="col-xxl-2 col-sm-4">
                                <label for="admission_status" class="form-label">Admission Status</label>
                                <select class="form-control select2" name="admission_status" id="admission_status">
                                    <option value="">Select Enrollment Status</option>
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
                                        if (isset($_GET['university_id']) && $_GET['university_id'] == $key) {
                                            echo "<option value='" . $key . "' selected>" . $universty . "</option>";
                                        } else {
                                            echo "<option value='" . $key . "'>" . $universty . "</option>";
                                        }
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
                                <a href="<?= base_url('app/academic/index') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= count($students) ?? 0 ?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-info">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <?php
                $active_count = 0;
                $dropout_count = 0;

                foreach ($students as $student) {
                    if ($student['admission_status'] == 2) {
                        $active_count++;
                    } elseif ($student['admission_status'] == 4) {
                        $dropout_count++;
                    }
                }
                ?>
            </div>

        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Enrollment ID</th>
                                <th>Application ID</th>
                                <th>University</th>
                                <th>Application Status</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($students)) {
                                foreach ($students as $key => $student) {
                                    $student_id = $student['id'];
                                    if ($student['admission_status'] == 0) {
                                        $status = '<span class="badge badge1-warning text-black mb-2">Pending</span>';
                                    } else if ($student['admission_status'] == 1) {
                                        $status = '<span class="badge badge1-info mb-2">In Progress</span>';
                                    } else if ($student['admission_status'] == 2) {
                                        $status = '<span class="badge badge1-success mb-2">Enrolled</span>';
                                    } else if ($student['admission_status'] == 3) {
                                        $status = '<span class="badge badge1-secondary mb-2">Passed Out</span>';
                                    } else if ($student['admission_status'] == 4) {
                                        $status = '<span class="badge badge1-danger mb-2">Dropout</span>';
                                    } else if ($student['admission_status'] == 5) {
                                        $status = '<span class="badge badge1-info mb-2">Cancelled</span>';
                                    } else {
                                        $status = '<span class="badge badge1-danger mb-2">Dropped</span>';
                                    }
                            ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= $student['name'] ?></td>
                                        <td><?= $student['enrollment_id'] ?? '' ?></td>
                                        <td><?= $student['application_id'] ?? '' ?></td>
                                        <td>
                                            <?php foreach ($universities as $key => $universty) {
                                                if ($student['university_id'] == $key) {
                                                    echo $universty;
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td><?= $status ?></td>
                                        <td>
                                            <?php if (!is_client() || $student['referred_by_client'] == get_user_id()): ?>
                                                <div class="dropdown d-inline-block">
                                                    <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="ri-more-fill align-middle"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('<?= base_url('app/academic/view/' . $student['id']) ?>','View Student Academic')">
                                                                <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item edit-item-btn"
                                                                onclick="show_ajax_modal('<?= base_url('app/academic/edit/' . $student['id']) ?>', 'Update Student Academic')">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Update
                                                            </a>
                                                        </li>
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