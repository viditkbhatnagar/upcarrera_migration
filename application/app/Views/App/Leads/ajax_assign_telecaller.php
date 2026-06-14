<?php
    if (isset($lead_id)){
        ?>
        <form method="post" action="<?=base_url('app/leads/update_telecaller')?>" >
            <input type="hidden" name="lead_id" value="<?=$lead_id?>">
            <div class="row g-3">
                <div class="col-lg-12">
                    <div>
                        <label for="telecaller_id" class="form-label font-size-13 text-muted">Telecaller</label>
                        <select class="form-control select2" name="telecaller_id" id="telecaller_id" required>
                            <option value="">Select Telecaller</option>
                            <?php
                            if (isset($telecallers)){
                                foreach ($telecallers as $telecaller){
                                    $selected_telecaller = $telecaller['id'] == $edit_data['telecaller_id'] ? 'selected':'';
                                    echo "<option value=\"{$telecaller['id']}\" {$selected_telecaller}>{$telecaller['name']}</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-12 p-2">
                    <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i>Save</button>
                </div>
            </div>
        </form>
        <?php
    }
?>

  