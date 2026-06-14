<form action="<?= base_url('app/specialisation/add') ?>" method="post" onsubmit="return submitFeeStructure()" enctype="multipart/form-data">
    <div class="row">
        <input type="hidden" id="course_id" name="course_id" value="<?= $course_id ?>">
        
        <div class="form-group mt-2">
            <label for="Specialisation-name" class="form-label">Specialisation Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="Specialisation-name" name="specialisation_name" placeholder="Enter Specialisation Name" required>
        </div>
        <div class="form-group mt-2">
            <label for="Specialisation-description" class="form-label">Description</label>
            <textarea class="form-control" id="Specialisation-description" name="description" rows="3" placeholder="Enter Description"></textarea>
        </div>

        <!-- Dynamic Fee Structure -->
        <div class="col-12 form-group p-2">
            <label for="fee_structure" class="form-label">Fee Structure<span class="required text-danger">*</span></label>
            <table class="table" id="fee-structure-table">
                <thead>
                    <tr>
                        <th>Fee Name</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="fee-structure-body">
                    <tr>
                        <td><input type="text" class="form-control" name="fee_name[]" placeholder="Enter Fee Name" required></td>
                        <td><input type="number" class="form-control fee-amount" name="fee_amount[]" placeholder="Enter Amount" oninput="calculateTotal()" required></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removeFeeRow(this)">Remove</button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm" onclick="addFeeRow()">Add Row</button>
            <div class="mt-2">
                <strong>Total Fee:</strong> <span id="total-amount">0</span>
                <input type="hidden" id="total-amount-field" name="total_amount">
            </div>
            <input type="hidden" name="fee_structure" id="fee-structure-json" required>
        </div>

        <!-- Point -->
        <div class="col-12 form-group p-2">
            <label for="point" class="form-label">Point</label>
            <input type="number" class="form-control" id="point" name="point" rows="3" placeholder="Enter Point (Optional)">
        </div>

        <div class="col-12 form-group text-end">
            <button type="submit" class="btn btn-success">Save Specialisation</button>
        </div>
    </div>
</form>

<script>

    // Handle form submission
    function submitFeeStructure() {
        try {

            let feeStructure = [];
            document.querySelectorAll('#fee-structure-body tr').forEach(function(row) {
                let feeName = row.querySelector('[name="fee_name[]"]').value.trim();
                let feeAmount = row.querySelector('[name="fee_amount[]"]').value.trim();
                if (feeName && feeAmount) {
                    feeStructure.push({
                        name: feeName,
                        amount: feeAmount
                    });
                }
            });

            document.getElementById('fee-structure-json').value = JSON.stringify(feeStructure);


            console.log("Form data prepared successfully!");
            return true; 

        } catch (error) {
            console.error("Error in submitFeeStructure:", error);
            alert("An error occurred while preparing the form data. Please try again.");
            return false; 
        }
    }

    function addFeeRow() {
        let newRow = `
            <tr>
                <td><input type="text" class="form-control" name="fee_name[]" placeholder="Enter Fee Name" required></td>
                <td><input type="number" class="form-control fee-amount" name="fee_amount[]" placeholder="Enter Amount" oninput="calculateTotal()" required></td>
                <td><button type="button" class="btn btn-danger btn-sm" onclick="removeFeeRow(this)">Remove</button></td>
            </tr>`;
        document.getElementById('fee-structure-body').insertAdjacentHTML('beforeend', newRow);
    }

    function removeFeeRow(button) {
        button.closest('tr').remove();
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.fee-amount').forEach(function(input) {
            let value = parseFloat(input.value);
            if (!isNaN(value)) total += value;
        });
        document.getElementById('total-amount').textContent = total;
        document.getElementById('total-amount-field').value = total;
    }
</script>
