<div class="card">
    <div class="card-header">
        <h6 class="card-title mb-0">Assigned Course</h6>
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
                        <th>Fee Structure</th>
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
                                <td><?= $full_courses[$course_id]['fee_structure'] ?></td>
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