<form action="<?=base_url('app/subjects/add')?>" method="post">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Title" required>
        </div>
        
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Course</label>
           <select class="form-control" name="course_id" required>
               <option value="null">Select Course</option>
                <?php if (!empty($course_list)) { ?>
                    <?php foreach ($course_list as $course_item) { ?>
                        <option value="<?= $course_item['id']; ?>"><?= $course_item['title']; ?></option>
                    <?php } ?>
                <?php } ?>
            </select>
            
        </div>
        <!--<div class="col-12 form-group p-2">-->
        <!--    <label for="session_amount" class="form-label">Session Amount (₹)</label>-->
        <!--    <input type="text" class="form-control" id="session_amount" name="session_amount" placeholder="Session Amount" required>-->
        <!--</div>-->
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>