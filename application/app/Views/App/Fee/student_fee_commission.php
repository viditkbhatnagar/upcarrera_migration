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
                                                        echo "<option value='".$key."'>".$universty."</option>";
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
                                    <a href="<?= base_url('app/fee/student_fee_commission') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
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
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Commission added</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= $commission_added ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-success-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-success"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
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
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">Pending</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= $commission_pending ?? 0?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-danger-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-danger"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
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
                       id="All" href="<?= base_url('app/fee/student_fee_commission') ?>" role="tab" aria-selected="true">
                        All
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-3 New <?= (isset($_GET['commission_status']) && $_GET['commission_status'] == '1') ? 'active' : '' ?>"  
                       id="New" href="<?= base_url('app/fee/student_fee_commission?commission_status=1') ?>">
                        Added
                        <span class="badge bg-danger align-middle ms-1">
                             <?= $added_count ?>
                        </span>
                    </a>
                </li>
            
                <li class="nav-item">
                    <a class="nav-link py-3 Pending <?= (isset($_GET['commission_status']) && $_GET['commission_status'] == '0') ? 'active' : '' ?>"  
                       id="Pending" href="<?= base_url('app/fee/student_fee_commission?commission_status=0') ?>">
                        Not Added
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
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>University</th>
                                <th>Course</th>
                                <th>Total Commission</th>
                                <th>Commission Received</th>
                                <th>Balance Commission</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if (!empty($students)) {
                                foreach ($students as $key => $student) {
                                    ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?=$student['student_id']?></td>
                                        <td><?=$student['student_name']?></td>
                                        <td><?=$student['university_title']?></td>
                                        <td><?=$student['course_title']?></td>
                                        <td><?=$student['upcarrera_commission'] ? "Rs ". $student['upcarrera_commission'] : "-" ?></td>
                                        <td><?= $student['commission_received'] ? "Rs ". $student['commission_received'] : "-" ?></td>
                                        <td><?= $student['balance_commission'] ? "Rs ". $student['balance_commission'] : "-" ?></td>
                                        <td>
                                           <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="javascript::void()"  class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/fee/ajax_edit_commission/'.$student['user_id'])?>', 'Update commission')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="<?=base_url('app/fee/list_commission_plan/'.$student['user_id'])?>"  class="dropdown-item edit-item-btn" >
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Commission plan
                                                        </a>
                                                    </li>
                                                    <!--<li>-->
                                                    <!--    <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('</?=base_url('app/students/delete/'.$student['user_id'])?>')">-->
                                                    <!--        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete-->
                                                    <!--    </a>-->
                                                    <!--</li>-->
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
</script>