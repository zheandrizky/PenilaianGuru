<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_users');
    }
    public function index()
    {
        $data['pageTitle'] = 'Data Guru';
        $data['admin'] = $this->model_users->admin();
        $data['pageContent'] = $this->load->view('users/listadmin.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('nama_lengkap', 'Name Lengkap', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('email', 'Email', 'required|is_unique[users.email]');
            // $this->form_validation->set_rules('role_id', 'Role', 'required');
            $this->form_validation->set_rules('set_active', 'Active', 'required');

            $this->form_validation->set_message('required', '%s Tidak Boleh Kosong');
            $this->form_validation->set_message('min_length', '%s Minimal %d Karakter');
            $this->form_validation->set_message('is_unique', '%s Telah Dipakai');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'username' => $this->input->post('username'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'email' => $this->input->post('email'),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'role_id' => 'admin',
                    'set_active' => $this->input->post('set_active'),
                );

                $query = $this->model_users->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil Menambah data');
                else $message = array('status' => false, 'message' => 'Gagal Menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('users');
            }
        }
        $data['pageTitle'] = 'Add Admin';
        $data['admin'] = $this->model_users->get()->result();
        $data['pageContent'] = $this->load->view('users/usersadd', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function update($id)
    {
        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nama_lengkap', 'Name Lengkap', 'required');
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('set_active', 'Set Active', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');
            $this->form_validation->set_message('min_length', '%s minimal %d karakter');
            $this->form_validation->set_message('is_unique', '%s telah dipakai');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'username' => $this->input->post('username'),
                    'email' => $this->input->post('email'),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'role_id' => 'admin',
                    'set_active' => $this->input->post('set_active'),
                );

                $query = $this->model_users->update($id, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('users');
            }
        }
        $users = $this->model_users->get_where(array('id_users' => $id))->row();
        $data['pageTitle'] = 'Update Admin';
        $data['users'] = $users;
        $data['pageContent'] = $this->load->view('users/updateusers', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $users = $this->model_users->get_where(array('id_users' => $id))->row();

        if (!$users) show_404();

        $query = $this->model_users->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        else $message = array('status' => false, 'message' => 'Gagal menghapus data');

        $this->session->set_flashdata('message', $message);
        redirect('users');
    }
}
