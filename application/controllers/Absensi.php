<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Absensi extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_absensi');
    }
    public function index()
    {
        $data['pageTitle'] = 'List guru';
        $data['guru'] = $this->model_absensi->guru()->result();
        $data['pageContent'] = $this->load->view('absensi/listguru', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submits')) {
            $this->form_validation->set_rules('jam_masuk', 'Jam masuk', 'required');
            $this->form_validation->set_rules('tgl', 'Tanggal absen', 'required|trim');
            $this->form_validation->set_rules('status', 'Status', 'required|trim');

            $this->form_validation->set_message('required', 'Klik absen terlebih dahulu');
            $this->form_validation->set_message('min_length', '%s minimal %d karakter!');
            if ($this->form_validation->run() === TRUE) {
                $id = $this->session->userdata('id_users');
                $datenow = date("Y-m-d");
                $query = $this->db->query("select jam_masuk from absensi where id_users='$id' and tgl='$datenow' and status='1'");
                if ($query->num_rows() > 0) {
                    foreach ($query->result() as $data) {
                        $jammasuk = $data->jam_masuk;
                    }
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Kamu sudah absen masuk pada pukul ' . $jammasuk . '</div>');
                    redirect('absensi/add');
                } else {
                    $data = array(
                        'id_users' => $this->input->post('id_users'),
                        'jam_masuk' => $this->input->post('jam_masuk'),
                        'jam_pulang' => $this->input->post('jam_keluar'),
                        'keterangan' => $this->input->post('keterangan'),
                        'tgl' => $this->input->post('tgl'),
                        'status' => $this->input->post('status')
                    );

                    $query = $this->model_absensi->insert($data);
                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Berhasil melakukan absensi</div>');
                    redirect('absensi/add');
                }
            }
        }
        $data['pageTitle'] = 'Absen Guru';
        $data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
        $data['guru'] = $this->model_absensi->join()->row();
        $data['dGuru'] = $this->model_absensi->dataGuru()->row();
        if ($this->session->userdata('role_id') != 'guru') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('absensi/absensiadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function izin()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('tgl_masuk', 'Tanggal Mulai', 'required');
            $this->form_validation->set_rules('status', 'Status', 'required');
            $this->form_validation->set_rules('tgl_keluar', 'Tanggal Akhir', 'required');
            // $this->form_validation->set_rules('reason', 'reason', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            // upload data
            if (!empty($_FILES['image']['name'])) {

                $config['upload_path'] = './upload/files/';
                $config['overwrite'] = TRUE;
                $config['allowed_types'] = 'jpg|png|jpeg|gif|docx|pdf|doc';
                $config['encryth_name'] = TRUE;
                $config['max_size'] = '2048';

                //load library upload
                $this->load->library('upload', $config);

                //jika error
                if (!$this->upload->do_upload('image')) {
                    exit($this->upload->display_errors());
                }

                $data['image'] = $this->upload->data()['file_name'];
            }
            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'id_users' => $this->input->post('id_users'),
                    'tgl' => $this->input->post('tgl'),
                    'status' => $this->input->post('status'),
                    'bukti' => $data['image'],
                    'tgl_masuk' => $this->input->post('tgl_masuk'),
                    'tgl_keluar' => $this->input->post('tgl_keluar'),
                );

                $query = $this->model_absensi->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil izin');
                else $message = array('status' => false, 'message' => 'Gagal izin');

                $this->session->set_flashdata('message', $message);
                redirect('absensi/izin');
            }
        }
        $data['pageTitle'] = 'Izin guru';
        // $data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
        $data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
        $data['pageContent'] = $this->load->view('absensi/absensiizin', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function listabsen($id)
    {
        $data['pageTitle'] = 'Absensi guru';
        $data['absen'] = $this->model_absensi->listabsen($id)->result();
        $data['nama'] = $this->model_absensi->nama($id)->result();
        $data['pageContent'] = $this->load->view('absensi/listabsensi', $data, true);
        $this->load->view('template/layout', $data);
    }
}
