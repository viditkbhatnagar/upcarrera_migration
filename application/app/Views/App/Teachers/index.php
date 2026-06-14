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
                        <?php if(is_admin()){ ?>
                            <button class="btn btn-primary float-end"
                                    onclick="show_small_modal('<?=base_url('app/teachers/ajax_add/')?>', 'Add <?=$page_title ?? ''?>')">
                                <i class="mdi mdi-plus"></i>
                                Create <?=$page_title ?? ''?>
                            </button>
                        <?php } ?>
                    </div>
                </div>

                <div class="card-header">
                    <form method="get" action="">
                        <div class="row g-3">
                            <div class="col-xxl-6 col-sm-4">
                                <div class="input-light">
                                    <input class="form-control" name="search_key" value="<?=$_GET ? $_GET['search_key'] : ''?>" placeholder="Search by phone, name or email">
                                </div>
                            </div>
                            
                            <div class="col-xxl-3 col-sm-4">
                                <div class="d-flex">
                                    <button type="submit" class="btn btn-primary w-100 py-2 me-2">
                                        <i class="ri-search-fill align-bottom"></i> Search
                                    </button>
                                    <a href="<?= base_url('app/teachers/index') ?>" class="btn btn-danger w-100 py-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                            </div>
                            <!--end col-->
                            <!--end col-->
                        </div>
                    </form>
                </div>
            <div class="card-body">
                <div class="table-responsive">
                    
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <!--<th>Register Number</th>-->
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Username</th>
                            <!--<th>OTP</th>-->
                            <th>Course</th>
                            <th>Students</th>
                            <!--<th>Availability</th>-->
                            <!--<th>Google Meet Link</th>-->
                            <!--<th>Zoom Email</th>-->
                            <!--<th>Zoom ID</th>-->
                            <!--<th>Zoom Password</th>-->
                            <!--<th>Salary</th>-->
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                        ?>
                            <tr>
                                <td><?= ++$key ?></td>
                                <!--<td><?//= $list_item['register_number'] ?></td>-->
                                <td><?= $list_item['name'] ?></td>
                                <td><?='+'.$list_item['code'].' '.$list_item['phone']?></td>
                                <td><?= $list_item['email'] ?></td>
                                <td><?= $list_item['username'] ?></td>
                                <!--<td><?//= $list_item['otp'] ?></td>-->
                                <td>
                                    <a href="<?=base_url('app/teachers/assigned_subjects/'.$list_item['id']) ?>" class="btn btn-primary btn-sm">View Course</a>
                                </td>
                                <td>
                                    <a href="<?=base_url('app/teachers/teachers_student/'.$list_item['id']) ?>" class="btn btn-info btn-sm">View Students</a>
                                </td>
                                <!--<td>-->
                                <!--    <a href="<?//=base_url('app/teachers/teachers_schedules/'.$list_item['id']) ?>" class="btn btn-secondary btn-sm">View Availability</a>-->
                                <!--</td>-->
                                <!--<td><?//= $list_item['meeting_link'] ?></td>-->
                                <!--<td><?//= $list_item['zoom_email'] ?></td>-->
                                <!--<td><?//= $list_item['zoom_id'] ?></td>-->
                                <!--<td><?//= $list_item['zoom_password'] ?></td>-->
                                <!--<td ><?//= $list_item['salary'] ? '₹'.$list_item['salary'] : '' ?></td>-->
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i> 
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a href="javascript:void(0);" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/teachers/ajax_view/'.$list_item['id'])?>', 'View <?=$page_title ?? ''?>')"><i class="ri-eye-fill align-bottom me-2 text-muted" ></i> View</a></li>
                                            <li><a href="javascript:void(0);" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/teachers/ajax_reset_password/'.$list_item['id'])?>', 'Reset Password')"><i class="ri-lock-2-line align-bottom me-2 text-muted" ></i> Reset Password</a></li>
                                            <!--<li><a class="dropdown-item assign-item-btn" onclick="show_ajax_modal('<?//=base_url('app/teachers/ajax_assign_subject/'.$list_item['id'])?>', 'Assign Subject')"><i class="ri-user-add-line align-bottom me-2 text-muted" ></i> Assign Subject</a></li>-->
                                            <li><a href="javascript:void(0);" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?=base_url('app/teachers/ajax_edit/'.$list_item['id'])?>', 'Update <?=$page_title ?? ''?>')"><i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Edit</a></li>
                                                <!--<li><a href="javascript:void(0);" class="dropdown-item edit-item-btn" onclick="show_small_modal('<?//=base_url('app/teachers/ajax_add_zoom_email/'.$list_item['id'])?>', 'Update Zoom Email')"><i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Update Zoom Email</a></li>-->
                                            <?php if(is_admin()){ ?>
                                                <li>
                                                    <a href="javascript:void(0);" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/teachers/delete/'.$list_item['id'])?>')">
                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                    </a>
                                                </li>
                                            <?php } ?>
                                        </ul>
                                    </div>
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





