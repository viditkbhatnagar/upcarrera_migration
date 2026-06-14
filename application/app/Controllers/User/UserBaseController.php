<?php
namespace App\Controllers\User;
use App\Controllers\BaseController;

abstract class UserBaseController extends BaseController
{
    protected $data = [];
    public function __construct()
    {
        $this->user_id = get_user_id();
    }


}
