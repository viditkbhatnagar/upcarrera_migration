<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/teams/edit/'.$edit_data['id'])?>" method="post">
            <div class="row">
                 <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="title" id="title" value="<?=$edit_data['title'] ?>" placeholder="Title" required>
        </div>

        <div class="col-12 form-group p-2">
            <label for="team_lead_id">Team Lead<span class="required text-danger">*</span> </label>
           <select class="form-control " id="team_lead_id" name="team_lead_id" required>
                <option value="">Select Team Lead</option>
                    <?php
                    foreach ($team_leads as $lead) {
                        $selected_lead = $lead['id'] == $edit_data['team_lead_id'] ? 'selected':'';

                        echo "<option value=\"{$lead['id']}\" {$selected_lead}>{$lead['name']}</option>";
                        }
                    ?>
            </select>
        </div>
          <div class="col-12 p-2">
            <button  class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Update</button>
        </div>
            </div>
        </form>
        <?php
    }
?>