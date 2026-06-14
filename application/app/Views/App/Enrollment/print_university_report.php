<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="dark" data-sidebar="light" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8" />
    <title>University_Enrollment_Report_<?= str_replace(' ', '_', $university['title']) ?>_<?= date('Y-m-d', strtotime($print_date)) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="" name="description" />
    <meta content="Trogon" name="author" />
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="<?= base_url(get_settings('favicon')) ?>">
    
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>assets/app/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>assets/app/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>assets/app/css/app.css" rel="stylesheet" type="text/css" />
    <!-- custom Css-->
    <link href="<?= base_url() ?>assets/app/css/custom.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= base_url() ?>assets/app/css/custom.css" rel="stylesheet" type="text/css" />
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            
            body {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
            
            .card {
                border: 1px solid #dee2e6 !important;
                box-shadow: none !important;
            }
            
            .table {
                font-size: 12px;
            }
            
            .table th,
            .table td {
                padding: 6px !important;
            }
            
            .stats-cards {
                break-inside: avoid;
            }
        }
        
        @page {
            margin: 10mm;
            size: A4 landscape;
        }
        
        .print-header {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            border-bottom: 2px solid var(--vz-primary);
            background: var(--vz-light);
        }
        
        .print-header h2 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .print-header h4 {
            font-size: 1.2rem;
            margin-bottom: 0.25rem;
        }
        
        .print-logo {
            height: 60px;
            width: auto;
            max-width: 200px;
        }
        
        .stats-cards .card {
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .stat-card-body {
            padding: 1rem;
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 500;
            color: #6c757d;
        }
        
        .table-responsive-print {
            overflow-x: visible !important;
        }
        
        /* Landscape optimizations */
        .stats-cards {
            margin-bottom: 20px;
        }
        
        .stats-cards .col-lg-2 {
            flex: 0 0 auto;
            width: 20%;
        }
        
        .card-header {
            padding: 0.75rem 1rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        .table {
            font-size: 11px;
            margin-bottom: 0;
        }
        
        .table th,
        .table td {
            padding: 0.4rem 0.3rem;
            vertical-align: middle;
        }
        
        .table th {
            font-size: 10px;
            font-weight: 600;
            text-align: center;
        }
        
        .badge {
            font-size: 9px;
            padding: 0.2em 0.4em;
        }
        
        @media print {
            .table {
                font-size: 10px;
            }
            
            .table th,
            .table td {
                padding: 0.3rem 0.2rem !important;
            }
            
            .stat-number {
                font-size: 1.25rem;
            }
            
            .stat-label {
                font-size: 0.7rem;
            }
            
            .print-header h2 {
                font-size: 1.25rem;
            }
            
            .print-header h4 {
                font-size: 1rem;
            }
            
            .print-logo {
                height: 50px;
            }
        }
    </style>
    
    <script>
        // Set PDF filename
        var universityName = "<?= str_replace([' ', "'", '"'], ['_', '', ''], $university['title']) ?>";
        var reportDate = "<?= date('Y-m-d', strtotime($print_date)) ?>";
        var filename = "University_Enrollment_Report_" + universityName + "_" + reportDate;
        
        // Set document title for PDF filename
        document.title = filename;
        
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
        
        // Close tab after printing
        window.addEventListener('afterprint', function() {
            window.close();
        });
        
        // For browsers that don't support afterprint event
        if (window.matchMedia) {
            var mediaQueryList = window.matchMedia('print');
            mediaQueryList.addListener(function(mql) {
                if (!mql.matches) {
                    // Print dialog closed
                    setTimeout(function() {
                        window.close();
                    }, 500);
                }
            });
        }
    </script>
</head>
<body>
    <div class="container-fluid">
        <!-- Print Header -->
        <div class="print-header">
            <div class="d-flex align-items-center justify-content-center mb-3">
                <img src="<?= base_url() ?>assets/app/images/upcarrera_dark.png" alt="UpCarrera Logo" class="print-logo me-3">
                <div class="text-center">
                    <h2 class="mb-2 text-primary">University Enrollment Report</h2>
                    <h4 class="mb-1"><?= htmlspecialchars($university['title']) ?></h4>
                    <p class="text-muted mb-0">Generated on: <?= date('d M Y, h:i A', strtotime($print_date)) ?></p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Section -->
        <div class="row stats-cards mb-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card bg-primary bg-gradient">
                    <div class="stat-card-body text-white">
                        <div class="stat-number"><?= $stats['total'] ?></div>
                        <div class="stat-label text-white-75">Total Enrollments</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card bg-warning bg-gradient">
                    <div class="stat-card-body text-white">
                        <div class="stat-number"><?= $stats['pending'] ?></div>
                        <div class="stat-label text-white-75">Pending</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card bg-info bg-gradient">
                    <div class="stat-card-body text-white">
                        <div class="stat-number"><?= $stats['progress'] ?></div>
                        <div class="stat-label text-white-75">In Progress</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card bg-success bg-gradient">
                    <div class="stat-card-body text-white">
                        <div class="stat-number"><?= $stats['enrolled'] ?></div>
                        <div class="stat-label text-white-75">Enrolled</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
                <div class="card bg-secondary bg-gradient">
                    <div class="stat-card-body text-white">
                        <div class="stat-number"><?= $stats['passout'] ?></div>
                        <div class="stat-label text-white-75">Passed Out</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollments Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-list-check-2 me-2"></i>Student Enrollment Details
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($enrollments)) { ?>
                    <div class="table-responsive table-responsive-print">
                        <table class="table table-bordered table-nowrap">
                            <thead class="table-primary">
                                <tr>
                                    <th>Sl No</th>
                                    <th>Student Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Course</th>
                                    <th>Session</th>
                                    <th>Consultant</th>
                                    <th>Enrollment Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $sl_no = 1;
                                foreach ($enrollments as $enrollment) { 
                                    $status_class = '';
                                    $status_text = '';
                                    
                                    switch ($enrollment['admission_status']) {
                                        case 0:
                                            $status_class = 'bg-warning';
                                            $status_text = 'Pending';
                                            break;
                                        case 1:
                                            $status_class = 'bg-info';
                                            $status_text = 'In Progress';
                                            break;
                                        case 2:
                                            $status_class = 'bg-success';
                                            $status_text = 'Enrolled';
                                            break;
                                        case 3:
                                            $status_class = 'bg-secondary';
                                            $status_text = 'Passed Out';
                                            break;
                                        default:
                                            $status_class = 'bg-warning';
                                            $status_text = 'Unknown';
                                    }
                                ?>
                                    <tr>
                                        <td class="text-center"><?= $sl_no ?></td>
                                        <td><?= htmlspecialchars($enrollment['name']) ?></td>
                                        <td><?= htmlspecialchars($enrollment['email']) ?></td>
                                        <td><?= htmlspecialchars($enrollment['phone']) ?></td>
                                        <td><?= htmlspecialchars($enrollment['course_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($enrollment['session_title'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($enrollment['consultant_name'] ?? 'N/A') ?></td>
                                        <td><?= date('d-m-Y', strtotime($enrollment['enrollment_date'])) ?></td>
                                        <td class="text-center">
                                            <span class="badge <?= $status_class ?>"><?= $status_text ?></span>
                                        </td>
                                    </tr>
                                <?php 
                                    $sl_no++;
                                } ?>
                            </tbody>
                        </table>
                    </div>
                <?php } else { ?>
                    <div class="text-center py-5">
                        <div class="avatar-md mx-auto mb-4">
                            <div class="avatar-title bg-light text-primary rounded-circle fs-4">
                                <i class="ri-file-list-3-line"></i>
                            </div>
                        </div>
                        <h5 class="mt-4">No enrollment records found</h5>
                        <p class="text-muted">There are no enrollment records for this university.</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</body>
</html>