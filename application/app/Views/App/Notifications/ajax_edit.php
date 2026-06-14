<form action="<?=base_url('app/notifications/edit/'.$edit_item['id'])?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter Title" value="<?= $edit_item['title'] ?>" required />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="description" class="form-label">Description<span class="text-danger">*</span></label>
                <textarea class="form-control" id="description" name="description" placeholder="Enter Description" style="height: 300px;"></textarea>
            </div>
        </div>
       <div class="col-lg-12">
            <div>
               <label for="role_id" class="form-label">Role<span class="text-danger">*</span> </label>
                <select class="form-control select2" name="role_id" id="role_id" onchange="get_users(this.value)" required>
                    <option value="">Select Role</option>
                    <?php foreach($user_role as $role) { 
                        if (in_array($role['id'], [1, 4, 5])){
                            continue;
                        }
                    ?>
                    <option value="<?= $role['id']?>" <?= ($role['id'] == $edit_item['role_id']) ? 'selected' : '' ?>><?= $role['title']?></option>
                      <?php 
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-12">
            <div>
                <label for="user_id" class="form-label">User<span class="text-danger">*</span></label>
                <select class="form-control select2" name="user_id" id="user_id" required>
                    <option value="0">All Users</option>
                    <?php if(isset($users)){ 
                        foreach($users as $user){ ?>
                        <option value="<?=$user['id']?>" <?= ($user['id'] == $edit_item['user_id']) ? 'selected' : '' ?>><?=$user['name']?></option>
                    <?php } } ?>
                </select>
            </div>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Save</button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2(); 
    });

    $(document).ready(function() {
        $("#role_id").select2({
            dropdownParent: $("#small_modal")
        });
        $("#user_id").select2({
            dropdownParent: $("#small_modal")
        });
    });

    function get_users(role_id) {
        $.ajax({
            url: '<?= base_url("app/notifications/get_users_by_role") ?>',
            type: 'POST',
            data: { role_id: role_id},
            success: function(data) {
                $('#user_id').html(data); // Assuming 'data' contains <option> elements
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
</script>
