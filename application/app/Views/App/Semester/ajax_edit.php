<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/semester/edit/'.$edit_data['id'])?>" method="post">
            <div class="row">
                <input type="hidden" class="form-control" id="course_id" name="course_id" value="<?= $course_id?>"  required>
                
                <div class="col-12 form-group p-2">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= $edit_data['title']?>" placeholder="Title" required>
                </div>
                
                <!--<div class="col-12 form-group p-2">-->
                <!--    <label for="title" class="form-label">University</label>-->
                <!--    <select class="form-control" name="university_id" required> -->
                <!--        <option value="">Choose university</option>-->
                <!--        <?php foreach($universities as $university){ ?>-->
                <!--            <option value="<?=$university['id']?>" <?=$edit_data['university_id']==$university['id'] ? 'selected' : ''?>><?=$university['title']?></option>-->
                <!--        <?php } ?>    -->
                <!--    </select>-->
                <!--</div>-->
                
                <!--<div class="col-12 form-group p-2">-->
                <!--    <label for="title" class="form-label">Coures</label>-->
                <!--    <select class="form-control" name="course_id" required>  -->
                <!--        <option value="">Choose Coures</option>-->
                <!--        <?php foreach($courses as $course){ ?>-->
                <!--            <option value="<?=$course['id']?>"><?=$course['title']?></option>-->
                <!--        <?php } ?>    -->
                <!--    </select>-->
                <!--</div>-->
                
                
                
                
                <div class="col-12 form-group p-2">
                    <label for="title" class="form-label">Semester Fee</label>
                    <input type="text" class="form-control" id="semester_fee" name="semester_fee" value="<?= $edit_data['semester_fee']?>" placeholder="semester fee" required>
                </div>
        
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end btn-save" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>