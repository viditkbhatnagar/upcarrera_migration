<?php
    if (isset($edit_data)){
        ?>
        <form action="<?=base_url('app/upload_document/edit/'.$edit_data['id'])?>" method="post"  enctype="multipart/form-data">
            <div class="row">
                <div class="col-12 form-group p-2">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= $edit_data['title']?>" placeholder="Title" required>
                    <input type="hidden" name="candidate_id" value="<?=$edit_data['candidate_id']?>" required>

                </div>
                
                <div class="col-12 form-group p-2">
                        <label for="course_id" class="form-label">Document Type</label>
                        <select class="form-control select2" name="document_type" id="document_type" >
                            <option value="">Select Document Type</option>
                            <?php foreach($document_type as $doc) { 
                                $selected_doc = $doc['id'] == $edit_data['document_type'] ? 'selected' : '';
                                echo "<option value = \" {$doc['id']}\" {$selected_doc} > {$doc['title']}</option>";
                             
                                }
                            ?>
                        </select>
                </div>
                
                <div class="col-12 form-group p-2">
                    <label for="document" class="form-label">Upload Document</label>
                    <input type="file" class="form-control" id="document" name="document" >
                </div>
            
            
                   
                
                
        
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end btn-save" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>