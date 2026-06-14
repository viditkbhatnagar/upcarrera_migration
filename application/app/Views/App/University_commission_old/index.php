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
                                    <label for="university_id" class="form-label">University</label>
                                    <select class="form-control" name="university_id" id="university_id">
                                        <option value="">Select University</option>
                                        <?php foreach($universities as $university){ ?>
                                            <option value="<?=$university['id']?>" <?= (!empty($_GET['university_id']) && $_GET['university_id'] == $university['id']) ? 'selected' : ''?>><?=$university['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <a href="<?= base_url('app/semester/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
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
                </div>
            </div>
            
            <div class="card-body table-responsive">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Invoice No</th>
                        <th>Student Name</th>
                        <th>Course</th>
                        <th>Semester</th>
                        <th>University</th>
                        <th>Total Fee</th>
                        <th>Student paid </th>
                        <th>Total Commission</th>
                        <th>Collected Commission </th>
                        <th>Pending Amount</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                                     ?>
                                     <tr>
                                        <td><?= ++$key ?></td>
                                        <td>#<?= $list_item['invoice_id'] ?? '' ?></td>
                                        <td><?= $list_item['student_name'] ?? '' ?></td>
                                        <td><?= $list_item['course_title'] ?? '' ?></td>
                                        <td><?= $list_item['semester_title'] ?? '' ?></td>
                                        <td><?= $list_item['university_title'] ?? '' ?></td>
                                        <td><?= $list_item['total_amount'] ?? '' ?></td>
                                        <td><?= $list_item['total_paid_amount'] ?? '' ?></td>
                                        <td><?= $list_item['total_university_commision_amount'] ?? '' ?></td>
                                        <td><?= $list_item['collected_commission_of_university'] ?? '' ?></td>
                                        <td><?= $pending = $list_item['total_university_commision_amount'] - $list_item['collected_commission_of_university'] ?? '' ?></td>
                                        <td>
                                            <a href="javascript::void()" class="btn rounded-pill btn-success btn-sm" onclick="show_small_modal('<?=base_url('app/university_commission/ajax_collect/'.$list_item['id'].'/'.$pending.'/'.$list_item['invoice_id'])?>', 'Collect Payments')">
                                                Collect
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



