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
<div class="row">
    <div class="col-12 col-md-4 col-xl-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL INSTALLMENTS</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= count($list_items) ?>">0</span></h2>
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
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL COURSE AMOUNT</p>
                        <h2 class="mt-4 ff-secondary fw-semibold">₹<span class="counter-value" data-target="<?= $total_course_amount ?>">0</span></h2>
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
                        <h2 class="mt-4 ff-secondary fw-semibold">₹<span class="counter-value" data-target="<?= $added_amount ?>">0</span></h2>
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
                        <h2 class="mt-4 ff-secondary fw-semibold">₹<span class="counter-value" data-target="<?= $not_added_amount ?>">0</span></h2>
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
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?= $page_title ?></h5>
                    </div>
                    <div class="col-4">
                       
                        
                        <button class="btn btn-md btn-primary float-end d-none"
                            onclick="show_ajax_modal('<?= base_url('app/fee_management/add_installment/') . $student_id ?>', 'Add New Installment')">
                            <i class="mdi mdi-plus"></i>
                            Create <?= $page_title ?? '' ?>
                        </button>
                        
                         <a class="btn btn-md btn-secondary float-end me-2" href="<?= base_url('app/fee_management/installmets') ?>">
                            <i class="mdi mdi-plus"></i>
                            Back
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Installment Amount</th>
                                <th>Due Date</th>
                                <th>Remark</th>
                                <th style="width: 120px; display:none">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($list_items)) {
                                foreach ($list_items as $key => $list_item) {
                            ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td>₹<?= $list_item['amount'] ?></td>
                                        <td><?= date('d-m-Y',strtotime($list_item['due_date'])) ?? '' ?></td>
                                        <!--<td></?= $list_item['remark'] ?? '' ?></td>-->
                                        <td><?= $list_item['installment_details'] ?? '' ?></td>
                                        <td class="d-none">
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <!--<li>-->
                                                    <!--    <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('</?= base_url('app/specialisation/ajax_view/' . $list_item['id']) ?>', 'View Specialisation Details')">-->
                                                    <!--        <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View-->
                                                    <!--    </a>-->
                                                    <!--</li>-->
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?= base_url('app/fee_management/edit_installment/' . $list_item['student_payment_id']) ?>', 'Update Installment Details ')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?= base_url('app/fee_management/delete_installment/' . $list_item['student_payment_id']).'/'.$student_id ?>')">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                }
                            }
                            ?>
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