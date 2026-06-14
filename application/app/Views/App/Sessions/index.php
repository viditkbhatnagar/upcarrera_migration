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
                                onclick="show_ajax_modal('<?=base_url('app/session/add/')?>', 'Add Sessions')">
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
                                <th>Session No.</th>
                                <th>Session Title</th>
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
                                <td><?= $session_detail['session_id'] ?? '' ?></td>
                                <td><?= $session_detail['session_title'] ?? '' ?></td>
                                <td>
                                    <!--<br><hr class="my-1">-->
                                    <a href="javascript::void()" class="btn btn-sm btn-success" onclick="show_ajax_modal('<?=base_url('app/session/edit/'.$session_detail['session_id'])?>','Update Session')">
                                        <i class="ri-pencil-fill"></i> Edit
                                    </a>
                                    <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/session/delete/'.$session_detail['session_id'])?>')">
                                        <i class="ri-delete-bin-fill"></i> Delete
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
<script>
    $(document).ready(function() {
        $('.select2').select2();
    });

</script>
