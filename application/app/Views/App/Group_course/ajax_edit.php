<form action="<?= base_url('app/group_course/edit/' . $edit_data['id']) ?>" method="post">
    <div class="row">
        <!-- Group Name -->
        <div class="col-12 form-group p-2">
            <label for="group_name" class="form-label">Group Name<span class="required text-danger">*</span></label>
            <input type="text" class="form-control" id="group_name" name="group_name"
                value="<?= $edit_data['group_name'] ?>" placeholder="Enter Group Name" required>
        </div>

        <!-- Description -->
        <div class="col-12 form-group p-2">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"
                placeholder="Enter Group Description"><?= $edit_data['description'] ?></textarea>
        </div>

        <!-- University Filter -->
        <div class="col-12 form-group p-2">
            <label for="university_filter" class="form-label">Filter by University (Optional)</label>
            <select class="form-control" id="university_filter" onchange="filterCoursesByUniversity()">
                <option value="">All Universities</option>
                <?php foreach ($universities as $university) { ?>
                    <option value="<?= $university['id'] ?>"><?= $university['title'] ?></option>
                <?php } ?>
            </select>
        </div>

        <!-- Courses Selection -->
        <div class="col-12 form-group p-2">
            <label for="course_ids" class="form-label">Select Courses<span class="required text-danger">*</span></label>
            <select class="form-control select2" id="course_ids" name="course_ids[]" multiple="multiple" required
                style="height: 200px;">
                <?php
                $selectedCourses = isset($edit_data['selected_courses']) ? $edit_data['selected_courses'] : [];
                
                // Group courses by university
                $grouped_courses = [];
                foreach ($courses as $course) {
                    $uni_id = $course['university_id'];
                    if (!isset($grouped_courses[$uni_id])) {
                        $grouped_courses[$uni_id] = [
                            'university_name' => '',
                            'courses' => []
                        ];
                        // Find university name
                        foreach ($universities as $university) {
                            if ($university['id'] == $uni_id) {
                                $grouped_courses[$uni_id]['university_name'] = $university['title'];
                                break;
                            }
                        }
                    }
                    $grouped_courses[$uni_id]['courses'][] = $course;
                }
                
                // Display grouped courses
                foreach ($grouped_courses as $uni_id => $group) { ?>
                    <optgroup label="<?= htmlspecialchars($group['university_name']) ?>">
                        <?php foreach ($group['courses'] as $course) { 
                            $selected = in_array($course['id'], $selectedCourses) ? 'selected' : '';
                        ?>
                            <option value="<?= $course['id'] ?>" data-university="<?= $course['university_id'] ?>" <?= $selected ?>>
                                <?= htmlspecialchars($course['title']) ?> - <?= htmlspecialchars($group['university_name']) ?>
                            </option>
                        <?php } ?>
                    </optgroup>
                <?php } ?>
            </select>
            <small class="text-muted">Courses are grouped by university. Hold Ctrl/Cmd to select multiple courses</small>
        </div>


        <div class="col-12 form-group text-end">
            <button type="submit" class="btn btn-success">Update Group Course</button>
        </div>
    </div>
</form>

<script>
    function filterCoursesByUniversity() {
        const universityFilter = document.getElementById('university_filter');
        const courseSelect = document.getElementById('course_ids');
        const selectedUniversity = universityFilter.value;

        // Show/hide options based on university selection
        Array.from(courseSelect.options).forEach(option => {
            if (selectedUniversity === '' || option.dataset.university === selectedUniversity) {
                option.style.display = '';
            } else {
                option.style.display = 'none';
                option.selected = false; // Deselect hidden options
            }
        });
    }

    // Initialize Select2 for better multi-select experience
    $(document).ready(function () {
        $('.select2').select2({
            dropdownParent: $("#ajax_modal")
        });
    });
</script>