<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box" style="background-color:rgb(255, 255, 255) !important;">
        <!-- Dark Logo-->
        <a href="<?= base_url('app/dashboard/index') ?>" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?= base_url(get_settings('favicon')) ?>" alt="" height="75" style="padding: 0.5em;">
            </span>
            <span class="logo-lg">
                <img src="<?= base_url() ?>assets/app/images/upcarrera_dark.png" alt="" height="75"
                    style="padding: 0.5em;">
            </span>
        </a>
        <!-- Light Logo-->
        <a href="<?= base_url('app/dashboard/index') ?>" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?= base_url(get_settings('favicon')) ?>" alt="" height="75" style="padding: 0.5em;">
            </span>
            <span class="logo-lg">
                <img src="<?= base_url() ?>assets/app/images/upcarrera_dark.png" alt="" height="75"
                    style="padding: 0.5em;">
            </span>
        </a>
        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>
    </div>

    <div id="scrollbar">
        <div class="container-fluid">

            <div id="two-column-menu">
            </div>
            <ul class="navbar-nav" id="navbar-nav">
                <li class="menu-title">
                    <hr class="m-0 p-0"></span>
                </li>
                <li class="menu-title"><span data-key="t-menu">MENU</span></li>
                <?php
                if (has_permission('dashboard/index')) {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'dashboard/index') ?>"
                            href="<?= base_url('app/dashboard/index/') ?>">
                            <i class="ri-dashboard-2-line"></i> <span data-key="t-dashboards">Dashboard</span>
                        </a>
                    </li>
                    <?php
                }
                ?>

                <?php
                if (has_permission('profile/index')) {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'profile/index') ?>"
                            href="<?= base_url('app/profile/index/') . get_user_id() ?>">
                            <i class="ri-user-line"></i> <span data-key="t-profile">Profile</span>
                        </a>
                    </li>
                    <?php
                }
                ?>

                <?php
                if (has_permission('current-university')) {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'university/current_university') ?>"
                            href="<?= base_url('app/university/current_university/') . get_user_id() ?>">
                            <i class="ri-building-line"></i> <span data-key="t-university">University</span>
                        </a>
                    </li>
                    <?php
                }
                ?>

                <?php
                if (has_permission('student-course')) {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'course/student_course') ?>"
                            href="<?= base_url('app/course/student_course/') . get_user_id() ?>">
                            <i class="ri-book-line"></i> <span data-key="t-course">Course</span>
                        </a>
                    </li>
                    <?php
                }
                ?>

                <?php
                if (has_permission('referred-students')) {
                    ?>
                    <li class="nav-item">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'students/referred_students') ?>"
                            href="<?= base_url('app/students/referred_students/') . get_user_id() ?>">
                            <i class="ri-user-line"></i> <span data-key="t-profile">Students</span>
                        </a>
                    </li>
                    <?php
                }
                ?>


                <?php

                if (has_permission('students/index')) {
                    ?>
                    <li class="menu-title"><span data-key="t-menu">Students</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#navigation_student" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarLanding">
                            <i class="ri-user-2-line"></i> <span data-key="t-landing">Students</span>
                        </a>
                        <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Students/index', 'Students/finance', 'Academic/index', 'Application/index', 'Students/enrolment']) ?>"
                            id="navigation_student">
                            <ul class="nav nav-sm flex-column ">
                                <?php
                                if (has_permission('application-directory/index')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/application/index') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'application/index') ?>"
                                            data-key="t-admin">Application Directory</a>
                                    </li>
                                    <?php
                                }

                                if (has_permission('students/index')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/students/index') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'students/index') ?>"
                                            data-key="t-admin">Student Directory</a>
                                    </li>
                                    <?php
                                }

                                if (has_permission('students/university-enrolment/index')) {
                                    ?>
                                    <li class="nav-item d-none">
                                        <a href="<?= base_url('app/students/university_enrolment') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'students/enrolment') ?>"
                                            data-key="t-admin">University Enrolment</a>
                                    </li>
                                    <?php
                                }

                                ?>
                            </ul>
                        </div>
                    </li>
                    <?php
                }

                if (has_permission('enrollment/index')) {
                    ?>
                    <li class="menu-title"><span data-key="t-menu">Enrollment Section</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#navigation_enrollment" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarLanding">
                            <i class="ri-graduation-cap-fill"></i> <span data-key="t-landing">Enrollment Section</span>
                        </a>
                        <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Enrollment/all_enrollments', 'Enrollment/university_wise', 'Enrollment/intake_wise']) ?>"
                            id="navigation_enrollment">
                            <ul class="nav nav-sm flex-column ">
                                <?php
                                if (has_permission('enrollment/all_enrollments')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/enrollment/all_enrollments') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'enrollment/all_enrollments') ?>"
                                            data-key="t-admin">
                                            All Enrollments</a>
                                    </li>
                                    <?php
                                }

                                if (has_permission('enrollment/university_wise')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/enrollment/university_wise') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'enrollment/university_wise') ?>"
                                            data-key="t-admin">
                                            University-wise Enrollments</a>
                                    </li>
                                    <?php
                                }

                                if (has_permission('enrollment/intake_wise')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/enrollment/intake_wise') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'enrollment/intake_wise') ?>"
                                            data-key="t-admin">
                                            Intake-wise Enrollments</a>
                                    </li>
                                    <?php
                                }
                                ?>
                            </ul>
                        </div>
                    </li>
                    <?php
                }

                if (has_permission('fee_management/index')) {
                    ?>
                    <li class="menu-title"><span data-key="t-menu">Fee Management</span></li>
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="#navigation_fee_managment" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarLanding">
                            <i class="ri-money-dollar-circle-line"></i> <span data-key="t-landing">Fee Managment</span>
                        </a>
                        <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Fee_managment/installmets', 'Fee_managment/payment_status']) ?>"
                            id="navigation_fee_managment">
                            <ul class="nav nav-sm flex-column ">
                                <?php
                                if (has_permission('fee/instalments/index')) {
                                    ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/fee_management/installmets') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'fee_managment/installmets') ?>"
                                            data-key="t-admin">Fee Installments</a>
                                    </li>
                                    <li class="nav-item d-none">
                                        <a href="<?= base_url('app/fee_management/course_fee') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'fee_management/course_fee') ?>"
                                            data-key="t-admin">Course Fee</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/fee_management/payment_status') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'fee_managment/payment_status') ?>"
                                            data-key="t-admin">Payment Status</a>
                                    </li>
                                    <?php
                                }

                                ?>
                            </ul>
                        </div>
                    </li>
                    <?php
                }

                if (has_permission('course/index')) {
                    ?>
                    <li class="nav-item d-none">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'semester/index') ?>"
                            href="<?= base_url('app/semester/index') ?>">
                            <i class="ri-file-list-3-line"></i> <span data-key="t-course">Semester</span>
                        </a>
                    </li>
                    <?php
                }
                if (has_permission('subjects/index')) {
                    ?>
                    <li class="nav-item d-none">
                        <a class="nav-link menu-link <?php show_active_menu($page_name, 'subjects/index') ?>"
                            href="<?= base_url('app/subjects/index') ?>">
                            <i class=" ri-booklet-line"></i> <span data-key="t-subjects">Subjects</span>
                        </a>
                    </li>
                    <?php
                } ?>


                <!----------- Fee and Commission section  --------------->
                <?php
                if (has_permission('fee/index')) {
                    ?>
                <li class="menu-title"><span data-key="t-menu"> Fee and Commission </span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_fee_and_commission" data-bs-toggle="collapse"
                        role="button" aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-bank-card-line"></i> <span data-key="t-landing"> Fee and Commission </span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Fee/fee_status', 'Fee/finance', 'Fee/student_fee_commission', 'Fee/university_fee_commission']) ?>"
                        id="navigation_fee_and_commission">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('fee/fee_status')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/fee/fee_status/') . get_user_id() ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'fee/fee_status') ?>"
                                    data-key="t-admin">Student Fee Status</a>
                            </li>
                            <?php
                            }
                            if (has_permission('fee/commission_status')) {
                                ?>
                            <li class="nav-item d-none">
                                <a href="<?= base_url('app/fee/commission_status/') . get_user_id() ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'fee/commission_status') ?>"
                                    data-key="t-telecallers">Commission Status</a>
                            </li>
                            <?php
                            }
                            if (has_permission('fee/student_fee_commission')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/fee/student_fee_commission') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'fee/student_fee_commission') ?>"
                                    data-key="t-telecallers">Student fee commission</a>
                            </li>
                            <?php
                            }
                            if (has_permission('fee/university_fee_commission')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/fee/university_fee_commission') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'fee/university_fee_commission') ?>"
                                    data-key="t-telecallers">University fee commission</a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </li>
                <?php } ?>

                <!----------- Consultant section  --------------->
                <?php
                if (has_permission('consultant/index')) { ?>
                <li class="menu-title"><span data-key="t-menu">CONSULTANTS</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_consultants" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-user-settings-line"></i> <span data-key="t-landing">Consultants</span>
                    </a>
                    <div class="collapse menu-dropdown collapse <?php show_active_main_menu($page_name, ['Consultant/overview', 'Consultant/index', 'Consultant/performance', 'Consultant/admissions', 'Consultant/source_analytics', 'Consultant/revenue', 'Consultant_target/index', 'Resources/index']) ?>"
                        id="navigation_consultants">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('consultant/overview')) {
                                ?>
                            <!--<li class="nav-item">-->
                                    <!--    <a href="<?= base_url('app/consultant/overview') ?>" class="nav-link <?php show_active_menu($page_name, 'consultant/overview') ?>" data-key="t-admin">Consultant Overview</a>-->
                                    <!--</li>-->
                                    <?php
                            }
                            if (has_permission('consultants/index')) {
                                ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/consultant/index') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'consultant/index') ?>"
                                            data-key="t-telecallers">Consultant Directory</a>
                                    </li>
                                    <?php
                            }
                            if (has_permission('consultant-target/index')) {
                                ?>
                                    <li class="nav-item">
                                        <a href="<?= base_url('app/consultant_target/index') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'consultant_target/index') ?>"
                                            data-key="t-telecallers">Consultant Target</a>
                                    </li>
                                    <?php
                            }
                            if (has_permission('consultant/performance')) {
                                ?>
                                    <!--<li class="nav-item">-->
                                    <!--    <a href="<?= base_url('app/consultant/performance') ?>" class="nav-link <?php show_active_menu($page_name, 'consultant/performance'); ?>" data-key="t-teachers"> Performance Analytics</a>-->
                                    <!--</li>-->
                                    <?php
                            }
                            if (has_permission('consultant/admissions')) {
                                ?>
                                    <!--<li class="nav-item">-->
                                    <!--    <a href="<?= base_url('app/consultant/admissions') ?>" class="nav-link <?php show_active_menu($page_name, 'consultant/admissions') ?>" data-key="t-institutions"> Consultant Admissions</a>-->
                                    <!--</li>-->
                                    <?php
                            }
                            if (has_permission('consultant/source_analytics')) {
                                ?>
                                    <!--<li class="nav-item">-->
                                    <!--    <a href="<?= base_url('app/consultant/source_analytics') ?>" class="nav-link <?php show_active_menu($page_name, 'consultant/source_analytics') ?>" data-key="t-institutions"> Source Analytics by Consultant</a>-->
                                    <!--</li>-->
                                    <?php
                            }

                            if (has_permission('resources/index')) {
                                ?>
                                    <li class="nav-item d-none">
                                        <a href="<?= base_url('app/resources/index') ?>"
                                            class="nav-link <?php show_active_menu($page_name, 'resources/index') ?>"
                                            data-key="t-institutions"> Resources</a>
                                    </li>
                                    <?php
                            }
                            if (has_permission('consultant/revenue')) {
                                ?>
                                    <!--<li class="nav-item">-->
                                    <!--    <a href="<?= base_url('app/consultant/revenue') ?>" class="nav-link <?php show_active_menu($page_name, 'consultant/revenue') ?>" data-key="t-institutions"> Consultant Revenue</a>-->
                                    <!--</li>-->
                                    <?php
                            }
                            ?>
                            </ul>
                        </div>
                    </li>
                <?php } ?>


                <!----------- Clients section  --------------->
                <?php
                if (is_admin()) { ?>
                <li class="menu-title"><span data-key="t-menu">Clients</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_clients" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-customer-service-2-line"></i> <span data-key="t-landing">Clients</span>
                    </a>
                    <div class="collapse menu-dropdown collapse <?php show_active_main_menu($page_name, ['Client/index', 'Resources/index']) ?>"
                        id="navigation_clients">
                        <ul class="nav nav-sm flex-column ">
                            <li class="nav-item">
                                <a href="<?= base_url('app/clients/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'client/index') ?>"
                                    data-key="t-clients">Clients</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('app/resources/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'resources/index') ?>"
                                    data-key="t-institutions"> Resources</a>
                            </li>
                        </ul>
                    </div>
                </li>
                <?php } ?>

                <?php
                if (has_permission('sales-team/index')) { ?>
                <!----------- Sales team section  --------------->
                <li class="menu-title d-none"><span data-key="t-menu">Sales Team
                    </span></li>
                <li class="nav-item d-none">
                    <a class="nav-link menu-link" href="#navigation_sales_team" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-team-line"></i> <span data-key="t-landing">Sales Team
                        </span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Sales/overview', 'Sales/index', 'Sales/performance', 'Sales/admissions', 'Sales/insights', 'Sales/sourse_performance', 'Sales/log']) ?>"
                        id="navigation_sales_team">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('sales/overview')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/overview') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/overview') ?>"
                                    data-key="t-admin">Team Overview</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales-team/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/index') ?>"
                                    data-key="t-telecallers">Team Directory</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales/performance')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/performance') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/performance'); ?>"
                                    data-key="t-teachers"> Team Performance</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales/admissions')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/admissions') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/admissions') ?>"
                                    data-key="t-institutions">Team Member Management</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales/insights')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/insights') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/insights') ?>"
                                    data-key="t-institutions">Team Leader Insights</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales/sourse_performance')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/sourse_performance') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/sourse_performance') ?>"
                                    data-key="t-institutions"> Team Performance by Source</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sales/revenue')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sales/log') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sales/log') ?>"
                                    data-key="t-institutions"> Activity Logs</a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </li>
                <?php } ?>
                <?php if (has_permission('users')) { ?>
                <li class="menu-title"><span data-key="t-menu">USERS</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_users" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-user-line"></i> <span data-key="t-landing">Users</span>
                    </a>
                    <div class="collapse menu-dropdown collapse <?php show_active_main_menu($page_name, ['Admin/index', 'Sub_admin/index', 'Client/index']) ?>"
                        id="navigation_users">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('admin/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/admin/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'admin/index') ?>"
                                    data-key="t-admin">Super Admin</a>
                            </li>
                            <?php
                            }
                            if (has_permission('sub_admin/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/sub_admin/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'sub_admin/index') ?>"
                                    data-key="t-sub-admin">Admin</a>
                            </li>
                            <?php
                            } ?>
                        </ul>
                    </div>
                </li>
                <?php } ?>

                <?php
                if (has_permission('resources/index') && !is_admin()) {
                    ?>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_knowledge" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-book-open-line"></i> <span data-key="t-landing">Knowledge Base</span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Resources/index', 'University/knowledge_base', 'ourse/knowledge_base']) ?>"
                        id="navigation_knowledge">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('university/knowledge_base')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/university/knowledge_base') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'university/knowledge_base') ?>"
                                    data-key="t-admin">University</a>
                            </li>
                            <?php
                            }
                            ?>

                            <?php
                            if (has_permission('course/knowledge_base')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/course/knowledge_base') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'course/knowledge_base') ?>"
                                    data-key="t-admin">Course</a>
                            </li>
                            <?php
                            }
                            ?>

                            <?php
                            if (has_permission('resources/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/resources/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'resources/index') ?>"
                                    data-key="t-admin">Resources</a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </li>
                <?php
                } ?>

                <?php
                if (has_permission('academics/index')) { ?>
                <li class="menu-title"><span data-key="t-menu">Academics</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_academics" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-graduation-cap-line"></i> <span data-key="t-landing">Academics</span>
                    </a>
                    <div class="collapse menu-dropdown collapse <?php show_semester_menu($page_name) ?>"
                        id="navigation_academics">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('university/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/university/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'university/index') ?>"
                                    data-key="t-university">University</a>
                            </li>
                            <?php
                            }
                            if (has_permission('courses/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/course/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'course/index') ?>"
                                    data-key="t-course"> Course</a>
                            </li>

                            <?php
                            }
                            if (has_permission('course/student_index')) {
                                ?>
                            <li class="nav-item d-none">
                                <a href="<?= base_url('app/course/student_index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'course/student_index') ?>"
                                    data-key="t-course"> Course</a>
                            </li>

                            <?php
                            }
                            if (has_permission('group-course/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/group_course/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'Group_course/index') ?>"
                                    data-key="t-group-course">Group Courses</a>
                            </li>
                            <?php
                            }
                            ?>

                        </ul>
                    </div>
                </li>
                <?php } ?>

                <?php
                if (has_permission('reports_menu')) { ?>
                <li class="menu-title"><span data-key="t-menu">Reports</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_reports" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-file-text-line"></i> <span data-key="t-landing">Reports</span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Reports/students_report', 'Reports/fee_report', 'Reports/consultant_performance_report']) ?>"
                        id="navigation_reports">
                        <ul class="nav nav-sm flex-column ">
                            <?php
                            if (has_permission('reports/students_report')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/reports/students_report') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'reports/students_report') ?>"
                                    data-key="t-course"> Students Report</a>
                            </li>

                            <?php
                            }
                            if (has_permission('fee-report/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/reports/fee_report') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'reports/fee_report') ?>"
                                    data-key="t-course"> Fee Report</a>
                            </li>

                            <?php
                            }

                            if (has_permission('reports/consultant_performance_report')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/reports/consultant_performance_report') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'reports/consultant_performance_report') ?>"
                                    data-key="t-course">Consultant Performance Report</a>
                            </li>

                            <?php
                            }
                            ?>

                        </ul>
                    </div>
                </li>
                <?php }

                if (has_permission('finance/index')) {
                    ?>

                <li class="menu-title d-none"><span data-key="t-menu">Finance</span></li>
                <li class="nav-item d-none">
                    <a class="nav-link menu-link" href="#navigation_Finance" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-wallet-3-line"></i> <span data-key="t-landing">Finance</span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_active_main_menu($page_name, ['Finance/index']) ?>"
                        id="navigation_Finance">
                        <ul class="nav nav-sm flex-column">
                            <?php
                            if (has_permission('finance/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/finance/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'finance/index') ?>"
                                    data-key="t-admin"> Finance</a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </li>
                <?php
                }

                if (has_permission('settings_menu')) {
                    ?>
                <li class="menu-title"><span data-key="t-menu">SETTINGS</span></li>
                <li class="nav-item">
                    <a class="nav-link menu-link" href="#navigation_settings" data-bs-toggle="collapse" role="button"
                        aria-expanded="false" aria-controls="sidebarLanding">
                        <i class="ri-settings-2-line"></i> <span data-key="t-settings">Settings</span>
                    </a>
                    <div class="collapse menu-dropdown <?php show_settings_menu($page_name) ?>"
                        id="navigation_settings">
                        <ul class="nav nav-sm flex-column">
                            <?php
                            if (has_permission('lead-status/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/lead_status/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'lead_status/index') ?>"
                                    data-key="t-lead-status"> Lead Status</a>
                            </li>
                            <?php
                            }
                            if (has_permission('lead-source/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/lead_source/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'lead_source/index') ?>"
                                    data-key="t-lead-source"> Lead Source</a>
                            </li>
                            <?php
                            }
                            if (has_permission('roles/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/user_role/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'user_role/index') ?>"
                                    data-key="t-user-role"> Add Roles</a>
                            </li>
                            <?php
                            }
                            if (has_permission('permissions/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/permissions/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'permissions/index') ?>"
                                    data-key="t-permissions">Add Permissions</a>
                            </li>
                            <?php
                            }
                            if (has_permission('roles-permissions/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/Roles_permission/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'Roles_permission/index') ?>"
                                    data-key="t-roles-permissions"> Assign Permissions</a>
                            </li>
                            <?php
                            }
                            if (has_permission('country/index')) {
                                ?>
                            <li class="nav-item  ">
                                <a href="<?= base_url('app/country/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'country/index') ?>"
                                    data-key="t-country"> Country</a>
                            </li>
                            <?php
                            }
                            if (has_permission('fee_type/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/fee_type/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'fee_type/index') ?>"
                                    data-key="t-fee-type"> Fee Type</a>
                            </li>
                            <?php
                            }
                            if (has_permission('system_settings/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="#"
                                    class="nav-link <?php show_active_menu($page_name, 'system_settings/index') ?>"
                                    data-key="t-system-settings"> System Settings</a>
                            </li>
                            <?php
                            }
                            if (has_permission('session/index')) {
                                ?>
                            <li class="nav-item">
                                <a href="<?= base_url('app/session/index') ?>"
                                    class="nav-link <?php show_active_menu($page_name, 'session/index') ?>"
                                    data-key="t-session-settings"> Session</a>
                            </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </li>
                <?php
                }
                ?>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>

<style>
    .menu-dropdown {
        background-color: #fff !important;
    }
</style>