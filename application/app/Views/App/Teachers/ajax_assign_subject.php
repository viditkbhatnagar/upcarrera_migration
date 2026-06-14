<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php if($id){ ?>
    <form action="<?=base_url('app/teachers/assign_teacher')?>" method="post">
        <div class="row g-3">
            <input type="hidden" name="user_id" value="<?=$id?>">
        <!--      <div class="col-lg-12">-->
        <!--    <div>-->
        <!--        <label for=" " class="form-label">University</label>-->
        <!--        <select class="form-control select2" name="university_id" id="university_id" onchange="fetch_institutions_by_university(this.value)">-->
        <!--            <option value="">Select University</option>-->
        <!--            <?php foreach($universities as $university){ ?>-->
        <!--                <option value="<?=$university['id']?>"><?=$university['title']?></option>-->
        <!--            <?php } ?>    -->
        <!--        </select>-->
        <!--    </div>-->
        <!--</div>-->
        <!--<div class="col-lg-12">-->
        <!--    <div>-->
        <!--        <label for="course_id" class="form-label">Institution</label>-->
        <!--        <select class="form-control select2" name="institution_id" id="institution_id" onchange="fetch_course(this.value)">-->
        <!--            <option value="">Select Institution</option>-->
        <!--        </select>-->
        <!--    </div>-->
        <!--</div>-->
        <div class="col-lg-12">
            <div>
                <label for="course_id" class="form-label">Interested Course </label>
                <select class="form-control select2" name="course_id" id="course_id_select">
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course){ ?>
                        <option value="<?=$course['id']?>"><?=$course['title']?></option>
                    <?php } ?>    
                    
                </select>
            </div>
        </div>
            
            <div class="col-12 p-2">
                <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
            </div>
        </div>
    </form>
<?php } ?>
<script>
     function fetch_institutions_by_university(university_id){
        $.ajax({
            url: '<?php echo base_url("app/university/fetch_institutions_by_university"); ?>',
            type: 'POST',
            data: { university_id: university_id },
            success: function(data) {
                // Append HTML options to select element
                $('#institution_id').html(data);
            }
        });
    }
    
     function fetch_course(institution_id){
        var university_id = $('#university_id').val(); 
        $.ajax({
            url: '<?php echo base_url("app/course/fetch_course"); ?>',
            type: 'POST',
            data: { institution_id: institution_id, university_id: university_id },
            success: function(data) {
                // Append HTML options to select element
                $('#course_id_select').html(data);
            }
        });
    }

</script>
<script>
    
$(document).ready(function() {
    $("#category_id").select2({
    dropdownParent: $("#ajax_modal")
    });
});

function get_subject(course_id){
        
     $.ajax({
        url: '<?php echo base_url("app/subjects/get_subject_by_course"); ?>',
        type: 'POST',
        data: { course_id: course_id },
        success: function(data) {
            // Append HTML options to select element
            $('#subject_id').html(data);
        }
    });    
        
    }
</script>