<?php
if (isset($view_data)) {
    ?>
    <table class="table table-nowrap table-striped-columns">
        <tbody>
            <tr>
                <th>Name</th>
                <td><?= $view_data['name'] ?></td>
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
                <th>Country</th>
                <td><?= $view_data['country'] ?></td>
            </tr>
            <tr>
                <th>Business Name</th>
                <td><?= $view_data['business_name'] ?></td>
            </tr>
            <tr>
                <th>Consultant Type</th>
                <td><?= $view_data['consultant_type'] ?></td>
            </tr>
            <tr>
                <th>Business Category</th>
                <td><?= $view_data['business_category'] ?></td>
            </tr>
            <tr>
                <th>Languages Spoken</th>
                <td><?= $view_data['languages'] ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?= $view_data['address'] ?></td>
            </tr>
            <tr>
            <th>Assigned Universities</th>
                <td>
                    <ul>
                        <?php 
                        $assigned_universities = json_decode($view_data['university']);
                        if(count($universities) > 0 ) {
                            foreach($universities as $university) {
                                // Only display if the university is assigned
                                if (in_array($university['id'], $assigned_universities)) {
                                    echo "<li>{$university['title']}</li>";
                                }
                            }
                        }
                        ?>
                    </ul>
                </td>
            </tr>
            
            <tr>
                <th>Assigned Courses</th>
                <td>
                    <ul>
                        <?php 
                        $assigned_courses = json_decode($view_data['course']);
                        if(count($courses) > 0 ) {
                            foreach($courses as $course) {
                                // Only display if the course is assigned
                                if (in_array($course['id'], $assigned_courses)) {
                                    echo "<li>{$course['title']}</li>";
                                }
                            }
                        }
                        ?>
                    </ul>
                </td>
            </tr>

            <tr>
                <th>Start Date</th>
                <td><?= $view_data['start_date'] ?></td>
            </tr>
            <tr>
                <th>End Date</th>
                <td><?= $view_data['end_date'] ?></td>
            </tr>
        </tbody>
    </table>
    <?php
} else { ?>
<h5>No data available</h5>
<?php } 
?>
