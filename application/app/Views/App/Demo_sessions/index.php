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
                         <button class="btn btn-md btn-primary float-end "
                                onclick="show_ajax_modal('<?=base_url('app/demo_sessions/ajax_add/')?>', 'Add Demo Sessions')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                        <!-- <button class="btn btn-md btn-primary float-end "-->
                        <!--        onclick="show_ajax_modal('<?//=base_url('app/demo_sessions/ajax_add_multiple/')?>', 'Add Demo Sessions')">-->
                        <!--    <i class="mdi mdi-plus"></i>-->
                        <!--    Create <?//=$page_title ?? ''?> 2-->
                        <!--</button>-->
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                       <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Session No.</th>
                                <th>Session Title</th>
                                <th>Lead Name</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Meeting Link</th>
                                <th>Scheduled Date</th>
                                <th>From Time</th>
                                <th>To Time</th>
                                <th>Teacher Status</th>
                                <th>Teacher Remarks</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            if (isset($session_details)){
                                foreach ($session_details as $key => $session_detail){ 
                                    ?>
                        
                            <tr>
                                <td><?=$key + 1?></td>
                                <td><?= $session_detail['session_no'] ?? '' ?></td>
                                <td><?= $session_detail['session_title'] ?? '' ?></td>
                                <td><?= isset($lead_name[$session_detail['lead_id']]) ? ucfirst($lead_name[$session_detail['lead_id']]) : 'No Lead Assigned' ?></td>
                                <td><?= isset($subject_name[$session_detail['subject_id']]) ? ucfirst($subject_name[$session_detail['subject_id']]) : '' ?></td>
                                <td><?= isset($user_name[$session_detail['teacher_id']]) ? ucfirst($user_name[$session_detail['teacher_id']]) : '' ?></td>
                                <td><?= $session_detail['meeting_link'] ?? '' ?></td>
                                <td><?= $session_detail['scheduled_date'] ?? '' ?></td>
                                <td><?= $session_detail['from_time'] ?? '' ?></td>
                                <td><?= $session_detail['to_time'] ?? '' ?></td>
                                <td><?= $session_detail['teacher_status'] == 1 ? 'Completed' : 'Pending' ?></td>
                                <td><?= $session_detail['teacher_remarks'] ?? '' ?></td>
                                <td> 
                                    <a href="javascript:void(0);" class="btn btn-sm btn-success" onclick="show_small_modal('<?=base_url('app/demo_sessions/ajax_share/'.$session_detail['id'])?>', 'Share Meeting Link')"><i class="ri-send-plane-fill"></i> Share</a>
                                    <!--<a href="javascript::void()" class="btn btn-sm btn-warning" onclick="show_ajax_modal('<?//=base_url('app/demo_sessions/ajax_edit/'.$session_detail['id'])?>', 'Update Demo Session')">-->
                                    <!--    <i class="ri-pencil-fill"></i> Edit-->
                                    <!--</a>-->

                                    <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/demo_sessions/delete/'.$session_detail['id'])?>')">
                                        <i class="ri-delete-bin-fill"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php } } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->

