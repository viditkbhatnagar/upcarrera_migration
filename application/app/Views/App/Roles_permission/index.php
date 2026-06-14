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

<style>
    .nav-pills .nav-link{
        background-color : #00694363;
    }
    .nav-pills button{
        color : black;
    }
    .nav-pills .nav-link.active {
        background-color: #006943;
        color: white; 
    }
    .nav-pills .nav-link:hover{
        color : white;
        background-color : #006943;
    }
</style>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-header">
                <ul class="nav nav-pills custom-nav d-flex justify-content-between align-items-center mb-3" role="tablist">
                    <!--<li class="nav-item d-flex align-items-center" role="presentation">-->
                    <!--    <button class="nav-link rounded-pill border active" data-progressbar="custom-progress-bar" id="pills-super-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-super-admin" type="button" role="tab" aria-controls="pills-super-admin" aria-selected="true">Super Admin</button>-->
                    <!--</li>-->
                    <!--<li class="nav-item d-flex align-items-center" role="presentation">-->
                    <!--    <button class="nav-link rounded-pill border" data-progressbar="custom-progress-bar" id="pills-consultant-tab" data-bs-toggle="pill" data-bs-target="#pills-consultant" type="button" role="tab" aria-controls="pills-consultant" aria-selected="false">Consultant</button>-->
                    <!--</li>-->
                    <!--<li class="nav-item d-flex align-items-center" role="presentation">-->
                    <!--    <button class="nav-link rounded-pill border" data-progressbar="custom-progress-bar" id="pills-admin-tab" data-bs-toggle="pill" data-bs-target="#pills-admin" type="button" role="tab" aria-controls="pills-admin" aria-selected="false">Admin</button>-->
                    <!--</li>-->
                    <!--<li class="nav-item d-flex align-items-center" role="presentation">-->
                    <!--    <button class="nav-link rounded-pill border" data-progressbar="custom-progress-bar" id="pills-client-tab" data-bs-toggle="pill" data-bs-target="#pills-client" type="button" role="tab" aria-controls="pills-client" aria-selected="false">Client</button>-->
                    <!--</li>-->
                    
                    <li class="nav-item d-flex align-items-center" role="presentation">
                        <button class="nav-link rounded-pill border active"
                            data-role_id="1"
                            data-progressbar="custom-progress-bar"
                            id="pills-super-admin-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-super-admin"
                            type="button"
                            role="tab"
                            aria-controls="pills-super-admin"
                            aria-selected="true">Super Admin</button>
                    </li>
                    <li class="nav-item d-flex align-items-center" role="presentation">
                        <button class="nav-link rounded-pill border"
                            data-role_id="6"
                            data-progressbar="custom-progress-bar"
                            id="pills-consultant-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-consultant"
                            type="button"
                            role="tab"
                            aria-controls="pills-consultant"
                            aria-selected="false">Consultant</button>
                    </li>
                    <li class="nav-item d-flex align-items-center" role="presentation">
                        <button class="nav-link rounded-pill border"
                            data-role_id="7"
                            data-progressbar="custom-progress-bar"
                            id="pills-admin-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-admin"
                            type="button"
                            role="tab"
                            aria-controls="pills-admin"
                            aria-selected="false">Admin</button>
                    </li>
                    <li class="nav-item d-flex align-items-center" role="presentation">
                        <button class="nav-link rounded-pill border"
                            data-role_id="8"
                            data-progressbar="custom-progress-bar"
                            id="pills-client-tab"
                            data-bs-toggle="pill"
                            data-bs-target="#pills-client"
                            type="button"
                            role="tab"
                            aria-controls="pills-client"
                            aria-selected="false">Client</button>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                   
                    <div class="tab-pane fade show active" id="pills-super-admin" role="tabpanel" aria-labelledby="pills-super-admin-tab">
                       
                        <h5>Assign Permissions for Super Admin</h5>
                        
                        <form class="assignPermissionsForm" action="">
                            <input type="hidden" name="role_id" value="1">
                            <div class="mt-3">
                                <?= $this->include('App/Roles_permission/permission_list'); ?>
                            </div>
                            
                            <div class="p-2">
                                <button id="superadminPermissionSubmit" class="btn btn-success float-end btn-save" type="submit">
                                    <i class="ri-check-fill"></i> Save
                                </button>
                            </div>
                        </form>
                        
                    </div>
                    <!-- end tab pane -->
                     
                    <div class="tab-pane fade" id="pills-consultant" role="tabpanel" aria-labelledby="pills-consultant-tab">
                        
                        <h5>Assign Permissions for Consultant</h5>
                        
                        <form class="assignPermissionsForm" action="">
                            <input type="hidden" name="role_id" value="6">
                            <div class="mt-3">
                                <?= $this->include('App/Roles_permission/permission_list'); ?>
                            </div>
                            
                            <div class="p-2">
                                <button id="consultantPermissionSubmit" class="btn btn-success float-end btn-save" type="submit">
                                    <i class="ri-check-fill"></i> Save
                                </button>
                            </div>
                        </form>
                        
                    </div>
                     <!-- end tab pane -->
                     
                    <div class="tab-pane fade" id="pills-admin" role="tabpanel" aria-labelledby="pills-admin-tab">
                       
                        <h5>Assign Permissions for Admin</h5>
                        
                        <form class="assignPermissionsForm" action="">
                            <input type="hidden" name="role_id" value="7">
                            <div class="mt-3">
                                <?= $this->include('App/Roles_permission/permission_list'); ?>
                            </div>
                            
                            <div class="p-2">
                                <button id="adminPermissionSubmit" class="btn btn-success float-end btn-save" type="submit">
                                    <i class="ri-check-fill"></i> Save
                                </button>
                            </div>
                        </form>
                        
                    </div>
                    <!-- end tab pane -->

                    <div class="tab-pane fade" id="pills-client" role="tabpanel" aria-labelledby="pills-client-tab">
                        
                        <h5>Assign Permissions for Client</h5>
                        
                        <form class="assignPermissionsForm" action="">
                            <input type="hidden" name="role_id" value="8">
                            <div class="mt-3">
                                <?= $this->include('App/Roles_permission/permission_list'); ?>
                            </div>
                            
                            <div class="p-2">
                                <button id="clientPermissionSubmit" class="btn btn-success float-end btn-save" type="submit">
                                    <i class="ri-check-fill"></i> Save
                                </button>
                            </div>
                        </form>
                        
                    </div>
                    <!-- end tab pane -->
                    
                </div>
                <!-- end tab content -->
            </div>
            <!-- end card body -->
        </div>
        <!-- end card -->
    </div>
    <!-- end col -->
