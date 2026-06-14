<?php 
function safe_implode($glue, $value) {
    if (is_array($value)) {
        $filtered = array_filter($value, fn($v) => trim($v) !== '');
        return implode($glue, $filtered);
    }
    return '';
}
?>
?>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?=$page_title ?? ''?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?=base_url('app/dashboard/index')?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?=$page_title ?? ''?></li>
                </ol>
            </div>

        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <div class="col-xxl-2 col-sm-4">
                                <label for="country_id" class="form-label">University</label>
                                <select class="form-control bg-light border-light select2" name="university_id">
                                    <option value="">Filter by a university</option>
                                    <?php foreach ($universities as $id=>$university) { ?>
                                    <option value="<?= $id ?>"
                                        <?= !empty($_GET['university_id']) && ($_GET['university_id'] == $id)  ? 'selected' : ''?>>
                                        <?= $university ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">Level</label>
                                <select name="level" class="form-control bg-light border-light">
                                    <option value="">Choose any level</option>
                                    <option value="Undergraduate"
                                        <?= (!empty($_GET['level']) && $_GET['level'] == 'Undergraduate') ? 'selected' : '' ?>>
                                        Undergraduate</option>
                                    <option value="Postgraduate"
                                        <?= (!empty($_GET['level']) && $_GET['level'] == 'Postgraduate') ? 'selected' : '' ?>>
                                        Postgraduate</option>
                                </select>
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="title_search" class="form-label">Name</label>
                                <input class="form-control bg-light border-light" name="title_search" id="title_search"
                                    value="<?=$_GET ? $_GET['title_search'] : ''?>" placeholder="Search by course name">
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <a href="<?= base_url('app/university/index') ?>"
                                    class="btn btn-danger w-100 mt-4 py-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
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
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-md btn-primary float-end d-none"
                            onclick="show_ajax_modal('<?=base_url('app/university/ajax_add/')?>', 'Add New University')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                    </div>
                    <div class="card-header d-none">
                        <form method="get" action="">
                            <div class="row g-3">

                                <div class="col-xxl-3 col-sm-4">
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary w-100 py-2 me-2">
                                            <i class="ri-search-fill align-bottom"></i> Search
                                        </button>
                                        <a href="<?= base_url('app/university/index') ?>"
                                            class="btn btn-danger w-100 py-2">
                                            <i class="ri-brush-fill align-bottom"></i> Clear
                                        </a>
                                    </div>
                                </div>
                                <!--end col-->
                                <!--end col-->
                            </div>
                        </form>
                    </div>
                </div>


            </div>
            <div class="card-body bg-light">
                <div class="container py-5">
                    <!-- Header Section -->
                    <div class="text-center mb-5">
                        <h2 class="display-5 fw-bold text-primary mb-3">Available Courses by University</h2>
                        <p class="lead text-muted">Explore our comprehensive range of academic programs</p>
                        <div class="bg-primary mx-auto" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                    </div>

                    <?php foreach ($grouped_courses as $university_id => $courses): ?>
                    <!-- University Section -->
                    <div class="mb-5">
                        <div class="row align-items-center mb-4">
                            <div class="col">
                                <h3 class="mb-0 text-primary fw-bold d-flex align-items-center">
                                    <i class="fas fa-university me-3 text-primary"></i>
                                    <?= htmlspecialchars($courses[0]['university_name']) ?>
                                </h3>
                            </div>
                            <div class="col-auto">
                                <span class="badge bg-primary-subtle text-primary fs-6 px-3 py-2">
                                    <?= count($courses) ?> Course<?= count($courses) > 1 ? 's' : '' ?> Available
                                </span>
                            </div>
                        </div>

                        <!-- Courses Grid -->
                        <div class="row g-4">
                            <?php foreach ($courses as $course): ?>
                            <div class="col-12 col-md-6 col-xl-4">
                                <div
                                    class="card shadow-lg rounded-4 h-100 border-0 overflow-hidden position-relative course-card">
                                    <!-- Course Image -->
                                    <?php if (!empty($course['photo'])): ?>
                                    <div class="position-relative overflow-hidden">
                                        <img src="<?= base_url(get_file($course['photo'])) ?>"
                                            class="card-img-top course-image"
                                            alt="<?= htmlspecialchars($course['title']) ?>"
                                            style="height: 200px; object-fit: cover; transition: transform 0.3s ease;">
                                        <div class="position-absolute top-0 end-0 m-3">
                                            <span class="badge bg-success text-white px-3 py-2 rounded-pill">
                                                <?= htmlspecialchars($course['level']) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <?php else: ?>
                                    <div class="bg-gradient-primary d-flex align-items-center justify-content-center"
                                        style="height: 200px;">
                                        <i class="fas fa-graduation-cap text-white"
                                            style="font-size: 3rem; opacity: 0.3;"></i>
                                    </div>
                                    <?php endif; ?>

                                    <div class="card-body p-4">
                                        <!-- Course Title -->
                                        <div class="mb-3">
                                            <h5 class="card-title mb-2 fw-bold text-dark lh-base">
                                                <?= htmlspecialchars($course['title']) ?>
                                            </h5>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="badge bg-light text-dark border fw-medium">
                                                    <?= htmlspecialchars($course['short_name']) ?>
                                                </span>
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?= htmlspecialchars($course['study_mode']) ?> mode
                                                </small>
                                            </div>
                                        </div>

                                        <!-- Course Details -->
                                        <div class="mb-4">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <div class="d-flex align-items-start">
                                                        <i class="fas fa-stream text-primary me-2 mt-1"></i>
                                                        <div>
                                                            <small class="text-muted d-block">Stream</small>
                                                            <span
                                                                class="fw-medium"><?= htmlspecialchars($course['stream']) ?></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <div class="d-flex align-items-start">
                                                        <i class="fas fa-calendar-alt text-primary me-2 mt-1"></i>
                                                        <div>
                                                            <small class="text-muted d-block">Duration</small>
                                                            <span class="fw-medium">
                                                                <?= htmlspecialchars($course['total_duration']) ?>
                                                                <?= htmlspecialchars($course['duration']) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Eligibility -->
                                        <?php if (!empty(trim($course['eligibility_criteria']))): ?>
                                        <div class="mb-4">
                                            <h6 class="fw-semibold text-dark mb-2">
                                                <i class="fas fa-check-circle text-success me-2"></i>
                                                Eligibility Requirements
                                            </h6>
                                            <div class="bg-light p-3 rounded-3 small">
                                                <?= $course['eligibility_criteria'] ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Fee Structure -->
                                        <?php
                            $fees = json_decode($course['fee_structure'], true);
                            ?>
                                        <?php if (!empty($fees)): ?>
                                        <div class="mb-4">
                                            <h6 class="fw-semibold text-dark mb-3">
                                                <i class="fas fa-rupee-sign text-warning me-2"></i>
                                                Fee Structure
                                            </h6>
                                            <div class="fee-breakdown">
                                                <?php foreach ($fees as $fee): ?>
                                                <div
                                                    class="d-flex justify-content-between align-items-center mb-2 py-1">
                                                    <span
                                                        class="text-muted small"><?= htmlspecialchars($fee['name']) ?></span>
                                                    <span
                                                        class="fw-medium text-dark">₹<?= number_format($fee['amount']) ?></span>
                                                </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Total Amount -->
                                        <div class="border-top pt-3 mt-4">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-dark">Total Course Fee</span>
                                                <span
                                                    class="fw-bold text-primary fs-5">₹<?= number_format($course['total_amount']) ?></span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!--end row-->
<script>
$(document).ready(function() {
    $('.select2').select2({});
});
</script>

<style>
.course-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.course-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1) !important;
}

