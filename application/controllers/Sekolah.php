<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sekolah extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_sekolah');
    }
    public function index()
    {
        $data['pageTitle'] = 'List Priode';
        $data['sekolah'] = $this->model_sekolah->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('sekolah/sekolahlist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_sekolah', 'Nama sekolah', 'required');
            $this->form_validation->set_rules('kepala_sekolah', 'kepala sekolah', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_sekolah' => $this->input->post('nama_sekolah'),
                    'kepala_sekolah' => $this->input->post('kepala_sekolah'),
                );

                $query = $this->model_sekolah->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('sekolah');
            }
        }
        $data['pageTitle'] = 'Add sekolah';
        $data['sekolah'] = $this->model_sekolah->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('sekolah/sekolahadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_sekolah', 'Nama sekolah', 'required');
            $this->form_validation->set_rules('kepala_sekolah', 'Kepala sekolah', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nama_sekolah' => $this->input->post('nama_sekolah'),
                    'kepala_sekolah' => $this->input->post('kepala_sekolah'),
                );

                $query = $this->model_sekolah->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('sekolah');
            }
        }
        $priode = $this->model_sekolah->get_where(array('id_sekolah' => $id))->row();
        $data['pageTitle'] = 'Update sekolah';
        $data['sekolah'] = $priode;
        $data['pageContent'] = $this->load->view('sekolah/sekolahupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $sekolah = $this->model_sekolah->get_where(array('id_sekolah' => $id))->row();

        if (!$sekolah) show_404();
        $query = $this->model_sekolah->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('sekolah');
    }
}
