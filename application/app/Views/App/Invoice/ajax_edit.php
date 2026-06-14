<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/invoice/edit/'.$edit_data['id'])?>" method="post">
             <div class="row">
        <div class="col-lg-6">
            <div>
                <br>
                <label for="interest_status" class="form-label font-size-13 text-muted">Select Course</label>
                <select class="form-control select2" name="course_id" id="course_id" required onchange="showStudents(this.value)";>
                    <option value="">Select Course</option>
                     <?php foreach($course_list as $course) { 
                        $selected_course = $course['id'] == $edit_data['course_id'] ? 'selected' : '';
                        echo "<option value = \" {$course['id']}\" {$selected_course} > {$course['title']}</option>";
                        }
                    ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <br>
                <label for="candidate_status_id" class="form-label font-size-13 text-muted">Select Candidate</label>
                <select class="form-control select2" name="user_id" id="users" required>
                    <option value="">Select Candidate</option>
                    <?php foreach($canditates as $st) { 
                        $selected_st = $st['id'] == $edit_data['user_id'] ? 'selected' : '';
                        echo "<option value = \" {$st['id']}\" {$selected_st} > {$st['title']}</option>";
                        }
                    ?>
                 
     
                </select>
            </div>
        </div>
        
         <div class="col-lg-4">
            <div>
                <br>
                <label for="fee_type" class="form-label font-size-13 text-muted">Fee Type</label>
                <select class="form-control select2" name="fee_type" id="fee_type" required >
                    <option value="">Select </option>\
                     <?php foreach($type_list as $type) { 
                        $selected_type = $type['id'] == $edit_data['fee_type'] ? 'selected' : '';
                        echo "<option value = \" {$type['id']}\" {$selected_type} > {$type['title']}</option>";
                        }
                    ?>
                    
                </select>
            </div>
        </div>
        
         <div class="col-lg-4">
            <div>
                <br>
                 <label for="total_amount" class="form-label font-size-13 text-muted">Total Amount</label>
                <input type="text" class="form-control" id="total_amount" name="total_amount" placeholder="Enter Amount" required value="<?=$edit_data['total_amount']?>"/>
            </div>
        </div>
        
         <div class="col-lg-4">
            <div>
                <br>
                 <label for="payable_amount" class="form-label font-size-13 text-muted">Payable Amount</label>
                <input type="text" class="form-control" id="payable_amount" name="payable_amount" placeholder="Enter Amount" required value="<?=$edit_data['payable_amount']?>" onkeyup="checkAmounts()"/>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <br>
                 <label for="inv_date" class="form-label font-size-13 text-muted">Invoice Date</label>
                <input type="date" class="form-control" id="inv_date" name="inv_date"  required value="<?=$edit_data['inv_date']?>"/>
            </div>
        </div>
        
          <div class="col-lg-6">
            <div>
                <br>
                 <label for="due_date" class="form-label font-size-13 text-muted">Due Date</label>
                <input type="date" class="form-control" id="due_date" name="due_date"  required value="<?=$edit_data['due_date']?>"/>
            </div>
        </div>
        
         
        <div class="col-lg-12">
            <div>
                <br>
                 <label for="remarks" class="form-label font-size-13 text-muted">Remarks</label>
                 <textarea class="form-control" name="remarks"><?=$edit_data['remarks']?></textarea>
            </div>
        </div>
      
      
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
        </form>
        <?php
    }
?>
<script>
    function checkAmounts() {
        var totalAmount = parseFloat($("#total_amount").val());
        var payableAmount = parseFloat( $("#payable_amount").val());

        if (isNaN(totalAmount) || isNaN(payableAmount)) {
            return;
        }

        if (payableAmount > totalAmount) {
            alert("Payable amount cannot be greater than total amount!");
            $("#payable_amount").val('');
            // You can also reset the payable amount field or take other actions here
        }
    }
</script>
<script>
     var base_url = '<?=base_url()?>';


    function showStudents(vl) {
        
        if(vl != '')
        {
            $.ajax({
                url: base_url+'app/invoice/getStudentsbycourse', // Replace with your controller method
                method: 'POST',
                data: { course:vl },
                success: function(response) {
                    
                    var response = JSON.parse(response);
                    
                    if (response.status == 1) 
                    {
                        var usersSelect = $('#users'); 
                        usersSelect.empty();
    
                        $.each(response.users, function(index, user) {
                            usersSelect.append('<option value="' + user.id + '">' + user.title + '</option>');
                        }); 
                        
                        $("#total_amount").val(response.amount);
                    } 
                    else 
                    {
                        $('#users').html('');
                        $("#total_amount").val('');
                        console.log('No users found');
                    }
                    
                },
                error: function(xhr, status, error) {
                    // Handle error if needed
                    console.error(xhr.responseText);
                }
            });
        }
    }
    
</script>