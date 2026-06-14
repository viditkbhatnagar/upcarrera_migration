<?php
if (isset($view_data)) {
?>
    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <!-- Personal & Enrollment Details -->
            <tr>
                <th>Name</th>
                <td><?= htmlspecialchars($view_data['name']) ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($view_data['email']) ?></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($view_data['code']) ?> <?= htmlspecialchars($view_data['phone']) ?></td>
            </tr>
            <tr>
                <th>Enrollment Date</th>
                <td><?= date("d/m/Y", strtotime($view_data['enrollment_date'])) ?></td>
            </tr>
            <tr>
                <th>University</th>
                <td><?= htmlspecialchars($view_data['university_name']) ?></td>
            </tr>
            <tr>
                <th>Course</th>
                <td><?= htmlspecialchars($view_data['course_name']) ?></td>
            </tr>
            <tr>
                <th>Specialisation</th>
                <td><?= htmlspecialchars($view_data['specialisation_name']) ?></td>
            </tr>

            <!-- Registration Fee Details Section -->
            <tr class="table-primary">
                <th colspan="2" class="text-center">Registration Fee Details</th>
            </tr>
            <tr>
                <th>Amount</th>
                <td>INR <?= number_format($view_data['amount'], 2) ?></td>
            </tr>
            <tr>
                <th>Paid Date</th>
                <td><?= date("d/m/Y", strtotime($view_data['paid_date'])) ?></td>
            </tr>
            <tr>
                <th>Payment Mode</th>
                <td><?= htmlspecialchars($view_data['payment_mode']) ?></td>
            </tr>
            <tr>
                <th>Payment To</th>
                <td><?= htmlspecialchars($view_data['payment_to']) ?></td>
            </tr>
            <tr>
                <th>Fee Receipt</th>
                <td>
                    <?php if (!empty($view_data['fee_receipt'])): ?>
                        <a href="<?= base_url(get_file($view_data['fee_receipt'])) ?>" target="_blank" class="btn btn-primary btn-sm">View</a>
                    <?php else: ?>
                        <span class="text-danger">No file uploaded</span>
                    <?php endif; ?>
                </td>
            </tr>
        </tbody>
    </table>
<?php
}
?>
