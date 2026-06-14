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
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="date" name="from_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : $from_date?>">
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" required value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : $to_date?>">
                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="lead_status" class="form-label">Lead Status</label>
                                    <select class="form-control" name="lead_status" id="lead_status">
                                        <option value="0" <?= !isset($_GET['lead_status']) || $_GET['lead_status'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($lead_status as $status){ ?>
                                            <option value="<?=$status['id']?>" <?= isset($_GET['lead_status']) && $_GET['lead_status'] == $status['id'] ? 'selected' : '' ?> ><?=$status['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->

                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="lead_source" class="form-label">Lead Source</label>
                                    <select class="form-control" name="lead_source" id="lead_source">
                                        <option value="0" <?= !isset($_GET['lead_source']) || $_GET['lead_source'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($lead_source as $source){ ?>
                                            <option value="<?=$source['id']?>" <?= isset($_GET['lead_source']) && $_GET['lead_source'] == $source['id'] ? 'selected' : '' ?> ><?=$source['title']?></option>
                                        <?php } ?>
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
                <div class="row">
                    <div style="padding:10px; font-size:17px;" class="badge border border-secondary text-secondary">Lead Report from <?= !empty($_GET['from_date']) ? date('d-m-Y' , strtotime($_GET['from_date'])) : date('d-m-Y' , strtotime($from_date))?> to <?= !empty($_GET['to_date']) ? date('d-m-Y' , strtotime($_GET['to_date'])) : date('d-m-Y' , strtotime($to_date))?></div><br><br>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-3">
                <div class="card card-animate">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p class="fw-medium text-muted mb-0" style="font-size: 16px">TOTAL</p>
                                <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?=$total_count?>">0</span></h2>
                            </div>
                            <div>
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-info"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Repeat the above div for each of the five cards -->
            <?php
                foreach($status_count as $count){
                    ?>
                    <div class="col-3">
                        <div class="card card-animate">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0" style="font-size: 16px"><?=strtoupper($count['status_name'])?></p>
                                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?=$count['count']?>">0</span></h2>
                                    </div>
                                    <div>
                                        <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-info"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                    </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- end col -->
                <?php
                }
            ?>
        </div>
        <div class="card">
            <div class="card-body">
                <!--table-->
                <div class="table-responsive">
                    <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Lead Source</th>
                            <th>Lead Status</th>
                            <th>Follow Up Date</th>
                            <th>E-mail</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Qualification</th>
                            <th>Address</th>
                            <th>Place</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        if (isset($leads)){
                            foreach ($leads as $key => $lead){
                                ?>
                                <tr>
                                    <td><?=$key + 1?></td>
                                    <td><?=$lead['title']?></td>
                                    <td><?=$lead['code']?><?=$lead['phone']?></td>
                                    <td><?= $lead_source_list[$lead['lead_source_id']] ?? '' ?></td>
                                    <td><?= $lead_status_list[$lead['lead_status_id']] ?? '' ?></td>
                                    <td><?= $lead['followup_date'] ? date('d-m-Y', strtotime($lead['followup_date'])) : '' ?></td>
                                    <td><?=$lead['email']?></td>
                                    <td><?=$lead['gender']?></td>
                                    <td><?=$lead['age']?></td>
                                    <td><?=$lead['qualification']?></td>
                                    <td><?=$lead['address']?></td>
                                    <td><?=$lead['place']?></td>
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





