<?php
    if (isset($edit_data)){
        ?>
            <form action="<?=base_url('app/fee/edit_commission/'.$edit_data['id'])?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-12 form-group p-2">
                        <label for="name" class="form-label">Commission<span class="required text-danger">*</span></label>
                        <input type="number" class="form-control" name="upcarrera_commission" id="upcarrera_commission"  value="<?= (int)$edit_data['upcarrera_commission'] ?>" placeholder="Amount in Rs" required>
                    </div>
                    
                    <div class="col-12 p-2">
                        <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
                    </div>
                </div>
            </form>
        <?php
    }
?>