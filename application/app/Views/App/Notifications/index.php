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
                        <button class="btn btn-primary float-end"
                                onclick="show_small_modal('<?=base_url('app/notifications/ajax_add')?>', 'Add <?=$page_title ?? ''?>')">
                            <i class="mdi mdi-plus"></i>
                            Add <?=$page_title ?? ''?>
                        </button>
                    </div>
                </div>


            </div>
            <div class="card-body table-responsive">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" >
                    <thead>
                        <tr>
                            <th>#</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Role</th>
                                <th>User</th>
                                <th>Date</th>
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
                                    <td><?=$list_item['title'] ?></td>
                                    <td><?=$list_item['description'] ?></td>
                                    <td><?=$list_item['role'] ?></td>
                                    <td><?=$list_item['user_name'] ?></td>
                                    <td><?=$list_item['created_at'] ? date('d-m-Y h:i A', strtotime($list_item['created_at'])) : '' ?></td>
                                <td>
                                    <!--<a href="javascript::void()" class="btn btn-success btn-sm" onclick="show_small_modal('<?//=base_url('app/notifications/ajax_edit/'.$list_item['id'])?>', 'Update Notification')">-->
                                        <!--<i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit-->
                                    <!--</a>-->
                                    <a class="btn btn-danger btn-sm" onclick="delete_modal('<?=base_url('app/notifications/delete/'.$list_item['id'])?>')">
                                        <i class="ri-delete-bin-fill align-bottom me-2"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php } } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div><!--end row-->





