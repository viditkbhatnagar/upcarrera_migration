<!-- start page title -->
<style>
    .badge-success{
        background-color:green;
    }
    .badge-danger{
        background-color:red;
    }
    .badge-primary{
        background-color:blue;
    }
    .badge-warning{
        background-color:yellow;
    }
</style>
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
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                                <div class="col-xxl-2 col-sm-4">
                                    <label for="commission_status" class="form-label">Commission Status</label>
                                    <select class="form-control select2" name="commission_status" id="commission_status">
                                        <option value="">Select Status</option>
                                        <option value="1" <?= (isset($_GET['commission_status']) && $_GET['commission_status'] === '1') ? 'selected' : '' ?>>Commission added</option>
                                        <option value="0" <?= (isset($_GET['commission_status']) && $_GET['commission_status'] === '0') ? 'selected' : '' ?>>Pending</option>
                                    </select>
                                </div>
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="university_id" class="form-label">University</label>
                                    <select class="form-control select2" name="university_id" id="university_id">
                                        <option value="">Select University</option>
                                       <?php foreach($universities as $key=>$universty)
                                                {
                                                    if(isset($_GET['university_id']) && $_GET['university_id'] == $key) {
                                                        echo "<option value='".$key."' selected>".$universty."</option>";
                                                    } else {
                                                       echo "<option value='".$key."'>".$universty."</option>"; 
                                                    }
                                                }
                                            ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <a href="<?= base_url('app/fee/university_fee_commission') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Total Universities</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= $total_universities  ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-primary-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home text-primary"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9,22 9,12 15,12 15,22"></polyline></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Total Students</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= $total_students  ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-info"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Total Commission</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">Rs <span class="counter-value" data-target="<?= $grand_total_commission ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign text-success"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-lg-4 col-xl-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Balance Amount</p>
                                <h2 class="mt-4 ff-secondary fw-semibold">Rs <span class="counter-value" data-target="<?= $grand_total_balance ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-warning-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-credit-card text-warning"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card p-3 overflow-auto">
            <ul class="nav nav-tabs nav-tabs-custom nav-success mb-3" role="tablist">
                <li class="nav-item">
                    <a class="nav-link py-3 All <?= !isset($_GET['commission_status']) ? 'active' : '' ?>" 
                       id="All" href="<?= base_url('app/fee/university_fee_commission') ?>" role="tab" aria-selected="true">
                        All
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 New <?= (isset($_GET['commission_status']) && $_GET['commission_status'] == '1') ? 'active' : '' ?>"  
                       id="New" href="<?= base_url('app/fee/university_fee_commission?commission_status=1') ?>">
                        With Commission
                        <span class="badge bg-success align-middle ms-1">
                             <?= $added_count ?>
                        </span>
                    </a>
                </li>
            
                <li class="nav-item">
                    <a class="nav-link py-3 Pending <?= (isset($_GET['commission_status']) && $_GET['commission_status'] == '0') ? 'active' : '' ?>"  
                       id="Pending" href="<?= base_url('app/fee/university_fee_commission?commission_status=0') ?>">
                        Pending Commission
                        <span class="badge bg-danger align-middle ms-1">
                           <?= $not_added_count ?>
                        </span>
                    </a>
                </li>
            </ul>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>University Name</th>
                                <th>Total Students</th>
                                <th>Commission Added</th>
                                <th>Commission Pending</th>
                                <th>Total Commission</th>
                                <th>Commission Received</th>
                                <th>Balance Commission</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if (!empty($universities_data)) {
                                foreach ($universities_data as $key => $university) {
                                    ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td>
                                            <strong><?=$university['university_title']?></strong>
                                        </td>
                                        <td>
                                            <?=$university['total_students']?>
                                        </td>
                                        <td>
                                            <?=$university['commission_added_students']?>
                                        </td>
                                        <td>
                                            <?=$university['commission_pending_students']?>
                                        </td>
                                        <td><?= $university['total_commission_amount'] ? "Rs ". number_format($university['total_commission_amount']) : "-" ?></td>
                                        <td><?= $university['total_commission_received'] ? "Rs ". number_format($university['total_commission_received']) : "-" ?></td>
                                        <td><?= $university['total_balance_commission'] ? "Rs ". number_format($university['total_balance_commission']) : "-" ?></td>
                                        <td>
                                           <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="<?=base_url('app/fee/student_fee_commission?university_id='.$university['university_id'])?>"  class="dropdown-item">
                                                            <i class="ri-eye-line align-bottom me-2 text-muted" ></i> View Students
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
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

<script>
     $(document).ready(function() {
        $('.select2').select2(); 
    });

    function show_university_report(university_id) {
        // Implement university-specific commission report
        window.open('<?= base_url("app/reports/university_commission_report/") ?>' + university_id, '_blank');
    }

    function bulk_update_commission(university_id) {
        // Implement bulk commission update for university
        show_small_modal('<?=base_url('app/fee/bulk_update_university_commission/')?>' + university_id, 'Bulk Update Commission');
    }
</script>