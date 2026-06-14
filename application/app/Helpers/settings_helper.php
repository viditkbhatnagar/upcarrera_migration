<?php
// Private helper function


if (!function_exists('get_settings')) {
    function get_settings($item) {
        $db = \Config\Database::connect();
        $query = $db->table('settings')->getWhere(['item' => $item]);
        $result = $query->getRow();

        if ($result) {
            return $result->value ?? '';
        }else{
            return '';
        }
    }
}


if (!function_exists('get_site_title')){
    function get_site_title() {
        $site_title = _get_session_value('site_title');
        if (empty($site_title)){
            $site_title = get_settings('site_title');
        }
        if (empty($site_title)){
            return 'TROGON CRM';
        }else{
            return $site_title;
        }
    }
}


if (!function_exists('get_site_logo')){
    function get_site_logo() {
        $site_logo = _get_session_value('site_logo');
        if (empty($site_logo)){
            $site_logo = get_settings('site_logo');
        }
        return $site_logo;
    }
}

// jwt token
if (!function_exists('call_jwt_api')) {
    function call_jwt_api($meeting_number, $key, $secret) {
        $url = "https://project.trogon.info/zoom_jwt/index.php?meeting_number={$meeting_number}&key={$key}&secret={$secret}";

        // $postData = [
        //     'meeting_number' => $meeting_number,
        //     'key' => $key,
        //     'secret' => $secret
        // ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Remove this line in production

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            return [
                'status' => 0,
                'message' => 'cURL Error: ' . curl_error($ch)
            ];
        }
        curl_close($ch);

        return json_decode($response, true);
    }
}

if (!function_exists('get_file_type')) {
    function get_file_type($extension) {
        $image_extensions = ['jpg', 'jpeg', 'png', 'gif', 'bmp', 'tiff', 'svg'];
        $pdf_extensions = ['pdf'];
        $doc_extensions = ['doc', 'docx'];
        $excel_extensions = ['xls', 'xlsx'];
        $video_extensions = ['mp4', 'mkv', 'flv', 'avi', 'mov'];
        
        if (in_array($extension, $image_extensions)) {
            return 'image';
        } elseif (in_array($extension, $pdf_extensions)) {
            return 'pdf';
        } elseif (in_array($extension, $doc_extensions)) {
            return 'document';
        } elseif (in_array($extension, $excel_extensions)) {
            return 'spreadsheet';
        } elseif (in_array($extension, $video_extensions)) {
            return 'video';
        } else {
            return 'other';
        }
    }
}
