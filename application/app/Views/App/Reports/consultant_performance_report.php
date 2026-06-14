<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?=$page_title ?? ''?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?=base_url('app/dashboard/index')?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?=$page_title ?? ''?></li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="row">
    <div class="col-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="fw-medium text-muted mb-0" style="font-size: 16px">ACTIVE CONSULTANTS</p>
                        <h2 class="mt-4 ff-secondary fw-semibold"><span class="counter-value" data-target="<?= count($list_items) ?>">0</span></h2>
                    </div>
                    <div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle rounded-circle fs-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-users text-info"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            </span>
                        </div>
                    </div>
                </div>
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
                        <h5 class="card-title mb-0"><?=$page_title ?? ''?></h5>
                    </div>
                </div>
            </div>
            <div class="card-header">
                <form method="get" action="">
                    <div class="row g-3">
                        <div class="col-xxl-6 col-sm-4">
                            <div class="input-light">
                                <input class="form-control" name="search_key" value="<?= (isset($_GET['search_key'])) ? $_GET['search_key'] : '' ?>" placeholder="Search by consultant name, phone number, email.">
                            </div>
                        </div>
                        <div class="col-xxl-2 col-sm-4">
                            <!--<label for="status" class="form-label">Status</label>-->
                            <select class="form-control select2" name="university" id="university">
                                <option value="">Select University</option>
                                <?php foreach($universities as $key => $universty)
                                    {
                                        $selected = isset($_GET['university_id']) && $_GET['university_id'] == $universty['id'] ? 'selected' : '';
                                        echo "<option value='".$universty['id']."' $selected>".$universty['title']."</option>"; 
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-xxl-3 col-sm-4">
                            <div class="d-flex">
                                <button type="submit" class="btn btn-primary w-100 py-2 me-2">
                                    <i class="ri-plus-fill align-bottom"></i> Filter
                                </button>
                                <a href="<?= base_url('app/consultant/index') ?>" class="btn btn-danger w-100 py-2">
                                    <i class="ri-brush-fill align-bottom"></i> Clear
                                </a>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="" class="data_table_report table table-bordered nowrap table-striped align-middle" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Name</th>
                                <th>Admissions Count</th>
                                <th>Students</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            if (isset($list_items)) {
                                foreach ($list_items as $key => $list_item) {
                                    $consultant_id = $list_item['id'];
                                    ?>
                                    <tr>
                                        <td><?=$key + 1?></td>
                                        <td><?=$list_item['name'] ?? ''?></td>
                                        <td><?=$list_item['total_students'] ?? ''?></td>
                                        <td class="p-3">
                                            <ul>
                                            <?php
                                                if (!empty($list_item['students'])) {
                                                    foreach ($list_item['students'] as $student) {
                                                        echo "<li>" . htmlspecialchars($student['name']) . " - ₹ " . htmlspecialchars($student['fee']) . "</li>";
                                                    }
                                                } else {
                                                    echo "<li>No students assigned</li>";
                                                }
                                            ?>
                                            </ul>
                                        </td>
                                        <td>
                                            ₹ <?=$list_item['total_fee_students'] ?? ''?>
                                        </td>
                                    </tr>
                                    <?php
                                }
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div><!--end row-->

<style>
    .badge1-success {
        background-color: #28a745; /* Green background */
        color: white; /* White text */
        padding: 0.25em 0.4em; /* Padding around the badge */
        font-size: 75%; /* Slightly smaller font size */
        font-weight: 700; /* Bold text */
        border-radius: 0.2rem; /* Rounded corners */
        text-align: center; /* Center the text */
        display: inline-block; /* Ensure the badge is inline */
        white-space: nowrap; /* Prevent text from wrapping */
        vertical-align: baseline; /* Align with baseline of text */
    }
    
    .badge1-danger {
        background-color: #dc3545; /* Red background */
        color: white; /* White text */
        padding: 0.25em 0.4em; /* Padding around the badge */
        font-size: 75%; /* Slightly smaller font size */
        font-weight: 700; /* Bold text */
        border-radius: 0.2rem; /* Rounded corners */
        text-align: center; /* Center the text */
        display: inline-block; /* Ensure the badge is inline */
        white-space: nowrap; /* Prevent text from wrapping */
        vertical-align: baseline; /* Align with baseline of text */
    }
</style>

<script>
     $(document).ready(function() {
        $('.select2').select2(); 
    });
</script>


