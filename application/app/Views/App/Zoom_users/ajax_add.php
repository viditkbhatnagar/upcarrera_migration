<form action="<?=base_url('app/zoom_users/add')?>" method="post">
    <div class="row">
        <div class="col-12 form-group p-2">
            <label for="first_name" class="form-label">First name<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="first_name" name="first_name" placeholder="First Name" required>
        </div>
        
         <div class="col-12 form-group p-2">
            <label for="last_name" class="form-label">Last name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Last Name" >
        </div>
        
        
         <div class="col-12 form-group p-2">
            <label for="last_name" class="form-label">Email<span class="text-danger">*</span></label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" >
        </div>
        
         
        <div class="col-12 p-2">
            <button class="btn btn-success float-end btn-save" type="submit">
                <i class="ri-check-fill"></i> Save
            </button>
        </div>
    </div>
</form>