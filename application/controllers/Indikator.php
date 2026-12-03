<?php
defined('BASEPATH') or exit('No direct script access allowed');

class indikator extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_indikator');
    }
    public function index()
    {
        $data['pageTitle'] = 'List Priode';
        $data['indikator'] = $this->model_indikator->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('indikator/indikatorlist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_indikator', 'Nama indikator', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_indikator' => $this->input->post('nama_indikator'),
                );

                $query = $this->model_indikator->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('indikator');
            }
        }
        $data['pageTitle'] = 'Add indikator';
        $data['indikator'] = $this->model_indikator->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('indikator/indikatoradd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_indikator', 'Nama indikator', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nama_indikator' => $this->input->post('nama_indikator'),
                );

                $query = $this->model_indikator->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('indikator');
            }
        }
        $priode = $this->model_indikator->get_where(array('id_indikator' => $id))->row();
        $data['pageTitle'] = 'Update indikator';
        $data['indikator'] = $priode;
        $data['pageContent'] = $this->load->view('indikator/indikatorupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $indikator = $this->model_indikator->get_where(array('id_indikator' => $id))->row();

        if (!$indikator) show_404();
        $query = $this->model_indikator->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('indikator');
    }
}
