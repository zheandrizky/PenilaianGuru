<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Homepage extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $data['pageTitle'] = 'App Penilaian Kinerja Guru';
        $this->load->view('template/nonlayout', $data);
    }
}
