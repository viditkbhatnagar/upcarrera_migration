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
                    <div class="col-4">
                        <button class="btn btn-md btn-primary float-end"  onclick="show_ajax_modal('<?=base_url('app/sales/add')?>', 'Add Sales Team')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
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
                            <th>Leader</th>
                            <th>Members</th>
                            <th>University</th>
                            <th>Course</th>
                            <th>Status</th>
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
                                        <td>
                                            <?php 
                                                foreach($consultants as $key=>$consultant)
                                                if($key == $list_item['leader']){
                                                    echo $consultant;
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <ul>
                                                <?php 
                                                foreach(json_decode($list_item['members']) as $member)
                                                {
                                                    echo "<li>".$consultants[$member]."</li>";
                                                }   
                                                ?>
                                            </ul>
                                        </td>
                                        <td>
                                            <?php 
                                                foreach($universities as $key=>$university)
                                                if($key == $list_item['university_id']){
                                                    echo $university;
                                                }
                                            ?>
                                        </td>
                                        <td>
                                            <?php 
                                                foreach($courses as $key=>$course)
                                                if($key == $list_item['course_id']){
                                                    echo $course;
                                                }
                                            ?>
                                        </td>
                                        <td><?= $list_item['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>
                                        <td>
                                            <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="javascript:void(0)" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/sales/view/'.$list_item['id'])?>', 'View Sales Team')">
                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?=base_url('app/sales/edit/'.$list_item['id'])?>', 'Update Sales Team')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                        </a>
                                                    </li>
                                                    <!--<li>-->
                                                    <!--    <a href="javascript:void(0)" class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/sales/edit_password/'.$list_item['id'])?>','Edit Username and Password')">-->
                                                    <!--        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Change Username/Password-->
                                                    <!--    </a>-->
                                                    <!--</li>-->
                                                    <li>
                                                        <a href="javascript:void(0)" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/sales/delete/'.$list_item['id'])?>')">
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
</div><!--end row-->

