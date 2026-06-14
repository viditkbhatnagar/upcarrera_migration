<style>
    .grid-div {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 10px;
    }
</style>
<div class="row grid-div">
    <!-- Total Students -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Total Students</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['total'] ?>">
                                <?= $card_count['total'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-primary-subtle rounded-circle fs-2">
                            <i data-feather="users" class="text-primary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Pending</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['Pending'] ?>">
                                <?= $card_count['Pending'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded-circle fs-2">
                            <i data-feather="clock" class="text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- In Progress -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">In Progress</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['In progress'] ?>">
                                <?= $card_count['In progress'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                            <i data-feather="refresh-cw" class="text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrolled -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Enrolled</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['Enrolled'] ?>">
                                <?= $card_count['Enrolled'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded-circle fs-2">
                            <i data-feather="check-circle" class="text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Passout -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Pass Out</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['Pass out'] ?>">
                                <?= $card_count['Pass out'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-secondary-subtle rounded-circle fs-2">
                            <i data-feather="log-out" class="text-secondary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dropout -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Dropout</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['Dropout'] ?>">
                                <?= $card_count['Dropout'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-danger-subtle rounded-circle fs-2">
                            <i data-feather="user-x" class="text-danger"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Cancelled -->
    <div class="grid-row">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0">Cancelled</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">
                            <span class="counter-value" data-target="<?= $card_count['Cancelled'] ?>">
                                <?= $card_count['Cancelled'] ?>
                            </span>
                        </h2>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                            <i data-feather="x-circle" class="text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--<div class="col-lg-2 col-md-6 col-12">-->
    <!--    <div class="card card-animate">-->
    <!--        <div class="card-body">-->
    <!--            <div class="d-flex justify-content-between">-->
    <!--                <div>-->
    <!--                    <p class="fw-medium text-muted mb-0">Total Students</p>-->
    <!--                    <h2 class="mt-4 ff-secondary fw-semibold">-->
    <!--                        <span class="counter-value" data-target="<?= $card_count['total'] ?>">-->
    <!--                            <?= $card_count['total'] ?>-->
    <!--                        </span>-->
    <!--                    </h2>-->
    <!--                </div>-->
    <!--                <div class="avatar-sm flex-shrink-0">-->
    <!--                    <span class="avatar-title bg-primary-subtle rounded-circle fs-2">-->
    <!--                        <i data-feather="users" class="text-primary"></i>-->
    <!--                    </span>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Pending -->
    <!--<div class="col-lg-2 col-md-6 col-12">-->
    <!--    <div class="card card-animate">-->
    <!--        <div class="card-body">-->
    <!--            <div class="d-flex justify-content-between">-->
    <!--                <div>-->
    <!--                    <p class="fw-medium text-muted mb-0">Pending</p>-->
    <!--                    <h2 class="mt-4 ff-secondary fw-semibold">-->
    <!--                        <span class="counter-value" data-target="<?= $card_count['Pending'] ?>">-->
    <!--                            <?= $card_count['Pending'] ?>-->
    <!--                        </span>-->
    <!--                    </h2>-->
    <!--                </div>-->
    <!--                <div class="avatar-sm flex-shrink-0">-->
    <!--                    <span class="avatar-title bg-warning-subtle rounded-circle fs-2">-->
    <!--                        <i data-feather="clock" class="text-warning"></i>-->
    <!--                    </span>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- In Progress -->
    <!--<div class="col-lg-2 col-md-6 col-12">-->
    <!--    <div class="card card-animate">-->
    <!--        <div class="card-body">-->
    <!--            <div class="d-flex justify-content-between">-->
    <!--                <div>-->
    <!--                    <p class="fw-medium text-muted mb-0">In Progress</p>-->
    <!--                    <h2 class="mt-4 ff-secondary fw-semibold">-->
    <!--                        <span class="counter-value" data-target="<?= $card_count['In progress'] ?>">-->
    <!--                            <?= $card_count['In progress'] ?>-->
    <!--                        </span>-->
    <!--                    </h2>-->
    <!--                </div>-->
    <!--                <div class="avatar-sm flex-shrink-0">-->
    <!--                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">-->
    <!--                        <i data-feather="refresh-cw" class="text-info"></i>-->
    <!--                    </span>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Enrolled -->
    <!--<div class="col-lg-2 col-md-6 col-12">-->
    <!--    <div class="card card-animate">-->
    <!--        <div class="card-body">-->
    <!--            <div class="d-flex justify-content-between">-->
    <!--                <div>-->
    <!--                    <p class="fw-medium text-muted mb-0">Enrolled</p>-->
    <!--                    <h2 class="mt-4 ff-secondary fw-semibold">-->
    <!--                        <span class="counter-value" data-target="<?= $card_count['Enrolled'] ?>">-->
    <!--                            <?= $card_count['Enrolled'] ?>-->
    <!--                        </span>-->
    <!--                    </h2>-->
    <!--                </div>-->
    <!--                <div class="avatar-sm flex-shrink-0">-->
    <!--                    <span class="avatar-title bg-success-subtle rounded-circle fs-2">-->
    <!--                        <i data-feather="check-circle" class="text-success"></i>-->
    <!--                    </span>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->

    <!-- Passout -->
    <!--<div class="col-lg-2 col-md-6 col-12">-->
    <!--    <div class="card card-animate">-->
    <!--        <div class="card-body">-->
    <!--            <div class="d-flex justify-content-between">-->
    <!--                <div>-->
    <!--                    <p class="fw-medium text-muted mb-0">Pass Out</p>-->
    <!--                    <h2 class="mt-4 ff-secondary fw-semibold">-->
    <!--                        <span class="counter-value" data-target="<?= $card_count['Pass out'] ?>">-->
    <!--                            <?= $card_count['Pass out'] ?>-->
    <!--                        </span>-->
    <!--                    </h2>-->
    <!--                </div>-->
    <!--                <div class="avatar-sm flex-shrink-0">-->
    <!--                    <span class="avatar-title bg-secondary-subtle rounded-circle fs-2">-->
    <!--                        <i data-feather="log-out" class="text-secondary"></i>-->
    <!--                    </span>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->
</div>


<div class="row">
    <div class="col-12 d-none">
        <div class="col-12">
            <div class="card overflow-hidden">
                <div class="card-body bg-marketplace d-flex flex-column flex-md-row">
                    <div class="flex-grow-1">
                        <h4 class="fs-18 lh-base mb-0">Hello <span class="text-success"><?= get_user_name() ?></span>
                        </h4>
                        <p class="mb-0 mt-2 pt-1 text-muted">
                            <?php
                            $hour = date('H');
                            echo ($hour < 12) ? "Good morning!" : (($hour < 18) ? "Good afternoon!" : "Good evening!");
                            ?>
                        </p>
                        <div class="d-flex flex-wrap gap-3 mt-4">
                            <a href="<?= base_url('app/students/index') ?>" class="btn btn-primary">Explore Students</a>
                            <a href="<?= base_url('app/course/index') ?>" class="btn btn-success">Explore Courses</a>
                        </div>
                    </div>
                    <img src="<?= base_url() ?>assets/app/images/bg-d.png" alt="" class="img-fluid d-none d-md-block" />
                </div>
            </div>
        </div>


    </div>

    <!--<div class="col-12">-->
    <!--    <div class="card">-->
    <!--        <div class="card-header">-->
    <!--            <h4 class="card-title mb-0">Students Enrolled Courses</h4>-->
    <!--        </div><!-- end card header -->
    <!--        <div class="card-body">-->
    <!--            <div id="cousre_column_stacked" data-colors='["--vz-primary", "--vz-success", "--vz-info", "--vz-light"]' class="apex-charts" dir="ltr"></div>-->
    <!--        </div><!-- end card-body -->
    <!--    </div><!-- end card -->
    <!--</div>-->

    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Students By Pipeline</h4>
                <div class="flex-shrink-0">
                    <select id="yearSelector" class="form-select" onchange="changeYear()">
                        <?php foreach ($available_years as $year_data): ?>
                            <option value="<?= $year_data['year'] ?>" <?= $year_data['year'] == $selected_year ? 'selected' : '' ?>>
                                <?= $year_data['year'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div><!-- end card header -->
            <div class="card-body">
                <div id="pipeline_column_stacked"
                    data-colors='["--vz-primary", "--vz-success", "--vz-info", "--vz-warning", "--vz-danger", "--vz-dark", "--vz-secondary", "--vz-light"]'
                    class="apex-charts" dir="ltr"></div>
            </div><!-- end card-body -->
        </div><!-- end card -->
    </div>
</div>




<div class="row">
    <!--<div class="col-xl-4">-->
    <!--    <div class="card card-height-100">-->
    <!--        <div class="card-header align-items-center d-flex">-->
    <!--            <h4 class="card-title mb-0 flex-grow-1">University by Countries</h4>-->

    <!--        </div>-->
    <!--        <div class="card-body p-0">-->
    <!--            <div>-->
    <!--                <div id="university_countries_charts" class="apex-charts" dir="ltr"></div>-->
    <!--            </div>-->
    <!--        </div><!-- end card body -->
    <!--    </div><!-- end card -->
    <!--</div> <!-- end col-->

    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Students by University</h4>
            </div>
            <!--<div class="view-toggle">-->
            <!--    <button class="toggle-btn active" onclick="toggleUniversityChart('horizontal')">Horizontal</button>-->
            <!--    <button class="toggle-btn" onclick="toggleUniversityChart('vertical')">Vertical</button>-->
            <!--    <button class="toggle-btn" onclick="toggleUniversityChart('pie')">Pie Chart</button>-->
            <!--</div>-->
            <div class="card-body">
                <div class="chart-container">
                    <div id="university_students_charts" class="chart-wrapper"></div>
                </div>
                <div class="stats-summary">
                    <span id="university-total">Total Universities: 0</span>
                    <span id="university-students">Total Students: 0</span>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Students by Course</h4>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <div id="course_students_charts" class="chart-wrapper"></div>
                </div>
                <div class="stats-summary">
                    <span id="course-total">Total Courses: 0</span>
                    <span id="course-students">Total Students: 0</span>
                </div>
            </div>
        </div>
    </div> -->

    <div class="col-xl-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Students by Course Groups</h4>
            </div>
            <div class="card-body">
                <div id="course_groups_chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0">Gender Distribution</h4>
            </div>
            <div class="card-body pb-5">
                <div>
                    <div id="gender_chart" class="apex-charts" dir="ltr"></div>
                </div>
            </div>
        </div>
    </div>




    <div class="col-xl-4">
        <!-- card -->
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Students by States</h4>
            </div><!-- end card header -->

            <!-- card body -->
            <div class="card-body">
                <div id="state-breakdown">
                    <!-- State breakdown will be populated here -->
                </div>
            </div>
            <!-- end card body -->
        </div>
        <!-- end card -->
    </div>
    <!-- end col -->

    <div class="col-xl-4">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Sourse analytics</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div id="sourse_pie_charts" data-colors='["--vz-primary", "--vz-warning", "--vz-info"]'
                    class="apex-charts" dir="ltr"></div>

                <div class="table-responsive mt-3">
                    <table class="table table-borderless table-sm table-centered align-middle table-nowrap mb-0">
                        <tbody class="border-0">
                            <?php foreach ($source_data as $source => $count): ?>
                                <tr>
                                    <td>
                                        <h4 class="text-truncate fs-14 fs-medium mb-0">
                                            <i
                                                class="ri-stop-fill align-middle fs-18 <?php echo $source_colors[$source]; ?> me-2"></i>
                                            <?php echo ucfirst($source); ?> (<?php echo $count; ?>)
                                        </h4>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div><!-- end col -->

</div>

<div class="row">
    <div class="col-xl-4 d-none">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Sessions by Countries (working)</h4>
            </div>
            <div class="card-body p-0">
                <div>
                    <div id="countries_charts"
                        data-colors='["--vz-info", "--vz-info", "--vz-info", "--vz-info", "--vz-danger", "--vz-info", "--vz-info", "--vz-info", "--vz-info", "--vz-info"]'
                        class="apex-charts" dir="ltr"></div>
                </div>
            </div><!-- end card body -->
        </div><!-- end card -->
    </div>

    <div class="col-xl-4 col-md-6 d-none">
        <div class="card card-height-100">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Referral Admissions (working)</h4>
            </div>

            <div class="card-body">

                <div class="row align-items-center">
                    <div class="col-6">
                        <h6 class="text-muted text-uppercase fw-semibold text-truncate fs-12 mb-3">
                            Total Referrals Page</h6>
                        <h4 class="fs- mb-0">725,800</h4>
                        <p class="mb-0 mt-2 text-muted"><span class="badge bg-success-subtle text-success mb-0">
                                <i class="ri-arrow-up-line align-middle"></i> 15.72 %
                            </span> vs. previous month</p>
                    </div><!-- end col -->
                    <div class="col-6">
                        <div class="text-center">
                            <img src="assets/images/illustrator-1.png" class="img-fluid" alt="">
                        </div>
                    </div><!-- end col -->
                </div><!-- end row -->
                <div class="mt-3 pt-2">
                    <div class="progress progress-lg rounded-pill">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 25%" aria-valuenow="25"
                            aria-valuemin="0" aria-valuemax="100"></div>
                        <div class="progress-bar bg-info" role="progressbar" style="width: 18%" aria-valuenow="18"
                            aria-valuemin="0" aria-valuemax="100"></div>
                        <div class="progress-bar bg-success" role="progressbar" style="width: 22%" aria-valuenow="22"
                            aria-valuemin="0" aria-valuemax="100"></div>
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 16%" aria-valuenow="16"
                            aria-valuemin="0" aria-valuemax="100"></div>
                        <div class="progress-bar bg-danger" role="progressbar" style="width: 19%" aria-valuenow="19"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div><!-- end -->

                <div class="mt-3 pt-2">
                    <div class="d-flex mb-2">
                        <div class="flex-grow-1">
                            <p class="text-truncate text-muted fs-14 mb-0"><i
                                    class="mdi mdi-circle align-middle text-primary me-2"></i>www.google.com
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="mb-0">24.58%</p>
                        </div>
                    </div><!-- end -->
                    <div class="d-flex mb-2">
                        <div class="flex-grow-1">
                            <p class="text-truncate text-muted fs-14 mb-0"><i
                                    class="mdi mdi-circle align-middle text-info me-2"></i>www.youtube.com
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="mb-0">17.51%</p>
                        </div>
                    </div><!-- end -->
                    <div class="d-flex mb-2">
                        <div class="flex-grow-1">
                            <p class="text-truncate text-muted fs-14 mb-0"><i
                                    class="mdi mdi-circle align-middle text-success me-2"></i>www.meta.com
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="mb-0">23.05%</p>
                        </div>
                    </div><!-- end -->
                    <div class="d-flex mb-2">
                        <div class="flex-grow-1">
                            <p class="text-truncate text-muted fs-14 mb-0"><i
                                    class="mdi mdi-circle align-middle text-warning me-2"></i>www.medium.com
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="mb-0">12.22%</p>
                        </div>
                    </div><!-- end -->
                    <div class="d-flex">
                        <div class="flex-grow-1">
                            <p class="text-truncate text-muted fs-14 mb-0"><i
                                    class="mdi mdi-circle align-middle text-danger me-2"></i>Other
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <p class="mb-0">17.58%</p>
                        </div>
                    </div><!-- end -->
                </div><!-- end -->

            </div><!-- end card body -->
        </div><!-- end card -->
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card card-height-100">
            <div class="card-header">
                <h4 class="card-title mb-0">Ranking by Point</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">Rank</th>
                                <th>Name</th>
                                <th>Picture</th>
                                <th>Achieved Points</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($consultants_point_ranking)) {
                                foreach ($consultants_point_ranking as $key => $point_ranking) { ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $point_ranking['name'] ?? '' ?></td>
                                        <td>
                                            <?php if (!empty($point_ranking['profile_picture'])): ?>
                                                <img src="<?= base_url(get_file($point_ranking['profile_picture'])) ?>"
                                                    alt="Profile Picture" width="50" height="50">
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $point_ranking['achievedPoints'] ?? '' ?></td>
                                    </tr>
                            <?php }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card card-height-100">
            <div class="card-header">
                <h4 class="card-title mb-0">Ranking By Count</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle"
                        style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">Rank</th>
                                <th>Name</th>
                                <th>Picture</th>
                                <th>Achieved Count</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($consultants_count_ranking)) {
                                foreach ($consultants_count_ranking as $key => $count_ranking) { ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $count_ranking['name'] ?? '' ?></td>
                                        <td>
                                            <?php if (!empty($count_ranking['profile_picture'])): ?>
                                                <img src="<?= base_url(get_file($count_ranking['profile_picture'])) ?>"
                                                    alt="Profile Picture" width="50" height="50">
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $count_ranking['achievedCounts'] ?? '' ?></td>
                                    </tr>
                            <?php }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>





<style>
    .chart-container {
        position: relative;
        height: 500px;
        overflow-x: auto;
        overflow-y: hidden;
    }

    .chart-wrapper {
        min-width: 100%;
        height: 100%;
    }

    /* Custom scrollbar */
    .chart-container::-webkit-scrollbar {
        height: 8px;
    }

    .chart-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .chart-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }

    .chart-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    .stats-summary {
        padding: 15px 20px;
        background: #f8f9fa;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
        color: #6b7280;
    }

    .view-toggle {
        padding: 10px 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        gap: 10px;
    }

    .toggle-btn {
        padding: 8px 16px;
        border: 1px solid #d1d5db;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .toggle-btn.active {
        background: #667eea;
        color: white;
        border-color: #667eea;
    }

    .toggle-btn:hover:not(.active) {
        background: #f3f4f6;
    }

    @media (max-width: 1200px) {
        .col-xl-6 {
            min-width: 100%;
        }

        .row {
            flex-direction: column;
        }
    }
</style>
<script src="<?= base_url() ?>assets/app/libs/apexcharts/apexcharts.min.js"></script>
<script src="<?= base_url() ?>assets/app/libs/jsvectormap/js/jsvectormap.min.js"></script>
<script src="<?= base_url() ?>assets/app/libs/jsvectormap/maps/world-merc.js"></script>

<script>
    function getChartColorsArray(chartId) {
        if (document.getElementById(chartId) !== null) {
            var colors = document.getElementById(chartId).getAttribute("data-colors");
            if (colors) {
                colors = JSON.parse(colors);
                return colors.map(function(value) {
                    var newValue = value.replace(" ", "");
                    if (newValue.indexOf(",") === -1) {
                        var color = getComputedStyle(document.documentElement).getPropertyValue(newValue);
                        if (color) return color;
                        else return newValue;;
                    } else {
                        var val = value.split(',');
                        if (val.length == 2) {
                            var rgbaColor = getComputedStyle(document.documentElement).getPropertyValue(val[0]);
                            rgbaColor = "rgba(" + rgbaColor + "," + val[1] + ")";
                            return rgbaColor;
                        } else {
                            return newValue;
                        }
                    }
                });
            } else {
                console.warn('data-colors Attribute not found on:', chartId);
            }
        }
    }

    // Projects Overview
    var linechartcustomerColors = getChartColorsArray("projects-overview-chart");
    if (linechartcustomerColors) {
        var options = {
            series: [{
                name: 'Achieved Target',
                type: 'bar',
                data: <?= json_encode($achievedPointsChart) ?>
            }, {
                name: 'Target Point',
                type: 'area',
                data: <?= json_encode($targetPointsChart) ?>
            }],
            chart: {
                height: 374,
                type: 'line',
                toolbar: {
                    show: false,
                }
            },
            stroke: {
                curve: 'smooth',
                dashArray: [0, 3, 0],
                width: [0, 1, 0],
            },
            fill: {
                opacity: [1, 0.1, 1]
            },
            markers: {
                size: [0, 4, 0],
                strokeWidth: 2,
                hover: {
                    size: 4,
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                }
            },
            grid: {
                show: true,
                xaxis: {
                    lines: {
                        show: true,
                    }
                },
                yaxis: {
                    lines: {
                        show: false,
                    }
                },
                padding: {
                    top: 0,
                    right: -2,
                    bottom: 15,
                    left: 10
                },
            },
            legend: {
                show: true,
                horizontalAlign: 'center',
                offsetX: 0,
                offsetY: -5,
                markers: {
                    width: 9,
                    height: 9,
                    radius: 6,
                },
                itemMargin: {
                    horizontal: 10,
                    vertical: 0
                },
            },
            plotOptions: {
                bar: {
                    columnWidth: '30%',
                    barHeight: '70%'
                }
            },
            colors: linechartcustomerColors,
            tooltip: {
                shared: true,
                y: [{
                    formatter: function(y) {
                        if (typeof y !== "undefined") {
                            return y.toFixed(0);
                        }
                        return y;

                    }
                }, {
                    formatter: function(y) {
                        if (typeof y !== "undefined") {
                            return y.toFixed(0);
                        }
                        return y;

                    }
                }, ]
            }
        };
        var chart = new ApexCharts(document.querySelector("#projects-overview-chart"), options);
        chart.render();
    }


    //------------------------------------------------ Worldmap ---------------------------------------------
    var worldemapmarkers = "";

    function loadCharts() {
        // world map with markers
        var vectorMapWorldMarkersColors = getChartColorsArray("students-by-locations");
        if (vectorMapWorldMarkersColors) {
            document.getElementById("students-by-locations").innerHTML = "";
            worldemapmarkers = "";
            worldemapmarkers = new jsVectorMap({
                map: "world_merc",
                selector: "#students-by-locations",
                zoomOnScroll: false,
                zoomButtons: false,
                selectedMarkers: [0, 5],
                regionStyle: {
                    initial: {
                        stroke: "#9599ad",
                        strokeWidth: 0.25,
                        fill: vectorMapWorldMarkersColors[0],
                        fillOpacity: 1,
                    },
                },
                markersSelectable: true,
                markers: [{
                        name: "India",
                        coords: [20.5937, 78.9629],
                    }

                ],
                markerStyle: {
                    initial: {
                        fill: vectorMapWorldMarkersColors[1],
                    },
                    selected: {
                        fill: vectorMapWorldMarkersColors[2],
                    },
                },
                labels: {
                    markers: {
                        render: function(marker) {
                            return marker.name;
                        },
                    },
                },
            });
        }
    }

    window.onresize = function() {
        setTimeout(() => {
            loadCharts();
        }, 0);
    };

    loadCharts();
</script>

<script>
    var options = {
        series: [<?= $achievementPercentage ?>],
        chart: {
            height: 350,
            type: 'radialBar',
        },
        plotOptions: {
            radialBar: {
                hollow: {
                    margin: 15,
                    size: '70%',
                },
                track: {
                    background: '#f2f2f2',
                },
                dataLabels: {
                    name: {
                        offsetY: -10,
                        show: true,
                        color: '#888',
                        fontSize: '14px'
                    },
                    value: {
                        color: '#111',
                        fontSize: '30px',
                        show: true,
                        formatter: function(val) {
                            return val + '%';
                        }
                    }
                }
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: 'dark',
                type: 'horizontal',
                shadeIntensity: 0.5,
                gradientToColors: ['#4096ff'],
                inverseColors: true,
                opacityFrom: 1,
                opacityTo: 1,
                stops: [0, 100]
            },
        },
        stroke: {
            lineCap: 'round'
        },
        labels: ['Percent'],
    };

    // Create the chart
    var chart = new ApexCharts(document.querySelector("#achived_point_radialbar"), options);
    chart.render();
</script>

<!------------------------------------------------ Course chart --------------------------------------------->
<script>
    var courseData = <?php echo json_encode($course_data); ?>;

    var chartColumnStackedColors = getChartColorsArray("cousre_column_stacked");

    if (chartColumnStackedColors && courseData.length > 0) {
        // Extract unique months
        var months = [...new Set(courseData.map(item => item.month))];

        // Extract unique course names
        var courseNames = [...new Set(courseData.map(item => item.title))];

        // Prepare series data for each course
        var seriesData = courseNames.map(course => {
            return {
                name: course,
                data: months.map(month => {
                    // Find the matching data point
                    var found = courseData.find(item => item.title === course && item.month === month);
                    return found ? parseInt(found.course_count) : 0; // Default to 0 if no data
                })
            };
        });

        var options = {
            series: seriesData,
            chart: {
                type: 'bar',
                height: 350,
                stacked: true, // Enable stacking
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: true
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    legend: {
                        position: 'bottom',
                        offsetX: -10,
                        offsetY: 0
                    }
                }
            }],
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10
                },
            },
            xaxis: {
                categories: months // Set months as x-axis labels
            },
            legend: {
                position: 'right',
                offsetY: 40
            },
            fill: {
                opacity: 1
            },
            colors: chartColumnStackedColors,
        };

        var chart = new ApexCharts(document.querySelector("#cousre_column_stacked"), options);
        chart.render();
    }
</script>

<!------------------------------------------------ Students By Pipeline --------------------------------------------->
<script>
    var pipelineData = <?php echo json_encode($pipeline_data); ?>;
    var selectedYear = <?php echo json_encode($selected_year); ?>;

    function initializeChart() {
        var chartColumnStackedColors = getChartColorsArray("pipeline_column_stacked");

        if (chartColumnStackedColors && pipelineData.length > 0) {
            // Generate all months for the selected year
            var allMonths = [];
            for (let i = 1; i <= 12; i++) {
                allMonths.push(selectedYear + '-' + String(i).padStart(2, '0'));
            }

            // Extract unique pipeline names (all will have values now)
            var pipelineNames = [...new Set(pipelineData.map(item => item.pipeline))];

            // Sort pipelines to show 'Other' last
            pipelineNames.sort((a, b) => {
                if (a === 'Other') return 1;
                if (b === 'Other') return -1;
                return a.localeCompare(b);
            });

            // Prepare series data for each pipeline
            var seriesData = pipelineNames.map(pipeline => {
                return {
                    name: pipeline,
                    data: allMonths.map(month => {
                        // Find the matching data point
                        var found = pipelineData.find(item => item.pipeline === pipeline && item.month === month);
                        return found ? parseInt(found.student_count) : 0; // Default to 0 if no data
                    })
                };
            });

            // Format month labels for display (e.g., "2024-01" -> "Jan 2024")
            var monthLabels = allMonths.map(month => {
                var [year, monthNum] = month.split('-');
                var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ];
                return monthNames[parseInt(monthNum) - 1] + ' ' + year;
            });

            var options = {
                series: seriesData,
                chart: {
                    type: 'bar',
                    height: 450,
                    stacked: true, // Enable stacking
                    toolbar: {
                        show: true,
                        tools: {
                            download: true,
                            selection: false,
                            zoom: true,
                            zoomin: true,
                            zoomout: true,
                            pan: false,
                            reset: true
                        }
                    },
                    zoom: {
                        enabled: true
                    }
                },
                responsive: [{
                    breakpoint: 768,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: 0,
                            offsetY: 10,
                            itemMargin: {
                                horizontal: 10,
                                vertical: 5
                            }
                        },
                        chart: {
                            height: 350
                        }
                    }
                }],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        borderRadius: 4,
                        columnWidth: '60%'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                xaxis: {
                    categories: monthLabels, // Set formatted month labels as x-axis
                    labels: {
                        rotate: -45,
                        style: {
                            fontSize: '12px'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Number of Students'
                    }
                },
                legend: {
                    show: true,
                    position: 'right',
                    offsetX: 0,
                    offsetY: 50,
                    labels: {
                        useSeriesColors: true
                    },
                    markers: {
                        width: 16,
                        height: 16,
                        strokeWidth: 0,
                        strokeColor: '#fff',
                        fillColors: undefined,
                        radius: 4,
                        customHTML: undefined,
                        onClick: undefined,
                        offsetX: 0,
                        offsetY: 0
                    },
                    itemMargin: {
                        horizontal: 5,
                        vertical: 8
                    }
                },
                fill: {
                    opacity: 0.8
                },
                colors: chartColumnStackedColors,
                stroke: {
                    width: 1,
                    colors: ['#fff']
                },
                tooltip: {
                    shared: true,
                    intersect: false,
                    y: {
                        formatter: function(val) {
                            return val + " students"
                        }
                    }
                }
            };

            // Destroy existing chart if it exists
            if (window.pipelineChart) {
                window.pipelineChart.destroy();
            }

            window.pipelineChart = new ApexCharts(document.querySelector("#pipeline_column_stacked"), options);
            window.pipelineChart.render();
        } else {
            // Show no data message
            document.querySelector("#pipeline_column_stacked").innerHTML =
                '<div class="text-center p-4"><h5>No data available for ' + selectedYear + '</h5></div>';
        }
    }

    function changeYear() {
        var selectedYear = document.getElementById('yearSelector').value;
        // Reload page with selected year
        var url = new URL(window.location);
        url.searchParams.set('year', selectedYear);
        window.location.href = url.toString();
    }

    // Initialize chart when page loads
    document.addEventListener('DOMContentLoaded', function() {
        initializeChart();
    });
