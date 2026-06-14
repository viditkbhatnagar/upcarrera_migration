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
            <div class="col-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= count($list_items); ?>">0</span></h2>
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
                                    <label for="search_key" class="form-label">Team name</label>
                                    <input class="form-control" name="search_key" value="<?= (isset($_GET['search_key'])) ? $_GET['search_key'] : ''?>" placeholder="Search by team name">
                                </div>
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="consultant_id" class="form-label">Leader</label>
                                    <select class="form-control" name="consultant_id" id="consultant_id">
                                        <option value="">Select University</option>
                                        <?php foreach($consultants as $key=>$consultant){ ?>
                                            <option value="<?=$key?>" <?= (isset($_GET['consultant_id']) && $_GET['consultant_id'] == $key) ? 'selected' : ''?>><?=$consultant?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="university_id" class="form-label">University</label>
                                    <select class="form-control" name="university_id" id="university_id">
                                        <option value="">Select University</option>
                                        <?php foreach($universities as $key=>$university){ ?>
                                            <option value="<?=$key?>" <?= (isset($_GET['university_id']) && $_GET['university_id'] == $key) ? 'selected' : ''?>><?=$university?></option>
                                        <?php } ?>
                                    </select>
                                </div>
    
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="course_id" class="form-label">Course</label>
                                    <select class="form-control" name="course_id" id="course_id">
                                        <option value="">Select course</option>
                                        <?php foreach($courses as $key=>$course){ ?>
                                            <option value="<?=$key?>" <?= (isset($_GET['course_id']) && $_GET['course_id'] == $key) ? 'selected' : ''?>><?=$course?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                
                                <div class="col-xxl-1 col-sm-4 pt-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-xxl-1 col-sm-4 pt-1">
                                    <a href="<?= base_url('app/sales/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </form>
                    </div><!-- end row -->
                </div><!-- end card-body -->
            </div>
          
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Team Name</th>
                            <th>Total Revenue</th>
                            <th>Team Success</th>
                            <th style="width: 120px;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                         <?php
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){ 
                                    ?>
                                    <tr>
                                        <td><?=$key + 1?></td>
                                        <td><?=$list_item['name']?></td>
                                        <td>RS <?=$list_item['total_amount']?></td>
                                        <td><?=$list_item['success_percetange']?>%</td>
                                        <td>
                                            
                                             <a href="javascript::void()" class="btn btn-sm btn-success" onclick="show_ajax_modal('<?=base_url('app/sales/view/'.$list_item['id'])?>', 'View Sales Team')">
                                                <i class="ri-eye-fill m-1"></i>View
                                            </a>
                                            
                                            <a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?=base_url('app/sales/edit/'.$list_item['id'])?>', 'Update Sales Team')">
                                                <i class="ri-pencil-fill m-1"></i>Edit
                                            </a>
                                            
                                            <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/sales/delete/'.$list_item['id'])?>')">
                                                <i class="ri-delete-bin-fill m-1"></i>Delete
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
    </div>
</div><!--end row-->

