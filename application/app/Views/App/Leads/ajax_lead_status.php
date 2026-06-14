<?php
    if (isset($lead_id)){
        ?>
        <form method="post" action="<?=base_url('app/leads/update_lead_status')?>" >
            <input type="hidden" name="lead_id" value="<?=$lead_id?>">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div>
                        <label for="lead_status_id" class="form-label font-size-13 text-muted">Lead Status</label>
                        <select class="form-control select2" name="lead_status_id" id="lead_status_id" required>
                            <option value="">Select Status</option>
                            <?php
                            if (isset($lead_status)){
                                foreach ($lead_status as $status){
                                    $selected_status = $status['id'] == $edit_data['lead_status_id'] ? 'selected':'';
                                    echo "<option value=\"{$status['id']}\" {$selected_status}>{$status['title']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div>
                        <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                        <input type="text" class="form-control select2" name="remarks" value="<?=$edit_data['remarks']?>" required>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div>
                        <label for="followup_date" class="form-label font-size-13 text-muted">Follow Up Date</label>
                        <input type="date" class="form-control" id="followup_date" name="followup_date" min="<?= date('Y-m-d', strtotime('today')); ?>" value="<?=$edit_data['followup_date']?>" required />
                    </div>
                </div>
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>

 