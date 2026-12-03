<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Guru extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_users');
        $this->load->model('model_guru');
        $this->load->model('model_priode');
    }
    public function index()
    {
        $data['pageTitle'] = 'Data Guru';
        $data['guru'] = $this->model_guru->guru();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('users/listguru.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {

        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('id_periode', 'Periode', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('email', 'Email', 'required|is_unique[users.email]');
            // $this->form_validation->set_rules('set_active', 'Active', 'required');
            // $this->form_validation->set_rules('id_pelajaran', 'Nama Pelajaran', 'required');
            $this->form_validation->set_rules('nama_guru', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('alamat', 'Alamat', 'required');
            $this->form_validation->set_rules('no_telp', 'No Telepon', 'required');
            // $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');
            // $this->form_validation->set_message('min_length', '%s minimal %d karakter');
            // $this->form_validation->set_message('is_unique', '%s telah dipakai');

            if ($this->form_validation->run() === TRUE) {
                $data1 = array(
                    'id_periode' => $this->input->post('id_periode'),
                    'nama_guru' => $this->input->post('nama_guru'),
                    'alamat' => $this->input->post('alamat'),
                    'no_telp' => $this->input->post('no_telp'),
                    'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                );

                $query1 = $this->model_guru->add($data1);
                $id_guru = $this->db->insert_id();

                $data = array(
                    'id_guru' => $id_guru,
                    'username' => $this->input->post('username'),
                    'nama_lengkap' => $this->input->post('nama_guru'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'email' => $this->input->post('email'),
                    'role_id' => 'guru',
                    'set_active' => $this->input->post('set_active'),
                );
                $query1 = $this->model_users->add($data);



                if ($query1) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('guru/add');
            }
        }
        $data['pageTitle'] = 'Add Guru';
        $data['guru'] = $this->model_guru->get()->result();
        $data['priode'] = $this->model_priode->get()->result();
        $data['pageContent'] = $this->load->view('users/guruadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function update($id, $id2)
    {
        if ($this->input->post('update')) {
            // $this->form_validation->set_rules('username', 'Username', 'required');
            // $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('id_periode', 'Periode', 'required');
            // $this->form_validation->set_rules('email', 'Email', 'required|is_unique[users.email]');
            $this->form_validation->set_rules('set_active', 'Active', 'required');
            $this->form_validation->set_rules('nama_guru', 'Nama Lengkap', 'required');
            $this->form_validation->set_rules('alamat', 'Alamat', 'required');
            $this->form_validation->set_rules('no_telp', 'No Telepon', 'required');
            $this->form_validation->set_rules('jenis_kelamin', 'Jenis Kelamin', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');
            $this->form_validation->set_message('min_length', '%s minimal %d karakter');
            $this->form_validation->set_message('is_unique', '%s telah dipakai');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'id_guru' => $this->input->post('id_guru'),
                    'username' => $this->input->post('username'),
                    // 'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'email' => $this->input->post('email'),
                    'role_id' => 'guru',
                    'set_active' => $this->input->post('set_active'),
                );
                $data1 = array(
                    'id_periode' => $this->input->post('id_periode'),
                    'nama_guru' => $this->input->post('nama_guru'),
                    'alamat' => $this->input->post('alamat'),
                    'no_telp' => $this->input->post('no_telp'),
                    'jenis_kelamin' => $this->input->post('jenis_kelamin'),
                );
                $query = $this->model_users->update($id, $data);
                $query1 = $this->model_guru->update($id2, $data1);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else if ($query1) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');
                $this->session->set_flashdata('message', $message);
                redirect('guru');
            }
        }
        $users = $this->model_users->get_where(array('id_users' => $id))->row();
        $guru = $this->model_guru->get_where(array('id_guru' => $id2))->row();
        $data['pageTitle'] = 'Update Guru';
        $data['users'] = $users;
        $data['guru'] = $guru;
        $data['priode'] = $this->model_priode->get()->result();
        $data['pageContent'] = $this->load->view('users/guruupdate', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function delete($id, $id2)
    {
        $this->model_guru->get_where(array('id_guru' => $id))->row();
        $this->model_users->get_where(array('id_users' => $id2))->row();

        $query = $this->model_guru->delete($id);
        $query1 = $this->model_users->delete($id2);
        if ($query) $message = array('status' => true, 'message' => 'Berhasil hapus data');
        else if ($query1) $message = array('status' => true, 'message' => 'Berhasil hapus data');
        else $message = array('status' => false, 'message' => 'Gagal hapus data');
        $this->session->set_flashdata('message', $message);
        redirect('guru');
    }

    public function print($id, $id2)
    {
        $users = $this->model_users->get_where(array('id_users' => $id))->row();
        $guru = $this->model_guru->get_where(array('id_guru' => $id2))->row();
        $data['users'] = $users;
        $data['guru'] = $guru;
        $this->load->library('pdf');
        $this->pdf->setPaper('A4', 'potrait');
        $this->pdf->filename = "laporan.pdf";
        $this->pdf->load_view('laporan_pdf', $data);
    }
}
