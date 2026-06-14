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
                    <!--end col-->
                     <?php
                            if(isset($_GET['from_date'])){
                                
                              $from_date   = $_GET['from_date']; 
                              
                            }else{
                              
                              $from_date = "";  
                                
                            }
                            if(isset($_GET['to_date'])){
                                
                              $to_date   = $_GET['to_date'];
                              
                            }else{
                               $to_date = ""; 
                            }
                        ?>
                    <div class="col-xxl-2 col-sm-4">
                        <label for="from_date" class="form-label">From Date</label>
                        <input type="date" name="from_date" class="form-control bg-light border-light" value="<?= $from_date ?>" required>
                    </div>

                    <div class="col-xxl-2 col-sm-4">
                        <label for="to_date" class="form-label">To Date</label>
                        <input type="date" name="to_date" class="form-control bg-light border-light" value="<?= $to_date ?>" required>
                    </div>
                    <!--end col-->
                    <?php if(get_user_id() == 1){ ?>
                    <div class="col-xxl-2 col-sm-4">
                        <div class="input-light">
                            <label for="lead_status" class="form-label">Admission Status</label>
                            <select class="form-control" name="candidate_status" id="lead_status">
                                <option value="0" selected>All</option>
                                <?php 
                                
                                    if(isset($_GET['candidate_status'])){
                                        $candidate_status_id   = $_GET['candidate_status'];
                                    }else{
                                        $candidate_status_id = "";
                                    }
                                   
                                   
                                   foreach($candidate_status as $status){ 
                                     $select = $status['id']==$candidate_status_id ? 'selected' : ''; ?>
                                    <option value="<?=$status['id']?>" <?=$select?>><?=$status['title']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <?php } ?>
                    <!--end col-->
                    
                    <?php if(get_user_id() == 1){ ?>
                    <div class="col-xxl-2 col-sm-4">
                        <div class="input-light">
                            <label for="lead_source" class="form-label">Country</label>
                            <select class="form-control" name="country" id="lead_source">
                                <option value="0" selected>All</option>
                                <?php 
                                
                                if(isset($_GET['country'])){
                                        $selected_Country_id   = $_GET['country'];
                                    }else{
                                        $selected_Country_id = "";
                                    }
                                   
                                
                                
                                foreach($countrys as $country){ 
                                   $select = $country['id']==$selected_Country_id ? 'selected' : ''; ?>
                                   <option value="<?=$country['id']?>" <?=$select?>><?=$country['title']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <?php } ?>
                    <!--end col-->
                    
                    <?php if(get_user_id() == 1){ ?>
                    <div class="col-xxl-2 col-sm-4">
                        <div class="input-light">
                            <label for="lead_source" class="form-label">University</label>
                            <select class="form-control" name="university" id="lead_source">
                                <option value="0" selected>All</option>
                                <?php
                                
                                 if(isset($_GET['university'])){
                                        $selected_university_id   = $_GET['university'];
                                    }else{
                                        $selected_university_id = "";
                                    }

                                foreach($universitys as $university){ 
                                 $select = $university['id']==$selected_university_id ? 'selected' : ''; ?>
                                    <option value="<?=$university['id']?>" <?=$select?>><?=$university['title']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <?php } ?>
                    <!--end col-->
                    
                    <?php if(get_user_id() == 1){ ?>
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
                    <?php } ?>
                    <!--end col-->
                    
                    
                     <div class="col-xxl-2 col-sm-4">
                        <div class="input-light">
                            <label for="telecaller_id" class="form-label">Tele Callers</label>
                            <select class="form-control" name="telecaller_id" id="telecaller_id">
                                <option value="0" <?= !isset($_GET['telecaller_id']) || $_GET['telecaller_id'] == 0 ? 'selected' : '' ?> >All</option>
                                <?php foreach($telecaller as $tele){ ?>
                                    <option value="<?=$tele['id']?>" <?= isset($_GET['telecaller_id']) && $_GET['telecaller_id'] == $tele['id'] ? 'selected' : '' ?> ><?=$tele['name']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <!--end col-->
                    
                    

                    <div class="col-xxl-1 col-sm-4 ">
                        <button type="submit" class="btn btn-primary w-100 mt-4">
                            <i class="ri-equalizer-fill me-1 align-bottom"></i> Filters
                        </button>
                    </div>
                    <!--end col-->
                </div>
                <!--end row-->
            </form>
        </div><!-- end row -->
    </div><!-- end card-body -->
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
                                onclick="show_ajax_modal('<?=base_url('app/candidates/ajax_add/')?>', 'Add Admission List')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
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
                            <th>E-mail</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Qualification</th>
                            <th>Address</th>
                            <th>Place</th>
                            <th>Follow Up Date</th>
                            <th>Country</th>
                            <th>Lead Source</th>
                            <th>Admission Status</th>
                            <th>Telecaller</th>
                            <th>Course Interested</th>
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
                                        <td><strong><?=$list_item['title']?></strong></td>
                                        <td><?='+'.$list_item['code'].' '.$list_item['phone']?></td>
                                        <td><?=$list_item['email']?></td>
                                        <td><?=$list_item['gender']?></td>
                                        <td><?=$list_item['age']?></td>
                                        <td><?=$list_item['qualification']?></td>
                                        <td><?=$list_item['address']?></td>
                                        <td><?=$list_item['place']?></td>
                                        <td><?= $list_item['followup_date'] ? date('d-m-Y', strtotime($list_item['followup_date'])) : '' ?></td>
                                        <td><?= $country_name[$list_item['country_id']] ?? '' ?></td>
                                        <td><?= $lead_source_list[$list_item['lead_source_id']] ?? '' ?></td>
                                        <td><?= $candidate_status_list[$list_item['candidate_status_id']] ?? '' ?></td>
                                        <td><?= $telcaller_list[$list_item['telecaller_id']] ?? '' ?></td>
                                        <td><?= $course_name[$list_item['course_id']] ?? '' ?></td>

                                        <td>
                                            
                                           
                                            <a href="<?=base_url('app/upload_document/index/'.$list_item['id'])?>" class="btn btn-sm btn-outline-primary" >
                                                <i class="ri-upload-fill"></i> Upload Documents
                                            </a>
                                            <a href="javascript::void()" class="btn btn-sm btn-outline-primary" onclick="show_small_modal('<?=base_url('app/candidates/ajax_candidate_status/'.$list_item['id'])?>', ' Update Admissions Status ')">
                                                <i class="ri-pencil-fill"></i> Status
                                            </a>
                                             <a href="<?=base_url('app/invoice/canditate/'.$list_item['id'])?>" class="btn btn-sm btn-outline-primary" >
                                                <i class="ri-file-fill"></i> Invoice
                                            </a>
                                             <a href="javascript::void()" class="btn btn-sm btn-dark" onclick="show_large_modal('<?=base_url('app/candidates/ajax_view/'.$list_item['id'])?>', 'View Admissions Details ')">
                                                <i class="ri-eye-fill"></i>
                                            </a>
                                            <a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?=base_url('app/candidates/ajax_edit/'.$list_item['id'])?>', 'Update Lead')">
                                                <i class="ri-pencil-fill"></i>
                                            </a>

                                            <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/candidates/delete/'.$list_item['id'])?>')">
                                                <i class="ri-delete-bin-fill"></i>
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

