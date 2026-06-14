<?php
if (isset($edit_data)) {
?>
    <form autocomplete="off" action="<?= base_url('app/university/edit/' . $edit_data['id']) ?>" method="post" enctype="multipart/form-data">
        <div class="row">
            <!-- Photo -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="photo" class="form-label">Photo</label>
                <input type="file" class="form-control" id="photo" name="photo">
                <?php if (isset($edit_data['photo']) && $edit_data['photo']): ?>
                    <img src="<?= base_url(get_file($edit_data['photo'])) ?>" alt="Photo" class="img-thumbnail mt-2" width="100">
                <?php endif; ?>
            </div>

            <!-- Name -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="title" class="form-label">Name<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" value="<?= isset($edit_data['title']) ? $edit_data['title'] : '' ?>" placeholder="Enter university name" required>
            </div>

            <!-- Category -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="category" class="form-label">Category<span class="text-danger">*</span></label>
                <select class="form-control" id="category" name="category" required>
                    <option value="">Select Category</option>
                    <option value="Central" <?= isset($edit_data['category']) && $edit_data['category'] == 'Central' ? 'selected' : '' ?>>Central</option>
                    <option value="State" <?= isset($edit_data['category']) && $edit_data['category'] == 'State' ? 'selected' : '' ?>>State</option>
                    <option value="Private" <?= isset($edit_data['category']) && $edit_data['category'] == 'Private' ? 'selected' : '' ?>>Private</option>
                    <option value="Deemed" <?= isset($edit_data['category']) && $edit_data['category'] == 'Deemed' ? 'selected' : '' ?>>Deemed</option>
                    <option value="Open" <?= isset($edit_data['category']) && $edit_data['category'] == 'Open' ? 'selected' : '' ?>>Open</option>
                </select>
            </div>

            <!-- Year of Establishment -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="year_established" class="form-label">Year of Establishment</label>
                <input type="number" class="form-control" id="year_established" name="year_established" value="<?= isset($edit_data['year_established']) ? $edit_data['year_established'] : '' ?>" placeholder="Enter year (e.g., 1990)">
            </div>

            <!-- Dynamic Affiliations -->
            <div class="col-12 col-md-6 form-group p-2">
                <label class="form-label">Affiliations</label>
                <div id="affiliations-wrapper">
                    <?php
                    $affiliations = json_decode($edit_data['affiliations'] ?? '[]', true);
                    if (!empty($affiliations)) {
                        foreach ($affiliations as $affiliation) { ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="affiliations[]" value="<?= htmlspecialchars($affiliation) ?>" placeholder="Enter affiliation">
                                <button type="button" class="btn btn-danger remove-field">Remove</button>
                            </div>
                    <?php }
                    } ?>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="affiliations[]" placeholder="Enter affiliation">
                        <button type="button" class="btn btn-success add-affiliation">Add</button>
                    </div>
                </div>
            </div>

            <!-- Dynamic Accreditations -->
            <div class="col-12 col-md-6 form-group p-2">
                <label class="form-label">Accreditations</label>
                <div id="accreditations-wrapper">
                    <?php
                    $accreditations = json_decode($edit_data['accreditation'] ?? '[]', true);
                    if (!empty($accreditations)) {
                        foreach ($accreditations as $accreditation) { ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="accreditation[]" value="<?= htmlspecialchars($accreditation) ?>" placeholder="Enter accreditation">
                                <button type="button" class="btn btn-danger remove-field">Remove</button>
                            </div>
                    <?php }
                    } ?>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="accreditation[]" placeholder="Enter accreditation">
                        <button type="button" class="btn btn-success add-accreditation">Add</button>
                    </div>
                </div>
            </div>

            <!-- Dynamic Ranking -->
            <div class="col-12 col-md-6 form-group p-2">
                <label class="form-label">Ranking</label>
                <div id="ranking-wrapper">
                    <?php
                    $rankings = json_decode($edit_data['ranking'] ?? '[]', true);
                    if (!empty($rankings)) {
                        foreach ($rankings as $ranking) { ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="ranking[]" value="<?= htmlspecialchars($ranking) ?>" placeholder="Enter ranking">
                                <button type="button" class="btn btn-danger remove-field">Remove</button>
                            </div>
                    <?php }
                    } ?>
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="ranking[]" placeholder="Enter ranking">
                        <button type="button" class="btn btn-success add-ranking">Add</button>
                    </div>
                </div>
            </div>

            <!-- Intakes -->
            <!--<div class="col-12 col-md-6 form-group p-2">-->
            <!--    <label for="intakes" class="form-label">Intakes</label>-->
            <!--    <textarea class="form-control" id="intakes" name="intakes" placeholder="Enter intake details"><?= isset($edit_data['intakes']) ? $edit_data['intakes'] : '' ?></textarea>-->
            <!--</div>-->

            <!-- Country -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="country_id" class="form-label">Country<span class="text-danger">*</span></label>
                <select class="form-control select2" id="country_id" name="country_id" required>
                    <option value="">Select Country</option>
                    <?php foreach ($countries as $country): ?>
                        <option value="<?= $country['country_id'] ?>" <?= isset($edit_data['country_id']) && $edit_data['country_id'] == $country['country_id'] ? 'selected' : '' ?>><?= $country['country'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- State -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="state" class="form-label">State</label>
                <input type="text" class="form-control" id="state" name="state" value="<?= isset($edit_data['state']) ? $edit_data['state'] : '' ?>" placeholder="Enter state">
            </div>

            <!-- Website -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="website" class="form-label">Website<span class="text-danger">*</span></label>
                <input type="url" class="form-control" id="website" name="website" value="<?= isset($edit_data['website']) ? $edit_data['website'] : '' ?>" placeholder="Enter website URL" required>
            </div>

            <!-- Email -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="email" class="form-label">Email<span class="text-danger">*</span></label>
                <input type="email" class="form-control" id="email" name="email" value="<?= isset($edit_data['email']) ? $edit_data['email'] : '' ?>" placeholder="Enter email" required>
            </div>

            <!-- Phone -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="phone" class="form-label">Phone<span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="phone" name="phone" value="<?= isset($edit_data['phone']) ? $edit_data['phone'] : '' ?>" placeholder="Enter phone number" required>
            </div>

            <!-- Address -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" placeholder="Enter address"><?= isset($edit_data['address']) ? $edit_data['address'] : '' ?></textarea>
            </div>

            <!-- Status -->
            <div class="col-12 col-md-6 form-group p-2">
                <label for="status" class="form-label">Status<span class="text-danger">*</span></label>
                <select class="form-control" id="statuss" name="status" required>
                    <option value="1" <?= isset($edit_data['status']) && $edit_data['status'] == '1' ? 'selected' : '' ?>>Active</option>
                    <option value="0" <?= isset($edit_data['status']) && $edit_data['status'] == '0' ? 'selected' : '' ?>>Inactive</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div class="col-12 col-md-6 p-2">
                <button class="btn btn-success float-end" type="submit">
                    <i class="ri-check-fill"></i> Save
                </button>
            </div>
        </div>
    </form>
    <script>
        $(document).ready(function() {
            $('.select2').select2();

            // Dynamic Add/Remove for Ranking
            $(document).on('click', '.add-ranking', function() {
                $('#ranking-wrapper').append(`
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="ranking[]" placeholder="Enter ranking">
                        <button type="button" class="btn btn-danger remove-field">Remove</button>
                    </div>
                `);
            });

            // Dynamic Add/Remove for Affiliations
            $(document).on('click', '.add-affiliation', function() {
                $('#affiliations-wrapper').append(`
                    <div class="input-group mb-2">
                        <input type="text" class="form-control" name="affiliations[]" placeholder="Enter affiliation">
                        <button type="button" class="btn btn-danger remove-field">Remove</button>
                    </div>
                `);
            });

            // Dynamic Add/Remove for Accreditations
            $(document).on('click', '.add-accreditation', function() {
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
<?php } ?>