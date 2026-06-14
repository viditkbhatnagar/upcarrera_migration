test<style>
    .profile-wid-bg::before {
        background: linear-gradient(to top, #171e32, #025c3b) !important;
    }
</style>
<div class="profile-foreground position-relative mx-n4 mt-n4">
    <div class="profile-wid-bg">
        <img src="assets/images/profile-bg.jpg" alt="" class="profile-wid-img" />
    </div>
</div>
<div class="pt-4 mb-4 mb-lg-3 pb-lg-4 profile-wrapper">
    <div class="row g-4">
        <div class="col-auto">
            <div class="avatar-lg">

                <?php
                if (isset($view_data['profile_picture']) && !empty($view_data['profile_picture'])) { ?>
                    <img src="<?= base_url(get_file($view_data['profile_picture'])) ?>" alt="user-img" class="img-thumbnail rounded-circle" />
                <?php } else { ?>
                    <img src="<?= base_url('assets/app/images/place-holder/profile-place-holder.jpg') ?>" alt="user-img" class="img-thumbnail rounded-circle" />
                <?php } ?>

            </div>
        </div>
        <!--end col-->
        <div class="col">
            <div class="p-2">
                <h3 class="text-white mb-1"><?= $view_data['name'] ?></h3>
                <!--<p class=" text-opacity-75">Owner & Founder</p>-->
                <div class="hstack -50 gap-1">
                    <div class="text-white me-2"><i class="ri-map-pin-user-line me-1  text-opacity-75 fs-16 align-middle"></i><?= $view_data['address'] ?? '' ?><br>
                        <?= $view_data['district'] ?? '' ?> ,
                        <?= $view_data['state'] ?? '' ?><br>
                        <?= $view_data['country'] ?? '' ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end col-->

</div>
<!--end row-->
</div>

<div class="row">
    <div class="col-lg-12">
        <div>
            <div class="d-flex profile-wrapper">
                <!-- Nav tabs -->
                <ul class="nav nav-pills animation-nav profile-nav gap-2 gap-lg-3 flex-grow-1" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link fs-14 active" data-bs-toggle="tab" href="#overview-tab" role="tab">
                            <i class="ri-airplay-fill d-inline-block d-md-none"></i> <span class="d-none d-md-inline-block">Overview</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" data-bs-toggle="tab" href="#activities" role="tab">
                            <i class="ri-list-unordered d-inline-block d-md-none"></i> <span class="d-none d-md-inline-block">Academic/Professional Details</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link fs-14" data-bs-toggle="tab" href="#documents-tab" role="tab">
                            <i class="ri-folder-2-fill d-inline-block d-md-none"></i>
                            <span class="d-none d-md-inline-block">Documents</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fs-14" data-bs-toggle="tab" href="#projects" role="tab">
                            <i class="ri-price-tag-line d-inline-block d-md-none"></i> <span class="d-none d-md-inline-block">Payments</span>
                        </a>
                    </li>
                </ul>
                <div class="flex-shrink-0">
                    <a href="<?= base_url('app/students/edit/') . $view_data['id'] ?>" class="btn btn-success"><i class="ri-edit-box-line align-bottom"></i> Edit Profile</a>
                </div>
            </div>

            <!-- Tab panes -->
            <div class="tab-content pt-4 text-muted">
                <!-- Overview Tab -->
                <div class="tab-pane active" id="overview-tab" role="tabpanel">
                    <div class="row">
                        <!-- Left Column (Basic Info & Documents) -->
                        <div class="col-xxl-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Basic Info</h5>
                                    <div class="table-responsive">
                                        <table class="table table-borderless mb-0">
                                            <tbody>
                                                <tr>
                                                    <th class="ps-0" scope="row">Enrollment ID :</th>
                                                    <td class="text-muted"><?= $view_data['enrollment_id'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">Full Name :</th>
                                                    <td class="text-muted"><?= $view_data['name'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">Mobile :</th>
                                                    <td class="text-muted">+<?= $view_data['code'] ?> <?= $view_data['phone'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">E-mail :</th>
                                                    <td class="text-muted"><?= $view_data['email'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">DOB :</th>
                                                    <td class="text-muted"><?= date('d M Y', strtotime($view_data['dob'])) ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">Age :</th>
                                                    <td class="text-muted"><?= $view_data['age'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">Gender :</th>
                                                    <td class="text-muted"><?= $view_data['gender'] ?></td>
                                                </tr>
                                                <tr>
                                                    <th class="ps-0" scope="row">ABC ID :</th>
                                                    <td class="text-muted"><?= $view_data['abc_id'] ?></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Right Column (Contact Information) -->
                        <div class="col-xxl-8">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Contact Information</h5>
                                    <div class="row">
                                        <div class="col-12">
                                            <form action="javascript:void(0);">
                                                <div class="row mb-3">
                                                    <div class="col-lg-3">
                                                        <label for="nameInput" class="form-label">Alternative Phone</label>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['second_code'] ?> <?= $view_data['second_phone'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-3">
                                                        <label for="nameInput" class="form-label">Whatsapp No</label>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['whatsapp_no'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-3">
                                                        <label for="nameInput" class="form-label">Address</label>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['address'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-3">
                                                        <label for="nameInput" class="form-label">State</label>
                                                    </div>
                                                    <div class="col-lg-9">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['state'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Academic/Professional Details Tab -->
                <div class="tab-pane fade" id="activities" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title mb-3">Academic/Professional Details</h5>
                            <div class="row">
                                <div class="col-12">
                                    <form action="javascript:void(0);">
                                        <div class="row">
                                            <!-- Left Column with Vertical Border -->
                                            <div class="col-lg-6 position-relative" style="border-right: 1px solid #dee2e6;">
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Course</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['course_name'] ?> (<?= $view_data['specialisation'] ?>)</a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">University</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['university_name'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Session</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['session_title'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Admission Pipeline</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['adm_pipeline'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Right Column -->
                                            <div class="col-lg-6 ps-lg-4">
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Pipeline User</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['pipeline_user'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Enrollment Status</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['enrollment_status'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-lg-4">
                                                        <label class="form-label">Application ID</label>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <h5 class="fs-14 text-truncate mb-1">
                                                            :&nbsp;<a href="#" class="text-body"><?= $view_data['application_id'] ?></a>
                                                        </h5>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title">Certificates</h5>
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">Qualification</th>
                                            <th scope="col">Board/University</th>
                                            <th scope="col">Percentage</th>
                                            <th scope="col">Degree Uploaded</th>
                                            <th scope="col">Marksheet Uploaded</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($qualification as $index => $qual): ?>
                                            <tr>
                                                <td><?= $qual['qualification'] ?></td>
                                                <td><?= $qual['board'] ?></td>
                                                <td><?= $qual['percentage'] ?></td>
                                                <td>
                                                    <?= !empty($qual['certificate']) ? '<a href="' . base_url(get_file($qual['certificate'])) . '" target="_blank" class="btn btn-secondary btn-sm rounded-pill">View</a>' : 'Not Uploaded' ?>
                                                </td>
                                                <td>
                                                    <?= !empty($qual['marksheet']) ? '<a href="' . base_url(get_file($qual['marksheet'])) . '" target="_blank" class="btn btn-secondary btn-sm rounded-pill">View</a>' : 'Not Uploaded' ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Tab -->
                <div class="tab-pane fade" id="documents-tab" role="tabpanel">
                    <div class="card">
                        <div class="card-body">

                            <div class="row">
                                <?php if (!empty($documents)): ?>
                                    <?php foreach ($documents as $doc): ?>
                                        <div class="col-xl-3 col-lg-4 col-md-6 mb-3">
                                            <div class="card document-card h-100 border">
                                                <div class="card-body text-center p-3">
                                                    <?php
                                                    $file_ext = pathinfo($doc['file'], PATHINFO_EXTENSION);
                                                    ?>

                                                    <h6 class="fs-15 mb-1 text-truncate"><?= $doc['label'] ?></h6>
                                                    <p class="text-muted small mb-3"><?= strtoupper($file_ext) ?> File</p>

                                                    <div class="d-flex justify-content-center gap-2">
                                                        <a href="<?= base_url(get_file($doc['file'])) ?>"
                                                            target="_blank"
                                                            class="btn btn-sm btn-outline-primary">
                                                            <i class="ri-eye-line align-middle"></i> View
                                                        </a>
                                                        <a href="<?= base_url(get_file($doc['file'])) ?>"
                                                            download
                                                            class="btn btn-sm btn-outline-secondary">
                                                            <i class="ri-download-line align-middle"></i> Download
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <div class="avatar-lg mx-auto mb-3">
                                                <div class="avatar-title bg-light rounded-circle text-muted">
                                                    <i class="ri-folder-open-line fs-24"></i>
                                                </div>
                                            </div>
                                            <h5>No Documents Uploaded</h5>
                                            <p class="text-muted">Click the upload button to add documents</p>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if (!empty($documents)): ?>
                                <div class="mt-4">
                                    <div class="d-flex align-items-center">
                                        <i class="ri-information-line text-info me-2"></i>
                                        <small class="text-muted">
                                            Showing <?= count($documents) ?> document(s) • Last updated: <?= date('M d, Y') ?>
                                        </small>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Payments Tab -->
                <div class="tab-pane fade" id="projects" role="tabpanel">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Payments</h5>
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">Installment Details</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Due Date</th>
                                            <th scope="col">Mode of Payment</th>
                                            <th scope="col">Payment To</th>
                                            <th scope="col">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($payments as $payment): ?>
                                            <tr>
                                                <td><?= $payment['installment_details'] ?></td>
                                                <td>INR <?= $payment['amount'] ?></td>
                                                <td><?= date('d/m/Y', strtotime($payment['due_date'])) ?></td>
                                                <td><?= $payment['payment_mode'] ?></td>
                                                <td><?= $payment['payment_to'] ?></td>
                                                <td>
                                                    <span class="badge bg-<?= ($payment['status'] == 'Paid') ? 'success' : 'danger' ?>-subtle text-<?= ($payment['status'] == 'Paid') ? 'success' : 'danger' ?>">
                                                        <?= $payment['status'] ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">
                            <h5 class="card-title">Fee Summary</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <?php if (!empty($course_details['special_fee'])) : ?>

                                        <p class="mb-1">
                                            Actual Fee:
                                            <strong class="text-muted text-decoration-line-through">
                                                INR <?= number_format($course_details['actual_amount'], 2) ?>
                                            </strong>
                                        </p>

                                        <p class="mb-1">
                                            Discounted Fee:
                                            <strong class="text-success">
                                                INR <?= number_format($course_details['total_amount'], 2) ?>
                                            </strong>
                                        </p>

                                        <?php if (!empty($course_details['special_reason'])) : ?>
                                            <p class="mb-2 small text-muted">
                                                <strong>Reason:</strong> <?= htmlspecialchars($course_details['special_reason']) ?>
                                            </p>
                                        <?php endif; ?>

                                    <?php else: ?>

                                        <p class="mb-1">
                                            Total Course Fee:
                                            <strong>
                                                INR <?= number_format($course_details['total_amount'], 2) ?>
                                            </strong>
                                        </p>

                                    <?php endif; ?>

                                    <p class="mb-1">Paid Amount: <strong class="text-success">INR <?= number_format($course_details['paid_amount'], 2) ?></strong></p>
                                    <p class="mb-1">Pending Amount: <strong class="text-danger">INR <?= number_format($course_details['pending_amount'], 2) ?></strong></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end tab-content-->
        </div>
    </div>
</div>
</div>
<!--end col-->
</div>
<!--end row-->

<!-- JAVASCRIPT -->
<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/libs/simplebar/simplebar.min.js"></script>
<script src="assets/libs/node-waves/waves.min.js"></script>
<script src="assets/libs/feather-icons/feather.min.js"></script>
<script src="assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
<script src="assets/js/plugins.js"></script>

<!-- swiper js -->
<script src="assets/libs/swiper/swiper-bundle.min.js"></script>

<!-- profile init js -->
<script src="assets/js/pages/profile.init.js"></script>

<!-- App js -->
<script src="assets/js/app.js"></script>
</body>

</html>