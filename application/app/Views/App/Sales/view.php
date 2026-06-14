<?php
    if (isset($view_data)){
        ?>
        <table class="table table-nowrap table-striped-columns">
            <tbody>
                <tr>
                    <th>Team Name</th>
                    <td><?=$view_data['name']?></td>
                </tr>
                <tr>
                    <th>Team Name</th>
                    <td>
                        <?php 
                            foreach($consultants as $key=>$consultant)
                            if($key == $view_data['leader']){
                                echo $consultant;
                            }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Team Members</th>
                    <td>
                        <ul>
                            <?php 
                            foreach(json_decode($view_data['members']) as $member)
                            {
                                echo "<li>".$consultants[$member]."</li>";
                            }   
                            ?>
                        </ul>
                    </td>
                </tr>
                <tr>
                    <th>University</th>
                    <td>
                        <?php 
                            foreach($universities as $key=>$university)
                            if($key == $view_data['university_id']){
                                echo $university;
                            }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td>
                        <?php 
                            foreach($courses as $key=>$course)
                            if($key == $view_data['course_id']){
                                echo $course;
                            }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Course</th>
                    <td><?= $view_data['status'] == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>' ?></td>
                </tr>
            </tbody>
        </table>
        <?php
    }
?>