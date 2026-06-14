<?php
    if (isset($view_data)){
        ?>
        <table class="table table-nowrap table-striped-columns">
            <tbody>
                <tr>
                    <th>Team Name</th>
                    <td><?=$view_data['title']?></td>
                </tr>
                <tr>
                    <th>Team Lead</th>
                    <td><?= isset($team_lead_name[$view_data['team_lead_id']]) ? $team_lead_name[$view_data['team_lead_id']] : '' ?></td>

                </tr>
          
            </tbody>
        </table>
        <?php
    }
?>
