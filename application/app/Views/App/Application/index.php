<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?= $page_title ?? '' ?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('app/dashboard/index') ?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?= $page_title ?? '' ?></li>
                </ol>
            </div>
        </div>
    </div>
</div>
<div class="row">

    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0"><?= $page_title ?? '' ?></h5>
                    </div>
                    <?php if (is_consultant() || is_client()) { ?>
                    <div class="col-4">
                        <a href="<?= base_url('app/application/ajax_add/') ?>" class="btn btn-md btn-primary float-end">
                            <i class="mdi mdi-plus"></i>
                            Create <?= $page_title ?? '' ?>
                        </a>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <form method="get" action="">
                        <div class="row g-4">
                            <ul class="nav nav-tabs mb-3" id="formTabs">

                                <div class="col-xxl-1 col-sm-2">
                                    <div class="input-light">
                                        <label for="from_date" class="form-label">From date</label>
                                        <input type="date" class="form-control" name="from_date" id="from_date"
                                            value="<?= !empty($_GET['from_date']) ? $_GET['from_date'] : ''?>">
                                    </div>
                                </div>
                                <!--end col-->
                                <div class="col-xxl-1 col-sm-2">
                                    <div class="input-light">
                                        <label for="to_date" class="form-label">To date</label>
                                        <input type="date" class="form-control" name="to_date" id="to_date"
                                            value="<?= !empty($_GET['to_date']) ? $_GET['to_date'] : ''?>">
                                    </div>
                                </div>

                                <div class="col-xxl-2 col-sm-4">
                                    <label for="university_id" class="form-label">University</label>
                                    <select class="form-control select2" name="university_id" id="university_id"
                                        onchange="getCourses(this.value)">
                                        <option value="">Select University</option>
                                        <?php foreach($universities as $university) { ?>
                                        <option value="<?= $university['id'] ?>"
                                            <?= (isset($_GET['university_id']) && $_GET['university_id'] == $university['id']) ? 'selected' : '' ?>>
                                            <?= $university['title'] ?> </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="col-xxl-2 col-sm-4">
                                    <label for="course_id" class="form-label">Course</label>
                                    <select class="form-control select2" name="course_id" id="course_id">
                                        <option value="">Select Course</option>
                                        <?php foreach($courses as $course) { ?>
                                        <option value="<?= $course['id'] ?>"
                                            <?= (isset($_GET['course_id']) && $_GET['course_id'] == $course['id']) ? 'selected' : '' ?>>
                                            <?= $course['title'] ?> </option>
                                        <?php } ?>
                                    </select>
                                </div>

                                <div class="col-xxl-2 col-sm-4">
                                    <label for="adm_pipeline" class="form-label">Pipeline</label>
                                    <select class="form-control select2" name="adm_pipeline" id="adm_pipeline">
                                        <option value="">Select any</option>
                                        <option value="consultant"
                                            <?= (isset($_GET['adm_pipeline']) && $_GET['adm_pipeline'] == 'consultant') ? 'selected' : '' ?>>
                                            Consultant</option>
                                        <option value="client"
                                            <?= (isset($_GET['adm_pipeline']) && $_GET['adm_pipeline'] == 'client') ? 'selected' : '' ?>>
                                            Client</option>
                                    </select>
                                </div>

                                <div class="col-xxl-2 col-sm-4">
                                    <label for="pipe_user" class="form-label">Pipeline User</label>
                                    <select class="form-control select2" name="pipe_user" id="pipe_user">
                                        <option value="">Select any user</option>
                                    </select>
                                </div>

                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <button type="submit" class="btn btn-primary w-100 mt-md-4 py-md-2">
                                        <i class="ri-equalizer-fill align-bottom"></i> Filters
                                    </button>
                                </div>
                                <div class="col-12 col-md-2 col-xxl-1 pt-md-1">
                                    <a href="<?= base_url('app/application/index') ?>"
                                        class="btn btn-danger w-100 mt-md-4 py-md-2">
                                        <i class="ri-brush-fill align-bottom"></i> Clear
                                    </a>
                                </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <?php
                $archived_items = [];
                $active_items = [];
                
                if (isset($list_items)) {
                    foreach ($list_items as $item) {
                        if (isset($item['is_archived']) && $item['is_archived'] == 1) {
                            $archived_items[] = $item;
                        } else {
                            $active_items[] = $item;
                        }
                    }
                }
            ?>

        <div class="card p-3 overflow-auto">
            <ul class="nav nav-tabs" id="rentTabs" role="tablist">
                <?php $tab = 1;?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-success <?= $tab == 1 ? 'active' : '' ?>" id="completed-tab"
                        data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab"
                        aria-controls="completed" aria-selected="false">
                        Active
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link text-warning <?= $tab == 2 ? 'active' : '' ?>" id="archived-tab"
                        data-bs-toggle="tab" data-bs-target="#archived" type="button" role="tab"
                        aria-controls="archived" aria-selected="true">
                        Archived
                    </button>
                </li>
            </ul>

            <div class="tab-content pt-3">
                <div class="tab-pane fade <?= $tab == 1 ? 'show active' : '' ?>" id="completed" role="tabpanel"
                    aria-labelledby="completed-tab">
                    <table class="data_table_basic table table-borderless table-nowrap bg-white rounded">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Enrollment Date</th>
                                <th>University</th>
                                <th>Course</th>
                                <th>Specialization</th>
                                <th>Registration Fee</th>
                                <th class="<?= is_consultant() ? 'd-none' : '' ?>">Consultant</th>
                                <th>Email</th>
                                <th style="width: 120px;">Action</th>
                            </tr>

                        </thead>
                        <tbody>
                            <?php if (isset($active_items)) {
                                foreach ($active_items as $key => $list_item) {
                                    $list_item_id = $list_item['application_id'];
                            ?>
                            <tr>
                                <td><b><?= ++$key ?></b></td>
                                <td><?= $list_item['name'] ?></td>
                                <td><?= date("d/m/y", strtotime($list_item['enrollment_date'])) ?></td>
                                <td><?= $list_item['university_name'] ?></td>
                                <td><?= $list_item['course_name'] ?></td>
                                <td><?= $list_item['specialisation_name'] ?></td>
                                <td>INR <?= number_format($list_item['amount'], 2) ?></td>
                                <td class="<?= is_consultant() ? 'd-none' : '' ?>"><?= $list_item['consultant'] ?></td>
                                <td><?= $list_item['email'] ?></td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-transprent btn-sm dropdown" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle fs-4"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= base_url('app/application/view/' . $list_item['application_id']) ?>">
                                                    <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                </a>
                                            </li>
                                            <?php if(is_admin()) { ?>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item convert-student"
                                                    data-url="<?= base_url('app/application/convert/' . $list_item['application_id']) ?>">
                                                    <i class="ri-user-add-line align-bottom me-2 text-muted"></i>
                                                    Convert to Student
                                                </a>
                                            </li>
                                            <?php } ?>
                                            <?php if(is_consultant()) { ?>
                                            <li>
                                                <a href="<?= base_url('app/application/edit/' . $list_item['application_id']) ?>"
                                                    class="dropdown-item edit-item-btn">
                                                    <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript::void()" class="dropdown-item remove-item-btn"
                                                    onclick="delete_modal('<?= base_url('app/application/delete/' . $list_item['application_id']) ?>')">
                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
                                                    Delete
                                                </a>
                                            </li>
                                            <?php } ?>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>

                <div class="tab-pane fade <?= $tab == 2 ? 'show active' : '' ?>" id="archived" role="tabpanel"
                    aria-labelledby="archived-tab">
                    <table class="data_table_basic table table-borderless table-nowrap bg-white rounded">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Enrollment Date</th>
                                <th>University</th>
                                <th>Course</th>
                                <th>Specialization</th>
                                <th>Registration Fee</th>
                                <th class="<?= is_consultant() ? 'd-none' : '' ?>">Consultant</th>
                                <th>Email</th>
                                <th style="width: 120px;">Action</th>
                            </tr>

                        </thead>

                        <tbody>
                            <?php if (!empty($archived_items)) {
                                foreach ($archived_items as $key => $list_item) {
                                    $list_item_id = $list_item['application_id'];
                            ?>
                            <tr>
                                <td><b><?= ++$key ?></b></td>
                                <td><?= $list_item['name'] ?></td>
                                <td><?= date("d/m/y", strtotime($list_item['enrollment_date'])) ?></td>
                                <td><?= $list_item['university_name'] ?></td>
                                <td><?= $list_item['course_name'] ?></td>
                                <td><?= $list_item['specialisation_name'] ?></td>
                                <td>INR <?= number_format($list_item['amount'], 2) ?></td>
                                <td class="<?= is_consultant() ? 'd-none' : '' ?>"><?= $list_item['consultant'] ?></td>
                                <td><?= $list_item['email'] ?></td>
                                <td>
                                    <div class="dropdown d-inline-block">
                                        <button class="btn btn-transprent btn-sm dropdown" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="ri-more-fill align-middle fs-4"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= base_url('app/application/view/' . $list_item['application_id']) ?>">
                                                    <i class="ri-eye-fill align-bottom me-2 text-muted"></i> View
                                                </a>
                                            </li>
                                            <?php if(is_admin()) { ?>
                                            <li>
                                                <a href="javascript:void(0);" class="dropdown-item convert-student"
                                                    data-url="<?= base_url('app/application/convert/' . $list_item['application_id']) ?>">
                                                    <i class="ri-user-add-line align-bottom me-2 text-muted"></i>
                                                    Convert to Student
                                                </a>
                                            </li>
                                            <?php } ?>
                                            <?php if(is_consultant()) { ?>
                                            <li>
                                                <a href="<?= base_url('app/application/edit/' . $list_item['application_id']) ?>"
                                                    class="dropdown-item edit-item-btn">
                                                    <i class="ri-pencil-fill align-bottom me-2 text-muted"></i> Edit
                                                </a>
                                            </li>
                                            <li>
                                                <a href="javascript::void()" class="dropdown-item remove-item-btn"
                                                    onclick="delete_modal('<?= base_url('app/application/delete/' . $list_item['application_id']) ?>')">
                                                    <i class="ri-delete-bin-fill align-bottom me-2 text-muted"></i>
                                                    Delete
                                                </a>
                                            </li>
                                            <?php } ?>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php }
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<!--end row-->

<style>
.badge {
    color: white;
    /* White text */
    padding: 0.25em 0.4em;
    /* Padding around the badge */
    font-size: 75%;
    /* Slightly smaller font size */
    font-weight: 700;
    /* Bold text */
    border-radius: 0.2rem;
    /* Rounded corners */
    text-align: center;
    /* Center the text */
    display: inline-block;
    /* Ensure the badge is inline */
    white-space: nowrap;
    /* Prevent text from wrapping */
    vertical-align: baseline;
    /* Align with baseline of text */
}

.badge1-success {
    background-color: #28a745;
}

.badge1-danger {
    background-color: #dc3545;
    /* Red background */
}

.badge1-warning {
    background-color: #ffff00;
    /* Yellow background */
}

.badge1-info {
    background-color: #0080ff;
    /* Blue background */
}

.data_table_basic tbody tr:hover {
    box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
}
</style>

<script>
$(document).ready(function() {
    $('.select2').select2();
});

function getCourses(university_id) {
    if (university_id) {
        $.ajax({
            url: '<?= base_url("app/academic/get_courses/") ?>' + university_id,
            type: "GET",
            success: function(data) {
                $("#course_id").empty();
                if (Array.isArray(data) && data.length > 0) {
                    $("#course_id").append('<option value="">Choose any course</option>');
                    data.forEach(function(course) {
                        $("#course_id").append(
                            `<option value="${course.id}">${course.title}</option>`);
                    });
                } else {
                    $("#course_id").append(
                        '<option disabled value="">No courses under this university</option>');
                }
                $("#course_id").trigger("change");
            },
            error: function(xhr, status, error) {
                console.error(`Error during AJAX request: ${status} - ${error}`);
            },
        });
    } else {
        $("#course_id").empty().append('<option disabled value="">Choose any university first</option>').trigger(
            "change");
    }
}

document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".convert-student").forEach(function(element) {
        element.addEventListener("click", function() {
            var url = this.getAttribute("data-url");

            confirm_modal(
                "Confirm Conversion",
                "Are you sure you want to convert this application into a student?",
                "Yes, Convert It!"
            ).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url; // Redirect to the conversion URL
                }
            });
        });
    });
});
</script>

<script>
$(document).ready(function() {
    $('#adm_pipeline').change(function() {
        var selectedValue = $(this).val();

        if (selectedValue) {
            $.ajax({
                url: "<?= base_url('app/application/get_pipe_user') ?>",
                type: "POST",
                data: {
                    type: selectedValue
                },
                dataType: "json",
                success: function(response) {
                    $('#pipe_user').empty().append(
                        '<option value="">Select any user</option>');

                    if (response.length > 0) {
                        $.each(response, function(index, user) {
                            $('#pipe_user').append('<option value="' + user.id +
                                '">' + user.name + '</option>');
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });
        } else {
            $('#pipe_user').empty().append('<option value="">Select any user</option>');
        }
    });
});
</script>