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
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>">
                            </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="university_id" class="form-label">Course</label>
                                    <select class="form-control" name="course_id" id="course_id">
                                        <option value="">Select Course</option>
                                        <?php foreach($courses as $course){ ?>
                                            <option value="<?=$course['id']?>" <?= (!empty($_GET['course_id']) && $_GET['course_id'] == $course['id']) ? 'selected' : ''?>><?=$course['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="university_id" class="form-label">Student</label>
                                    <select class="form-control" name="student_id" id="student_id">
                                        <option value="">Select Student</option>
                                        <?php foreach($students as $student){ ?>
                                            <option value="<?=$student['id']?>" <?= (!empty($_GET['student_id']) && $_GET['student_id'] == $student['id']) ? 'selected' : ''?>><?=$student['name']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <a href="<?= base_url('app/invoice/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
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
                        <!--<button class="btn btn-md btn-primary float-end"-->
                        <!--        onclick="show_ajax_modal('<?=base_url('app/invoice/ajax_add/')?>', 'Add New Invoice')">-->
                        <!--    <i class="mdi mdi-plus"></i>-->
                        <!--    Create <?=$page_title ?? ''?>-->
                        <!--</button>-->
                    </div>
                </div>


            </div>
            
            <div class="card-body table-responsive">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Invoice Number </th>
                        <th>Student Name </th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>Due Date</th>
                        <th>Total Amount</th>
                        <th>Discount </th>
                        <th>Total Payable Amount</th>
                        <th>Paid Amount </th>
                        <th>Total Pending </th>
                        <th>Status</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                        if (isset($list_items)){
                            foreach ($list_items as $key => $list_item){
                                
                                $bal = $list_item['payable_amount'] - $list_item['total_paid'];
                                
                                if($bal == 0)
                                {
                                    $status = '<span class="badge bg-success">Fully Paid</span>';
                                }
                                elseif($bal == $list_item['payable_amount'])
                                {
                                    $status = '<span class="badge bg-danger">Pending</span>';
                                }
                                else
                                {
                                    $status = '<span class="badge bg-warning">Partially Paid</span>';
                                }
                                
                                ?>
                                <tr>
                                    <td><?=$key + 1?></td>
                                    <td>#<?= $list_item['id'] ?? '' ?></td>
                                    <td><?= $list_item['name'] ?></td>
                                    <td><?= $list_item['course'] ?></td>
                                    <td><?= $list_item['semester'] ?></td>
                                    <td><?= $list_item['due_date'] ? date('d-m-Y', strtotime($list_item['due_date'])) : '' ?></td>
                                    <td><?=$list_item['total_amount']?></td>
                                    <td><?=$list_item['discount_amount']?></td>
                                    <td><?=$list_item['payable_amount']?></td>
                                    <td><?=$list_item['total_paid']?></td>
                                    <td><?=$bal?></td>
                                    <td><?=$status?></td>
                                    <td>
                                        <a href="<?=base_url('app/invoice/view/'.$list_item['id'])?>" class="btn btn-sm btn-info w-40" >
                                            <i class="ri-eye-fill"></i> View
                                        </a>
                                        
                                        <a href="javascript::void()" class="btn btn-sm btn-warning w-40" onclick="show_ajax_modal('<?=base_url('app/invoice/ajax_update_due/'.$list_item['id'])?>', 'Update Due Date')">
                                            <i class="ri-pencil-fill"></i> Due
                                        </a>
                                        
                                        <?php
                                        if($list_item['payment_count'] == 0)
                                        {?>
                                        
                                            <!--<a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?//=base_url('app/invoice/ajax_edit/'.$list_item['id'])?>', 'Update Invoice')">-->
                                            <!--    <i class="ri-pencil-fill"></i>-->
                                            <!--</a>-->
    
                                            <a href="javascript::void()" class="btn btn-sm btn-danger w-20" onclick="delete_modal('<?=base_url('app/invoice/delete/'.$list_item['id'])?>')">
                                                <i class="ri-delete-bin-fill"></i>
                                            </a>
                                        <?php
                                        }
                                        ?>
                                        <hr class="my-1">
                                        <?php
                                        if($bal > 0)
                                        {?>
                                            <a href="javascript::void()" class="btn btn-sm btn-primary w-50" onclick="show_large_modal('<?=base_url('app/payment/ajax_add/'.$list_item['id'].'/'.$list_item['course_id'])?>', 'Make Payment')">
                                                <i class="ri-money-dollar-circle-fill"></i> Pay Now

                                            </a>
                                        <?php
                                        }
                                        ?>
                                        <a href="javascript::void()" class="btn btn-sm btn-success w-50" onclick="show_ajax_modal('<?=base_url('app/payment/index/'.$list_item['id'])?>', 'List Payment')">
                                            <i class="ri-menu-fill"></i> Payments
                                        </a>
                                        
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
</div><!--end row-->

<style>
    .w-40{
        width: 40%;
    }
    .w-20{
        width: 20%;
    }
</style>



