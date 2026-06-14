<?php
    if (isset($view_data)){
        ?>
        <table class="table table-nowrap table-striped-columns">
            <tbody>
                <tr>
                    <th>Title</th>
                    <td><?=$view_data['title']?></td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td><?=$course_names[$view_data['course_id']]?></td>
                </tr>
           
            </tbody>
        </table>
        <?php
    }
?>
