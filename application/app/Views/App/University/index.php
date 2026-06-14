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
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <div class="col-xxl-2 col-sm-4">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control bg-light border-light" value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>">
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="country_id" class="form-label">Country</label>
                                <select class="form-control bg-light border-light" name="country_id" required>
                                    <option value="">Filter by a Country</option>
                                    <?php foreach ($countries as $country) { ?>
                                        <option value="<?= $country['country_id'] ?>" <?= !empty($_GET['country_id']) && ($_GET['country_id'] == $country['country_id'])  ? 'selected' : ''?> ><?= $country['country'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-sm-4">
                                <label for="title_search" class="form-label">Name</label>
                                <input class="form-control bg-light border-light" name="title_search" id="title_search" value="<?=$_GET ? $_GET['title_search'] : ''?>" placeholder="Search by university name">
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-12 col-md-2 pt-1">
                                <a href="<?= base_url('app/university/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                            </div>
                        </div>
                    </form>
                </div>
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
                        <button class="btn btn-md btn-primary float-end"
                                onclick="show_ajax_modal('<?=base_url('app/university/ajax_add/')?>', 'Add New University')">
                            <i class="mdi mdi-plus"></i>
                            Create <?=$page_title ?? ''?>
                        </button>
                    </div>
                    <div class="card-header d-none">
                        <form method="get" action="">
                            <div class="row g-3">
                                
                                <div class="col-xxl-3 col-sm-4">
                                    <div class="d-flex">
                                        <button type="submit" class="btn btn-primary w-100 py-2 me-2">
                                            <i class="ri-search-fill align-bottom"></i> Search
                                        </button>
                                        <a href="<?= base_url('app/university/index') ?>" class="btn btn-danger w-100 py-2">
                                            <i class="ri-brush-fill align-bottom"></i> Clear
                                        </a>
                                    </div>
                                </div>
                                <!--end col-->
                                <!--end col-->
                            </div>
                        </form>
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
                        <th>Country</th>
                        <th>Website</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Courses</th>
                        <th>Status</th>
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
                                    <td><?=$list_item['title']?></td>
                                    <td><?=$list_item['country']?></td>
                                    <td><?=$list_item['website']?></td>
                                    <td><?=$list_item['phone']?></td>
                                    <td><?=$list_item['email']?></td>
                                     <td>
                                        <a class="btn btn-sm btn-primary" href="<?=base_url('/app/course/index/'.$list_item['id'])?>">Course Details</a>
                                    </td>
                                    <td>
                                        <?= $list_item['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?>
                                    </td>
                                    <td>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('<?=base_url('app/university/ajax_view/'.$list_item['id'])?>', 'View University Details')">
                                                        <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_ajax_modal('<?=base_url('app/university/ajax_edit/'.$list_item['id'])?>', 'Update University Details ')">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/university/delete/'.$list_item['id'])?>')">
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
    </div>
</div><!--end row-->
<script>
    $(document).ready(function() {
        $('.select2').select2(
            {
                dropdownParent: $("#ajax_modal")
            }
        ); 
    });
</script>




