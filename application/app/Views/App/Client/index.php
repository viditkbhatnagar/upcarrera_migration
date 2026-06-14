<!-- start page title -->
<style>
    .badge-success{
        background-color:green;
    }
    .badge-danger{
        background-color:red;
    }
    .badge-primary{
        background-color:blue;
    }
</style>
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
                                onclick="show_ajax_modal('<?=base_url('app/clients/add/')?>', 'Add <?=$page_title ?? ''?>')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                    </div>
                </div>
                
                <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                                
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="country_id" class="form-label">Country</label>
                                    <select class="form-control" name="country_id">
                                        <option value="">Filter by a Country</option>
                                        <?php foreach ($countries as $country) { ?>
                                            <option value="<?= $country['country_id'] ?>" <?= !empty($_GET['country_id']) && ($_GET['country_id'] == $country['country_id'])  ? 'selected' : ''?> ><?= $country['country'] ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <a href="<?= base_url('app/clients/index') ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                        </div>
                    </form>
                </div>
            </div>


            </div>
            <div class="card-body">
                <div class="table-responsive">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle table-responsive" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Country</th>
                            <th>Username</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                                    if($list_item['partnership_status'] == 'active'){
                                        $status = "<span class='badge badge-success'>Active</span>";
                                    }else if($list_item['partnership_status'] == 'inactive'){
                                        $status = "<span class='badge badge-primary'>Inactive</span>";
                                    } else if($list_item['partnership_status'] == 'terminated'){
                                        $status = "<span class='badge badge-danger'>Terminated</span>";
                                    }
                        ?>
                            <tr>
                                <td><?= ++$key ?></td>
                                <td><img style="width: 40px; height: 40px;" src="<?= base_url(get_file($list_item['profile_picture'])) ?>"></td>
                                <td><?= $list_item['name'] ?></td>
                                <td><?='+'.$list_item['code'].' '.$list_item['phone']?></td>
                                <td><?= $list_item['email'] ?></td>
                                <td><?= $list_item['country'] ?></td>
                                <td><?= $list_item['username'] ?></td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle"></i> 
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li><a href="#!" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/clients/view/'.$list_item['id'])?>', 'View <?=$page_title ?? ''?>')"><i class="ri-eye-fill align-bottom me-2 text-muted" ></i> View</a></li>
                                            <li><a href="#!" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/clients/reset_password/'.$list_item['id'])?>', 'Reset Password')"><i class="ri-lock-2-line align-bottom me-2 text-muted" ></i> Change Username/Password</a></li>
                                            <li><a class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?=base_url('app/clients/edit/'.$list_item['id'])?>', 'Update <?=$page_title ?? ''?>')"><i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Edit</a></li>
                                            <li>
                                                <?php if($list_item['id'] != 1 && $list_item['id'] != get_user_id()){ ?>
                                                    <a class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/clients/delete/'.$list_item['id'])?>')">
                                                        <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                    </a>
                                                <?php } ?>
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
    </div>
</div><!--end row-->

<script>
    $(document).ready(function () {
        
         $(".select2").select2({
            dropdownParent: $("#ajax_modal")
        });
    });
</script>





