<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?= $page_title ?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('app/dashboard/index') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?= $page_title ?? '' ?></li>
                </ol>
            </div>

        </div>
    </div>
</div>

<!-- Course and Specialization Info -->
<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info mb-0" role="alert">
            <strong>University:</strong> <?= $university_name ?? 'N/A' ?> | 
            <strong>Course:</strong> <?= $course_name ?? 'N/A' ?> | 
            <strong>Specialization:</strong> <?= $specialisation_name ?? 'N/A' ?>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-4 col-xl-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL INSTALLMENTS</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value"
                                data-target="<?= count($list_items) ?>">0</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 col-xl-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-1" style="font-size: 15px">
                            TOTAL COURSE AMOUNT
                        </p>

                        <?php if (!empty($special_fee)) : ?>

                            <div class="d-flex align-items-center gap-2 flex-wrap">

                                <small class="text-muted">
                                    ₹ <?= number_format($actual_amount, 2) ?>
                                </small>

                                <i class="mdi mdi-arrow-right text-muted"></i>

                                <h3 class="ff-secondary fw-semibold text-success mb-0">
                                    ₹<span class="counter-value"
                                        data-target="<?= $total_course_amount ?>">0</span>
                                </h3>

                            </div>

                            <?php if (!empty($special_reason)) : ?>
                                <div class="small text-muted mt-1 text-truncate"
                                    title="<?= htmlspecialchars($special_reason) ?>">
                                    <?= htmlspecialchars($special_reason) ?>
                                </div>
                            <?php endif; ?>

                        <?php else: ?>

                            <h3 class="ff-secondary fw-semibold mb-0">
                                ₹<span class="counter-value"
                                    data-target="<?= $total_course_amount ?>">0</span>
                            </h3>

                        <?php endif; ?>

                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 col-xl-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">ADDED AMOUNT</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">₹<span class="counter-value"
                                data-target="<?= $added_amount ?>">0</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4 col-xl-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">NOT ADDED AMOUNT</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">₹<span class="counter-value"
                                data-target="<?= $not_added_amount ?>">0</span></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center">

                    <!-- Left Side (Title) -->
                    <h5 class="card-title mb-0"><?= $page_title ?></h5>

                    <!-- Right Side (Buttons) -->
                    <div class="d-flex gap-2">

                        <button class="btn btn-md btn-primary"
                            onclick="show_ajax_modal('<?= base_url('app/fee_management/add_installment/') . $student_id ?>', 'Add New Payment')">
                            <i class="mdi mdi-plus"></i>
                            Create <?= $page_title ?? '' ?>
                        </button>

                        <button class="btn btn-md btn-warning"
                            onclick="show_ajax_modal('<?= base_url('app/fee_management/add_special_fee/') . $student_id ?>', 'Create Special Fee')">
                            <i class="mdi mdi-cash-plus"></i>
                            Create Special Fee
                        </button>

                        <a class="btn btn-md btn-secondary"
                            href="<?= base_url('app/fee_management/installmets') ?>">
                            Back
                        </a>

                    </div>

                </div>

            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="data_table_basic table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Sl No</th>
                                <th>Installment Details</th>
                                <th>Amount</th>
                                <th>Due Date</th>
                                <th>Mode of Payment</th>
                                <th>Payment To</th>
                                <th>Paid Date</th>
                                <th>Status</th>
                                <th hidden>Action</th>
                            </tr>
                        </thead>
                        <tbody id="payment-rows">
                            <?php foreach ($list_items as $key => $payment): ?>
                                <tr>
                                    <td><?= $key + 1; ?></td>
                                    <td><?= htmlspecialchars($payment['installment_details']); ?></td>
                                    <td>INR <?= number_format($payment['amount'], 2) ?></td>
                                    <td><?= $payment['due_date'] ? date('d/m/Y', strtotime($payment['due_date'])) : '' ?>
                                    </td>
                                    <td><?= htmlspecialchars($payment['payment_mode']); ?></td>
                                    <td><?= htmlspecialchars($payment['payment_to']); ?></td>
                                    <td><?= $payment['paid_date'] ? date('d/m/Y', strtotime($payment['paid_date'])) : '' ?>
                                    </td>
                                    <td>
                                        <?php
                                        $today = date('Y-m-d');
                                        $due_date = $payment['due_date'];

                                        if ($payment['status'] === 'Pending' && $due_date < $today) {
                                            echo '<span class="badge bg-danger">Overdue</span>';
                                        } elseif ($due_date === $today) {
                                            echo '<span class="badge bg-info">Due</span>';
                                        } else {
                                            switch ($payment['status']) {
                                                case 'Paid':
                                                    echo '<span class="badge bg-success">Paid</span>';
                                                    break;
                                                case 'Pending':
                                                    echo '<span class="badge bg-warning">Pending</span>';
                                                    break;
                                                default:
                                                    echo '<span class="badge bg-light text-dark">Unknown</span>';
                                                    break;
                                            }
                                        }
                                        ?>
                                    </td>
                                    <td hidden>
                                        <a onclick="show_ajax_modal('<?= base_url('app/student_fee/edit/' . $payment['student_payment_id']) ?>', 'Edit payment')"
                                            class="btn btn-sm btn-primary">
                                            <i class="ri-pencil-line"></i>
                                        </a>
                                        <a onclick="delete_modal('<?= base_url('app/student_fee/delete/?id=' . $payment['student_payment_id'] . '&student_id=' . $payment['student_id']) ?>')"
                                            class="btn btn-sm btn-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleFeeStructure(key) {
        const listGroup = document.querySelector(`#fee-structure-${key}`);
        const hiddenItems = listGroup.querySelectorAll('.list-group-item.d-none');
        const toggleButton = document.querySelector(`#toggle-fee-${key}`);

        // Check if currently showing more or less
        const isExpanded = toggleButton.innerText === 'View Less';

        listGroup.querySelectorAll('.list-group-item').forEach((item, index) => {
            if (index > 1) { // Keep the first two visible, toggle the rest
                item.classList.toggle('d-none', isExpanded);
            }
        });

        toggleButton.innerText = isExpanded ? 'View More' : 'View Less';
    }

</script>