</div>
<!-- end row -->

<script>

    $('#superadminPermissionSubmit, #adminPermissionSubmit, #clientPermissionSubmit, #consultantPermissionSubmit').on('click', function(e) {
        e.preventDefault();
    
        var form = $(this).closest('form');
        var formData = new FormData(form[0]);
        
        formData.delete('permissions[]');
    
        // Append only checked permissions within this form
        form.find('.permission-checkbox').each(function() {
            if ($(this).is(':checked')) {
                formData.append('permissions[]', $(this).val());
            }
        });
    
        $.ajax({
            url: '<?= base_url('app/Roles_permission/add') ?>',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: "success",
                    title: "Success!",
                    text: response.status
                });
            },
            error: function(err) {
                console.error(err);
            }
        });
    });

</script>

<script>

    $(document).ready(function() {

        function loadPermissions(roleId, targetTabId) {
            const url = "<?= base_url('app/Roles_permission/get_permissions_by_role') ?>/" + roleId;
        
            $.ajax({
                url: url,
                type: "GET",
                success: function(response) {
                    $(targetTabId).find('.mt-3').html(response);
                },
                error: function(xhr) {
                    console.error("AJAX Error:", xhr.responseText);
                }
            });
        }

        // On tab button click
        $('.nav-link').on('click', function() {
            const roleId = $(this).data('role_id');
            const tabId = $(this).data('bs-target');
            loadPermissions(roleId, tabId);
        });

    });
</script>


<div class="row d-none">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-md btn-primary float-end"
                                onclick="show_small_modal('<?=base_url('app/Roles_permission/ajax_add/')?>', 'Assign Permission')">
                            <i class="mdi mdi-plus"></i>
                            Assign Permissions
                        </button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Role</th>
                        <th>Permission</th>
                    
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
                                    <td><?=$list_item['role_name']?></td>
                                    <td><?=$list_item['permission_name']?></td>
                                    <td>
                                        <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/Roles_permission/delete/'.$list_item['id'])?>')">
                                            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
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
</div><!--end row-->


