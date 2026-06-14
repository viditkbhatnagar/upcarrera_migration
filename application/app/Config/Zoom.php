<?php

// app/Config/Zoom.php
namespace App\Config;

use CodeIgniter\Config\BaseConfig;

class Zoom extends BaseConfig
{
    public $clientId = '';
    public $clientSecret = '';
    public $accountId = '';
    public $oauthTokenUrl = 'https://zoom.us/oauth/token';

    public function __construct()
    {
        parent::__construct();
        $this->clientId     = env('zoom.clientId', '');
        $this->clientSecret = env('zoom.clientSecret', '');
        $this->accountId    = env('zoom.accountId', '');
    }
}
