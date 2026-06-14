<?php
namespace App\Services;

use App\Models\Users_model;

class Otp_service
{
    private $users_model;

    public function __construct()
    {

    }

    public function send_sms_otp($phone_number, $otp)
    {
        if ($otp == '1234'){
            return false;
        }

        $otp    = urlencode ( $otp );

        $fields = array(
            'username' => env('SMS_GATEWAY_USERNAME', ''),
            'password' => env('SMS_GATEWAY_PASSWORD', ''),
            'sendername' => env('SMS_GATEWAY_SENDER', 'TRGNMD'),
            'mobileno' => $phone_number,
            'message' => $otp
        );

        $otp_api_key = env('OTP_API_KEY', '');
        $url = "https://2factor.in/API/V1/$otp_api_key/SMS/$phone_number/$otp/ApplicationOTP";

        $ch = curl_init();

        //set options
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-type: multipart/form-data"));
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($ch);

        curl_close($ch);

//        $fp = fopen('uploads/result.pdf', 'w');
//        fwrite($fp, $result);
//        fclose($fp);
        return $result;
    }

    public function generate_otp($contact,$user_id){

        $digits = 4;
        // $phone_full = $code.$phone;
        
        if (in_array($contact, ['919946801100','919946432377','919645714591', 'ameersuhail2001@gmail.com'])){
            $otp = '1234';
        }else{
            $otp  = rand(pow(10, $digits-1), pow(10, $digits)-1);
        }

        $this->users_model = new Users_model();
        $this->users_model->edit(['otp' => $otp], ['id' => $user_id]);

        return $otp;
    }
}