.course-card:hover .course-image {
    transform: scale(1.05);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #006943 0%, rgb(42, 143, 106) 100%);
}

.fee-breakdown {
    border-left: 3px solid #006943;
    padding-left: 15px;
}

.card-title {
    color: #2c3e50 !important;
    font-size: 1.1rem;
}

.badge {
    font-size: 0.8rem;
    letter-spacing: 0.5px;
}

.bg-primary-subtle {
    background-color: rgba(13, 110, 253, 0.1) !important;
}

.text-primary {
    color: #006943 !important;
}

.btn-primary {
    background: linear-gradient(135deg, #006943 0%, rgb(42, 143, 106) 100%);
    border: none;
    font-weight: 600;
}

.btn-primary:hover {
    background: linear-gradient(135deg, rgb(42, 143, 106) 0%, #004085 100%);
    transform: translateY(-2px);
}

.btn-outline-success {
    border-width: 2px;
    font-weight: 600;
}

.btn-outline-success:hover {
    transform: translateY(-2px);
}

/* Responsive improvements */
@media (max-width: 768px) {
    .display-5 {
        font-size: 2rem;
    }

    .course-card {
        margin-bottom: 1rem;
    }
}

/* Custom animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.course-card {
    animation: fadeInUp 0.6s ease-out;
}
</style>