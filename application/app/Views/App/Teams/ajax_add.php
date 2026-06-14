<form action="<?=base_url('app/teams/add')?>" method="post">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" name="title" id="title" placeholder="Title" required>
        </div>
        
        <!--<div class="col-12 form-group p-2">-->
        <!--    <label for="team_lead_id">Team Lead<span class="required text-danger">*</span> </label>-->
        <!--    <select class="form-control " id="team_lead_id" name="team_lead_id" required>-->
        <!--        <option value="">Select Team Lead</option>-->
                    <?php
                    // foreach ($team_leads as $lead) {
                    //     echo "<option value=\"{$lead['id']}\">{$lead['name']}</option>";
                    //     }
                    ?>
        <!--    </select>-->
        <!--</div>-->

   
        

        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
        </div>
    </div>
</form>