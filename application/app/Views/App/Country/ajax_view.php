<?php
    if (isset($view_data)){
        ?>
        <table class="table table-nowrap table-striped-columns">
            <tbody>
                <tr>
                    <th>Title</th>
                    <td><?=$view_data['country']?></td>
                
                    
                </tr>
                <tr>
                        <th>Short Name</th>
                    <td><?=$view_data['short_code']?></td>
                </tr>
          
            </tbody>
        </table>
        <?php
    }
?>
