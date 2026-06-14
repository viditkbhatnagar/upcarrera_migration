<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?= isset($university_id) ? $page_title . " Destails of " . $universities[$university_id] : $page_title ?></h4>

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
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <div class="col-xxl-2 col-sm-4">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control bg-light border-light" value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">Level</label>
                                <select name="level" class="form-control bg-light border-light">
                                    <option value="">Choose any level</option>
                                    <option value="Undergraduate">Undergraduate</option>
                                    <option value="Postgraduate">Postgraduate</option>

                                </select>
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <a href="<?= base_url('app/course/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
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
                        <h5 class="card-title mb-0"><?= isset($university_id) ? $page_title . " Destails of " . $universities[$university_id] : $page_title ?></h5>
                    </div>
                    <?php if (has_permission('course/add')) {
                    ?>
                        <div class="col-4">
                            <button class="btn btn-md btn-primary float-end"
                                onclick="show_ajax_modal('<?= base_url('app/course/ajax_add/') . $university_id ?>', 'Add New Course')">
                                <i class="mdi mdi-plus"></i>
                                Create <?= $page_title ?? '' ?>
                            </button>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Title</th>
                                <th>Duration</th>
                                <th>Level</th>
                                <th>Specialisations</th>
                                <th>University</th>
                                <th>Study Mode</th>
                                <th>Add To LMS</th>
                                <!--<th>Status</th>-->
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (isset($list_items)) {
                                foreach ($list_items as $key => $list_item) {
                                    // log_message('error','$list_items: '.print_r($list_items,true));
                            ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $list_item['title'] ?></td>
                                        <td><?= $list_item['duration'] ?? '' ?></td>
                                        <td><?= $list_item['level'] ?? '' ?></td>
                                        <td>
                                            <a class="btn btn-sm btn-primary" href="<?= base_url('/app/specialisation/index/' . $list_item['id']) ?>">Specialisations</a>
                                        </td>
                                        <td><?= $universities[$list_item['university_id']] ?></td>

                                        <td><?= $list_item['study_mode'] ?? '' ?></td>
                                        <td>
                                            <?php if (has_permission('course/add_to_lms')) {
                                            ?>
                                                <?php if ($list_item['is_lms_course'] == 0) { ?>
                                                    <a href="<?= base_url('app/course/add_to_lms/' . $list_item['id'] . '/1') ?>" class="btn btn-primary btn-sm">Add</a>
                                                <?php  } else { ?>
                                                    <a href="<?= base_url('app/course/add_to_lms/' . $list_item['id'] . '/0') ?>" class="btn btn-danger btn-sm">Remove</a>
                                                <?php  } ?>
                                            <?php } ?>
                                        </td>
                                        <!--<td> </?= $list_item['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>-->
                                        <td>
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('<?= base_url('app/course/ajax_view/' . $list_item['id']) ?>', 'View Course Details')">
                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                        </a>
                                                    </li>
                                                    <?php if (has_permission('course/edit')) {
                                                    ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?= base_url('app/course/ajax_edit/' . $list_item['id']) ?>', 'Update Course Details ')">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                            </a>
                                                        </li>
                                                    <?php } ?>
                                                    <?php if (has_permission('course/delete')) {
                                                    ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?= base_url('app/course/delete/' . $list_item['id']) ?>')">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                            </a>
                                                        </li>
                                                    <?php } ?>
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
</div><!--end row-->


<script>
    function toggleFeeStructure(key) {
        const listGroup = document.querySelector(`#fee-structure-${key}`);
        const hiddenItems = listGroup.querySelectorAll('.d-none');
        const toggleButton = document.querySelector(`#toggle-fee-${key}`);

        hiddenItems.forEach(item => item.classList.toggle('d-none'));

        // Toggle button text between "View More" and "View Less"
        if (toggleButton.innerText === 'View More') {
            toggleButton.innerText = 'View Less';
        } else {
            toggleButton.innerText = 'View More';
        }
    }
</script>