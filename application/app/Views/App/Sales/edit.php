<form action="<?=base_url('app/sales/edit/'.$edit_data['id'])?>" method="post">
    <div class="row">
        <div class="col-12 col-md-6 form-group p-2">
            <label for="name" class="form-label">Team Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Enter sales team name" required value="<?=$edit_data['name']?>">
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
            <label for="leader" class="form-label">Choose leader<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="leader" required id='leader'>
                <option value="">Choose a leader</option>
                <?php foreach ($consultants as $key=>$consultant) { ?>
                    <?php if($edit_data['leader'] == $key) {?>
                        <option value="<?= $key ?>" selected><?= $consultant ?></option>
                        <?php } else {?>
                    <option value="<?= $key ?>"><?= $consultant ?></option>
                <?php } } ?>
            </select>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="member" class="form-label">Choose team members<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="members[]" multiple required id='member'>
                <?php foreach ($consultants as $key=>$consultant) { 
                    if(in_array($key, json_decode($edit_data['members']))) 
                    {?>
                        <option value="<?= $key ?>" selected><?= $consultant ?></option>
                    <?php } else { ?>
                        <option value="<?= $key ?>"><?= $consultant ?></option>
                    <?php } } ?>
            </select>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="university" class="form-label">Choose university<span class="required text-danger">*</span></label>
            <select class="form-control" name="university" required id='university'>
                <option value="">Select university</option>
                <?php foreach ($universities as $key=>$university) { ?>
                    <?php if($edit_data['university_id'] == $key) {?>
                        <option value="<?= $key ?>" selected><?= $university ?></option>
                    <?php } else { ?>
                        <option value="<?= $key ?>"><?= $university ?></option>
                    <?php } 
                } ?>
            </select>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="course" class="form-label">Choose course<span class="required text-danger">*</span></label>
            <select class="form-control" name="course" required id='course'>
                <option value="">Select course</option>
                <?php foreach ($courses as $key=>$course) { ?>
                    <?php if($edit_data['course_id'] == $key) {?>
                        <option value="<?= $key ?>" ><?= $course ?></option>
                    <?php } else { ?>
                        <option value="<?= $key ?>" selected><?= $course ?></option>
                        <?php } 
                    } ?>
            </select>
        </div>
        
        <div class="col-12 col-md-6 form-group p-2">
             <label for="status" class="form-label">Team Status<span class="required text-danger">*</span></label>
            <select class="form-control" name="status" required>
              <option <?= $edit_data['status'] == '1' ? 'selected' : '' ?> value="1">Active</option>
              <option <?= $edit_data['status'] == '0' ? 'selected' : '' ?> value="0">Inactive</option>
            </select>
        </div>
        
        <div class="col-12 col-md-6 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Update
            </button>
        </div>
    </div>
</form>
<script>
    $(document).ready(function() {
        $('.select2').select2(
            {
                dropdownParent: $("#ajax_modal")
            }
        ); 
    });
</script>