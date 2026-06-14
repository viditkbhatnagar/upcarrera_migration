<?php

namespace App\Controllers\App;

use App\Models\Users_model;
use App\Models\Students_model;
use App\Models\University_model;
use App\Models\Course_model;
use App\Models\Sessions_model;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Mpdf\MpdfException;

class Enrollment extends AppBaseController
{
    private $users_model;
    private $students_model;
    private $university_model;
    private $course_model;
    private $sessions_model;

    public function __construct()
    {
        parent::__construct();
        $this->users_model = new Users_model();
        $this->students_model = new Students_model();
        $this->university_model = new University_model();
        $this->course_model = new Course_model();
        $this->sessions_model = new Sessions_model();
    }

    public function all_enrollments()
    {
        $where = [
            'users.role_id' => 4
        ];

        // Apply filters based on user role
        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
        }

        // Date filter
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'students.enrollment_date >=' => $this->request->getGet('from_date'),
                'students.enrollment_date <=' => $this->request->getGet('to_date')
            ];
        }

        // University filter
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => $this->request->getGet('university_id')
            ];
        }

        // Course filter
        if ($this->request->getGet('course_id') != null) {
            $where += [
                'students.course_id' => $this->request->getGet('course_id')
            ];
        }

        // Session filter
        if ($this->request->getGet('session_id') != null) {
            $where += [
                'students.session_id' => $this->request->getGet('session_id')
            ];
        }

        // Consultant filter
        if ($this->request->getGet('consultant_id') != null) {
            $where += [
                'students.consultant_id' => $this->request->getGet('consultant_id')
            ];
        }

        // Admission status filter
        if ($this->request->getGet('admission_status') != null) {
            $where += [
                'students.admission_status' => (int) $this->request->getGet('admission_status')
            ];
        }

        $this->data['enrollments'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['users as clients', 'students.referred_by = clients.id', 'left'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.enrollment_date',
                'students.address',
                'students.consultant_id',
                'students.admission_status',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title',
                'IF(students.referred_by = 0 OR clients.id IS NULL, "Not Referred", clients.name) as referred_by_client'
            ]
        )->getResultArray();

        // Get counts for status filtering
        $all_enrollments = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id']
            ],
            ['users.role_id' => 4],
            ['students.admission_status']
        )->getResultArray();

        $this->data['pending_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 0;
        }));

        $this->data['progress_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 1;
        }));

        $this->data['enrolled_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 2;
        }));

        $this->data['passout_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 3;
        }));

        $this->data['dropout_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 4;
        }));

        $this->data['cancelled_count'] = count(array_filter($all_enrollments, function ($enrollment) {
            return $enrollment['admission_status'] == 5;
        }));

        // Filter data for dropdowns
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['sessions'] = $this->sessions_model->get()->getResultArray();
        $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();
        $this->data['clients'] = array_column($this->users_model->get(['role_id' => 8], ['id', 'name'])->getResultArray(), 'name', 'id');

        $this->data['page_title'] = 'All Enrollments';
        $this->data['page_name'] = 'Enrollment/all_enrollments';

        return view('App/index', $this->data);
    }

    public function university_wise()
    {


        $where = [
            'users.role_id' => 4
        ];

        // Apply filters based on user role
        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
        }

        // Date filter
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'students.enrollment_date >=' => $this->request->getGet('from_date'),
                'students.enrollment_date <=' => $this->request->getGet('to_date')
            ];
        }

        // University filter
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => $this->request->getGet('university_id')
            ];
        }

        // Course filter
        if ($this->request->getGet('course_id') != null) {
            $where += [
                'students.course_id' => $this->request->getGet('course_id')
            ];
        }



        $this->data['enrollments'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.enrollment_date',
                'students.admission_status',
                'university.title as university_name',
                'university.id as university_id',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title',
                'COUNT(*) as enrollment_count'
            ]
        )->getResultArray();

        // Get university statistics
        $university_stats = [];
        $universities = $this->university_model->get()->getResultArray();

        foreach ($universities as $university) {
            $uni_where = $where;
            $uni_where['users.university_id'] = $university['id'];

            $enrollments = $this->users_model->get_join(
                [
                    ['students', 'students.student_id = users.id']
                ],
                $uni_where,
                ['students.admission_status']
            )->getResultArray();

            $university_stats[$university['id']] = [
                'name' => $university['title'],
                'total' => count($enrollments),
                'pending' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 0;
                })),
                'progress' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 1;
                })),
                'enrolled' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 2;
                })),
                'passout' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 3;
                })),
                'dropout' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 4;
                })),
                'cancelled' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 5;
                }))
            ];
        }

        $this->data['university_stats'] = $university_stats;
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();

        $this->data['page_title'] = 'University-wise Enrollments';
        $this->data['page_name'] = 'Enrollment/university_wise';

        return view('App/index', $this->data);
    }

    public function intake_wise()
    {
        $where = [
            'users.role_id' => 4
        ];

        // Apply filters based on user role
        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
        }

        // Date filter
        if (!empty($this->request->getGet('from_date')) && !empty($this->request->getGet('to_date'))) {
            $where += [
                'students.enrollment_date >=' => $this->request->getGet('from_date'),
                'students.enrollment_date <=' => $this->request->getGet('to_date')
            ];
        }

        // Session/Intake filter
        if ($this->request->getGet('session_id') != null) {
            $where += [
                'students.session_id' => $this->request->getGet('session_id')
            ];
        }

        // University filter
        if ($this->request->getGet('university_id') != null) {
            $where += [
                'users.university_id' => $this->request->getGet('university_id')
            ];
        }

        // Course filter
        if ($this->request->getGet('course_id') != null) {
            $where += [
                'students.course_id' => $this->request->getGet('course_id')
            ];
        }

        $this->data['enrollments'] = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.enrollment_date',
                'students.admission_status',
                'students.session_id',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title',
                'sessions.session_id'
            ]
        )->getResultArray();

        // Get intake/session statistics
        $intake_stats = [];
        // Get sessions ordered by created_at date (or any date field you have)
        $sessions = $this->sessions_model->get(null, null, ['created_at', 'desc'])->getResultArray();

        foreach ($sessions as $session) {
            $session_where = $where;
            $session_where['students.session_id'] = $session['session_id'];

            $enrollments = $this->users_model->get_join(
                [
                    ['students', 'students.student_id = users.id']
                ],
                $session_where,
                ['students.admission_status']
            )->getResultArray();

            $intake_stats[$session['session_id']] = [
                'name' => $session['session_title'],
                'date' => $session['created_at'] ?? null,
                'total' => count($enrollments),
                'pending' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 0;
                })),
                'progress' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 1;
                })),
                'enrolled' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 2;
                })),
                'passout' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 3;
                })),
                'dropout' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 4;
                })),
                'cancelled' => count(array_filter($enrollments, function ($e) {
                    return $e['admission_status'] == 5;
                }))
            ];
        }

        // Sort intake_stats by date extracted from session name (newest first)
        uasort($intake_stats, function ($a, $b) {
            // Convert "Month Year" format to proper date for sorting
            $dateA = strtotime("1 " . $a['name']) ?: strtotime('1970-01-01');
            $dateB = strtotime("1 " . $b['name']) ?: strtotime('1970-01-01');
            return $dateB - $dateA;
        });

        $this->data['intake_stats'] = $intake_stats;
        $this->data['sessions'] = $this->sessions_model->get(null, null, ['created_at', 'desc'])->getResultArray();
        $this->data['universities'] = $this->university_model->get()->getResultArray();
        $this->data['courses'] = $this->course_model->get()->getResultArray();
        $this->data['consultants'] = $this->users_model->get(['role_id' => 6], ['id', 'name'])->getResultArray();

        $this->data['page_title'] = 'Intake-wise Enrollments';
        $this->data['page_name'] = 'Enrollment/intake_wise';

        return view('App/index', $this->data);
    }

    public function print_university_report()
    {
        $university_id = $this->request->getGet('university_id');

        if (!$university_id) {
            return redirect()->back()->with('error', 'University ID is required');
        }

        $where = [
            'users.role_id' => 4,
            'users.university_id' => $university_id
        ];

        // Apply filters based on user role
        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
        }

        // Get university details
        $university = $this->university_model->get(['id' => $university_id])->getRowArray();
        if (!$university) {
            return redirect()->back()->with('error', 'University not found');
        }

        // Get enrollment data
        $enrollments = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.enrollment_date',
                'students.admission_status',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title'
            ]
        )->getResultArray();

        // Calculate statistics
        $stats = [
            'total' => count($enrollments),
            'pending' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 0;
            })),
            'progress' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 1;
            })),
            'enrolled' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 2;
            })),
            'passout' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 3;
            })),
            'dropout' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 4;
            })),
            'cancelled' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 5;
            }))
        ];

        // Generate PDF using mPDF
        try {
            $mpdf = new Mpdf(['tempDir' => WRITEPATH . 'uploads/temp']);

            // Create HTML content for PDF
            $html = $this->generateReportHTML($university, $enrollments, $stats);

            $mpdf->WriteHTML($html);

            // Generate filename
            $filename = 'University_Report_' . str_replace(' ', '_', $university['title']) . '_' . date('Y-m-d_H-i-s') . '.pdf';

            // Output PDF
            $mpdf->Output($filename, Destination::DOWNLOAD);
        } catch (MpdfException $e) {
            return redirect()->back()->with('error', 'PDF generation failed: ' . $e->getMessage());
        }
    }

    private function generateReportHTML($university, $enrollments, $stats)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; position: relative; }
                .logo { position: absolute; top: 0; left: 0; width: 180px; height: 80px; }
                .title { font-size: 24px; font-weight: bold; color: #333; margin-top: 20px; }
                .subtitle { font-size: 16px; color: #666; margin-top: 10px; }
                .stats { width: 100%; margin: 20px 0; }
                .stat-item { width: 100%; text-align: center; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; margin-bottom: 10px; display: block; }
                .stat-number { font-size: 24px; font-weight: bold; color: #007bff; }
                .stat-label { font-size: 12px; color: #666; margin-top: 5px; }
                .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .table th { background-color: #f8f9fa; font-weight: bold; }
                .status-pending { color: #ffc107; }
                .status-progress { color: #17a2b8; }
                .status-enrolled { color: #28a745; }
                .status-passout { color: #6c757d; }
                .status-dropout { color: #dc3545; }
                .status-cancelled { color: #17a2b8; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <img src="' . base_url() . 'assets/app/images/upcarrera_dark.png" alt="Logo" class="logo" />
                <div class="title">University Enrollment Report</div>
                <div class="subtitle">' . htmlspecialchars($university['title']) . '</div>
                <div class="subtitle">Generated on: ' . date('Y-m-d H:i:s') . '</div>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">' . $stats['total'] . '</div>
                    <div class="stat-label">Total Enrollments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-pending">' . $stats['pending'] . '</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-progress">' . $stats['progress'] . '</div>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-enrolled">' . $stats['enrolled'] . '</div>
                    <div class="stat-label">Enrolled</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-passout">' . $stats['passout'] . '</div>
                    <div class="stat-label">Passout</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-dropout">' . $stats['dropout'] . '</div>
                    <div class="stat-label">Dropout</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-cancelled">' . $stats['cancelled'] . '</div>
                    <div class="stat-label">Cancelled</div>
                </div>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Session</th>
                        <th>Consultant</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($enrollments as $enrollment) {
            $status_text = '';
            $status_class = '';

            switch ($enrollment['admission_status']) {
                case 0:
                    $status_text = 'Pending';
                    $status_class = 'status-pending';
                    break;
                case 1:
                    $status_text = 'In Progress';
                    $status_class = 'status-progress';
                    break;
                case 2:
                    $status_text = 'Enrolled';
                    $status_class = 'status-enrolled';
                    break;
                case 3:
                    $status_text = 'Passout';
                    $status_class = 'status-passout';
                    break;
                case 4:
                    $status_text = 'Dropout';
                    $status_class = 'status-dropout';
                    break;
                case 5:
                    $status_text = 'Cancelled';
                    $status_class = 'status-cancelled';
                    break;
            }

            $html .= '
                    <tr>
                        <td>' . htmlspecialchars($enrollment['name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['email']) . '</td>
                        <td>' . htmlspecialchars($enrollment['course_name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['session_title']) . '</td>
                        <td>' . htmlspecialchars($enrollment['consultant_name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['enrollment_date']) . '</td>
                        <td class="' . $status_class . '">' . $status_text . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>This report was generated automatically by the system.</p>
            </div>
        </body>
        </html>';

        return $html;
    }

    public function print_intake_report()
    {
        $session_id = $this->request->getGet('session_id');

        if (!$session_id) {
            return redirect()->back()->with('error', 'Session ID is required');
        }

        $where = [
            'users.role_id' => 4,
            'students.session_id' => $session_id
        ];

        // Apply filters based on user role
        if (is_consultant()) {
            $where['students.consultant_id'] = get_user_id();
        }

        if (is_client()) {
            $where['students.pipeline_user'] = get_user_id();
        }

        // Get session details
        $session = $this->sessions_model->get(['session_id' => $session_id])->getRowArray();
        if (!$session) {
            return redirect()->back()->with('error', 'Session not found');
        }

        // Get enrollment data
        $enrollments = $this->users_model->get_join(
            [
                ['students', 'students.student_id = users.id'],
                ['university', 'university.id = users.university_id'],
                ['course', 'course.id = students.course_id'],
                ['users as consultants', 'students.consultant_id = consultants.id'],
                ['sessions', 'sessions.session_id = students.session_id'],
            ],
            $where,
            [
                'users.*',
                'students.id as student_id',
                'students.enrollment_date',
                'students.admission_status',
                'university.title as university_name',
                'course.title as course_name',
                'consultants.name as consultant_name',
                'sessions.session_title'
            ]
        )->getResultArray();

        // Calculate statistics
        $stats = [
            'total' => count($enrollments),
            'pending' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 0;
            })),
            'progress' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 1;
            })),
            'enrolled' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 2;
            })),
            'passout' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 3;
            })),
            'dropout' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 4;
            })),
            'cancelled' => count(array_filter($enrollments, function ($e) {
                return $e['admission_status'] == 5;
            }))
        ];

        // Generate PDF using mPDF
        try {
            $mpdf = new Mpdf(['tempDir' => WRITEPATH . 'uploads/temp']);

            // Create HTML content for PDF
            $html = $this->generateIntakeReportHTML($session, $enrollments, $stats);

            $mpdf->WriteHTML($html);

            // Generate filename
            $filename = 'Intake_Report_' . str_replace(' ', '_', $session['session_title']) . '_' . date('Y-m-d_H-i-s') . '.pdf';

            // Output PDF
            $mpdf->Output($filename, Destination::DOWNLOAD);
        } catch (MpdfException $e) {
            return redirect()->back()->with('error', 'PDF generation failed: ' . $e->getMessage());
        }
    }

    private function generateIntakeReportHTML($session, $enrollments, $stats)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; margin-bottom: 30px; position: relative; }
                .logo { position: absolute; top: 0; left: 0; width: 180px; height: 80px; }
                .title { font-size: 24px; font-weight: bold; color: #333; margin-top: 20px; }
                .subtitle { font-size: 16px; color: #666; margin-top: 10px; }
                .stats { width: 100%; margin: 20px 0; }
                .stat-item { width: 100%; text-align: center; padding: 15px; background: #f8f9fa; border: 1px solid #ddd; margin-bottom: 10px; display: block; }
                .stat-number { font-size: 24px; font-weight: bold; color: #007bff; }
                .stat-label { font-size: 12px; color: #666; margin-top: 5px; }
                .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                .table th { background-color: #f8f9fa; font-weight: bold; }
                .status-pending { color: #ffc107; }
                .status-progress { color: #17a2b8; }
                .status-enrolled { color: #28a745; }
                .status-passout { color: #6c757d; }
                .status-dropout { color: #dc3545; }
                .status-cancelled { color: #17a2b8; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <img src="' . base_url() . 'assets/app/images/upcarrera_dark.png" alt="Logo" class="logo" />
                <div class="title">Intake/Session Enrollment Report</div>
                <div class="subtitle">' . htmlspecialchars($session['session_title']) . '</div>
                <div class="subtitle">Generated on: ' . date('Y-m-d H:i:s') . '</div>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">' . $stats['total'] . '</div>
                    <div class="stat-label">Total Enrollments</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-pending">' . $stats['pending'] . '</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-progress">' . $stats['progress'] . '</div>
                    <div class="stat-label">In Progress</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-enrolled">' . $stats['enrolled'] . '</div>
                    <div class="stat-label">Enrolled</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-passout">' . $stats['passout'] . '</div>
                    <div class="stat-label">Passout</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-dropout">' . $stats['dropout'] . '</div>
                    <div class="stat-label">Dropout</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number status-cancelled">' . $stats['cancelled'] . '</div>
                    <div class="stat-label">Cancelled</div>
                </div>
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>University</th>
                        <th>Course</th>
                        <th>Consultant</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($enrollments as $enrollment) {
            $status_text = '';
            $status_class = '';

            switch ($enrollment['admission_status']) {
                case 0:
                    $status_text = 'Pending';
                    $status_class = 'status-pending';
                    break;
                case 1:
                    $status_text = 'In Progress';
                    $status_class = 'status-progress';
                    break;
                case 2:
                    $status_text = 'Enrolled';
                    $status_class = 'status-enrolled';
                    break;
                case 3:
                    $status_text = 'Passout';
                    $status_class = 'status-passout';
                    break;
                case 4:
                    $status_text = 'Dropout';
                    $status_class = 'status-dropout';
                    break;
                case 5:
                    $status_text = 'Cancelled';
                    $status_class = 'status-cancelled';
                    break;
            }

            $html .= '
                    <tr>
                        <td>' . htmlspecialchars($enrollment['name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['email']) . '</td>
                        <td>' . htmlspecialchars($enrollment['university_name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['course_name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['consultant_name']) . '</td>
                        <td>' . htmlspecialchars($enrollment['enrollment_date']) . '</td>
                        <td class="' . $status_class . '">' . $status_text . '</td>
                    </tr>';
        }

        $html .= '
                </tbody>
            </table>
            
            <div class="footer">
                <p>This report was generated automatically by the system.</p>
            </div>
        </body>
        </html>';

        return $html;
    }
}
