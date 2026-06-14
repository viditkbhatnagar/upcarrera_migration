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
    .badge-warning{
        background-color:yellow;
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
                            <a href="<?= base_url('app/fee/student_fee_commission') ?>" class="btn btn-md btn-dark float-end ms-2" >Back</a>
                            <a href="javascript::void()"  class="btn btn-md btn-primary float-end" onclick="show_small_modal('<?=base_url('app/fee/ajax_add_commission_plan/'.$student_id)?>', 'Add Commission Plan')">
                                <i class="mdi mdi-plus"></i>
                                Create <?= $page_title ?? '' ?>
                            </a>
                        </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">

                                <div class="col-xxl-2 col-sm-2">
                                    <div class="input-light">
                                        <label for="expected_date" class="form-label">Expected Date</label>
                                        <input type="date" class="form-control" name="expected_date" id="expected_date" value="<?= !empty($_GET['expected_date']) ? $_GET['expected_date'] : ''?>">
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-xxl-2 col-sm-2">
                                    <div class="input-light">
                                        <label for="amount_received_date" class="form-label">Amount Received Date</label>
                                        <input type="date" class="form-control" name="amount_received_date" id="amount_received_date" value="<?= !empty($_GET['amount_received_date']) ? $_GET['amount_received_date'] : ''?>" >
                                    </div>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <a href="<?= base_url('app/fee/list_commission_plan/'.$student_id) ?>" class="btn btn-danger w-100 mt-md-4 py-md-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Expected Commission Amount</th>
                                <th>Expected Date</th>
                                <th>Commission Amount Received</th>
                                <th>Received Date</th>
                                <th style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                             <?php if (!empty($list_items)) {
                                foreach ($list_items as $key => $list_item) {
                                    ?>
                                    <tr>
                                        <td><?= ++$key ?></td>
                                        <td><?= isset($list_item['expected_commission_amount']) ? 'Rs ' . $list_item['expected_commission_amount'] : '' ?></td>
                                        <td><?=!empty($list_item['expected_date']) ? date('d/m/Y', strtotime($list_item['expected_date'])) : ''?></td>
                                        <td><?= isset($list_item['amount_received']) ? 'Rs ' . $list_item['amount_received'] : '' ?></td>
                                        <td><?=!empty($list_item['amount_received_date']) ? date('d/m/Y', strtotime($list_item['amount_received_date'])) : ''?></td>
                                        <td>
                                           <div class="dropdown d-inline-block">
                                                <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="ri-more-fill align-middle"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <a href="javascript::void()"  class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/fee/ajax_edit_commission_plan/'.$list_item['id'])?>', 'Update commission plan')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Edit commission plan
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="javascript::void()"  class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/fee/ajax_edit_amount_received/'.$list_item['id'])?>', 'Add Amount received')">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted" ></i> Update Amount received
                                                        </a>
                                                    </li>
                                                    
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/fee/delete_commission_plan/'.$list_item['id'])?>')">
                                                            <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>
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