<form action="<?= base_url('app/university/add') ?>" method="post" enctype="multipart/form-data">
    <div class="row">
        <!-- Photo -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
        </div>

        <!-- Name (Required) -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="title" class="form-label">Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Enter university name" required>
        </div>

        <!-- Category -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="category" class="form-label">Category</label>
            <select class="form-control" id="category" name="category">
                <option value="">Select Category</option>
                <option value="Central">Central</option>
                <option value="State">State</option>
                <option value="Private">Private</option>
                <option value="Deemed">Deemed</option>
                <option value="Open">Open</option>
            </select>
        </div>

        <!-- Year of Establishment -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="year_established" class="form-label">Year of Establishment</label>
            <input type="number" class="form-control" id="year_established" name="year_established" placeholder="Enter year of establishment">
        </div>

        

        <!-- Affiliations (Dynamic) -->
        <div class="col-12 col-md-6 form-group p-2">
            <label class="form-label">Affiliations</label>
            <div id="affiliations-wrapper">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="affiliations[]" placeholder="Enter affiliation">
                    <button type="button" class="btn btn-success add-affiliation">Add</button>
                </div>
            </div>
        </div>

        <!-- Accreditations (Dynamic) -->
        <div class="col-12 col-md-6 form-group p-2">
            <label class="form-label">Accreditations</label>
            <div id="accreditations-wrapper">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="accreditation[]" placeholder="Enter accreditation">
                    <button type="button" class="btn btn-success add-accreditation">Add</button>
                </div>
            </div>
        </div>
        <!-- Ranking (Dynamic) -->
        <div class="col-12 col-md-6 form-group p-2">
            <label class="form-label">Ranking</label>
            <div id="ranking-wrapper">
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="ranking[]" placeholder="Enter ranking">
                    <button type="button" class="btn btn-success add-ranking">Add</button>
                </div>
            </div>
        </div>
        
        <!-- Country (Required) -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="country" class="form-label">Country<span class="required text-danger">*</span></label>
            <select class="form-control select2" name="country_id" id="country" required>
                <option value="">Select a Country</option>
                <?php foreach ($countries as $country) { ?>
                    <option value="<?= $country['country_id'] ?>"><?= $country['country'] ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- State -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="state" class="form-label">State</label>
            <input type="text" class="form-control" id="state" name="state" placeholder="Enter state">
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="website" class="form-label">Website<span class="required text-danger">*</span></label>
            <input type="url" class="form-control" id="website" name="website" placeholder="Enter university website URL" required>
        </div>

        <!-- Email -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="email" class="form-label">Email<span class="required text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter university email address" required>
        </div>

        <div class="col-12 col-md-6 form-group p-2">
            <label for="phone" class="form-label">Phone<span class="required text-danger">*</span></label>
            <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter university phone number" required>
        </div>

        <!-- Address -->
        <div class="col-12 form-group p-2">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter address"></textarea>
        </div>
        
         <!-- Status -->
        <div class="col-12 col-md-6 form-group p-2">
            <label for="status" class="form-label">Status<span class="text-danger">*</span></label>
            <select class="form-control" id="statuss" name="status" required>
                <option value="1" selected>Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div class="col-12 col-md-6 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            dropdownParent: $("#ajax_modal")
        });

     
        $('.add-ranking').on('click', function() {
            $('#ranking-wrapper').append(`
                <div class="input-group mb-2">
                    <input type="number" class="form-control" name="ranking[]" placeholder="Enter ranking">
                    <button type="button" class="btn btn-danger remove-field">Remove</button>
                </div>
            `);
        });

        $('.add-affiliation').on('click', function() {
            $('#affiliations-wrapper').append(`
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="affiliations[]" placeholder="Enter affiliation">
                    <button type="button" class="btn btn-danger remove-field">Remove</button>
                </div>
            `);
        });

        $('.add-accreditation').on('click', function() {
            $('#accreditations-wrapper').append(`
                <div class="input-group mb-2">
                    <input type="text" class="form-control" name="accreditation[]" placeholder="Enter accreditation">
                    <button type="button" class="btn btn-danger remove-field">Remove</button>
                </div>
            `);
        });

        // Remove Field
        $(document).on('click', '.remove-field', function() {
            $(this).closest('.input-group').remove();
        });
    });
</script>
