<form action="<?=base_url('app/country/add')?>" method="post">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Title" required>
        </div>
        <div class="col-12 form-group p-2">
            <label for="short_description" class="form-label">Short Name</label>
            <input type="text" class="form-control" id="short_description" name="short_description" placeholder="Short Name" required>
        </div>
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>