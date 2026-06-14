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

                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="from_date" class="form-label">From date</label>
                                    <input type="date" class="form-control" name="from_date" id="from_date"
                                        value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                </div>
                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="to_date" class="form-label">To date</label>
                                    <input type="date" class="form-control" name="to_date" id="to_date"
                                        value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                </div>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="session_id" class="form-label">Session/Intake</label>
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

                            <div class="col-12 col-md-1 col-xxl-1 pt-md-1">
                                <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filter
                                </button>
                            </div>
                            <div class="col-12 col-md-1 col-xxl-1 pt-md-1">
                                <a href="<?= base_url('app/enrollment/intake_wise') ?>"
                                    class="btn btn-danger w-100 mt-md-4 py-md-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Toggle Button -->
        <div class="row mb-3">
            <div class="col-12 text-end">
                <button type="button" class="btn btn-info" id="toggleViewBtn">
                    <i class="ri-layout-grid-line me-1"></i> Show Cards
                </button>
            </div>
        </div>

        <!-- Intake Statistics Cards -->
        <div class="row" id="cardsView" style="display: none;">
            <?php if (isset($intake_stats) && !empty($intake_stats)) {
                foreach ($intake_stats as $session_id => $stats) {
                    if ($stats['total'] > 0) { // Only show sessions with enrollments
            ?>
                        <div class="col-xl-3 col-md-6">
                            <div class="card card-animate intake-card" style="cursor: pointer;"
                                onclick="viewIntakeEnrollments(<?= $session_id ?>)">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="flex-grow-1 overflow-hidden">
                                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0"><?= $stats['name'] ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-end justify-content-between mt-4">
                                        <div>
                                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                                <span class="counter-value"
                                                    data-target="<?= $stats['total'] ?>"><?= $stats['total'] ?></span>
                                                <small class="text-muted"> Total</small>
                                            </h4>
                                            <div class="row text-center">
                                                <div class="col-6">
                                                    <span class="badge bg-warning"><?= $stats['pending'] ?> Pending</span>
                                                </div>
                                                <div class="col-6">
                                                    <span class="badge bg-info"><?= $stats['progress'] ?> Progress</span>
                                                </div>
                                                <div class="col-6 mt-2">
                                                    <span class="badge bg-success"><?= $stats['enrolled'] ?> Enrolled</span>
                                                </div>
                                                <div class="col-6 mt-2">
                                                    <span class="badge bg-secondary"><?= $stats['passout'] ?> Passed Out</span>
                                                </div>
                                                <div class="col-6 mt-2">
                                                    <span class="badge bg-danger"><?= $stats['dropout'] ?> Dropout</span>
                                                </div>
                                                <div class="col-6 mt-2">
                                                    <span class="badge bg-primary"><?= $stats['cancelled'] ?> Cancelled</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title bg-primary-subtle rounded fs-3">
                                                <i class="ri-calendar-line text-primary"></i>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-center mt-3">
                                        <small class="text-muted">
                                            <i class="ri-eye-line me-1"></i>Click to view details
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
            <?php
                    }
                }
            } ?>
        </div>

        <!-- Intake Details Table -->
        <div class="card mt-4">
            <div class="card-header">
                <div class="row">
                    <div class="col-12">
                        <h5 class="card-title mb-0">Intake/Session Enrollment Details</h5>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="data_table_basic table table-borderless table-nowrap bg-white rounded">
                        <thead>
                            <tr>
                                <th>Sl No</th>
                                <th>Session/Intake</th>
                                <th>Total</th>
                                <th>Pending</th>
                                <th>In Progress</th>
                                <th>Enrolled</th>
                                <th>Passed Out</th>
                                <th>Dropout</th>
                                <th>Cancelled</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($intake_stats) && !empty($intake_stats)) {
                                $sl_no = 1;
                                foreach ($intake_stats as $session_id => $stats) {
                                    if ($stats['total'] > 0) { // Only show sessions with enrollments
                            ?>
                                        <tr>
                                            <td><?= $sl_no ?></td>
                                            <td><?= htmlspecialchars($stats['name']) ?></td>
                                            <td><?= $stats['total'] ?></td>
                                            <td><?= $stats['pending'] ?></td>
                                            <td><?= $stats['progress'] ?></td>
                                            <td><?= $stats['enrolled'] ?></td>
                                            <td><?= $stats['passout'] ?></td>
                                            <td><?= $stats['dropout'] ?></td>
                                            <td><?= $stats['cancelled'] ?></td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary"
                                                    onclick="viewIntakeEnrollments(<?= $session_id ?>)">
                                                    <i class="ri-eye-line"></i> View Details
                                                </button>
                                                <a href="<?= base_url('app/enrollment/print_intake_report?session_id=' . $session_id) ?>"
                                                    class="btn btn-sm btn-success ms-1" target="_blank">
                                                    <i class="ri-printer-line"></i> Print PDF
                                                </a>
                                            </td>
                                        </tr>
                                <?php
                                        $sl_no++;
                                    }
                                }
                            } else { ?>
                                <tr>
                                    <td colspan="10" class="text-center text-muted">No enrollment data found</td>
                                </tr>
                            <?php } ?>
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

    .card-animate {
        transition: all 0.3s ease;
    }

    .card-animate:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    $(document).ready(function() {
        $('.select2').select2();
    });

    function viewIntakeEnrollments(sessionId) {
        // Redirect to all enrollments page with session filter
        window.location.href = '<?= base_url('app/enrollment/all_enrollments') ?>?session_id=' + sessionId;
    }

    // Toggle between cards and table view
    $('#toggleViewBtn').on('click', function() {
        var cardsView = $('#cardsView');
        var isCardsVisible = cardsView.is(':visible');

        if (isCardsVisible) {
            // Hide cards, show table
            cardsView.hide();
            $(this).html('<i class="ri-layout-grid-line me-1"></i> Show Cards View');
        } else {
            // Show cards, hide table is optional since table is always visible
            cardsView.show();
            $(this).html('<i class="ri-table-line me-1"></i> Hide Cards');
        }
    });
</script>