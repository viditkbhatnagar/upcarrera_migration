<?php

if (!function_exists('get_notifications')) {
    function get_notifications($limit = null)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('notifications');

        // Get role_id and user_id
        $role_id = get_role_id();
        $user_id = get_user_id();

        // Build the query to fetch notifications
        $builder->groupStart()
                ->where('role_id', $role_id)
                ->where('deleted_at is NULL')
                ->groupStart()
                    ->where('user_id', $user_id)
                    ->orWhere('user_id', 0)
                ->groupEnd()
            ->groupEnd();

        // Apply the limit only if it's provided
        if ($limit !== null) {
            $builder->limit($limit);
        }

        // Execute the query and return the result
        return $builder->get();
    }
}
