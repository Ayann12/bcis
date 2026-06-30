<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Homepage extends CI_Controller
{
    public function index()
    {
        $data['titele'] = 'BCIS - Bakrie Construction Internal System';
        $this->load->view('homepage/index', $data);
    }
}
