<?php
if (isset($view_data)) {
    
    $paymentStatusArray = json_decode($view_data['paymentStatus'], true);
    ?>
    
    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <tr>
                <th>Student Name</th>
                <td><?= isset($view_data['name']) ? $view_data['name'] : '' ?></td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="row fs-5 text-primary mt-2">Course Information</span>
                </td>
            </tr>
            <tr>
                <td colspan="2">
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
                    <div class="card p-3">
                        <b><?= $courses[$courseId]['title'] ?></b>
                        <span><?= $courses[$courseId]['fee_structure'] ?></span>
                        <span> Payment Status : <?= $payment_status ?></span>
                    </div>
                        
                    <?php } ?>
                </td>
            </tr>
        </tbody>
    </table>
<?php
}
?>
