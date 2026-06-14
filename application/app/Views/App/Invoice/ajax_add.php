<form action="<?=base_url('app/invoice/add')?>" method="post">
    <div class="row">
        <div class="col-lg-12">
            <div>
                <label for="date" class="form-label font-size-13 text-muted">Invoice Date</label>
                <input type="date" class="form-control" id="date" name="date" value="<?=date('Y-m-d')?>" required readonly />
            </div>
        </div>
        <div class="col-lg-12">
            <div>
                <br>
                <label for="candidate_status_id" class="form-label font-size-13 text-muted">Student<span class="text-danger">*</span></label>
                <select class="form-control select2" name="student_id" id="student_id" onchange="get_enrolled_courses(this.value)" required>
                    <option value="">Select Student</option>
                   <?php foreach($students as $st) { ?>
                        <option value="<?= $st['id']?>"><?= $st['name']?></option>
                    <?php 
                    }
                    ?>
     
                </select>
            </div>
        </div>
        <br>
        <div class="col-lg-12">
            <label for="" class="form-label font-size-13 text-muted">Course<span class="text-danger">*</span></label>
            <select class="form-control" name="course_id" id="course_id" onchange="get_enrolled_courses_by_semester(this.value)" required>
                <option value="">choose course</option>
            </select>
        </div>
        <br>
        <div class="col-lg-12">
            <div>
                <label for="" class="form-label font-size-13 text-muted">Semester<span class="text-danger">*</span></label>
                <select class="form-control" name="semester_id" id="semester_id" onchange="get_semesters_amount(this.value)" required>
                    <option value="">choose Semester</option>
                </select>
            </div>
        </div>
        
         <div class="col-lg-12">
            <div>
                <br>
                 <label for="total_amount" class="form-label font-size-13 text-muted">Total Amount<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="Enter Amount" required />
            </div>
        </div>
        
         <div class="col-lg-12">
            <div>
                <br>
                 <label for="discount_amount" class="form-label font-size-13 text-muted">Discount Amount<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="discount_amount" name="discount_amount" placeholder="Enter Discount" required onkeyup="checkAmounts()"/>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <br>
                <label for="due_date" class="form-label font-size-13 text-muted">Due Date<span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="due_date" name="due_date" required/>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <br>
                 <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                 <textarea class="form-control" name="remarks"></textarea>
            </div>
        </div>
      
      
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>
<script>
    function get_enrolled_courses(student_id){
        
        $.ajax({
            url: '<?php echo base_url("app/students/get_enrolled_courses"); ?>',
            type: 'POST',
            data: { student_id: student_id },
            success: function(data) {
                // Append HTML options to select element
                $('#course_id').html(data);
            }
        });
    }
    
    function get_enrolled_courses_by_semester(course_id){
        
        $.ajax({
            url: '<?php echo base_url("app/semester/fetch_semesters"); ?>',
            type: 'POST',
            data: { course_id: course_id },
            success: function(data) {
                // Append HTML options to select element
                $('#semester_id').html(data);
            }
        });
    }
    function get_semesters_amount(semester_id) {
        $.ajax({
            url: '<?php echo base_url("app/semester/fetch_semesters_amount"); ?>',
            type: 'POST',
            data: { semester_id: semester_id },
            dataType: 'json',  // Expecting JSON response
            success: function(response) {
                if (response.error) {
                    // If an error message is returned, display it
                    $('#total_amount').val(response.error);
                } else {
                    // Otherwise, display the semester fee
                    $('#total_amount').val(response.semester_fee);
                }
            },
            error: function() {
                // Handle AJAX request error
                alert('An error occurred while fetching the semester fee.');
            }
        });
    }
</script>
<script>
    function checkAmounts() {
        var totalAmount = parseFloat($("#total_amount").val());
        var discountAmount = parseFloat( $("#discount_amount").val());

        if (isNaN(totalAmount) || isNaN(discountAmount)) {
            return;
        }

        if (discountAmount > totalAmount) {
            alert("Discount amount cannot be greater than total amount!");
            $("#discount_amount").val('');
        }
    }
    
    $(document).ready(function() {
        $('.select2').select2();
        
        // Bind select2 for modals
        $("#student_id").select2({
            dropdownParent: $("#ajax_modal")
        });
    });
</script>
