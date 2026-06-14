<form action="<?=base_url('app/university_commission/collect')?>" method="post">
    <div class="row">
        <input type="hidden" name="invoice_id" value="<?=$invoice_id?>"> 
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Amount</label>
            <input type="number" class="form-control" id="university_commission" name="collected_commison" placeholder="Amount to be collected" required 
                   max="<?=$university_commision_amount?>" 
                   oninput="validateAmount()">
            <small class="form-text text-muted">Maximum amount: <span id="max-amount"><?=$university_commision_amount?></span></small>
        </div>
        
        <div class="col-12 form-group p-2">
            <label for="remaining-amount" class="form-label">Remaining Amount</label>
            <span id="remaining-amount" class="badge bg-info"><?=$university_commision_amount?></span> <!-- Initial Remaining Amount -->
        </div>

        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        // Set the max commission limit (this can be dynamic if needed)
        const maxCommissionAmount = <?=$university_commision_amount?>;  // Use PHP to inject the max amount value
        
        // Set initial max amount in the span element
        $('#max-amount').text(maxCommissionAmount);
        
        // Handle input change and update remaining amount
        $('#university_commission').on('input', function() {
            let enteredAmount = parseFloat($(this).val()) || 0;
            let remainingAmount = maxCommissionAmount - enteredAmount;
            
            // Ensure the remaining amount is not negative
            if (remainingAmount < 0) remainingAmount = 0;

            // Update the remaining amount in the span
            $('#remaining-amount').text(remainingAmount);
        });

        // Function to validate the entered amount
        window.validateAmount = function() {
            let enteredAmount = parseFloat($('#university_commission').val()) || 0;
            if (enteredAmount > maxCommissionAmount) {
                // If the entered value exceeds the max, clear the input
                $('#university_commission').val('');
                $('#remaining-amount').text(0); // Reset remaining amount
            }
        };
    });
</script>
