<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Live_settings_m; // Replace with your model namespace
use App\Models\Sessions_model; // Replace with your model namespace

class Zoom extends BaseController
{
    protected $live_settings_model; // Define your model property
    protected $sessions_model; // Define your model property

    public function __construct()
    {
        $this->live_settings_model = new Live_settings_m(); // Initialize your model
        $this->sessions_model = new Sessions_model(); // Initialize your model
    }

    // Index Page
    public function index($zoom_id = 0)
    {
        if ($zoom_id <= 0) {
            return redirect()->to(base_url('app/sessions/index'));
        }

        $this->data['live_class'] = $this->sessions_model->get(['id' => $zoom_id])->getRowArray();
        $this->data['page_title'] = 'Start Session';
        $this->data['page_name'] = 'Zoom/index';

        return view('App/index', $this->data);
    }

    // start Meeting
    public function start()
    {
        $this->data['live_settings'] = $this->live_settings_model->get(['id' => 1])->getRowArray();
        $this->data['live_class'] = $this->sessions_model->get(['id' => $this->request->getGet('live_class_id')])->getRowArray();
        // $this->data['live_class'] = '7514751065';

        return view('App/Zoom/start', $this->data);
    }

    // Live Meeting
    public function meeting()
    {
        return view('App/Zoom/meeting');
    }
}
