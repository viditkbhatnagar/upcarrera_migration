<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <a href="javascript: history.go(-1)" class="btn btn-md btn-outline-secondary float-end mx-2"><i class="ri-arrow-go-back-fill"></i> Back</a>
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
<!--<div class="row">-->
<!--    <div class="col-12">-->
<!--        <div class="card">-->
<!--            <div class="card-body">-->
<!--                <div class="row">-->
<!--                    <form method="get" action="">-->
<!--                        <div class="row g-3">-->
<!--                            <div class="col-xxl-2 col-sm-4">-->
<!--                                <label for="from_date" class="form-label">From Date</label>-->
<!--                                <input type="date" name="from_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>">-->
<!--                            </div>-->
<!--                            <div class="col-xxl-2 col-sm-4">-->
<!--                                <label for="to_date" class="form-label">To Date</label>-->
<!--                                <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>">-->
<!--                            </div>-->
<!--                                <div class="col-xxl-2 col-sm-4">-->
<!--                                    <label for="university_id" class="form-label">University</label>-->
<!--                                    <select class="form-control" name="university_id" id="university_id">-->
<!--                                        <option value="">Select University</option>-->
<!--                                        <?php foreach($universities as $university){ ?>-->
<!--                                            <option value="<?=$university['id']?>" <?= (!empty($_GET['university_id']) && $_GET['university_id'] == $university['id']) ? 'selected' : ''?>><?=$university['title']?></option>-->
<!--                                        <?php } ?>-->
<!--                                    </select>-->
<!--                                </div>-->
<!--                            <div class="col-xxl-1 col-sm-4 pt-1">-->
<!--                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">-->
<!--                                    <i class="ri-equalizer-fill align-bottom"></i> Filters-->
<!--                                </button>-->
<!--                            </div>-->
<!--                            <div class="col-xxl-1 col-sm-4 pt-1">-->
<!--                                <a href="<?= base_url('app/semester/index') ?>" class="btn btn-danger w-100 mt-4 py-2">-->
<!--                                        <i class="ri-brush-fill align-bottom"></i> Clear-->
<!--                                    </a>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </form>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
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
                                onclick="show_small_modal('<?=base_url('app/semester/ajax_add/'.$course_id)?>', 'Add New semester')">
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
                        <th>Title</th>
                        <th>Fee</th>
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
                                    <td><?=$list_item['semester_fee']?></td>
                                    <td>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item" onclick="show_small_modal('<?=base_url('app/course/ajax_view/'.$list_item['id'])?>', 'View semester Details')">
                                                        <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/semester/ajax_edit/'.$list_item['id'].'/'.$course_id)?>', 'Update semester Details ')">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/semester/delete/'.$list_item['id'].'/'.$course_id)?>')">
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





