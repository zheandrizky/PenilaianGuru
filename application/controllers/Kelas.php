<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelas extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_kelas');
        $this->load->model('model_guru');
    }
    public function index()
    {
        $data['pageTitle'] = 'List kelas';
        $data['kelas'] = $this->model_kelas->get()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kelas/kelaslist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_kelas', 'Kelas', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_kelas' => $this->input->post('nama_kelas')
                );

                $query = $this->model_kelas->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('kelas');
            }
        }
        $data['pageTitle'] = 'Add kelas';
        $data['kelas'] = $this->model_kelas->get()->result();
        // if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('kelas/kelasadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_kelas', 'Kelas', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nama_kelas' => $this->input->post('nama_kelas')
                );

                $query = $this->model_kelas->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('kelas');
            }
        }
        $kelas = $this->model_kelas->get_where(array('id_kelas' => $id))->row();
            $data['pageTitle'] = 'Update Kelas';
            $data['kelas'] = $kelas;
        $data['pageContent'] = $this->load->view('kelas/kelasupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $kelas = $this->model_kelas->get_where(array('id_kelas' => $id))->row();

        if (!$kelas) show_404();
        $query = $this->model_kelas->delete($id);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        $this->session->set_flashdata('message', $message);
        redirect('kelas');
    }
}
