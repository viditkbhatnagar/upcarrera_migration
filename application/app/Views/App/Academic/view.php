<?php
if (isset($view_data)) {

    if ($view_data['admission_status'] == 0) {
        $admission_status = '<span class="badge badge1-warning text-black mb-2">Pending</span>';
    } else if ($view_data['admission_status'] == 1) {
        $admission_status = '<span class="badge badge1-info mb-2">In Progress</span>';
    } else if ($view_data['admission_status'] == 2) {
        $admission_status = '<span class="badge badge1-success mb-2">Enrolled</span>';
    } else if ($view_data['admission_status'] == 3) {
        $admission_status = '<span class="badge badge1-secondary mb-2">Passed Out</span>';
    } else if ($view_data['admission_status'] == 4) {
        $admission_status = '<span class="badge badge1-danger mb-2">Dropout</span>';
    } else if ($view_data['admission_status'] == 5) {
        $admission_status = '<span class="badge badge1-info mb-2">Cancelled</span>';
    } else {
        $admission_status = '<span class="badge badge1-danger mb-2">Unknown</span>';
    }


    // Decode JSON fields  
    $courseStatusArray = json_decode($view_data['course_status'], true);
    $attendanceArray = json_decode($view_data['attendance'], true);
    $midtermGradesArray = json_decode($view_data['midtermGrades'], true);
    $finalGradesArray = json_decode($view_data['finalGrades'], true);
    $paymentStatusArray = json_decode($view_data['paymentStatus'], true);
?>
    <style>
        .badge-warning {
            background-color: yellow;
        }

        .badge-success {
            background-color: green;
        }

        .badge-danger {
            background-color: red;
        }
    </style>

    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <tr>
                <th>Student Name</th>
                <td><?= isset($view_data['name']) ? $view_data['name'] : '' ?></td>
            </tr>
            <tr>
                <th>Application ID</th>
                <td><?= isset($view_data['application_id']) ? $view_data['application_id'] : '' ?></td>
            </tr>
            <tr>
                <th>Enrollment ID</th>
                <td><?= isset($view_data['enrollment_id']) ? $view_data['enrollment_id'] : '' ?></td>
            </tr>
            <tr>
                <th>University</th>
                <td>
                    <?php
                    foreach ($universities as $key => $university) {
                        if ($key == $view_data['university_id']) {
                            echo $university;
                        }
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>Consultant ID</th>
                <td>
                    <?php
                    foreach ($consultants as $key => $consultant) {
                        if ($key == $view_data['consultant_id']) {
                            echo $consultant;
                        }
                    }
                    ?>
                </td>
            </tr>

            <tr>
                <th>Admission Status</th>
                <td><?= isset($view_data['admission_status']) ? $admission_status : '' ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="row fs-5 text-primary mt-2">Course Information</span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="row">
                        <?php
                        foreach (json_decode($view_data['courses']) as $courseId) {
                            if ($paymentStatusArray[$courseId] == 'paid') {
                                $payment_status = '<span class="badge badge-success">Paid</span>';
                            } else if ($paymentStatusArray[$courseId] == 'pending') {
                                $payment_status = '<span class="badge badge-warning text-black">Pending</span>';
                            } else if ($paymentStatusArray[$courseId] == 'overdue') {
                                $payment_status = '<span class="badge badge-danger">Overdue</span>';
                            } else {
                                $payment_status = '';
                            }
                        ?>
                            <div class="col-md-6 mb-4">
                                <b><?= $courses[$courseId] ?></b>
                                <ul class="list-unstyled">
                                    <li>Status: <?= $courseStatusArray[$courseId] ?></li>
                                    <li>Attendance: <?= $attendanceArray[$courseId] ?></li>
                                    <li>Midterm Grade: <?= $midtermGradesArray[$courseId] ?></li>
                                    <li>Final Grades: <?= $finalGradesArray[$courseId] ?></li>
                                    <li>Payment Status: <?= $payment_status ?></li>
                                </ul>
                            </div>
                        <?php } ?>
                    </div>
                </td>
            </tr>

        </tbody>
    </table>
<?php
}
?>