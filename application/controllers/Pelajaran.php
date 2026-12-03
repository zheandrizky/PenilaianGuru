<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelajaran extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_pelajaran');
        $this->load->model('model_guru');
    }
    public function index()
    {
        $data['pageTitle'] = 'List pelajaran';
        $data['pelajaran'] = $this->model_pelajaran->join()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('pelajaran/pelajaranlist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('id_guru', 'Nama guru', 'required');
            $this->form_validation->set_rules('nama_pelajaran', 'pelajaran', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'id_guru' => $this->input->post('id_guru'),
                    'nama_pelajaran' => $this->input->post('nama_pelajaran')
                );

                $query = $this->model_pelajaran->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('pelajaran');
            }
        }
        $data['pageTitle'] = 'Add pelajaran';
        $data['pelajaran'] = $this->model_pelajaran->get()->result();
        $data['guru'] = $this->model_guru->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('pelajaran/pelajaranadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('id_guru', 'Nama guru', 'required');
            $this->form_validation->set_rules('nama_pelajaran', 'pelajaran', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'id_guru' => $this->input->post('id_guru'),
                    'nama_pelajaran' => $this->input->post('nama_pelajaran')
                );

                $query = $this->model_pelajaran->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('pelajaran');
            }
        }
        $pelajaran = $this->model_pelajaran->get_where(array('id_pelajaran' => $id))->row();
        $data['pageTitle'] = 'Update pelajaran';
        $data['pelajaran'] = $pelajaran;
        $data['guru'] = $this->model_guru->get()->result();
        $data['pageContent'] = $this->load->view('pelajaran/pelajaranupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $pelajaran = $this->model_pelajaran->get_where(array('id_pelajaran' => $id))->row();

        if (!$pelajaran) show_404();
        $query = $this->model_pelajaran->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('pelajaran');
    }
}
