<form action="<?=base_url('app/teacher_salary/edit_salary')?>" method="post">
    <input type="hidden" name="id" value="<?= $salary_data['id']; ?>">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="teacher_id" class="form-label">Teacher</label>
            <select class="form-control select2" name="teacher_id" id="teacher_id" required>
               <option value="null">Select Teacher</option>
                <?php if (!empty($teachers_list)) { ?>
                    <?php foreach ($teachers_list as $teachers) { ?>
                        <option value="<?= $teachers['id']; ?>" <?= $teachers['id'] == $salary_data['teacher_id'] ? 'selected' : ''; ?>><?= $teachers['name']; ?></option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>
        <div class="col-12 form-group p-2">
            <label for="salary_30" class="form-label">Salary Amount of 30min(₹)<span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="salary_30" name="salary_30" value="<?= $salary_data['salary_30']; ?>" placeholder="Amount" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="salary_45" class="form-label">Salary Amount of 45min(₹)<span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="salary_45" name="salary_45" value="<?= $salary_data['salary_45']; ?>" placeholder="Amount" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="salary_1" class="form-label">Salary Amount of 1hr(₹)<span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="salary_1" name="salary_1" value="<?= $salary_data['salary_1']; ?>" placeholder="Amount" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="salary_confirmed_demo" class="form-label">Salary Amount of group class(₹)<span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="salary_confirmed_demo" name="salary_confirmed_demo" value="<?= $salary_data['salary_confirmed_demo']; ?>" placeholder="Amount" required>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>
