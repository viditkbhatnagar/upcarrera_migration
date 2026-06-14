<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?=$page_title ?? ''?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?=base_url('app/dashboard/index')?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?=$page_title ?? ''?></li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-3">
                            <div class="col-xxl-2 col-sm-4">
                                <label for="university_id" class="form-label">University</label>
                                <select class="form-control" name="university_id" id="university_id">
                                    <option value="">Select University</option>
                                    <?php foreach($universities as $university){ ?>
                                        <option value="<?=$university['id']?>" <?= (!empty($_GET['university_id']) && $_GET['university_id'] == $university['id']) ? 'selected' : ''?>><?=$university['title']?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <button type="submit" class="btn btn-primary w-100 mt-4 py-2">
                                    <i class="ri-equalizer-fill align-bottom"></i> Filters
                                </button>
                            </div>
                            <div class="col-xxl-1 col-sm-4 pt-1">
                                <a href="<?= base_url('app/semester/index') ?>" class="btn btn-danger w-100 mt-4 py-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                </div>
            </div>
            
            <table class="data_table_basic table table-borderless table-nowrap bg-white rounded">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Student ID</th>
                        <th>Name</th>
                        <th>Image</th>
                        <th>University</th>
                        <th>Course</th>
                        <!--<th>Admission Pipeline</th>-->
                        <!--<th>Pipeline User</th>-->
                        <th>Status</th>
                        <th style="width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (isset($students)) {
                        foreach ($students as $key => $student) {
                            $student_id = $student['id'];
                            if ($student['status'] == 0) {
                                $status = '<span class="badge badge1-danger   mb-2">Inactive</span>';
                            } else {
                                $status = '<span class="badge badge1-success   mb-2">Active</span>';
                            }
                    ?>
                            <tr>
                                <td><b><?= ++$key ?></b></td>
                                <td><?= 'UPC00' . $student['student_id'] ?? '' ?></td>
                                <td><?= $student['name'] ?></td>
                                <?php if (!empty($student['profile_picture'])) { ?>
                                    <td>
                                        <img src="<?= base_url(get_file($student['profile_picture'])) ?>"
                                            class="img-thumbnail rounded-circle"
                                            alt="Profile Image"
                                            style="max-width: 50px;">
                                    </td>
                                <?php } else { ?> <td> N/A </td> <?php } ?>
                                <td><?= $student['university_name'] ?></td>
                                <td><?= $student['course_name'] ?></td>
                                <!--<td></?= $student['adm_pipeline'] ?></td>-->
                                <!--<td></?= $student['pipeline_name'] ?></td>-->
                                <td><?= $status ?></td>
                                <td>
                                    <?php if (!is_client() || $student['referred_by_client'] == get_user_id()): ?>
                                        <div class="dropdown d-inline-block">
                                            <button class="btn btn-transprent btn-sm dropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="ri-more-fill align-middle fs-4"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <?php if (has_permission('students/view')) { ?>
                                                    <li>
                                                        <a href="javascript::void()" class="dropdown-item" onclick="show_ajax_modal('<?= base_url('app/students/view/' . $student['id']) ?>','View Student')">
                                                            <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                                <?php if (has_permission('students/edit')) { ?>
                                                    <li>
                                                        <a href="<?= base_url('app/students/edit/' . $student['id']) ?>" class="dropdown-item edit-item-btn">
                                                            <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                        </a>
                                                    </li>
                                                <?php } ?>
                                                
                                                <?php if (is_admin()) { 
                                                    if (has_permission('students/username-password')) { ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item edit-item-btn"
                                                                onclick="show_small_modal('<?= base_url('app/students/ajax_edit_password/' . $student['id']) ?>', 'Edit Username and Password')">
                                                                <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Change Username/Password
                                                            </a>
                                                        </li>
                                                    <?php 
                                                    }
                                                    if (has_permission('students/delete')) { ?>
                                                        <li>
                                                            <a href="javascript::void()" class="dropdown-item remove-item-btn" onclick="delete_modal('<?= base_url('app/students/delete/' . $student['id']) ?>')">
                                                                <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i> Delete
                                                            </a>
                                                        </li>
                                                    <?php } 
                                                }?>

                                            </ul>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                    <?php }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div><!--end row-->

<style>
    .w-40{
        width: 40%;
    }
    .w-20{
        width: 20%;
    }
</style>



