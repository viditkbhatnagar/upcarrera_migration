<?php
if (isset($view_data)) {
    
    
    // Decode JSON fields  
    $courseStatusArray = json_decode($view_data['course_status'], true);
    $attendanceArray = json_decode($view_data['attendance'], true);
    $midtermGradesArray = json_decode($view_data['midtermGrades'], true);
    $finalGradesArray = json_decode($view_data['finalGrades'], true);
    $paymentStatusArray = json_decode($view_data['paymentStatus'], true);
    ?>
    <style>
        .badge-warning{
            background-color:yellow;
        }
        .badge-success{
            background-color:green;
        }
        .badge-danger{
            background-color:red;
        }
    </style>
    
    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <tr>
                <td colspan='2'>
                    <?php foreach(json_decode($view_data['courses']) as $courseId) { 
                        if($paymentStatusArray[$courseId] == 'paid') {
                            $payment_status = '<span class="badge badge-success">Paid</span>';
                        } else if($paymentStatusArray[$courseId] == 'pending') {
                            $payment_status = '<span class="badge badge-warning text-black">Pending</span>';
                        } else if($paymentStatusArray[$courseId] == 'overdue') {
                            $payment_status = '<span class="badge badge-danger">Overdue</span>';
                        } else {
                            $payment_status = '';
                        }
                    ?> 
                        <b><?= $courses[$courseId] ?></b>
                        <ul>
                            <li>Status : <?= $courseStatusArray[$courseId] ?></li>
                            <li>Attendance : <?= $attendanceArray[$courseId] ?></li>
                            <li>Midterm Grade : <?= $midtermGradesArray[$courseId] ?></li>
                            <li>Final Grades : <?= $finalGradesArray[$courseId] ?></li>
                            <li>Payment Status : <?= $payment_status ?></li>
                        </ul>
                    <?php } ?>
                </td>
            </tr>
            
        </tbody>
    </table>
<?php
}
?>
