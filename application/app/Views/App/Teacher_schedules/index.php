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
                    <!--<div class="col-4">-->
                    <!--     <button class="btn btn-md btn-primary float-end "-->
                    <!--            onclick="show_ajax_modal('<?//=base_url('app/sessions/ajax_add/')?>', 'Add Sessions')">-->
                    <!--        <i class="mdi mdi-plus"></i>-->
                    <!--        Create <?//=$page_title ?? ''?>-->
                    <!--    </button>-->
                    <!--</div>-->
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                        <form method="get" action="">
                            <div class="row g-3">
                                <!--end col-->
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="from_date" class="form-label">From Date</label>
                                    <input type="date" name="from_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>" >
                                </div>
    
                                <div class="col-xxl-2 col-sm-4">
                                    <label for="to_date" class="form-label">To Date</label>
                                    <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>" >
                                </div>
                                
                                 <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="user_id" class="form-label">Teachers</label>
                                            <select class="form-control" name="user_id" id="user_id">
                                                <option value="0" <?= !isset($_GET['user_id']) || $_GET['user_id'] == 0 ? 'selected' : '' ?> >All</option>
                                                <?php
                                                if(isset($users)){
                                                    foreach($users as $user){ ?>
                                                        <option value="<?=$user['id']?>" <?= isset($_GET['user_id']) && $_GET['user_id'] == $user['id'] ? 'selected' : '' ?> ><?=$user['name']?></option>
                                                <?php 
                                                    } 
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                <!--end col-->
                                
    
                                <div class="col-xxl-1 col-sm-4 pt-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <!--end col-->
                            </div>
                            <!--end row-->
                        </form>
                    </div><!-- end row -->
            </div><!-- end card-body -->
        </div>
        <div class="card"> 
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                       <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Teacher</th>
                                <th>Date</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                            </tr>
                        </thead>
 
                        <tbody>
                            <?php
                            if (isset($list_items)){
                                foreach ($list_items as $key => $item){ 
                                    ?>
                        
                            <tr>
                                <td><?=$key + 1?></td>
                                <td><?= ucfirst($item['name']) ?? '' ?></td>
                                <td><?= $item['date'] ? date('d-m-Y', strtotime($item['date'])) : '' ?></td>
                                <td><?= $item['start_time'] ? date('h:i A', strtotime($item['start_time'])) : '' ?></td>
                                <td><?= $item['end_time'] ? date('h:i A', strtotime($item['end_time'])) : '' ?></td>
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

