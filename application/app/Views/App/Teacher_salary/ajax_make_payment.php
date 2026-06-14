<form action="<?= base_url('app/teacher_salary/make_payment/' . $id) ?>" method="post">
    <div class="row">
        <div class="text-center fw-bold fs-20 mb-2">Salary of <?= date('M-Y', strtotime($month)) ?></div>
        <div class="col-6 form-group p-2">
            <label for="amount" class="form-label">Enter Amount <span class="text-danger">*</span></label>
            <input type="number" class="form-control" id="paying" name="paid_amount" placeholder="00.00" required onkeyup="checkAmounts()">
            <span style="font-size:10px; color:red;">Balance Amt: <?= number_format($balance, 2) ?></span>
            <input type="hidden" value="<?= $balance ?>" name="balance" id="balance">
        </div>
        
        <input type="hidden" value="<?= $id ?>" name="teacher_id">
        <input type="hidden" value="<?= $month ?>" name="month">
        <input type="hidden" value="<?= $total_paid ?>" name="paid" id="paid">
        <input type="hidden" value="<?= $salary_data['total_salary'] ?>" name="payable_amount" id="payable_amount">

        <div class="col-6 form-group p-2">
            <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
            <input type="date" class="form-control" id="payment_date" name="payment_date" value="<?= date('Y-m-d') ?>" required />
        </div>
        
        <div class="col-6 form-group p-2">
            <label for="reference" class="form-label">Reference Number <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="reference" name="reference_no" placeholder="" required>
        </div>
        
        <div class="col-6 form-group p-2">
            <label for="p_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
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
        
        // Check if paying amount is greater than 0
        if (paying <= 0) {
            $("#paying").val('');
            return;
        }

        if (paying > balance) {
            $("#paying").val(balance);
        }
    }
</script>
