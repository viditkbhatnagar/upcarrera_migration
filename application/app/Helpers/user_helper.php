<?php


 // /*Email*/
    if (!function_exists('send_mail')){
    	function send_mail($subject, $message,$email)
        {
        // //   log_message('error',print_r('sdsds',true));
            if(!empty($message) && !empty($subject) && !empty($email)){
                
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, "https://trogonmedia.com/send_email_api/aimbridge.php");
                curl_setopt($ch, CURLOPT_POST, 1);// set post data to true
                curl_setopt($ch, CURLOPT_POSTFIELDS,"message={$message}&subject={$subject}&email={$email}");   // post data
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                $json = curl_exec($ch);
                curl_close ($ch);
            }
        }
    }
    
    
if (!function_exists('get_duration_by_dates')){
    function get_duration_by_dates($start_time,$end_time) {
        $end_timestamp = strtotime($end_time);
        $start_timestamp = strtotime($start_time);
        $difference_in_seconds = $end_timestamp - $start_timestamp;
        return $difference_in_seconds;
    }
}