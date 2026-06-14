<?php
    if (isset($edit_data)){
?>
        <form action="<?=base_url('app/fee/edit_amount_received/'.$edit_data['id'])?>" method="post" enctype="multipart/form-data">
            <div class="row">
                 <div class="form-group mb-3">
                    <label for="amount_received">Amount received</label>
                    <input type="hidden" id="balance_amount" name="balance_amount" value="<?= $expected_commission_amount ?>" max="<?= $expected_commission_amount ?>">
                    <input type="number" step="0.01" class="form-control" id="amount_received" name="amount_received"  max="<?= $expected_commission_amount ?>" value="<?= $edit_data['amount_received'] ?>" placeholder="Amount Expected in Rs" required>
                  </div>
                
                  <div class="form-group mb-3">
                    <label for="amount_received_date">Amount received Date</label>
                    <input type="date" class="form-control" id="amount_received_date" name="amount_received_date" value="<?= $edit_data['amount_received_date'] ?>" required>
                  </div>
                
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
<?php
    }
?>


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const balance = document.getElementById('balance_amount');
        const input = document.getElementById('amount_received');
        const max = parseFloat(balance?.value ?? 0);

        input.addEventListener('input', function () {
            const val = parseFloat(this.value);
            if (val > max) {
                this.value = max;
                alert("You cannot enter more than ₹" + max);
            }
        });
    });
</script>
