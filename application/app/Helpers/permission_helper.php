<?php

use App\Models\Role_permissions_model;

if (! function_exists('has_permission')) {
    function has_permission($permission = '')
    {
        if (is_admin()) { // super admin
            return has_permission_admin($permission);
        } elseif (is_client()) { // client
            return has_permission_client($permission);
        } elseif (is_sub_admin()) { // admin
            return has_permission_sub_admin($permission);
        } elseif (is_consultant()) { // consultant
            return has_permission_consultant($permission);
        } 
        // elseif (is_education_manager()) {
        //     return has_permission_education_manager($permission);
        // } elseif (is_teacher()) {
        //     return has_permission_teacher($permission);
        // } elseif (is_accountant()) {
        //     return has_permission_accountant($permission);
        // } elseif (is_student()) {
        //     return has_permission_student($permission);
        // } elseif (is_co_ordinator()) {
        //     return has_permission_co_ordinator($permission);
        // } elseif (is_operation_executive()) {
        //     return has_permission_operation_executive($permission);
        // } elseif (is_quality_department()) {
        //     return has_permission_quality_department($permission);
        // } 
    }
}

// super admin
if (! function_exists('has_permission_admin')) { 
    function has_permission_admin($permission = '')
    {
        $Role_permissions_model = new Role_permissions_model();
        $permissions = $Role_permissions_model->get_join([
                                                        ['user_role', 'user_role.id = role_permissions.role_id'], 
                                                        ['permissions', 'permissions.id = role_permissions.permission_id']
                                                    ],
                                                    ['role_id' => get_role_id()],
                                                    ['permissions.slug as permission_name']
                                                )->getResultArray();
                                                
        $permissions = array_column($permissions,'permission_name');                                       
        // $permissions = [
        //     'permissions/index', 
        //     'system_settings/index', 
        //     'assessment/index', 
        //     'fee_type/index', ////
        //     'homework/index',
        //     'teacher_change_request/index',
        //     'profile/index', //// 
        //     'university/current_university', ////
        //     'course/student_course',  ////
        //     'finance/index', 
        //     'students/referred_students', ////
        //     'fee/index' ///
        // ];     

        return !in_array($permission, $permissions);
    }
}

// client
if (! function_exists('has_permission_client')) {
    function has_permission_client($permission = '')
    {
        $Role_permissions_model = new Role_permissions_model();
        $permissions = $Role_permissions_model->get_join([
                                                        ['user_role', 'user_role.id = role_permissions.role_id'], 
                                                        ['permissions', 'permissions.id = role_permissions.permission_id']
                                                    ],
                                                    ['role_id' => get_role_id()],
                                                    ['permissions.slug as permission_name']
                                                )->getResultArray();
        $permissions = array_column($permissions,'permission_name');   
        // $permissions = [
        //     'students/referred_students',
        //     'fee/index',
        //     'fee/fee_status',
        //     'fee/commission_status'
        // ];
        return in_array($permission, $permissions);
    }
}

// admin
if (! function_exists('has_permission_sub_admint')) {
    function has_permission_sub_admint($permission = '')
    {
        $Role_permissions_model = new Role_permissions_model();
        $permissions = $Role_permissions_model->get_join([
                                                        ['user_role', 'user_role.id = role_permissions.role_id'], 
                                                        ['permissions', 'permissions.id = role_permissions.permission_id']
                                                    ],
                                                    ['role_id' => get_role_id()],
                                                    ['permissions.slug as permission_name']
                                                )->getResultArray();
        $permissions = array_column($permissions,'permission_name');   
        // $permissions = [
        //     'students/index',
        //     'academics/index',
        //     'course/student_index',
        //     'finance/index',
        //     'dashboard/index',
        // ];
        return in_array($permission, $permissions);
    }
}

// consultant
if (! function_exists('has_permission_consultant')) {
    function has_permission_consultant($permission = '')
    {
        $Role_permissions_model = new Role_permissions_model();
        $permissions = $Role_permissions_model->get_join([
                                                        ['user_role', 'user_role.id = role_permissions.role_id'], 
                                                        ['permissions', 'permissions.id = role_permissions.permission_id']
                                                    ],
                                                    ['role_id' => get_role_id()],
                                                    ['permissions.slug as permission_name']
                                                )->getResultArray();
        $permissions = array_column($permissions,'permission_name');   
        // $permissions = [
        //     'dashboard/index',
        //   'students/index',
        //   'application/index',
        //   'academics/index',
        //   'course/index',
        //   'students/university_enrolment'
        // ];
        return in_array($permission, $permissions);
    }
}


