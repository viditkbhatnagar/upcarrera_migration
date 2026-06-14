<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php if($id){ ?>
    <form action="<?=base_url('app/teachers/assign_teacher')?>" method="post">
        <div class="row g-3">
            <input type="hidden" name="user_id" value="<?=$id?>">
            <div class="col-lg-12">
                <div>
                    <label for="course_id" class="form-label">Class </label>
                    <select class="form-control select2" name="course_id" id="course_id" onchange="get_subject(this.value)" >
                        <option value="">Select Class</option>
                        <?php foreach($course_list as $course) { ?>
                        <option value="<?= $course['id']?>"><?= $course['title']?></option>
                          <?php 
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-12">
                <div>
                    <label for="subject_id" class="form-label">Subject </label>
                    <select class="form-control select2" name="subject_id" id="subject_id" >
                        <option value="">Choose Subject</option>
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