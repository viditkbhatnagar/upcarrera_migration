<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/permissions/edit/'.$edit_data['id'])?>" method="post">
            <div class="row">
                    <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="<?= $edit_data['title']?>"  required>
            </div>
              <div class="col-12 form-group p-2">
            <label for="slug" class="form-label">Slug</label>
            <input type="text" class="form-control" id="slug" name="slug" value="<?= $edit_data['slug']?>"  required>
            </div>
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end btn-save" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>