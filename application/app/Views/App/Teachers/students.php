<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?=$page_title ?? ''?></h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?=base_url('app/dashboard/index')?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?=base_url('app/teachers/index')?>">Teachers</a></li>
                    <li class="breadcrumb-item active"><?=$page_title ?? ''?></li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12">
        <!-- Card for Total Students Count -->
        <div class="row row-cols-xxl-4 row-cols-lg-3 row-cols-sm-2 row-cols-1">
            <div class="col">
                <div class="card">
                    <div class="card-body d-flex">
                        <div class="flex-grow-1">
                            <h4><?=$list_items['total_students'] ?? 0?></h4>
                            <h6 class="text-muted fs-13 mb-0">Total Students</h6>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-info-subtle text-info fs-22 rounded">
                                <i class="ri-group-line"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end col-->
            <div class="col">
                <div class="card">
                    <div class="card-body d-flex">
                        <div class="flex-grow-1">
                            <h4><?=$list_items['active_students_count'] ?? 0?></h4>
                            <h6 class="text-muted fs-13 mb-0">Active Students</h6>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-success-subtle text-success fs-22 rounded">
                                <i class="ri-checkbox-circle-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end col-->
            <div class="col">
                <div class="card">
                    <div class="card-body d-flex">
                        <div class="flex-grow-1">
                            <h4><?=$list_items['discontinued_students_count'] ?? 0?></h4>
                            <h6 class="text-muted fs-13 mb-0">Discontinued Students</h6>
                        </div>
                        <div class="flex-shrink-0 avatar-sm">
                            <div class="avatar-title bg-danger-subtle text-danger fs-22 rounded">
                                <i class="ri-delete-bin-fill"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end col-->
        </div>

        <!-- Main Card -->
        <div class="card shadow-sm">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0">Students of <?=$teacher_name ?? ''?></h5>
                    </div>
                    <div class="col-4 text-end">
                        <a href="<?= base_url('app/teachers/index') ?>" class="btn btn-md btn-outline-secondary"><i class="ri-arrow-go-back-fill"></i> Back</a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="data_table_basic table table-bordered table-striped align-middle" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>E-mail</th>
                                <th>Enrollment</th>
                                <th>Username</th>
                                <th>Status</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($list_items)) {
                                foreach ($list_items['student_details'] as $key => $student) {
                                    $student_id = $student['student_id'];
                                    $status_badge = $student['status'] == 0 
                                        ? '<span class="badge badge1-danger">Dropped Out on '. date('d-M-Y h:i A', strtotime($student['drop_out_at'])) .'</span>'
                                        : '<span class="badge badge1-success">Active</span>';
                                    ?>
                                    <tr class="hover-row">
                                        <td><?= $key + 1 ?></td>
                                        <td><strong><?= $student['student_name'] ?></strong></td>
                                        <td><?= $student['phone_number'] ?></td>
                                        <td><?= $student['email'] ?></td>
                                        <td><a href="<?=base_url('app/students/enrolled_course/'.$student['student_id'])?>" class="btn btn-outline-primary btn-sm rounded-4">View Enrolled Courses</a></td>
                                        <td><?= $student['username'] ?></td>
                                        <td><?= $status_badge ?></td>
                                        <td>
                                            <div class="d-grid gap-2">
                                                <a href="javascript:void(0)" class="btn btn-warning btn-sm" onclick="show_small_modal('<?=base_url('app/students/ajax_edit/'.$student['student_id'])?>','Edit Student')">
                                                    <i class="ri-pencil-fill"></i> Edit
                                                </a>
                                                <a href="<?= base_url('app/students/'.($student['status'] == 0 ? 'active_status/' : 'inactive_status/').$student['student_id']) ?>"
                                                    class="btn btn-<?= $student['status'] == 0 ? 'success' : 'danger' ?> btn-sm">
                                                    <?= $student['status'] == 0 ? 'Activate' : 'Deactivate' ?>
                                                </a>
                                                <a href="javascript:void(0)" class="btn btn-info btn-sm" onclick="show_small_modal('<?=base_url('app/students/ajax_edit_password/'.$student['student_id'])?>','Edit Username and Password')">
                                                    <i class="ri-pencil-fill"></i> Edit Password
                                                </a>
                                            </div>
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
</div><!-- end row -->

<style>
.badge1-success {
    background-color: #28a745; /* Green background */
    color: white; /* White text */
    padding: 0.25em 0.4em; /* Padding around the badge */
    font-size: 75%; /* Slightly smaller font size */
    font-weight: 700; /* Bold text */
    border-radius: 0.2rem; /* Rounded corners */
    text-align: center; /* Center the text */
    display: inline-block; /* Ensure the badge is inline */
    white-space: nowrap; /* Prevent text from wrapping */
    vertical-align: baseline; /* Align with baseline of text */
}

.badge1-danger {
    background-color: #dc3545; /* Red background */
    color: white; /* White text */
    padding: 0.25em 0.4em; /* Padding around the badge */
    font-size: 75%; /* Slightly smaller font size */
    font-weight: 700; /* Bold text */
    border-radius: 0.2rem; /* Rounded corners */
    text-align: center; /* Center the text */
    display: inline-block; /* Ensure the badge is inline */
    white-space: nowrap; /* Prevent text from wrapping */
    vertical-align: baseline; /* Align with baseline of text */
}

.table th, .table td {
    vertical-align: middle;
    text-align: center;
}

.card-title {
    font-size: 1.25rem;
    font-weight: bold;
}

.card-header, .card-body {
    background-color: #f8f9fa;
}

.table-light {
    background-color: #e9ecef;
}

.btn-outline-primary {
    border-color: #007bff;
    color: #007bff;
}

.btn-outline-primary:hover {
    background-color: #007bff;
    color: #fff;
}

.hover-row:hover {
    background-color: #f1f1f1; /* Light grey for hover */
    transition: background-color 0.2s; /* Smooth transition */
}

.card {
    border-radius: 0.5rem; /* Rounded card corners */
    border: none; /* No border for a cleaner look */
}

.card.mb-4 {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); /* Subtle shadow */
}
</style>
