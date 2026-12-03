<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kriteria extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_kriteria');
    }
    public function index()
    {
        $data['pageTitle'] = 'List Priode';
        $data['kriteria'] = $this->model_kriteria->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kriteria/kriterialist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_kriteria', 'Nama Kriteria', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_kriteria' => $this->input->post('nama_kriteria'),
                );

                $query = $this->model_kriteria->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('kriteria');
            }
        }
        $data['pageTitle'] = 'Add kriteria';
        $data['kriteria'] = $this->model_kriteria->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kriteria/kriteriaadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_kriteria', 'Nama Kriteria', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nama_kriteria' => $this->input->post('nama_kriteria'),
                );

                $query = $this->model_kriteria->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('kriteria');
            }
        }
        $priode = $this->model_kriteria->get_where(array('id_kriteria' => $id))->row();
        $data['pageTitle'] = 'Update Kriteria';
        $data['kriteria'] = $priode;
        $data['pageContent'] = $this->load->view('kriteria/kriteriaupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $kriteria = $this->model_kriteria->get_where(array('id_kriteria' => $id))->row();

        if (!$kriteria) show_404();
        $query = $this->model_kriteria->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('kriteria');
    }
}
