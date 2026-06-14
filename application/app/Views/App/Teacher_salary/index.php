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
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-md btn-primary float-end"
                                onclick="show_small_modal('<?=base_url('app/teacher_salary/ajax_add_salary/')?>', 'Add Salary')">
                            <i class="mdi mdi-plus"></i>
                            Add <?=$page_title ?? ''?>
                        </button>
                        <a class="btn btn-md btn-info float-end mx-2" href="<?=base_url('app/teacher_salary_report/index')?>">
                            Salary Report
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
                            <th>Teacher</th>
                            <th>Salary for 30min</th>
                            <th>Salary for 45min</th>
                            <th>Salary for 1hr</th>
                            <th>Salary Amount of Confirmed demo</th>
                            <!--<th>Status</th>-->
                            <th style="width: 120px;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                                    // $bal = $list_item['salary_30'] - $list_item['total_paid'];
                                    
                                    // if($bal == 0) {
                                    //     $status = '<span class="badge bg-success">Fully Paid</span>';
                                    // } elseif($bal == $list_item['salary_30']) {
                                    //     $status = '<span class="badge bg-danger">Pending</span>';
                                    // } else {
                                    //     $status = '<span class="badge bg-warning">Partially Paid</span>';
                                    // }
                                    
                                    ?>
                                    <tr>
                                        <td><?=$key + 1?></td>
                                        <td><?= isset($teacher_names[$list_item['teacher_id']]) ? $teacher_names[$list_item['teacher_id']] : '<span class="text-danger">Teacher has been Deleted</span>' ?></td>
                                        <td>₹<?=$list_item['salary_30'] ?? 0 ?></td>
                                        <td>₹<?=$list_item['salary_45'] ?? 0 ?></td>
                                        <td>₹<?=$list_item['salary_1'] ?? 0 ?></td>
                                        <td>₹<?=$list_item['salary_confirmed_demo'] ?? 0 ?></td>
                                        <!--<td>₹<?//=$list_item['total_paid'] ?? 0 ?></td>-->
                                        <!--<td>₹<?//=$bal ?? 0 ?></td>-->
                                        <!--<td><?//=$status?></td>-->
                                        <td>
                                            <?php //if ($bal > 0): // Show button only if there is an outstanding balance ?>
                                            <!--    <a href="javascript::void()" class="btn btn-sm btn-primary w-100" onclick="show_ajax_modal('<?//=base_url('app/teacher_salary/ajax_make_payment/' . $list_item['teacher_id'])?>', 'Make Payment')">-->
                                            <!--        Make Payment-->
                                            <!--    </a>-->
                                            <!--<hr class="my-1">-->
                                            <?php //endif; ?>
                                            <a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?=base_url('app/teacher_salary/ajax_edit_salary/' . $list_item['id'])?>', 'Update Salary')">
                                                <i class="ri-pencil-fill"></i> Edit
                                            </a>
                                            <!--<a href="javascript::void()" class="btn btn-sm btn-info" onclick="show_ajax_modal('<?//=base_url('app/teacher_salary/ajax_payment_history/' . $list_item['teacher_id'])?>', 'Payment History')">-->
                                            <!--    Payments-->
                                            <!--</a>-->
                                            <!-- Add other actions here -->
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
