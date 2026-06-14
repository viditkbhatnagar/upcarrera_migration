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
                        
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                       <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Subject</th>
                                <th>Requested On</th>
                                <th>Status</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
 
                        <tbody>
                            <?php
                            if (isset($session_requests)){
                                foreach ($session_requests as $key => $request){ 
                                    ?>
                        
                            <tr>
                                <td><?=$key + 1?></td>
                                <td><?= isset($user_name[$request['student_id']]) ? ucfirst($user_name[$request['student_id']]) : ''  ?></td>
                                <td><?= isset($course_name[$request['course_id']]) ? ucfirst($course_name[$request['course_id']]) : ''; ?></td>
                                <td><?= isset($subject_name[$request['subject_id']]) ? $subject_name[$request['subject_id']] : '' ?></td>
                                <td><?= $request['created_at'] ? date('d-m-Y h:i A', strtotime($request['created_at'])) : '' ?></td>
                                <td><?= $request['status'] == 1 ? 'Approved' : 'Pending' ?></td>
                                <td>
                                    <a href="javascript::void()" class="btn btn-sm btn-success" onclick="show_ajax_modal('<?=base_url('app/session_request/ajax_approve/'.$request['id'])?>','Aprove Request')">
                                        <i class="ri-check-fill"></i> Aprove
                                    </a>
                                    <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/session_request/delete/'.$request['id'])?>')">
                                        <i class="ri-delete-bin-fill"></i> Remove
                                    </a>
                                    
                                </td>
                            </tr>
                            <?php } ?>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->

