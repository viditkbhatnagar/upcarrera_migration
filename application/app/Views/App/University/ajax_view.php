<?php
if (isset($view_data)) {
?>
    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <tr>
                <th>Photo</th>
                <td>
                    <?php if (!empty($view_data['photo'])): ?>
                        <img src="<?= base_url(get_file($view_data['photo'])) ?>" alt="Photo" class="img-thumbnail" width="100">
                    <?php else: ?>
                        <span>No Photo Available</span>
                    <?php endif; ?>
                </td>
            </tr>

            <tr>
                <th>Title</th>
                <td><?= $view_data['title'] ?></td>
            </tr>

            <tr>
                <th>Category</th>
                <td><?= $view_data['category'] ?></td>
            </tr>

            <tr>
                <th>Year of Establishment</th>
                <td><?= $view_data['year_established'] ?></td>
            </tr>

            <tr>
                <th>Affiliations</th>
                <td>
                    <?php
                    $affiliations = json_decode($view_data['affiliations'], true);
                    if (!empty($affiliations)) {
                        echo '<ul>';
                        foreach ($affiliations as $affiliation) {
                            echo '<li>' . htmlspecialchars($affiliation) . '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo 'No affiliations available.';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>Accreditations</th>
                <td>
                    <?php
                    $accreditations = json_decode($view_data['accreditation'], true);
                    if (!empty($accreditations)) {
                        echo '<ul>';
                        foreach ($accreditations as $accreditation) {
                            echo '<li>' . htmlspecialchars($accreditation) . '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo 'No accreditations available.';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>Ranking</th>
                <td>
                    <?php
                    $rankings = json_decode($view_data['ranking'], true);
                    if (!empty($rankings)) {
                        echo '<ul>';
                        foreach ($rankings as $ranking) {
                            echo '<li>' . htmlspecialchars($ranking) . '</li>';
                        }
                        echo '</ul>';
                    } else {
                        echo 'No rankings available.';
                    }
                    ?>
                </td>
            </tr>


            <!--<tr>-->
            <!--    <th>Intakes</th>-->
            <!--    <td><?= $view_data['intakes'] ?></td>-->
            <!--</tr>-->

            <tr>
                <th>Country</th>
                <td><?= $view_data['country'] ?></td>
            </tr>

            <tr>
                <th>State</th>
                <td><?= $view_data['state'] ?></td>
            </tr>

            <tr>
                <th>Website</th>
                <td><?= $view_data['website'] ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= $view_data['phone'] ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= $view_data['email'] ?></td>
            </tr>

            <tr>
                <th>Address</th>
                <td><?= $view_data['address'] ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?= $view_data['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>
            </tr>
        </tbody>
    </table>
<?php
}
?>