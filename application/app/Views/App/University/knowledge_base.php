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
                                <label for="country_id" class="form-label">Country</label>
                                <select class="form-control bg-light border-light select2" name="country_id">
                                    <option value="">Filter by a Country</option>
                                    <?php foreach ($countries as $country) { ?>
                                    <option value="<?= $country['country_id'] ?>"
                                        <?= !empty($_GET['country_id']) && ($_GET['country_id'] == $country['country_id'])  ? 'selected' : ''?>>
                                        <?= $country['country'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="title_search" class="form-label">Name</label>
                                <input class="form-control bg-light border-light" name="title_search" id="title_search"
                                    value="<?=$_GET ? $_GET['title_search'] : ''?>"
                                    placeholder="Search by university name">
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
                        <h2 class="display-5 fw-bold text-primary mb-3">Our Partner Universities</h2>
                        <p class="lead text-muted">Discover world-class educational institutions from around the globe
                        </p>
                        <div class="bg-primary mx-auto" style="width: 80px; height: 3px; border-radius: 2px;"></div>
                    </div>

                    <!-- Universities Grid -->
                    <div class="row g-4">
                        <?php foreach ($list_items as $uni): ?>
                        <div class="col-12 col-lg-6">
                            <div
                                class="card shadow-lg rounded-4 h-100 border-0 overflow-hidden position-relative university-card">
                                <!-- University Image -->
                                <?php if (!empty($uni['photo'])): ?>
                                <div class="position-relative overflow-hidden">
                                    <img src="<?= base_url(get_file($uni['photo'])) ?>"
                                        class="card-img-top university-image"
                                        alt="<?= htmlspecialchars($uni['title']) ?>"
                                        style="height: 250px; object-fit: cover; transition: transform 0.3s ease;">
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill shadow">
                                            <i class="fas fa-university me-1"></i>
                                            <?= htmlspecialchars($uni['category']) ?> University
                                        </span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Est. <?= htmlspecialchars($uni['year_established']) ?>
                                        </span>
                                    </div>
                                </div>
                                <?php else: ?>
                                <div class="bg-gradient-primary d-flex align-items-center justify-content-center position-relative"
                                    style="height: 250px;">
                                    <i class="fas fa-university text-white" style="font-size: 4rem; opacity: 0.3;"></i>
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill shadow">
                                            <i class="fas fa-university me-1"></i>
                                            <?= htmlspecialchars($uni['category']) ?> University
                                        </span>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-3">
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow">
                                            <i class="fas fa-calendar-alt me-1"></i>
                                            Est. <?= htmlspecialchars($uni['year_established']) ?>
                                        </span>
                                    </div>
                                </div>
                                <?php endif; ?>

                                <div class="card-body p-4">
                                    <!-- University Title -->
                                    <div class="mb-4">
                                        <h4 class="card-title mb-2 fw-bold text-dark lh-base">
                                            <?= htmlspecialchars($uni['title']) ?>
                                        </h4>
                                        <div class="d-flex align-items-center text-muted">
                                            <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                            <span><?= htmlspecialchars($uni['state']) ?>,
                                                <?= htmlspecialchars($uni['country']) ?></span>
                                        </div>
                                    </div>

                                    <!-- University Details Grid -->
                                    <div class="row g-3 mb-4">
                                        <!-- Accreditation -->
                                        <?php if ($acc = safe_implode(", ", $uni['accreditation'])): ?>
                                        <div class="col-12">
                                            <div class="info-item">
                                                <div class="d-flex align-items-start">
                                                    <div class="info-icon">
                                                        <i class="fas fa-certificate text-success"></i>
                                                    </div>
                                                    <div class="info-content">
                                                        <small class="text-muted d-block">Accreditation</small>
                                                        <span class="fw-medium"><?= htmlspecialchars($acc) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Affiliations -->
                                        <?php if ($aff = safe_implode(", ", $uni['affiliations'])): ?>
                                        <div class="col-12">
                                            <div class="info-item">
                                                <div class="d-flex align-items-start">
                                                    <div class="info-icon">
                                                        <i class="fas fa-handshake text-primary"></i>
                                                    </div>
                                                    <div class="info-content">
                                                        <small class="text-muted d-block">Affiliations</small>
                                                        <span class="fw-medium"><?= htmlspecialchars($aff) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Ranking -->
                                        <?php if ($rank = safe_implode(", ", $uni['ranking'])): ?>
                                        <div class="col-12">
                                            <div class="info-item">
                                                <div class="d-flex align-items-start">
                                                    <div class="info-icon">
                                                        <i class="fas fa-trophy text-warning"></i>
                                                    </div>
                                                    <div class="info-content">
                                                        <small class="text-muted d-block">Ranking</small>
                                                        <span class="fw-medium"><?= htmlspecialchars($rank) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Contact Information -->
                                    <div class="contact-section mb-4">
                                        <h6 class="fw-semibold text-dark mb-3">
                                            <i class="fas fa-address-book text-primary me-2"></i>
                                            Contact Information
                                        </h6>

                                        <div class="contact-grid">
                                            <!-- Phone -->
                                            <div class="contact-item mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="contact-icon">
                                                        <i class="fas fa-phone text-success"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">Phone</small>
                                                        <a href="tel:<?= htmlspecialchars($uni['phone']) ?>"
                                                            class="text-decoration-none fw-medium text-dark">
                                                            <?= htmlspecialchars($uni['phone']) ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Email -->
                                            <div class="contact-item mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="contact-icon">
                                                        <i class="fas fa-envelope text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">Email</small>
                                                        <a href="mailto:<?= htmlspecialchars($uni['email']) ?>"
                                                            class="text-decoration-none fw-medium text-dark">
                                                            <?= htmlspecialchars($uni['email']) ?>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Address -->
                                            <?php if (!empty($uni['address'])): ?>
                                            <div class="contact-item">
                                                <div class="d-flex align-items-start">
                                                    <div class="contact-icon">
                                                        <i class="fas fa-map-marker-alt text-danger"></i>
                                                    </div>
                                                    <div>
                                                        <small class="text-muted d-block">Address</small>
                                                        <span class="fw-medium text-dark small">
                                                            <?= nl2br(htmlspecialchars($uni['address'])) ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="card-footer bg-white border-0 p-4 pt-0">
                                    <div class="row g-2">
                                        <div class="col-12">
                                            <a href="<?= htmlspecialchars($uni['website']) ?>" target="_blank"
                                                class="btn btn-primary btn-lg w-100 rounded-pill">
                                                <i class="fas fa-external-link-alt me-2"></i>
                                                Visit Website
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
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

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>

<style>
/* Custom Color Variables */
:root {
    --primary-color: #006943;
    --primary-hover: #004d32;
    --primary-light: rgba(0, 105, 67, 0.1);
}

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
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
}

.fee-breakdown {
    border-left: 3px solid var(--primary-color);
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
    background-color: var(--primary-light) !important;
}

.text-primary {
    color: var(--primary-color) !important;
}

.bg-primary {
    background-color: var(--primary-color) !important;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
    border: none;
    font-weight: 600;
}

.btn-primary:hover {
    background: linear-gradient(135deg, var(--primary-hover) 0%, #003a26 100%);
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