<?php
if (isset($view_data)) {
    ?>
    <div class="container mt-4">
        <table class="table table-bordered table-striped">
            <tbody>
                <!-- Full Name -->
                <tr>
                    <th>Full Name</th>
                    <td><?= htmlspecialchars($view_data['title']) ?></td>
                </tr>
                <!-- Short Name -->
                <tr>
                    <th>Short Name</th>
                    <td><?= htmlspecialchars($view_data['short_name']) ?></td>
                </tr>
                <!-- Duration -->
                <tr>
                    <th>Duration</th>
                    <td><?= htmlspecialchars($view_data['total_duration']) ?>
                        <?= htmlspecialchars($view_data['duration']) ?></td>
                </tr>
                <!-- Level -->
                <tr>
                    <th>Level</th>
                    <td><?= htmlspecialchars($view_data['level']) ?></td>
                </tr>
                <!-- Stream -->
                <tr>
                    <th>Stream</th>
                    <td><?= htmlspecialchars($view_data['stream']) ?></td>
                </tr>
                <!-- Mode of Study -->
                <tr>
                    <th>Mode of Study</th>
                    <td><?= htmlspecialchars($view_data['study_mode']) ?></td>
                </tr>
                <!-- Fee Structure -->
                <tr>
                    <th>Fee Structure</th>
                    <td>
                        <?php
                        $feeStructure = json_decode($view_data['fee_structure'], true);
                        if (!empty($feeStructure)) {
                            echo "<ul>";
                            foreach ($feeStructure as $fee) {
                                echo "<li>" . htmlspecialchars($fee['name']) . ": ₹" . htmlspecialchars($fee['amount']) . "</li>";
                            }
                            echo "</ul>";
                        } else {
                            echo "No fee details available.";
                        }
                        ?>
                    </td>
                </tr>
                <!-- Payment Mode -->
                <tr>
                    <th>Payment Mode</th>
                    <td><?= htmlspecialchars($view_data['payment_mode'] ?? 'N/A') ?></td>
                </tr>
                <!-- EMI Facility -->
                <tr>
                    <th>EMI Facility</th>
                    <td><?= $view_data['emi_facility'] == 1 ? 'Yes' : 'No' ?></td>
                </tr>
                <!-- Specialisations -->
                <tr>
                    <th>Specialisations</th>
                    <td>
                        <?php
                        if (!empty($view_data['specialisations'])) {
                            $specialisationsJson = stripslashes($view_data['specialisations']);

                            // Decode the JSON string into a PHP array
                            $specialisations = json_decode($specialisationsJson, true);

                            // If decoding was successful and we have data
                            if (is_array($specialisations)) {
                                echo '<ul>';
                                foreach ($specialisations as $spec) {
                                    echo '<li>';
                                    echo 'Name: ' . htmlspecialchars($spec['name']) . ' | ';
                                    echo 'Description: ' . htmlspecialchars($spec['description']);
                                    echo '</li>';
                                }
                                echo '</ul>';
                            } else {
                                echo 'Invalid specialisation data';
                            }
                        } else {
                            echo 'N/A';
                        }
                        ?>
                    </td>
                </tr>

                <!-- Eligibility Criteria -->
                <tr>
                    <th>Eligibility Criteria</th>
                    <td><?= $view_data['eligibility_criteria'] ?></td>
                </tr>
                <!-- Subjects -->
                <tr>
                    <th>Subjects</th>
                    <td><?= nl2br(htmlspecialchars($view_data['subjects'])) ?></td>
                </tr>
                <!-- Assessment Methods -->
                <tr>
                    <th>Assessment Methods</th>
                    <td><?= htmlspecialchars($view_data['assessment_methods']) ?></td>
                </tr>
                <!-- Point -->
                <tr>
                    <th>Point</th>
                    <td><?= nl2br(htmlspecialchars($view_data['point'] ?? 'N/A')) ?></td>
                </tr>
                <!-- Status -->
                <tr>
                    <th>Status</th>
                    <td>
                        <?= $view_data['status'] == 1
                            ? '<span class="badge bg-success">Active</span>'
                            : '<span class="badge bg-danger">Inactive</span>' ?>
                    </td>
                </tr>
                <!-- Course Photo -->
                <?php if (!empty($view_data['photo'])) { ?>
                    <tr>
                        <th>Course Photo</th>
                        <td>
                            <img src="<?= base_url(get_file($view_data['photo'])) ?>" alt="Course Photo" class="img-thumbnail"
                                width="200">
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <?php
}
?>