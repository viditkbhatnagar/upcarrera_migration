<form action="<?=base_url('app/payment/add')?>" method="post">
    <div class="row">
        
        <div class="col-6 form-group p-2">
            <label for="amount" class="form-label">Enter Amount</label>
            <input type="number" class="form-control" id="paying" name="paid_amount" placeholder="00.00" required onkeyup="checkAmounts()">
            <?php
                $bal = $edit_data['payable_amount'] - $paid;
            ?>
            <span style="font-size:10px; color:red;">Balance Amt: <?=number_format($bal,2)?></span>
            <input type="hidden" value="<?=$bal?>" name="balance" id="balance">
            <input type="hidden" value="<?=$course_id?>" name="course_id" id="balance">

        </div>
        
            <input type="hidden" value="<?=$invoice_id?>" name="invoice_id">
            <input type="hidden" value="<?=$user_id?>" name="user_id">
            <input type="hidden" value="<?=$paid?>" name="paid" id="paid">
            <input type="hidden" value="<?=$edit_data['payable_amount']?>" name="payable_amount" id="payable_amount">

        <div class="col-6 form-group p-2">
            <label for="payment_date" class="form-label">Payment Date</label>
            <input type="date" class="form-control" id="payment_date" name="payment_date" value="<?=date('Y-m-d')?>" required />
          
        </div>
        
        <div class="col-6 form-group p-2">
            <label for="reference" class="form-label">Reference Number</label>
            <input type="text" class="form-control" id="reference" name="reference_no" placeholder="" required>
        </div>
        
        <div class="col-6 form-group p-2">
            <label for="p_method" class="form-label">Payment Method</label>
            <select class="form-control select2" name="payment_type" id="payment_method" required >
                <option value="">Select </option>
                <option value="cash">Cash </option>
                <option value="cheque">Cheque </option>
                <option value="bank">Bank </option>
                    
            </select>
        </div>
        
         <div class="col-12 form-group p-2">
            <label for="remark" class="form-label">Remarks</label>
            <textarea class="form-control" id="remark" name="remark"></textarea>
        </div>
        
      
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>

<script>
    function checkAmounts() {
        var paying = parseFloat($("#paying").val());
        var balance = parseFloat($("#balance").val());

        if (isNaN(paying) || isNaN(balance)) {
            return;
        }
        

        if (paying > balance) {
            $("#paying").val(balance);
            // You can also reset the payable amount field or take other actions here
        }
    }

</script>