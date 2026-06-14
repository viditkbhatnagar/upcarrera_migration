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
                            
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="candidate_status" class="form-label">Admission Status</label>
                                    <select class="form-control" name="candidate_status" id="candidate_status">
                                        <option value="0" <?= !isset($_GET['country_id']) || $_GET['country_id'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($candidate_status as $status){ ?>
                                            <option value="<?=$status['id']?>" <?= isset($_GET['candidate_status']) && $_GET['candidate_status'] == $status['id'] ? 'selected' : '' ?> ><?=$status['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->
                    
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="country_id" class="form-label">Country</label>
                                    <select class="form-control" name="country_id" id="country_id">
                                        <option value="0" <?= !isset($_GET['country_id']) || $_GET['country_id'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($countrys as $country){ ?>
                                            <option value="<?=$country['id']?>" <?= isset($_GET['country_id']) && $_GET['country_id'] == $country['id'] ? 'selected' : '' ?> ><?=$country['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->
                            
                            <div class="col-xxl-2 col-sm-4">
                                <div class="input-light">
                                    <label for="university_id" class="form-label">University</label>
                                    <select class="form-control" name="university_id" id="university_id">
                                        <option value="0" <?= !isset($_GET['university_id']) || $_GET['university_id'] == 0 ? 'selected' : '' ?> >All</option>
                                        <?php foreach($university_list as $university){ ?>
                                            <option value="<?=$university['id']?>" <?= isset($_GET['university_id']) && $_GET['university_id'] == $university['id'] ? 'selected' : '' ?> ><?=$university['title']?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <!--end col-->
                            
                               <div class="col-xxl-2 col-sm-4">
                                    <div class="input-light">
                                        <label for="telecaller_id" class="form-label">Tele Callers</label>
                                        <select class="form-control" name="telecaller_id" id="telecaller_id">
                                            <option value="0" <?= !isset($_GET['telecaller_id']) || $_GET['telecaller_id'] == 0 ? 'selected' : '' ?> >All</option>
                                            <?php foreach($telecaller as $tele){ ?>
                                                <option value="<?=$tele['id']?>" <?= isset($_GET['telecaller_id']) && $_GET['telecaller_id'] == $tele['id'] ? 'selected' : '' ?> ><?=$tele['name']?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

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
            <div class="card-body">
                <div class="row">
                    <div style="padding:10px; font-size:17px;" class="badge border border-secondary text-secondary">Candidate Report from <?= !empty($_GET['from_date']) ? date('d-m-Y' , strtotime($_GET['from_date'])) : date('d-m-Y' , strtotime($from_date))?> to <?= !empty($_GET['to_date']) ? date('d-m-Y' , strtotime($_GET['to_date'])) : date('d-m-Y' , strtotime($to_date))?></div><br><br>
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
                        <div class="card card-animate" style="height:120px">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <p class="fw-medium text-muted mb-0" style="font-size: 15px"><?=strtoupper($count['status_name'])?></p>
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
                            <th>E-mail</th>
                            <th>Admission Status</th>
                            <th>Telecaller</th>
                            <th>Gender</th>
                            <th>Age</th>
                            <th>Qualification</th>
                            <th>Address</th>
                            <th>Place</th>
                            <th>Country</th>
                        </tr>
                        </thead>
                            <?php
                            if (isset($candidates)){
                                foreach ($candidates as $key => $candidate){
                                    ?>
                                <tr>    
                                    <td><?=$key+1?></td>
                                    <td><?=$candidate['title']?></td>
                                    <td><?='+'.$candidate['code'].' '.$candidate['phone']?></td>
                                    <td><?=$candidate['email']?></td>
                                    <td><?= $candidate_status_list[$candidate['candidate_status_id']] ?? '' ?></td>
                                    <td><?= $telcaller_list[$candidate['telecaller_id']] ?? '' ?></td>
                                    <td><?=$candidate['gender']?></td>
                                    <td><?=$candidate['age']?></td>
                                    <td><?=$candidate['qualification']?></td>
                                    <td><?=$candidate['address']?></td>
                                    <td><?=$candidate['place']?></td>
                                    <td><?= $country_name[$candidate['country_id']] ?? '' ?></td>
                                </tr>    
                            <?php 
                                }
                            }
                            ?>
                        <tbody>
                        
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div><!--end row-->





