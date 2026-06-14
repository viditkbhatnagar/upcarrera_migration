<form action="<?= base_url('app/fee_management/add_installment/' . $student_id) ?>" method="post"
    onsubmit="return validateAmount()">
    <div class="row">

        <input type="hidden" id="course_id" name="course_id" value="<?= $course_id ?>">

        <!-- Course Info Section -->
        <div class="col-12 mb-3">
            <div class="d-flex justify-content-between align-items-center p-3 border rounded bg-light">
                <div>
                    <h6 class="mb-1 text-muted">Total Course Amount</h6>

                    <?php if (!empty($special_fee)) : ?>
                        <div>
                            <small class="text-muted">
                                Actual: ₹ <?= number_format($actual_amount, 2) ?>
                            </small><br>
                            <h4 class="text-success m-0">
                                ₹ <?= number_format($total_course_amount, 2) ?>
                                <span class="badge bg-success ms-1">Special Fee Applied</span>
                            </h4>
                        </div>
                    <?php else: ?>
                        <h4 class="text-primary m-0">
                            ₹ <?= number_format($total_course_amount, 2) ?>
                        </h4>
                    <?php endif; ?>
                        <input type="hidden" id="remaining_raw" value="<?= $not_added_amount ?>">

                </div>
                <div>
                    <h6 class="mb-1 text-muted">Unassigned Installment Amount</h6>
                    <h4 class="text-danger m-0" id="unassigned_amount">₹ <?= number_format($not_added_amount, 2) ?></h4>
                </div>
            </div>
        </div>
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

<script>
function validateAmount() {

    const unassignedAmount = parseFloat(
        document.getElementById('remaining_raw').value
    );

    const installmentAmount = parseFloat(
        document.getElementById('amount').value
    );

    if (installmentAmount > unassignedAmount) {
        alert("Installment amount cannot exceed remaining amount (" + unassignedAmount + ")");
        return false;
    }

    return true;
}
</script>
