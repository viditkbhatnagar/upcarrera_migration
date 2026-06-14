<form action="<?=base_url('app/Roles_permission/add')?>" method="post">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="role" class="form-label">Roles</label>
            <select class="form-control" id="role" name="role_id" required>
                <option value="">Select Role</option>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= $role['id'] ?>"><?= $role['title'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
       <div class="col-12 form-group p-2">
            <label for="permission" class="form-label">Permissions</label>
            <select class="form-control" id="permission" name="permission_id" required>
                <option value="">Select Permission</option>
                <?php foreach ($permissions as $permission): ?>
                    <option value="<?= $permission['id'] ?>"><?= $permission['title'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>

<script>
$(document).ready(function() {
    $('#role').change(function() {
        var role_id = $(this).val();

        if (role_id) {
            $.ajax({
                url: "<?= base_url('app/Roles_permission/get_unassigned_permissions') ?>",
                type: "GET",
                data: { role_id: role_id },
                success: function(response) {
                    $('#permission').html('<option value="">Select Permission</option>');
                    $.each(response, function(index, permission) {
                        console.log(permission)
                        $('#permission').append('<option value="' + permission.id + '">' + permission.title + '</option>');
                    });
                }
            });
        } else {
            $('#permission').html('<option value="">Select Permission</option>');
        }
    });
});
</script>