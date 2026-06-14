<form action="<?= base_url('app/fee_management/add_special_fee/' . $student_id) ?>" 
      method="post">

    <div class="modal-body">

        <div class="mb-3">
            <label class="form-label">Special Fee Amount</label>
<input type="number" 
       name="special_fee" 
       class="form-control" 
       step="0.01"
       value="<?= $existing['special_fee'] ?? '' ?>"
       required>

        </div>

        <div class="mb-3">
            <label class="form-label">Reason</label>
            <textarea name="reason"
                    class="form-control"
                    rows="3"><?= $existing['reason'] ?? '' ?></textarea>

        </div>

    </div>

    <div class="modal-footer">
        <button type="button" 
                class="btn btn-light" 
                data-bs-dismiss="modal">
            Cancel
        </button>

        <button type="submit" 
                class="btn btn-primary">
            Save Special Fee
        </button>
    </div>

</form>
