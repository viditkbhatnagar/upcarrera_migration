<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/invoice/update_due/'.$edit_data['id'])?>" method="post">
            <div class="row">
        
                <div class="col-lg-12">
                    <div>
                        <br>
                        <label for="due_date" class="form-label font-size-13 text-muted">Due Date<span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="due_date" name="due_date" required value="<?=$edit_data['due_date'] ?? ''?>"/>
                    </div>
                </div>
              
              
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end btn-save" type="submit">
                        <i class="ri-check-fill"></i> Save
                    </button>
                </div>
            </div>
        </form>
        <?php
    }
?>