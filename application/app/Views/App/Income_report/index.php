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
                            <!-- Existing filter fields -->
                            <div class="col-xxl-2 col-sm-4">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>" >
                            </div>
    
                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>" >
                            </div>
                                
                           <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <a href="<?= base_url('app/income_report/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                       
                    </div>
                    <div class="col-4 d-none">
                        <!-- Button for creating new leads if needed
                        <button class="btn btn-md btn-primary float-end"
                                onclick="show_ajax_modal('<?=base_url('app/leads/ajax_add/')?>', 'Add Leads')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button> -->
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
                            <th>Phone</th>
                            <th>Course</th>
                            <th>Semester</th>
                            <th>Total Amount</th>
                            <th>Discount</th>
                            <th>Payable Amount</th>
                            <th>Paid</th>
                            <th>Payment Date</th>
                        </tr>
                        </thead>
                        <tbody>
                           <?php
                        //   log_message('error','$list_items: '.print_r($list_items,true));         
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                                    ?>
                                    <tr>
                                        <td><?=$key + 1?></td>
                                        <td><?=$list_item['name'] ?? '' ?></td>
                                        <td><?=$list_item['phone'] ?? '' ?></td>
                                        <td><?=$list_item['course_title'] ?? '' ?></td>
                                        <td><?=$list_item['semester_title'] ?? '' ?></td>
                                        <td><?=$list_item['total_amount'] ?? '' ?></td>
                                        <td><?=$list_item['discount_amount'] ?? '' ?></td>
                                        <td><?=$list_item['payable_amount'] ?? '' ?></td>
                                        <td><?=$list_item['total_paid_amount'] ?? '' ?></td>
                                        <td><?=date('d-m-Y', strtotime($list_item['payment_date'])) ?></td>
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
