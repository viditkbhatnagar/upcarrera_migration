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
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= count($list_items) ?>">0</span></h2>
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
                       
                        
                        <button class="btn btn-md btn-primary float-end"
                            onclick="show_ajax_modal('<?= base_url('app/specialisation/ajax_add/') . $course_id ?>', 'Add New Specialisation')">
                            <i class="mdi mdi-plus"></i>
                            Create <?= $page_title ?? '' ?>
                        </button>
                        
                         <a class="btn btn-md btn-secondary float-end me-2" href="<?= base_url('app/course/index/') ?>">
                            <i class="mdi mdi-plus"></i>
                            Back to Course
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
                                <th>Name</th>
                                <th>Description</th>
                                <th>Point</th>
                                <th>Fee Structure</th>
                                <th>Total</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($list_items)) {
                                foreach ($list_items as $key => $list_item) {
                            ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $list_item['title'] ?></td>
                                        <td><?= $list_item['description'] ?? '' ?></td>
                                        <td><?= $list_item['point'] ?? '' ?></td>
                                        <td>
                                            <ul class="list-group" id="fee-structure-<?= $key ?>">
                                                <?php
                                                $fee_structures = json_decode($list_item['fee_structure'], true);
                                                foreach ($fee_structures as $index => $fee_structure) {
                                                    $class = $index > 1 ? 'd-none' : '';
                                                ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center <?= $class ?>">
                                                        <span><?= htmlspecialchars($fee_structure['name']) ?></span>
                                                        <span class="badge bg-primary">₹<?= htmlspecialchars($fee_structure['amount']) ?></span>
                                                    </li>
                                                <?php } ?>
                                            </ul>

                                            <?php if (count($fee_structures) > 2) { ?>
                                                <button class="btn btn-link p-0" id="toggle-fee-<?= $key ?>" onclick="toggleFeeStructure(<?= $key ?>)">
                                                    View More
                                                </button>
                                            <?php } ?>
                                        </td>
                                        <td><?= $list_item['total_amount'] ?? '' ?></td>
                                        <td>
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('<?= base_url('app/specialisation/ajax_view/' . $list_item['id']) ?>', 'View Specialisation Details')">
                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?= base_url('app/specialisation/ajax_edit/' . $list_item['id']) ?>', 'Update Specialisation Details ')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?= base_url('app/specialisation/delete/' . $list_item['id']).'/'.$course_id ?>')">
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