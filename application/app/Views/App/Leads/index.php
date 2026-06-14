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
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?=$total_count?>">0</span></h2>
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

            <!-- Repeat the above div for each of the five cards -->
            <?php
                foreach($status_count as $count){
                    ?>
                    <div class="col-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0" style="font-size: 16px"><?=strtoupper($count['status_name'])?></p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?=$count['count']?>">0</span></h2>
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
                    </div><!-- end col -->
                <?php
                }
            ?>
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
                        <button class="btn btn-md btn-primary float-end"  onclick="show_ajax_modal('<?=base_url('app/leads/ajax_add/')?>', 'Add Leads')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                        <!--<button class="btn btn-md btn-success float-end me-2" onclick="show_small_modal('<?//=base_url('app/leads/ajax_bulk_upload/')?>', 'Bulk Upload')">-->
                        <!--    <i class="mdi mdi-cloud-upload-outline"></i>-->
                        <!--    Bulk Upload-->
                        <!--</button>-->
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="row">
                        <form method="get" action="">
                            <div class="row g-3">
                                <!--end col-->
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="from_date" class="form-label">From Date</label>
                                    <input type="date" name="from_date" class="form-control bg-light border-light"  value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>" >
                                </div>
    
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="to_date" class="form-label">To Date</label>
                                    <input type="date" name="to_date" class="form-control bg-light border-light"  value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>" >
                                </div>
                                <!--end col-->
                                <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="lead_status" class="form-label">Lead Status</label>
                                        <select class="form-control" name="lead_status" id="lead_status">
                                            <option value="0" <?= !isset($_GET['lead_status']) || $_GET['lead_status'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($lead_status as $status){ ?>
                                                <option value="<?=$status['id']?>" <?= isset($_GET['lead_status']) && $_GET['lead_status'] == $status['id'] ? 'selected' : '' ?> ><?=$status['title']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <!--end col-->
    
                                <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="lead_source" class="form-label">Lead Source</label>
                                        <select class="form-control" name="lead_source" id="lead_source">
                                            <option value="0" <?= !isset($_GET['lead_source']) || $_GET['lead_source'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($lead_source as $source){ ?>
                                                <option value="<?=$source['id']?>" <?= isset($_GET['lead_source']) && $_GET['lead_source'] == $source['id'] ? 'selected' : '' ?> ><?=$source['title']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <!--end col-->
                                
                                <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="country_id" class="form-label">Country</label>
                                        <select class="form-control" name="country_id" id="country_id">
                                            <option value="0" <?= !isset($_GET['country_id']) || $_GET['country_id'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($countrys as $country){ ?>
                                                <option value="<?=$country['id']?>" <?= isset($_GET['country_id']) && $_GET['country_id'] == $country['id'] ? 'selected' : '' ?> ><?=$country['title']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <!--end col-->
                                
                                 <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="course_id" class="form-label">Course</label>
                                        <select class="form-control" name="course_id" id="course_id">
                                            <option value="0" <?= !isset($_GET['course_id']) || $_GET['course_id'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($course_list as $course){ ?>
                                                <option value="<?=$course['id']?>" <?= isset($_GET['course_id']) && $_GET['course_id'] == $course['id'] ? 'selected' : '' ?> ><?=$course['title']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <!--end col-->
                                
                                <?php if(is_admin()){ ?>
                                    <div class="col-xxl-2 col-sm-4">
                                        <div class="input-light">
                                            <label for="telecaller_id" class="form-label">Tele Callers</label>
                                            <select class="form-control" name="telecaller_id" id="telecaller_id">
                                                <option value="0" <?= !isset($_GET['telecaller_id']) || $_GET['telecaller_id'] == 0 ? 'selected' : '' ?> >All</option>
                                                <?php foreach($telecallers as $telecaller){ ?>
                                                    <option value="<?=$telecaller['id']?>" <?= isset($_GET['telecaller_id']) && $_GET['telecaller_id'] == $telecaller['id'] ? 'selected' : '' ?> ><?=$telecaller['name']?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                <?php } ?>                                
                                <!--end col-->
    
                                <div class="col-xxl-1 col-sm-4 pt-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-xxl-1 col-sm-4 pt-1">
                                    <a href="<?= base_url('app/leads/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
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
                            <th>Created On</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Lead Source</th>
                            <th>Lead Status</th>
                            <?php if(is_admin()){ ?>
                                <th>Assigned to</th>
                            <?php } ?>
                            <th>Follow Up Date</th>
                            <th>E-mail</th>
                            <th>Gender</th>
                            <!--<th>Class</th>-->
                            <!--<th>Syllabus</th>-->
                            <!--<th>Age</th>-->
                            <th>Qualification</th>
                            <th>Address</th>
                            <!--<th>Place</th>-->
                            <th>Country</th>
                            <th>Course</th>
                            <th>Remarks</th>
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
                                        <td><?=date('d-m-Y', strtotime($list_item['created_at']))?></td>
                                        <td>
                                            <a href="javascript::void()" style="text-decoration: underline;"  onclick="show_large_modal('<?=base_url('app/leads/ajax_lead_history/'.$list_item['id'])?>', 'Lead History')">
                                                <strong><?=$list_item['title']?></strong>
                                            </a>
                                        </td>
                                        <td><?='+'.$list_item['code'].' '.$list_item['phone']?></td>
                                        <td>
                                            <?= isset($lead_source_list[(int)$list_item['lead_source_id']]) ? $lead_source_list[(int)$list_item['lead_source_id']] : '' ?>

                                        </td>
                                        <td><?= $lead_status_list[$list_item['lead_status_id']] ?? '' ?> <?php if(is_admin() || is_telecallers() || is_institutions()) { ?>
                                                <a href="javascript::void()" class="btn btn-sm btn-primary" onclick="show_small_modal('<?=base_url('app/leads/ajax_lead_status/'.$list_item['id'])?>', 'Update Lead Status ')">
                                                    <i class="ri-pencil-fill"></i>
                                                </a>
                                            <?php }?>
                                            </td>
                                        <?php if(is_admin()){ ?>
                                            <td><?= $telecaller_list[$list_item['telecaller_id']] ?? '' ?><?php if($list_item['telecaller_id'] <= 0){?>
                                                        <a href="javascript::void()" class="btn btn-sm w-100 btn-info me-1" onclick="show_small_modal('<?=base_url('app/leads/ajax_assign_telecaller/'.$list_item['id'])?>', 'Assign To Telecaller')">
                                                            Assign Telecaller
                                                        </a>
                                                    <?php } ?></td>
                                            <?php } ?>
                                        <td><?= $list_item['followup_date'] ? date('d-m-Y', strtotime($list_item['followup_date'])) : '' ?></td>
                                        <td><?=$list_item['email']?></td>
                                        <td><?=$list_item['gender']?></td>
                                        <!--<td><//?=strtoupper($list_item['class'])?></td>-->
                                        <!--<td><//?=strtoupper($list_item['syllabus'])?></td>-->
                                        <!--<td><?//=$list_item['age']?></td>-->
                                        <td><?=$list_item['qualification']?></td>
                                        <td><?=$list_item['address']?></td>
                                        <!--<td><//?=$list_item['place']?></td>-->
                                        <td><?= $country_name[$list_item['country_id']] ?? '' ?></td>
                                        <td><?= $course_name[$list_item['course_id']] ?? '' ?></td>
                                        <td><?=$list_item['remarks']?></td>
                                        
                                        <td>
                                            
                                            <!--<a href="javascript::void()" class="btn btn-sm btn-dark" onclick="show_large_modal('<?//=base_url('app/leads/ajax_view/'.$list_item['id'])?>', 'View Lead Details ')">-->
                                            <!--    <i class="ri-eye-fill"></i>-->
                                            <!--</a>-->
                                            <a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?=base_url('app/leads/ajax_edit/'.$list_item['id'])?>', 'Update Lead')">
                                                <i class="ri-pencil-fill"></i>
                                            </a>
                                            
                                            
                                            
                                            <?php if(is_admin()) { ?>
                                                <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/leads/delete/'.$list_item['id'])?>')">
                                                    <i class="ri-delete-bin-fill"></i>
                                                </a>
                                            <?php } ?>
                                            
                                            
                                            <?php if(is_admin()) { ?>
                                                                                             
                                                <div class="d-flex my-1">
                                                    
                                                    
                                                    <?php if($list_item['is_verified'] == 0){?>
                                                        <a href="javascript::void()" class="btn btn-sm w-100 btn-primary me-1" onclick="show_ajax_modal('<?=base_url('app/leads/ajax_verify_lead/'.$list_item['id'])?>', 'Verify Lead')">
                                                            Verify
                                                        </a>
                                                    <?php } ?>
                                                </div>
                                            <?php } ?>
                                            <div class="d-flex">
                                                <a href="javascript::void()" class="btn btn-sm w-100 btn-success" onclick="show_ajax_modal('<?=base_url('app/leads/ajax_convert_lead_to_student/'.$list_item['id'])?>', 'Convert Lead To Student')">
                                                    Approve/ Convert
                                                </a>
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

