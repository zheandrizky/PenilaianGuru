<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Priode extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_priode');
    }
    public function index()
    {
        $data['pageTitle'] = 'List Priode';
        $data['priode'] = $this->model_priode->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('priode/priodelist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('tahun_penilai', 'Tahun Periode', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'tahun_penilai' => $this->input->post('tahun_penilai'),
                );

                $query = $this->model_priode->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('priode');
            }
        }
        $data['pageTitle'] = 'Add periode';
        $data['priode'] = $this->model_priode->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('priode/priodeadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('tahun_penilai', 'Tahun Periode', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'tahun_penilai' => $this->input->post('tahun_penilai'),
                );

                $query = $this->model_priode->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('priode');
            }
        }
        $priode = $this->model_priode->get_where(array('id_periode' => $id))->row();
        $data['pageTitle'] = 'Update Periode';
        $data['priode'] = $priode;
        $data['pageContent'] = $this->load->view('priode/priodeupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $priode = $this->model_priode->get_where(array('id_periode' => $id))->row();

        if (!$priode) show_404();
        $query = $this->model_priode->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('priode');
    }
}
