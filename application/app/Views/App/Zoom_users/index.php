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
                        <h5 class="card-title mb-0">Active Users</h5>
                    </div>
                    
                     <div class="col-4">
                        <button class="btn btn-md btn-primary float-end"
                                onclick="show_small_modal('<?=base_url('app/zoom_users/ajax_add/')?>', 'Add New User')">
                            <i class="mdi mdi-plus"></i>
                            Add New User
                        </button>
                    </div>
                   
                </div>


            </div>
            
          
            
            
            <div class="card-body">
                <div class="row p-2 mb-3">
                   <ul class="nav nav-pills nav-success mb-3 bg-light" role="tablist">
                        <li class="nav-item waves-effect waves-light" role="presentation">
                            <a class="nav-link active" data-bs-toggle="tab" href="#active-tab" role="tab" aria-selected="true">Active</a>
                        </li>
                        <li class="nav-item waves-effect waves-light" role="presentation">
                            <a class="nav-link" href="<?=base_url('app/zoom_users/pending')?>" role="tab" aria-selected="false">Pending</a>
                        </li>
                    </ul>
                </div>
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>PMI</th>
                        <th>Status</th>
                        <th>Created at</th>

                        
              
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
                                    <td><?=$list_item['display_name']?></td>
                                    <td><?=$list_item['email']?></td>
                                    <td><?=$list_item['pmi'] != 0 ? $list_item['pmi'] : '<span class="badge text-danger">No Zoom Account Found</span>'?></td>
                                    <td>
                                        <?php if ($list_item['status'] == 'active'): ?>
                                            <span class="badge bg-success-subtle text-success badge-border"><?= ucfirst($list_item['status']) ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning-subtle text-warning badge-border">Pending</span>
                                        <?php endif; ?>

                                    </td>
                                    <td><?=date('d-m-Y H:i A',strtotime($list_item['user_created_at']))?></td>

                                    
                                    
                               
                                    <td>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/zoom_users/delete_user/'.$list_item['id'])?>')">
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
</div><!--end row-->





