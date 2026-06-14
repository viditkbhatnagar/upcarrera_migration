<?php
if (isset($edit_data)) {
?>
<form autocomplete="off" action="<?= base_url('app/specialisation/edit/' . $edit_data['id']) ?>" onsubmit="submitFeeStructure()"
    method="post" enctype="multipart/form-data">
    <div class="row">
        
        <input type="hidden" id="course_id" name="course_id" value="<?= $edit_data['course_id'] ?>">
        
        <!-- Full Name -->
        <div class="col-12 col-md-12 form-group p-2">
            <label for="title" class="form-label">Specialisation<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="specialisation_name" name="specialisation_name" placeholder="Enter Full Name"
                value="<?= $edit_data['title'] ?>" required>
        </div>
        
        <div class="col-12 col-md-12 form-group p-2">
            <label for="title" class="form-label">Description<span class="required text-danger">*</span></label>
            <textarea class="form-control" id="description" name="description" placeholder="Enter description"required> <?= $edit_data['description'] ?> </textarea>
        </div>

        <!-- Dynamic Fee Structure -->
        <div class="col-12 form-group p-2">
            <label for="fee_structure" class="form-label">Fee Structure<span
                    class="required text-danger">*</span></label>
            <table class="table" id="fee-structure-table">
                <thead>
                    <tr>
                        <th>Fee Name</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="fee-structure-body">
                    <?php if (!empty($edit_data['fee_structure'])): ?>
                    <?php foreach (json_decode($edit_data['fee_structure'], true) as $fee): ?>
                    <tr>
                        <td>
                            <input type="text" class="form-control" name="fee_name[]"
                                value="<?= htmlspecialchars($fee['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="Enter Fee Name" required>
                        </td>
                        <td>
                            <input type="number" class="form-control fee-amount" name="fee_amount[]"
                                value="<?= htmlspecialchars($fee['amount'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                placeholder="Enter Amount" oninput="calculateTotal()" required>
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm"
                                onclick="removeFeeRow(this)">Remove</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            <button type="button" class="btn btn-primary btn-sm" onclick="addFeeRow()">Add Row</button>
            <div class="mt-2">
                <strong>Total Fee:</strong> <span id="total-amount">
                    <?= htmlspecialchars($edit_data['total_amount'] ?? 0, ENT_QUOTES, 'UTF-8') ?>
                </span>
                <input type="hidden" id="total-amount-field" name="total_amount"
                    value="<?= htmlspecialchars($edit_data['total_amount'] ?? 0, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <input type="hidden" name="fee_structure" id="fee-structure-json"
                value="<?= htmlspecialchars($edit_data['fee_structure'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <!-- Point -->
        <div class="col-12 form-group p-2">
            <label for="point" class="form-label">Point</label>
            <input type="number" class="form-control" id="point" name="point" rows="3"
                placeholder="Enter Point (Optional)" value="<?= $edit_data['point'] ?>">
        </div>

        <div class="col-12 form-group text-end">
            <button type="submit" class="btn btn-success">Update Specialisation</button>
        </div>
    </div>
</form>

<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>


<script>

    function submitFeeStructure() {

        let feeStructure = [];
        document.querySelectorAll('#fee-structure-body tr').forEach(function (row) {
            let feeName = row.querySelector('[name="fee_name[]"]').value;
            let feeAmount = row.querySelector('[name="fee_amount[]"]').value;
            if (feeName && feeAmount) {
                feeStructure.push({ name: feeName, amount: feeAmount });
            }
        });
        document.getElementById('fee-structure-json').value = JSON.stringify(feeStructure);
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
        document.querySelectorAll('.fee-amount').forEach(function (input) {
            let value = parseFloat(input.value);
            if (!isNaN(value)) total += value;
        });
        document.getElementById('total-amount').textContent = total;
        document.getElementById('total-amount-field').value = total;
    }

    calculateTotal();
</script>


<?php
}
?>