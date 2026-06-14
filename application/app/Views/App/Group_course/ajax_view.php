<?php if ($view_data) { ?>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Group Course Details</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Group Name:</label>
                                <p class="text-muted"><?= $view_data['group_name'] ?></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Description:</label>
                                <p class="text-muted"><?= !empty($view_data['description']) ? $view_data['description'] : 'No description provided' ?></p>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Total Courses: <span class="badge bg-primary"><?= count($view_data['courses']) ?></span></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Courses in this Group</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($view_data['courses'])) { ?>
                        <?php
                        // Group courses by university
                        $grouped_courses = [];
                        foreach ($view_data['courses'] as $course) {
                            $uni_id = $course['university_id'];
                            if (!isset($grouped_courses[$uni_id])) {
                                $grouped_courses[$uni_id] = [
                                    'university_name' => $course['university_title'], // Assuming this is available
                                    'courses' => []
                                ];
                            }
                            $grouped_courses[$uni_id]['courses'][] = $course;
                        }
                        ?>
                        
                        <?php foreach ($grouped_courses as $uni_id => $group) { ?>
                            <div class="mb-4">
                                <h6 class="text-primary mb-3">
                                    <i class="ri-building-2-line me-2"></i>
                                    <?= htmlspecialchars($group['university_name']) ?>
                                    <span class="badge bg-primary ms-2"><?= count($group['courses']) ?> courses</span>
                                </h6>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="60">#</th>
                                                <th>Course Title</th>
                                                <th width="100">Course ID</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($group['courses'] as $key => $course) { ?>
                                                <tr>
                                                    <td><?= $key + 1 ?></td>
                                                    <td><?= htmlspecialchars($course['title']) ?></td>
                                                    <td><span class="badge bg-info"><?= $course['id'] ?></span></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="text-center py-4">
                            <i class="ri-folder-open-line display-4 text-muted"></i>
                            <p class="text-muted mt-2">No courses found in this group</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Group Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Created Date:</label>
                                <p class="text-muted"><?= date('d M Y, h:i A', strtotime($view_data['created_at'])) ?></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Last Updated:</label>
                                <p class="text-muted"><?= !empty($view_data['updated_at']) ? date('d M Y, h:i A', strtotime($view_data['updated_at'])) : 'Never updated' ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } else { ?>
    <div class="text-center py-5">
        <i class="ri-error-warning-line display-4 text-danger"></i>
        <p class="text-muted mt-2">Group course data not found</p>
    </div>
<?php } ?>