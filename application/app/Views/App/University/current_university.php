<div class="card">
    <div class="card-header">
        <h6 class="card-title mb-0">University</h6>
    </div>
    <div class="card-body p-4 text-center row">
        <div class="col">
            <h5 class="card-title mb-1"><?= $view_data['title']; ?></h5>
            <p class="text-muted mb-0 fw-bold"><?= $view_data['country']; ?></p>
            <p class="text-muted mt-1"><?= $view_data['phone']; ?></p>
            <p class="text-muted mt-3"><?= $view_data['accreditation']; ?></p>
            <p class="text-muted mt-3">
                <?= $view_data['status'] == '1' 
                    ? '<span class="badge rounded-pill bg-success">Active</span>' 
                    : '<span class="badge rounded-pill bg-danger">Inactive</span>' ?>
            </p>
        </div>
        
    </div>
    <div class="card-footer text-center">
        <ul class="list-inline mb-0">
            <li class="list-inline-item fs-2">
                <a href="<?= $view_data['website']; ?>" class="lh-1 align-middle link-secondary"><i class="ri-earth-fill"></i></a>
            </li>
            <li class="list-inline-item fs-2">
                <a href="mailto:<?= $view_data['email']; ?>" class="lh-1 align-middle link-secondary"><i class="ri-mail-fill"></i></a>
            </li>
        </ul>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h6 class="card-title mb-0">Providing courses</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th>Name</th>
                        <th>Duration</th>
                        <th>Level</th>
                        <th>Credits</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (isset($view_data['courses'])) {
                        foreach (json_decode($view_data['courses']) as $course_id) {
                    ?>
                            <tr>
                                <td><?= $course_id ?></td>
                                <td><?= $full_courses[$course_id]['title'] ?></td>
                                <td><?= $full_courses[$course_id]['duration'] ?> hr</td>
                                <td><?= $full_courses[$course_id]['level'] ?></td>
                                <td><?= $full_courses[$course_id]['credits'] ?></td>
                            </tr>
                    <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>