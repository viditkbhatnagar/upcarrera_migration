<?php
    if (isset($team_members)){
        ?>
         <div class="centered-card">
            <div class="col-12">
                    <div class="row">
                        <div class="description-block">
                            <h5 class="description-header"><?=$team_details['title'] ?? ''?></h5>
                            <div class="description-header">Team lead: <b><?php 
                            if(isset($team_lead)){
                                
                            echo $team_lead['name'].'(+'.$team_lead['code'].' '.$team_lead['phone'].')';
                            
                            } 
                            
                            ?>
                            </b></div>
                        </div>
                    </div>
                    <hr>
        
                    <div class="col-12">
                        <div class="row mb-4">
                            <div class="col-7">
                                <h5 class="text-start">Academic Counselors</h5>
                            </div>
                            <div class="col-5">
                                <button class="btn btn-outline-primary float-end" onclick="show_ajax_modal('<?=base_url('app/telecaller/ajax_add/')?>', 'Add Academic Counselor')">
                                    <i class="mdi mdi-plus"></i>
                                    Add Academic Counselor
                                </button>
                            </div>
                        </div>
                        
                        <div class="card card-widget shadow-sm lead-history">
                      
            
                            <div class="card-body p-1">
                                <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                            foreach ($team_members as $key => $team_member){
                                        ?>
                                            <tr>
                                                <td><?= ++$key ?></td>
                                                <td><?= $team_member['name'] ?></td>
                                                <td><?='+'.$team_member['code'].' '.$team_member['phone']?></td>
                                                <td><?= $team_member['email'] ?></td>
                                                <td>
                                                    <a href="javascript::void()" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/telecaller/delete/'.$team_member['id'])?>')">
                                                        <i class="ri-delete-bin-fill"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php 
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
            
                        </div>
                    </div>
            </div>
        </div>
        <?php
    }
?>
