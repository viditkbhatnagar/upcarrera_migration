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
                        <!-- Optionally, add button for creating new reports -->
                    </div>
                </div>
            </div>
        
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <!-- Existing filter fields -->
                            <div class="col-xxl-2 col-sm-4">
                                <label for="month" class="form-label">Month</label>
                                <input type="month" name="month" class="form-control bg-light border-light" required value="<?= $month ?>" >
                            </div>
    
                            <!--<div class="col-xxl-2 col-sm-4">-->
                            <!--    <label for="to_date" class="form-label">To Date</label>-->
                            <!--    <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?//= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>" >-->
                            <!--</div>-->
                                
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Total Session</th>
                                <th>Completed Session</th>
                                <th>Salary of 30min</th>
                                <th>Salary of 45min</th>
                                <th>Salary of 1hr</th>
                                <th>Confirmed demo salary</th>
                                <th>Total salary</th>
                                <th>Total Paid</th>
                                <th>Balance</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($teacher_salary)) {
                                foreach ($teacher_salary as $key => $salary) { ?>
                                    <tr>
                                        <td><?= $key + 1 ?></td>
                                        <td><?= $salary['teacher_name'] ?></td>
                                        <td><?= $salary['salary_details']['total_sessions'] ?></td>
                                        <td><?= $salary['salary_details']['completed_sessions'] ?></td>
                                        <td><?= $salary['salary_details']['salary_30min'] ?></td>
                                        <td><?= $salary['salary_details']['salary_45min'] ?></td>
                                        <td><?= $salary['salary_details']['salary_1hr'] ?></td>
                                        <td><?= $salary['salary_details']['confirmed_demo_salary'] ?></td>
                                        <td><?= $salary['salary_details']['total_salary'] ?></td>
                                        <td><?= number_format($salary['total_paid'], 2) ?></td>
                                        <td><?= number_format($salary['balance'], 2) ?></td>
                                        <td>
                                            <a href="javascript:void(0);" class="btn btn-sm btn-primary w-100" onclick="show_ajax_modal('<?= base_url('app/teacher_salary/ajax_make_payment/' . $salary['teacher_id'] . '/' . $month) ?>', 'Make Payment')">
                                                Make Payment
                                            </a>
                                            <hr>
                                            <a href="javascript:void(0);" class="btn btn-sm btn-info" onclick="show_ajax_modal('<?= base_url('app/teacher_salary/ajax_payment_history/' . $salary['teacher_id']) ?>', 'Payment History')">
                                                Payments
                                            </a>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div><!--end row-->
