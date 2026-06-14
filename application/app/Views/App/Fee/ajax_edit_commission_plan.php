<?php
    if (isset($edit_data)){
        ?>
            <form action="<?=base_url('app/fee/edit_commission_plan/'.$edit_data['id'])?>" method="post" enctype="multipart/form-data">
                <div class="row">
                     <div class="form-group mb-3">
                        <label for="expected_commission_amount">Expected Commission Amount</label>
                        <input type="hidden" id="balance_commission" name="balance_commission" value="<?= $balance_commission ?>" max="<?= $balance_commission ?>">
                        <input type="number" step="0.01" class="form-control" id="expected_commission_amount" max="<?= $balance_commission ?>" name="expected_commission_amount" value="<?= $edit_data['expected_commission_amount'] ?>" placeholder="Amount Expected in Rs" required>
                      </div>
                    
                      <div class="form-group mb-3">
                        <label for="expected_date">Expected Date</label>
                        <input type="date" class="form-control" id="expected_date" name="expected_date" value="<?= $edit_data['expected_date'] ?>" required>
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
        const balance = document.getElementById('balance_commission');
        const input = document.getElementById('expected_commission_amount');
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
