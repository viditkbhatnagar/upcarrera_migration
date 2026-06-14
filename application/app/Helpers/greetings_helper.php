<?php

if (!function_exists('get_greetings_message')){
    function get_greetings_message() {
        $time = date('H');
        if ($time >= 5 && $time < 12) {
            $message = "Good morning";
        } elseif ($time >= 12 && $time < 16) {
            $message = "Good afternoon";
        } elseif ($time >= 16 && $time < 24) {
            $message = "Good evening";
        } else {
            $message = "Good night";
        }
        return $message;
    }
}