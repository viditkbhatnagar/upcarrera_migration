<form action="<?= base_url('app/fee/add_commission_plan/'.$student_id) ?>" method="post">
  <div class="form-group mb-3">
    <label for="expected_commission_amount">Expected Commission Amount</label>
    <input type="number" step="0.01" class="form-control" id="expected_commission_amount" name="expected_commission_amount" value="<?= $balance_commission ?>" max="<?= $balance_commission ?>" placeholder="Amount Expected in Rs" required>
  </div>

  <div class="form-group mb-3">
    <label for="expected_date">Expected Date</label>
    <input type="date" class="form-control" id="expected_date" name="expected_date" required>
  </div>

  <button type="submit" class="btn btn-primary">Submit</button>
</form>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('expected_commission_amount');
        const max = parseFloat(input.max);
    
        input.addEventListener('input', function () {
            const val = parseFloat(this.value);
            if (val > max) {
                this.value = max;
                alert("You cannot enter more than ₹" + max);
            }
        });
    });
</script>
