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
                                onclick="show_small_modal('<?=base_url('app/teams/ajax_add')?>', 'Add Teams')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                    </div>
                </div>


            </div>
            <div class="card-body">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle table-responsive" style="width:100%">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Team Lead</th>
                        <th>Team Members</th>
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
                                <td><?= $list_item['title'] ?></td>
                                <td><?= isset($team_lead_name[$list_item['team_lead_id']]) ? $team_lead_name[$list_item['team_lead_id']] : '' ?></td>
                                <td>
                                    <button class="btn btn-outline-primary mr-5 btn-sm"
                                            onclick="show_ajax_modal('<?=base_url('app/teams/ajax_team_members/'.$list_item['id'])?>', 'Academic Counselors')">
                                        <i class="ri-eye-fill align-bottom me-2 text-outline-info"></i> 
                                        View Academic Counselors
                                    </button>
                                </td>
                              
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a href="#" class="dropdown-item" onclick="show_small_modal('<?=base_url('app/teams/ajax_view/'.$list_item['id'])?>', 'View <?=$page_title ?? ''?>')"><i class="ri-eye-fill align-bottom me-2 text-muted"></i> View</a></li>
                                            <li><a href="#" class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/teams/ajax_edit/'.$list_item['id'])?>', 'Update <?=$page_title ?? ''?>')">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/teams/delete/'.$list_item['id'])?>')">
                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete  
                                                </a>
                                            </li>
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
</div><!--end row-->





