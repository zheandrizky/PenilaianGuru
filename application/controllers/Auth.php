<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function cekAkun()
	{
		$this->load->model('model_users');

		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$query = $this->model_users->cekAkun($username, $password);
		if (!$query) {
			$this->form_validation->set_message('cekAkun', 'Username atau Password anda salah');
			return FALSE;
		} else {
			$userData = array(
				'id_users' => $query->id_users,
				'id_guru' => $query->id_guru,
				'nama_lengkap' => $query->nama_lengkap,
				'username' => $query->username,
				'email' => $query->email,
				'role_id' => $query->role_id,
				'logged_in' => TRUE
			);
			$this->session->set_userdata($userData);
			return TRUE;
		}
	}
	public function login()
	{
		if ($this->session->userdata('logged_in')) redirect('Dashboard');

		if ($this->input->post('login')) {
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required|callback_cekAkun');

			$this->form_validation->set_message('required', 'Tidak Boleh Kosong');
			if ($this->form_validation->run() === TRUE) {
				$message = array('status' => true, 'message' => 'SELAMAT DATANG DI APLIKASI PENILAIAN KINERJA GURU DAN ABSENSI GURU');

				$this->session->set_flashdata('message', $message);

				redirect('dashboard');
			}
		}
		$data['pageTitle'] = 'App Kinerja Guru';
		$this->load->view('auth/login', $data);
	}
	public function logout()
	{
		$this->load->model('model_users');
		$id = $this->session->userdata('id_users');
		$this->model_users->logout($id);
		$this->session->sess_destroy();

		redirect('auth/login');
	}
	public function register()
	{
		$this->load->model('model_users');
		if ($this->input->post('submit')) {
			$this->form_validation->set_rules('username', 'Username', 'required');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('password_conf','Password Confirmation','matches[password]');
			$this->form_validation->set_rules('email', 'Email', 'required|is_unique[users.email]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter');
			$this->form_validation->set_message('is_unique', '%s telah terpakai');

			if ($this->form_validation->run() === TRUE) {
				$data = array(
					'email' => $this->input->post('email'),
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					// 'password_conf' => password_hash($this->input->post('password_conf'), PASSWORD_DEFAULT),
					'role_id' => 'guru',
					'set_active' => '0'
				);
				$query = $this->model_users->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
				else $message = array('status' => false, 'message' => 'Gagal menambah data');

				$this->session->set_flashdata('message', $message);
				redirect('auth/register');
			}
		}
		$data['pageTitle'] = 'Register Users';
		$data['users'] = $this->model_users->get()->result();
		// if ($this->session->userdata('level') != 'admin') redirect('auth/blocked');
		$this->load->view('auth/register', $data);
	}
	public function blocked()
	{
		$data['pageTitle'] = 'Blocked';
		$data['pageContent'] = $this->load->view('auth/blocked', $data);
		// $this->load->view('template/layout', $data);
	}
}
