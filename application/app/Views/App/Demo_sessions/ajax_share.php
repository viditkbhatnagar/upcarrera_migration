<?php if (isset($session_id) && $session_id > 0){ ?>
<form method="post" action="<?= base_url('app/demo_sessions/share_link') ?>">
    <input type="hidden" name="session_id" value="<?= $session_id ?>">
    <input type="hidden" name="lead_name" value="<?= $lead_data['title'] ?>">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <div class="form-check form-check-outline form-check-dark mb-3">
                    <input class="form-check-input" type="checkbox" id="email_share" name="email_share" value="1" checked>
                    <label class="form-check-label" for="email_share">
                        Share to email
                    </label>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div>
                <label for="email" class="form-label">Email ID </label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Enter email" value="<?= $lead_data['email'] ?? '' ?>" required />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <div class="form-check form-check-outline form-check-dark mb-3">
                    <input class="form-check-input" type="checkbox" id="whatsapp_share" name="whatsapp_share" value="1">
                    <label class="form-check-label" for="whatsapp_share">
                        Share to WhatsApp
                    </label>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div>
                <label for="whatsapp_number" class="form-label">WhatsApp Number</label>
                <div class="col-sm-12">
                    <div class="input-group">
                        <div class="col-sm-3">
                            <select class="form-control select2" name="whatsapp_code">
                                <?php foreach ($country_code as $code => $country): ?>
                                    <?php $code_displayed = false; ?>
                                    <?php foreach ($country_code as $c => $ctry): ?>
                                        <?php if ($c === $code && !$code_displayed): ?>
                                            <option value="<?= $code ?>" <?= isset($lead_data['whatsapp_code']) && $lead_data['whatsapp_code'] == $code ? 'selected' : '' ?>><?= $code ?> - <?= $country ?></option>
                                            <?php $code_displayed = true; ?>
                                        <?php elseif ($c === $code): ?>
                                            <option value="<?= $code ?>"><?= $code ?> - <?= $ctry ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-9">
                            <input type="number" name="whatsapp" id="whatsapp" class="form-control" oninput="number_length(15, 'whatsapp')" placeholder="Enter WhatsApp number" value="<?= $lead_data['whatsapp'] ?? '' ?>" required />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
        </div>
    </div>
</form>
<?php }else{ ?>
    <p class="text-center">No Lead Assigned</p>
<?php } ?>
<script>
    $(document).ready(function() {
        $('#email_share').change(function() {
            $('#email').prop('required', this.checked);
        }).trigger('change');

        $('#whatsapp_share').change(function() {
            $('#whatsapp').prop('required', this.checked);
        }).trigger('change');
    });
</script>
