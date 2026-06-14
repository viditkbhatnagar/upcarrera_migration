<style>
.data_table_basic td ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    align-items: center;
}

.data_table_basic td ul li {
    text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100px;
}

.custom-checkbox input[type="checkbox"] {
    width: 20px;
    height: 20px;
    accent-color: #28a745;
    /* default green */
}

.custom-checkbox.yellow input[type="checkbox"]:checked {
    accent-color: #ffc107;
}

.custom-checkbox.gray input[type="checkbox"]:checked {
    accent-color: #6c757d;
}

.permission-label {
    font-size: 0.8rem;
    margin-top: 5px;
    display: block;
}
</style>

<table class="data_table_basic table table-bordered table-striped align-middle" id="permissionsTable"
    style="width:100%">
    <thead>
        <tr>
            <th>#</th>
            <th>Permission</th>
            <th>Assign</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $checkedValues = [];
            if (isset($list_items) && is_array($list_items)) {
                foreach ($list_items as $item) {
                    $checkedValues[] = $item['value'];
                }
            }
        ?>
        <tr>
            <td>1</td>
            <td>Students</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'students/index' => 'Index',
                            'students/add' => 'Create',
                            'students/view' => 'View',
                            'students/edit' => 'Edit',
                            'students/delete' => 'Delete',
                            'students/username-password' => 'Change Username & Password',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>Applications</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'application-directory/index' => 'Index',
                            'application-directory/view' => 'View',
                            'application-directory/convert-to-student' => 'Convert To Student'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        </form>
        <tr>
            <td>3</td>
            <td>University Enrolment</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'students/university-enrolment/index' => 'Index',
                            'students/university-enrolment/view' => 'View',
                            'students/university-enrolment/edit' => 'Edit',
                            'students/university-enrolment/delete' => 'Delete'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>4</td>
            <td>Fee Management</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'fee_management/index' => 'Index'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td>Fee Instalments</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'fee/instalments/index' => 'Index',
                            'fee/instalments/create' => 'Create',
                            'fee/instalments/view' => 'View',
                            'fee/instalments/manage' => 'Manage',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>5</td>
            <td>Consultants</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'consultants/index' => 'Index',
                            'consultants/create' => 'Create',
                            'consultants/view' => 'View',
                            'consultants/edit' => 'Edit',
                            'consultants/change-username-password' => 'Change Username & Password',
                            'consultants/delete' => 'Delete',
                            'consultants/inactive' => 'Mark Inactive',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>6</td>
            <td>Consultant Target</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'consultant-target/index' => 'Index',
                            'consultant-target/create' => 'Create',
                            'consultant-target/view' => 'View',
                            'consultant-target/edit' => 'Edit',
                            'consultant-target/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>7</td>
            <td>Sales</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'sales-team/index' => 'Index',
                            'sales-team/create' => 'Create',
                            'sales-team/view' => 'View',
                            'sales-team/edit' => 'Edit',
                            'sales-team/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>8</td>
            <td>University</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'university/index' => 'Index',
                            'university/courses' => 'Course Details',
                            'university/create' => 'Create',
                            'university/view' => 'View',
                            'university/edit' => 'Edit',
                            'university/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>9</td>
            <td>Course</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'courses/index' => 'Index',
                            'courses/add-to-lms' => 'Add to LMS',
                            'courses/remove-from-lms' => 'Remove from LMS',
                            'courses/view' => 'View',
                            'courses/edit' => 'Edit',
                            'courses/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <!--<tr>-->
        <!--    <td>10</td>-->
        <!--    <td>Course Index</td>-->
        <!--    <td>-->
        <!--        <ul>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Index</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Add to LMS</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Remove from LMS</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Create</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">View</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Edit</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--            <li class="custom-checkbox col-2">-->
        <!--                <span class="permission-label">Delete</span>-->
        <!--                <input type="checkbox" class="permission-checkbox">-->
        <!--            </li>-->
        <!--        </ul>-->
        <!--    </td>-->
        <!--</tr>-->
        <tr>
            <td>11</td>
            <td>Specializations</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'specialization/index' => 'Index',
                            'specialization/create' => 'Create',
                            'specialization/view' => 'View',
                            'specialization/edit' => 'Edit',
                            'specialization/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>12</td>
            <td>Reports</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'fee-report/index' => 'Fee Report'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>13</td>
            <td>Lead Status</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'lead-status/index' => 'Index',
                            'lead-status/create' => 'Create',
                            'lead-status/view' => 'View',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>14</td>
            <td>Lead Source</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'lead-source/index' => 'Index',
                            'lead-source/create' => 'Create',
                            'lead-source/view' => 'View',
                            'lead-source/edit' => 'Edit',
                            'lead-source/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>15</td>
            <td>Roles</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'roles/index' => 'Index',
                            'roles/create' => 'Create'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>16</td>
            <td>Assign Permissions</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'roles-permissions/index' => 'Index',
                            'roles-permissions/edit' => 'Edit'
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>17</td>
            <td>Country</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'country/index' => 'Index',
                            'country/create' => 'Create',
                            'country/view' => 'View',
                            'country/edit' => 'Edit',
                            'country/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>18</td>
            <td>Fee Type</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'fee-type/index' => 'Index',
                            'fee-type/create' => 'Create',
                            'fee-type/view' => 'View',
                            'fee-type/edit' => 'Edit',
                            'fee-type/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
        <tr>
            <td>19</td>
            <td>Session</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'session/index' => 'Index',
                            'session/create' => 'Create',
                            'session/edit' => 'Edit',
                            'session/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>

        <tr>
            <td>20</td>
            <td>Resources</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'resources/index' => 'Index',
                            'resources/create' => 'Create',
                            'resources/edit' => 'Edit',
                            'resources/delete' => 'Delete',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>

        <tr>
            <td>21</td>
            <td>Knowledge Base</td>
            <td>
                <ul>
                    <?php
                        $permissions = [
                            'resources/index' => 'Resources',
                            'course/knowledge_base' => 'Course',
                            'university/knowledge_base' => 'University',
                        ];
            
                        foreach ($permissions as $value => $label): ?>
                    <li class="custom-checkbox col-2">
                        <span class="permission-label"><?= esc($label) ?></span>
                        <input type="checkbox" class="permission-checkbox" value="<?= esc($value) ?>"
                            <?= in_array($value, $checkedValues) ? 'checked' : '' ?>>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </td>
        </tr>
    </tbody>
</table>