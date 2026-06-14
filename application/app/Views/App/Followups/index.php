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

                        <!--<button class="btn btn-md btn-primary float-end "-->
                        <!--        onclick="show_ajax_modal('<?//=base_url('app/leads/ajax_add/')?>', 'Add Leads')">-->
                        <!--    <i class="mdi mdi-plus"></i>-->
                        <!--    Create <?//=$page_title ?? ''?>-->
                        <!--</button>-->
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
                                <input type="date" name="from_date" class="form-control bg-light border-light" value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>" >
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>" >
                            </div>
                            <!--end col-->
                            <!--<div class="col-xxl-2 col-sm-4">-->
                            <!--    <div class="input-light">-->
                            <!--        <label for="lead_status" class="form-label">Lead Status</label>-->
                            <!--        <select class="form-control" name="lead_status" id="lead_status">-->
                            <!--            <option value="0" <?//= !isset($_GET['lead_status']) || $_GET['lead_status'] == 0 ? 'selected' : '' ?> >All</option>-->
                                        <?//php //foreach($lead_status as $status){ ?>
                                            <!--<option value="<?//=$status['id']?>" <?//= isset($_GET['lead_status']) && $_GET['lead_status'] == $status['id'] ? 'selected' : '' ?> ><?//=$status['title']?></option>-->
                                        <?//php //} ?>
                            <!--        </select>-->
                            <!--    </div>-->
                            <!--</div>-->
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
                            
                               <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="course_id" class="form-label">Course</label>
                                    <select class="form-control" name="course_id" id="course_id">
                                        <option value="0" <?= !isset($_GET['course_id']) || $_GET['course_id'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($course_list as $course){ ?>
                                            <option value="<?=$course['id']?>" <?= isset($_GET['course_id']) && $_GET['course_id'] == $course['id'] ? 'selected' : '' ?> ><?=$course['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->
                            
                            <?php if(is_admin()){ ?>
                             <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="telecaller_id" class="form-label">Telecaller</label>
                                        <select class="form-control" name="telecaller_id" id="telecaller_id">
                                            <option value="0" <?= !isset($_GET['telecaller_id']) || $_GET['telecaller_id'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($telecaller as $tele){ ?>
                                                <option value="<?=$tele['id']?>" <?= isset($_GET['telecaller_id']) && $_GET['telecaller_id'] == $tele['id'] ? 'selected' : '' ?> ><?=$tele['name']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <?php } ?>
                            <!--end col-->
                            
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <a href="<?= base_url('app/followups/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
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
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Lead Source</th>
                                <!--<th>Lead Status</th>-->
                                <?php if(is_admin()){ ?>
                                    <th>Telecaller</th>
                                <?php } ?>
                                <th>Follow Up Date</th>
                                <th>E-mail</th>
                                <th>Gender</th>
                                <th>Age</th>
                                <th>Qualification</th>
                                <th>Course Interested</th>
                                <th>Address</th>
                                <th>Place</th>
                                <th>Country</th>
                                <!--<th style="width: 120px;">Action</th>-->
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            if (isset($list_items)){
                                foreach ($list_items as $key => $list_item){
                                    ?>
                                    <tr>
                                        <td><?=$key + 1?></td>
                                        <td>
                                            <a href="javascript::void()" style="text-decoration: underline;"  onclick="show_large_modal('<?=base_url('app/leads/ajax_lead_history/'.$list_item['id'])?>', 'Lead History')">
                                                <strong><?=$list_item['title']?></strong>
                                            </a>
                                        </td>
                                        <td><?='+'.$list_item['code'].' '.$list_item['phone']?></td>
                                        <td><?= $lead_source_list[$list_item['lead_source_id']] ?? '' ?></td>
                                        <!--<td><?//= $lead_status_list[$list_item['lead_status_id']] ?? '' ?></td>-->
                                        <?php if(is_admin()){ ?>
                                            <td><?=$telcaller_list[$list_item['telecaller_id']] ?? '' ?></td>
                                        <?php } ?>
                                        <td><?= $list_item['followup_date'] ? date('d-m-Y', strtotime($list_item['followup_date'])) : '' ?></td>
                                        <td><?=$list_item['email']?></td>
                                        <td><?=$list_item['gender']?></td>
                                        <td><?=$list_item['age']?></td>
                                        <td><?=$list_item['qualification']?></td>
                                        <td><?= $course_name[$list_item['course_id']] ?? '' ?></td>
                                        <td><?=$list_item['address']?></td>
                                        <td><?=$list_item['place']?></td>
                                        <td><?= $country_name[$list_item['country_id']] ?? '' ?></td>
                                        <!--<td>-->
                                        <!--    <a href="javascript::void()" class="btn btn-sm btn-dark" onclick="show_large_modal('<?//=base_url('app/followups/ajax_view/'.$list_item['id'])?>', 'View Followup Details ')">-->
                                        <!--        <i class="ri-eye-fill"></i>-->
                                        <!--    </a>-->
                                        <!--</td>-->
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

