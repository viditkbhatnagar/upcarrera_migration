<form action="<?= base_url('app/student_fee/add/' . $id) ?>" method="post">
    <div class="row">
        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="installment_details" class="form-label">Installment Details</label>
                <input type="text" class="form-control" id="installment_details" name="installment_details" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" class="form-control" id="amount" name="amount" placeholder="INR" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="due_date" class="form-label">Due Date</label>
                <input type="date" class="form-control" id="due_date" name="due_date" required>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="payment_mode" class="form-label">Mode of Payment</label>
                <select class="form-control" id="payment_mode" name="payment_mode" required>
                    <option value="">Select Mode</option>
                    <option value="Online">Online</option>
                    <option value="Cash">Cash</option>
                    <option value="Cheque">Cheque</option>
                </select>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="payment_to" class="form-label">Payment To</label>
                <select class="form-control" id="payment_to" name="payment_to" required>
                    <option value="">-- Select any --</option>
                    <option value="upCarrera">upCarrera</option>
                    <option value="University">University</option>
                </select>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="form-group">
                <label for="status" class="form-label">Status</label>
                <select class="form-control" id="payment_status" name="status" required>
                    <option value="">Select Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                    <!--<option value="Due">Due</option>-->
                    <!--<option value="Over Due">Over Due</option>-->
                </select>
            </div>
        </div>

        <!-- Payment Date Field (Hidden by default) -->
        <div class="col-12 col-md-6" id="payment_date_div" style="display: none;">
            <div class="form-group">
                <label for="payment_date" class="form-label">Payment Date</label>
                <input type="date" class="form-control" id="payment_date" name="payment_date">
            </div>
        </div>

        <div class="col-12">
            <div class="text-end mt-3">
                <button type="submit" class="btn btn-success">
                    <i class="ri-check-fill me-1"></i>Save
                </button>
            </div>
        </div>
    </div>
</form>

<script>
    let statusSelect = document.getElementById("payment_status");
    let paymentDateDiv = document.getElementById("payment_date_div");

    function togglePaymentDate() {
        if (statusSelect.value === "Paid") {
            paymentDateDiv.style.display = "block";
        } else {
            paymentDateDiv.style.display = "none";
            document.getElementById("payment_date").value = ""; // clear if hidden
        }
    }

    // Initial check (useful for edit mode)
    togglePaymentDate();

    // On change event
    statusSelect.addEventListener("change", togglePaymentDate);
</script>