<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<form action="<?=base_url('app/demo_sessions/add')?>" method="post">
    <div class="row g-3">
        <div class="col-lg-12">
            <div>
                <label for="session_no" class="form-label">Session No.</label>
                <input type="text" class="form-control" id="session_no" name="session_no" value="<?=$session_no?>" placeholder="Enter Session No." readonly />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="session_title" class="form-label">Session Title<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="session_title" name="session_title" placeholder="Enter Session Title" required />
            </div>
        </div>
        <div class="col-lg-6">
            <div>
               <label for="course_id" class="form-label">Course<span class="text-danger">*</span> </label>
                <select class="form-control select2" name="course_id" id="course_id" onchange="get_subject(this.value)" required>
                    <option value="">Select Course</option>
                    <?php foreach($course_list as $course) { ?>
                    <option value="<?= $course['id']?>"><?= $course['title']?></option>
                      <?php 
                        }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div>
                <label for="subject_id" class="form-label">Subject<span class="text-danger">*</span></label>
                <select class="form-control select2" name="subject_id" id="subject_id" onchange="get_teacher(this.getAttribute('data-course-id'), this.value)" required>
                    <option value="">Select Subject</option>
                    
                    <!-- Add more options as needed -->
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div>
                <label for="teacher_id" class="form-label">Teacher<span class="text-danger">*</span></label>
                <select class="form-control select2" name="teacher_id" id="teacher_id" onchange="get_teacher_schedule_dates(this.value)" required>
                    <option value="">Select Teacher</option>
                    
                    <!-- Add more options as needed -->
                </select>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div>
                <label for="lead_id" class="form-label">Lead<span class="text-danger">*</span></label>
                <select class="form-control select2" name="lead_id" id="lead_id" required>
                    <option value="">Select Lead</option>
                    <?php foreach($leads_list as $leads) { ?>
                        <option value="<?= $leads['id']?>"><?= $leads['title']?></option>
                    <?php 
                        }
                    ?>
                </select>
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="scheduled_date" class="form-label">Scheduled Date<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="scheduled_date" name="scheduled_date" placeholder="Select dates" required />
            </div>
        </div>
        
        <div class="col-lg-12">
            <div>
                <label for="schedule_id" class="form-label">Schedule Times<span class="text-danger">*</span></label>
                <select class="form-control" name="schedule_id" id="schedule_id" required>
                    <option value="">Select Time Slot</option>
                </select>
            </div>
        </div>
        
        <div class="col-12 p-2">
            <button class="btn btn-success float-end" type="submit"><i class="ri-check-fill"></i> Save</button>
        </div>
    </div>
</form>

<script>
    $(document).ready(function() {
        $('.select2').select2(); 
    });

    $(document).ready(function() {
        $("#course_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#subject_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#teacher_id").select2({
            dropdownParent: $("#ajax_modal")
        });
        $("#lead_id").select2({
            dropdownParent: $("#ajax_modal")
        });
    });


    function get_subject(course_id) {
        $.ajax({
            url: '<?= base_url("app/subjects/get_subject_by_course") ?>',
            type: 'POST',
            data: { course_id: course_id },
            success: function(data) {
                $('#subject_id').html(data); // Assuming 'data' contains <option> elements
                $('#subject_id').attr('data-course-id', course_id); // Set the course_id in the data attribute
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }

    function get_teacher(course_id, subject_id) {
        $.ajax({
            url: '<?= base_url("app/teachers/get_teacher_by_course_and_subject") ?>',
            type: 'POST',
            data: { course_id: course_id, subject_id: subject_id },
            success: function(data) {
                $('#teacher_id').html(data);
                // Call get_students to update the student list
                get_students(course_id, subject_id, $('#teacher_id').val());
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    }
    
    let flatpickrInstance; // Variable to hold the flatpickr instance

    function get_teacher_schedule_dates(teacher_id) {
        $.ajax({
            url: '<?= base_url("app/sessions/get_teacher_schedule_dates") ?>',
            type: 'POST',
            data: { teacher_id: teacher_id },
            success: function(response) {
                console.log("Server Response:", response);  // Log the raw server response
                try {
                    const availableDates = response; // Directly use the response since it is already an array
                    console.log("Parsed Available Dates:", availableDates);
    
                    // Remove duplicate dates
                    const uniqueDates = [...new Set(availableDates)];
    
                    // Destroy existing flatpickr instance if it exists
                    if (typeof flatpickrInstance !== 'undefined') {
                        flatpickrInstance.destroy();
                    }
    
                    // If no dates are available
                    if (uniqueDates.length === 0) {
                        $('#scheduled_date').datepicker('destroy'); // Destroy the datepicker if it's initialized
                        $('#scheduled_date').val(''); // Clear the value
                        $('#no_dates_message').show(); // Show the no dates available message
                    } else {
                        // Hide the no dates available message if dates are present
                        $('#no_dates_message').hide();
    
                        // Initialize flatpickr
                        flatpickrInstance = flatpickr("#scheduled_date", {
                            dateFormat: "Y-m-d",
                            defaultDate: '', // Set default dates
                            disable: [
                                function(date) {
                                    var dateStr = flatpickr.formatDate(date, "Y-m-d");
                                    // Disable all dates except the specified ones
                                    return !uniqueDates.includes(dateStr);
                                }
                            ],
                            onChange: function(selectedDates) {
                                if (selectedDates.length > 0) {
                                    const selectedDate = flatpickr.formatDate(selectedDates[0], "Y-m-d");
                                    const teacherId = $('#teacher_id').val(); // Get the selected teacher_id
                                    if (teacherId) {
                                        get_teacher_schedule_times(selectedDate, teacherId);
                                    }
                                }
                            }
                        });
                    }
                } catch (e) {
                    console.error("Error:", e.message);
                    console.error("Failed response:", response);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", error);
            }
        });
    }
    
    function get_teacher_schedule_times(date, teacher_id) {
        $.ajax({
            url: '<?= base_url("app/sessions/get_teacher_schedule_times") ?>',
            type: 'POST',
            data: { date: date, teacher_id: teacher_id },
            success: function(response) {
                console.log("Server Response:", response);  // Log the raw server response
                try {
                    const times = response; // Assuming response is an array of times
                    console.log("Parsed Schedule Times:", times);
    
                    // Populate the times select box
                    let options = '<option value="">Select Time Slot</option>';  // Default option
                    options += times.map(time => 
                        `<option value="${time.value}">${time.label}</option>`
                    ).join('');
    
                    $('#schedule_id').html(options);
                } catch (e) {
                    console.error("Error:", e.message);
                    console.error("Failed response:", response);
                }
            },
            error: function(xhr, status, error) {
                console.error("AJAX error:", error);
            }
        });
    }



</script>

<style>
    .flatpickr-months {
        /* display: -webkit-box !important; */
        display: -ms-flexbox !important;
        display: flex !important;
        background-color: #89a2ef !important;
        border-radius: 5px 5px 0 0 !important;
    }
    
    .flatpickr-day.flatpickr-disabled, .flatpickr-day.flatpickr-disabled:hover {
        cursor: not-allowed !important;
        color: rgb(206 206 206) !important;
    }
</style>