// if (! function_exists('has_permission_education_manager')) {
//     function has_permission_education_manager($permission = '')
//     {
//         $permissions = [
//             'leads/index',
//             'students/index',
//             'followups/index',
//             'home_work_report/index',
//             'assessment_report/index',
//             'sessions/index',
//             'demo_sessions/index',
//             'users_menu',
//             'teachers/index',
//             'accounts_menu',
//             'invoice/index',
//             'reports_menu',
//             'lead_report/index',
//             'students_report/index',
//             'followup_report/index',
//             'teacher_schedules/index'
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_accountant')) {
//     function has_permission_accountant($permission = '')
//     {
//         $permissions = [
//             'accounts_menu',
//             'invoice/index'
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_teacher')) {
//     function has_permission_teacher($permission = '')
//     {
//         $permissions = [
//             'students/index',
//             'demo_requests/index',
//             'sessions/index',
//             'demo_sessions/index',
//             'homework/index',
//             'assessment/index',
//             'schedules/index',
//             'timetable/index',
//             'classes/index'
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_student')) {
//     function has_permission_student($permission = '')
//     {
//         $permissions = [
//             'profile/index',
//             'university/current_university',
//             'course/student_course'
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_co_ordinator')) {
//     function has_permission_co_ordinator($permission = '')
//     {
//         $permissions = [
//             'leads/index',
//             'followups/index',
//             'students/index',
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_customer_care')) {
//     function has_permission_customer_care($permission = '')
//     {
//         $permissions = [
//             'leads/index',
//             'followups/index',
//             'students/index',
//         ];
//         return in_array($permission, $permissions);
//     }
// }


// if (! function_exists('has_permission_operation_executive')) {
//     function has_permission_operation_executive($permission = '')
//     {
//         $permissions = [
//             'leads/index',
//             'followups/index',
//             'students/index',
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_quality_department')) {
//     function has_permission_quality_department($permission = '')
//     {
//         $permissions = [
//             'leads/index',
//             'followups/index',
//             'students/index',
//         ];
//         return in_array($permission, $permissions);
//     }
// }

// if (! function_exists('has_permission_app')) {
//     function has_permission_app($role_id)
//     {
//         if ($role_id == 1) {
//             return get_permission_admin_app();
//         } elseif ($role_id == 2) {
//             return get_permission_education_manager_app();
//         }
//     }
// }

// if (! function_exists('get_permission_admin_app')) {
//     function get_permission_admin_app()
//     {
//         return [
//             [
//                 'education_managers' => 1,
//                 'leads' => 1,
//                 'follow_ups' => 1,
//                 'students' => 1,
//                 'invoice' => 1,
//                 'teachers' => 1,
//                 'demo_sessions' => 1,
//             ]
//         ];
//     }
// }

// if (! function_exists('get_permission_education_manager_app')) {
//     function get_permission_education_manager_app()
//     {
//         return [
//             [
//                 'education_managers' => 0,
//                 'leads' => 1,
//                 'follow_ups' => 1,
//                 'students' => 1,
//                 'invoice' => 0,
//                 'teachers' => 1,
//                 'demo_sessions' => 1,
//             ]
//         ];
//     }
// }
// if (! function_exists('get_permission_administration_app')) {
//     function get_permission_administration_app()
//     {
//         return [
//             [
//                 'education_managers' => 0,
//                 'leads' => 0,
//                 'follow_ups' => 0,
//                 'students' => 1,
//                 'invoice' => 0,
//                 'teachers' => 0,
//                 'demo_sessions' => 1,
//             ]
//         ];
//     }
// }

// if (! function_exists('get_permission_accountant_app')) {
//     function get_permission_accountant_app()
//     {
//         return [
//             [
//                 'education_managers' => 0,
//                 'leads' => 0,
//                 'follow_ups' => 0,
//                 'students' => 0,
//                 'invoice' => 1,
//                 'teachers' => 0,
//                 'demo_sessions' => 0,
//             ]
//         ];
//     }
// }