</script>

<!------------------------------------------------ student gender chart --------------------------------------------->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var genderData = <?php echo json_encode($student_gender); ?>;

        var options = {
            series: Object.values(genderData),
            labels: Object.keys(genderData),
            chart: {
                type: 'pie',
                height: 400
            },
            colors: ['#FF4444', '#4CAF50', '#FFEB3B'],
            legend: {
                position: 'bottom'
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200,
                        height: 300
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }]
        };

        var chart = new ApexCharts(document.querySelector("#gender_chart"), options);
        chart.render();
    });
</script>

<script>
    // Course Groups Chart
    $(document).ready(function() {
        var groupData = <?php echo json_encode($students_by_group); ?>;

        // Define colors array for the chart
        var colors = ['#667eea', '#3AB0FF', '#FFB319', '#F87474', '#06D6A0', '#7209B7', '#F72585', '#4CC9F0', '#F77F00'];

        // Create vertical bar chart options
        var options = {
            series: [{
                name: 'Students',
                data: groupData.map(item => parseInt(item.student_count))
            }],
            chart: {
                height: 550,
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '60%',
                    distributed: true
                }
            },
            colors: groupData.map(item => item.color),
            dataLabels: {
                enabled: true,
                style: {
                    colors: ['white'],
                    fontSize: '11px',
                    fontWeight: 'bold'
                },
                formatter: function(val) {
                    return val.toLocaleString();
                }
            },
            xaxis: {
                categories: groupData.map(item => {
                    const name = item.group_name;
                    return name.length > 20 ? name.substring(0, 20) + '...' : name;
                }),
                labels: {
                    rotate: -45,
                    style: {
                        fontSize: '11px'
                    }
                }
            },
            yaxis: {
                title: {
                    text: 'Number of Students'
                }
            },
            grid: {
                borderColor: '#f1f1f1'
            },
            tooltip: {
                custom: function({
                    series,
                    seriesIndex,
                    dataPointIndex,
                    w
                }) {
                    const group = groupData[dataPointIndex];
                    const count = series[seriesIndex][dataPointIndex];

                    return `<div style="padding: 12px; background: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                               <div style="font-weight: bold; margin-bottom: 8px; color: #333;">${group.group_name}</div>
                               <div style="color: #666;">Students: <span style="font-weight: bold; color: #667eea;">${count.toLocaleString()}</span></div>
                               <div style="color: #666;">Courses: <span style="font-weight: bold; color: #667eea;">${group.course_count}</span></div>
                            </div>`;
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#course_groups_chart"), options);
        chart.render();
    });
</script>

<script>
    var universityData = <?php echo json_encode($university_data); ?>;

    var categories = [];
    var seriesData = [];

    universityData.forEach(function(item) {
        categories.push(item.country);
        seriesData.push(parseInt(item.university_count));
    });

    var options = {
        series: [{
            data: seriesData,
            name: 'University Count',
        }],
        chart: {
            type: 'bar',
            height: 436,
            toolbar: {
                show: false,
            }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true,
                distributed: true,
                dataLabels: {
                    position: 'top',
                },
            }
        },
        colors: ['#FF4444', '#4CAF50', '#FFEB3B', '#2196F3', '#9C27B0'],
        dataLabels: {
            enabled: true,
            offsetX: 32,
            style: {
                fontSize: '12px',
                fontWeight: 400,
                colors: ['#adb5bd']
            }
        },

        legend: {
            show: false,
        },
        grid: {
            show: false,
        },
        xaxis: {
            categories: categories,
        },
    };

    var chart = new ApexCharts(document.querySelector("#university_countries_charts"), options);
    chart.render();
</script>

<!----------------------------------------------------- sourse chart --------------------------------------------->
<script>
    var sourceData = <?php echo json_encode($source_data); ?>;
    var sourceColors = <?php echo json_encode($chart_colors); ?>;
    var sourceLabels = Object.keys(sourceData);
    var sourceSeries = Object.values(sourceData);

    var chartColors = sourceLabels.map(function(label) {
        return sourceColors[label];
    });

    var options = {
        series: sourceSeries,
        labels: sourceLabels,
        chart: {
            type: "donut",
            height: 219,
        },
        plotOptions: {
            pie: {
                size: 100,
                donut: {
                    size: "76%",
                },
            },
        },
        dataLabels: {
            enabled: false,
        },
        legend: {
            show: false,
            position: "bottom",
            horizontalAlign: "center",
            offsetX: 0,
            offsetY: 0,
            markers: {
                width: 20,
                height: 6,
                radius: 2,
            },
            itemMargin: {
                horizontal: 12,
                vertical: 0,
            },
        },
        stroke: {
            width: 0,
        },
        colors: chartColors
    };

    var chart = new ApexCharts(
        document.querySelector("#sourse_pie_charts"),
        options
    );
    chart.render();
</script>

<!----------------------------------------------------- Students By University chart --------------------------------------------->

<script>
    // Sample data - replace with your PHP data
    var universityData = <?php echo json_encode($users_by_university); ?>;
    var courseData = <?php echo json_encode($students_by_course); ?>;


    // Global chart variables
    let universityChart = null;
    let courseChart = null;
    let currentUniversityView = 'horizontal';
    let currentCourseView = 'horizontal';

    // Color palette
    const colors = ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe', '#43e97b', '#38f9d7', '#ff6b6b', '#4ecdc4', '#45b7d1', '#96ceb4', '#ffeaa7', '#dda0dd', '#98d8c8', '#f7dc6f'];

    function createHorizontalBarChart(data, containerId, nameKey, countKey) {
        const options = {
            series: [{
                name: 'Students',
                data: data.map(item => parseInt(item[countKey]))
            }],
            chart: {
                height: Math.max(400, data.length * 40),
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    horizontal: true,
                    barHeight: '70%',
                    distributed: true
                }
            },
            colors: colors,
            dataLabels: {
                enabled: true,
                style: {
                    colors: ['white'],
                    fontSize: '11px',
                    fontWeight: 'bold'
                },
                formatter: function(val) {
                    return val.toLocaleString();
                }
            },
            xaxis: {
                categories: data.map(item => item[nameKey])
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '12px'
                    }
                }
            },
            grid: {
                borderColor: '#f1f1f1'
            },
            tooltip: {
                custom: function({
                    series,
                    seriesIndex,
                    dataPointIndex,
                    w
                }) {
                    const name = data[dataPointIndex][nameKey];
                    const count = series[seriesIndex][dataPointIndex];

                    return `<div style="padding: 12px; background: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                               <div style="font-weight: bold; margin-bottom: 8px; color: #333;">${name}</div>
                               <div style="color: #666;">Students: <span style="font-weight: bold; color: #667eea;">${count.toLocaleString()}</span></div>
                            </div>`;
                }
            }
        };
        return options;
    }

    function createVerticalBarChart(data, containerId, nameKey, countKey) {
        const options = {
            series: [{
                name: 'Students',
                data: data.map(item => parseInt(item[countKey]))
            }],
            chart: {
                height: 450,
                width: Math.max(800, data.length * 60),
                type: 'bar',
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: '60%',
                    distributed: true
                }
            },
            colors: colors,
            dataLabels: {
                enabled: true,
                style: {
                    colors: ['white'],
                    fontSize: '11px',
                    fontWeight: 'bold'
                },
                formatter: function(val) {
                    return val.toLocaleString();
                }
            },
            xaxis: {
                categories: data.map(item => {
                    const name = item[nameKey];
                    return name.length > 15 ? name.substring(0, 15) + '...' : name;
                }),
                labels: {
                    rotate: -45,
                    style: {
                        fontSize: '11px'
                    }
                }
            },
            yaxis: {
                title: {
                    text: 'Number of Students'
                }
            },
            grid: {
                borderColor: '#f1f1f1'
            },
            tooltip: {
                custom: function({
                    series,
                    seriesIndex,
                    dataPointIndex,
                    w
                }) {
                    const name = data[dataPointIndex][nameKey];
                    const count = series[seriesIndex][dataPointIndex];

                    return `<div style="padding: 12px; background: #fff; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                               <div style="font-weight: bold; margin-bottom: 8px; color: #333;">${name}</div>
                               <div style="color: #666;">Students: <span style="font-weight: bold; color: #667eea;">${count.toLocaleString()}</span></div>
                            </div>`;
                }
            }
        };
        return options;
    }

    function createPieChart(data, containerId, nameKey, countKey) {
        const options = {
            series: data.map(item => parseInt(item[countKey])),
            chart: {
                height: 450,
                type: 'pie'
            },
            labels: data.map(item => item[nameKey]),
            colors: colors,
            dataLabels: {
                enabled: true,
                formatter: function(val, opts) {
                    return opts.w.config.series[opts.seriesIndex].toLocaleString();
                }
            },
            plotOptions: {
                pie: {
                    expandOnClick: true,
                    donut: {
                        size: '0%'
                    }
                }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '12px',
                markers: {
                    width: 8,
                    height: 8
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val.toLocaleString() + ' students';
                    }
                }
            }
        };
        return options;
    }

    function toggleUniversityChart(viewType) {
        // Update active button
        document.querySelectorAll('.col-xl-6:first-child .toggle-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');

        currentUniversityView = viewType;
        renderUniversityChart();
    }

    function toggleCourseChart(viewType) {
        // Update active button
        document.querySelectorAll('.col-xl-6:last-child .toggle-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        event.target.classList.add('active');

        currentCourseView = viewType;
        renderCourseChart();
    }

    function renderUniversityChart() {
        if (universityChart) {
            universityChart.destroy();
        }

        let options;
        // if (currentUniversityView === 'horizontal') {
        //     options = createHorizontalBarChart(universityData, 'university_students_charts', 'university_name', 'student_count');
        // } else if (currentUniversityView === 'vertical') {
        //     options = createVerticalBarChart(universityData, 'university_students_charts', 'university_name', 'student_count');
        // } else if (currentUniversityView === 'pie') {
        options = createPieChart(universityData, 'university_students_charts', 'university_name', 'student_count');
        // }

        universityChart = new ApexCharts(document.querySelector("#university_students_charts"), options);
        universityChart.render();

        // Update stats
        const totalStudents = universityData.reduce((sum, item) => sum + parseInt(item.student_count), 0);
        document.getElementById('university-total').textContent = `Total Universities: ${universityData.length}`;
        document.getElementById('university-students').textContent = `Total Students: ${totalStudents.toLocaleString()}`;
    }

    function renderCourseChart() {
        if (courseChart) {
            courseChart.destroy();
        }

        let options;
        // if (currentCourseView === 'horizontal') {
        //     options = createHorizontalBarChart(courseData, 'course_students_charts', 'course_name', 'student_count');
        // } else if (currentCourseView === 'vertical') {
        options = createVerticalBarChart(courseData, 'course_students_charts', 'course_name', 'student_count');
        // } else if (currentCourseView === 'pie') {
        //     options = createPieChart(courseData, 'course_students_charts', 'course_name', 'student_count');
        // }

        courseChart = new ApexCharts(document.querySelector("#course_students_charts"), options);
        courseChart.render();

        // Update stats
        const totalStudents = courseData.reduce((sum, item) => sum + parseInt(item.student_count), 0);
        document.getElementById('course-total').textContent = `Total Courses: ${courseData.length}`;
        document.getElementById('course-students').textContent = `Total Students: ${totalStudents.toLocaleString()}`;
    }

    // Initialize charts when page loads
    document.addEventListener('DOMContentLoaded', function() {
        renderUniversityChart();
        renderCourseChart();
    });
</script>


<script>
    // Color array for different states
    const stateColors = [
        '#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8',
        '#6c757d', '#343a40', '#f8f9fa', '#e83e8c', '#fd7e14'
    ];

    function getChartColorsArray(elementId) {
        return ['#e3f2fd', '#2196f3', '#1976d2'];
    }

    function createStateBreakdown(stateData) {
        const container = document.getElementById('state-breakdown');
        if (!container) return;

        container.innerHTML = '';

        // Check if we have data
        if (Object.keys(stateData).length === 0) {
            container.innerHTML = '<div class="text-center text-muted">No state data available</div>';
            return;
        }

        const total = Object.values(stateData).reduce((sum, state) => sum + state.students, 0);

        Object.entries(stateData).forEach(([stateName, stateInfo], index) => {
            const percentage = total > 0 ? ((stateInfo.students / total) * 100).toFixed(1) : 0;
            const color = stateColors[index % stateColors.length];
            const stateHtml = `
                <div class="state-item mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-medium">${stateInfo.name}</span>
                        <div>
                            <span class="badge bg-primary-subtle text-primary">${stateInfo.students}</span>
                            <span class="text-muted ms-1">${percentage}%</span>
                        </div>
                    </div>
                    <div class="progress bg-light" style="height: 4px;">
                        <div class="progress-bar" 
                             role="progressbar" 
                             style="width: ${percentage}%; background-color: ${color}" 
                             aria-valuenow="${percentage}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                </div>
            `;
            container.innerHTML += stateHtml;
        });
    }

    // Real students data from PHP
    const stateDataFromPHP = <?php echo json_encode($students_by_state ?? []); ?>;

    // Convert PHP data to the format used by the chart
    const stateData = {};
    Object.entries(stateDataFromPHP).forEach(([stateName, studentCount]) => {
        // Use state name as key and create object with name and students count
        stateData[stateName] = {
            name: stateName,
            students: parseInt(studentCount)
        };
    });

    // Load state breakdown for Indian States
    function loadStateCharts() {
        // Create state breakdown
        createStateBreakdown(stateData);
    }


    window.onresize = function() {
        setTimeout(() => {
            loadStateCharts();
        }, 0);
    };

    // Load charts when page is ready
    document.addEventListener('DOMContentLoaded', function() {
        loadStateCharts();
    });
</script>