<form action="<?=base_url('app/upload_document/add')?>" method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Title" required>
            <input type="hidden" name="candidate_id" value="<?=$canditate?>" required>
        </div>
        
        <div class="col-12 form-group p-2">
                <label for="course_id" class="form-label">Document Type </label>
                <select class="form-control select2" name="document_type" id="document_type" >
                    <option value="">Select Document Type</option>
                    <?php foreach($document_type as $doc) { ?>
                    <option value="<?= $doc['id']?>"><?= $doc['title']?></option>
                      <?php 
                        }
                    ?>
                </select>
        </div>
        <div class="col-12 form-group p-2">
            <label for="document" class="form-label">Upload Document</label>
            <input type="file" class="form-control" id="document" name="document" required>
        </div>
        
        
      
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>