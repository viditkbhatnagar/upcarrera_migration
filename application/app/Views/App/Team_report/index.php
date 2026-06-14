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
                                <input type="date" name="from_date" class="form-control bg-light border-light" >
                            </div>

                            <div class="col-xxl-2 col-sm-4">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="date" name="to_date" class="form-control bg-light border-light" >
                            </div>
                            <!--end col-->
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="teams_id" class="form-label">Teams</label>
                                    <select class="form-control" name="teams_id" id="teams_id">
                                        <option value="all" selected>All</option>
                                        <?php foreach($team_list as $list){ ?>
                                            <option value="<?=$list['id']?>"><?=$list['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->

                            <!--<div class="col-xxl-2 col-sm-4">-->
                            <!--    <div class="input-light">-->
                            <!--        <label for="lead_source" class="form-label">Lead Source</label>-->
                            <!--        <select class="form-control" name="lead_source" id="lead_source">-->
                            <!--            <option value="all" selected>All</option>-->
                            <!--            </?php foreach($lead_source as $source){ ?>-->
                            <!--                <option value="</?=$source['id']?>"></?=$source['title']?></option>-->
                            <!--            </?php } ?>-->
                            <!--        </select>-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--end col-->

                            <div class="col-xxl-1 col-sm-4 ">
                                <button type="submit" class="btn btn-primary w-100 mt-4">
                                    <i class="ri-equalizer-fill me-1 align-bottom"></i> Filters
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
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                    <!--<div class="col-4">-->
                    <!--    <button class="btn btn-md btn-primary float-end"-->
                    <!--            onclick="show_small_modal('<?=base_url('app/team_report/ajax_add/')?>', 'Add Team Report')">-->
                    <!--        <i class="mdi mdi-plus"></i>-->
                    <!--        Create <?=$page_title ?? ''?>-->
                    <!--    </button>-->
                    <!--</div>-->
                </div>


            </div>
            <div class="card-body">
                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                    <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Title</th>
                        <th style="width: 120px;">Created On</th>
                        <th style="width: 120px;">Updated On</th>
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
                                    <td><?= DateTime::createFromFormat('Y-m-d H:i:s', $list_item['created_at'])->format('d-m-Y g:i A')?></td>
                                    <td><?= DateTime::createFromFormat('Y-m-d H:i:s', $list_item['updated_at'])->format('d-m-Y g:i A')?></td>
                                    <td>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-soft-secondary btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item" onclick="show_small_modal('<?=base_url('app/team_report/ajax_view/'.$list_item['id'])?>', 'View Lead Source')">
                                                        <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item edit-item-btn" onclick="show_small_modal('<?=base_url('app/team_report/ajax_edit/'.$list_item['id'])?>', 'Update Lead Source')">
                                                        <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?=base_url('app/team_report/delete/'.$list_item['id'])?>')">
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





