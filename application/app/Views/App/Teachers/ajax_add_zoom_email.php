<form action="<?=base_url('app/teachers/add_zoom_email/'.$tecaher_id)?>" method="post" enctype="multipart/form-data" id="myForm">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="zoom_email" class="form-label">Zoom Email<span class="required text-danger">*</span></label>
            <input type="email" class="form-control" name="zoom_email" id="zoom_email" placeholder="Zoom Email" value="<?= $edit_data['zoom_email'] ?? '' ?>" required>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
        </div>
    </div>
</form>
