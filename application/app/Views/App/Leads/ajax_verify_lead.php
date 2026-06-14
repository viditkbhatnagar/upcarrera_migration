<form action="<?= base_url('app/leads/verify_lead/'.$edit_data['id']) ?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?=$edit_data['title'] ?>" placeholder="Enter name" />
            </div>
        </div> 
        
        <div class="col-lg-12">
            <div>
                <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                <div class="input-group">
                    <div class="col-sm-3">
                        <select class="form-control select2" name="code" required>
                            <?php foreach ($country_code as $code => $country) {
                                $selected = ($edit_data['code'] == $code) ? 'selected' : ''; ?>
                                <option value="<?= $code ?>" <?= $selected ?>><?= $code ?> - <?=$country ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-sm-9">
                        <input type="number" name="phone" id="phone" class="form-control" placeholder="Enter phone no" value="<?=$edit_data['phone'] ?>" required />
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="email" class="form-label">Email ID</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?=$edit_data['email'] ?>" />
            </div>
        </div>
        <hr>
        
        <div class="col-lg-12">
            <div>
                <label for="course2_id" class="form-label">Course</label>
                <select class="form-control select2" name="course2_id" id="course2_id">
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course) { ?>
                        <option value="<?= $course['id'] ?>" <?=($edit_data['course_id'] == $course['id']) ? 'selected' : '' ?>><?=$course['title'] ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        
        <div class="col-lg-12">
            <div>
                <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                <input type="text" class="form-control" name="remarks" id="remarks">
            </div>
        </div>
        

        <div class="col-12 p-2">
            <button class="btn btn-info float-end" type="submit"><i class="ri-star-fill"></i> Verify</button>
        </div>
    </div>
</form>

<script>
$(document).ready(function() {
    $('.select2').select2({
        dropdownParent: $("#ajax_modal")
    });

    const initialCourseId = $('#course2_id').val();
    const initialSubjects = <?= json_encode($edit_data['subject_id']) ?>;

    if (initialCourseId) {
        get_subjects(initialCourseId, initialSubjects);
    }

});

</script>
