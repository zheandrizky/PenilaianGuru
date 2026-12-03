<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kompetensi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_kompetensi');
    }
    public function index()
    {
        $data['pageTitle'] = 'List kompetensi';
        $data['kompetensi'] = $this->model_kompetensi->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kompetensi/kompetensilist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_kompetensi', 'Kompetensi', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_kompetensi' => $this->input->post('nama_kompetensi'),
                );

                $query = $this->model_kompetensi->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('kompetensi');
            }
        }
        $data['pageTitle'] = 'Add kompetensi';
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kompetensi/kompetensiadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_kompetensi', 'Tahun kompetensi', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nama_kompetensi' => $this->input->post('nama_kompetensi'),
                );

                $query = $this->model_kompetensi->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('kompetensi');
            }
        }
        $kompetensi = $this->model_kompetensi->get_where(array('id_kompetensi' => $id))->row();
        $data['pageTitle'] = 'Update kompetensi';
        $data['kompetensi'] = $kompetensi;
        $data['pageContent'] = $this->load->view('kompetensi/kompetensiupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $kompetensi = $this->model_kompetensi->get_where(array('id_kompetensi' => $id))->row();

        if (!$kompetensi) show_404();
        $query = $this->model_kompetensi->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('kompetensi');
    }
}
