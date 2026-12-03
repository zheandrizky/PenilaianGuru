<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Penilaian extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->cekLogin();
        $this->load->model('model_penilaian');
        $this->load->model('model_priode');
        $this->load->model('model_guru');
        $this->load->model('model_kriteria');
        $this->load->model('model_users');
        $this->load->model('model_indikator');
    }
    public function index()
    {
        $data['pageTitle'] = 'List penilaian';
        $data['penilaian'] = $this->model_penilaian->getjoin1()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('penilaian/penilaianlist', $data, true);
        $this->load->view('template/layout', $data);
    }
    public function add()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('id_periode', 'Periode', 'required');
            $this->form_validation->set_rules('id_guru', 'Nama Guru', 'required');
            // $this->form_validation->set_rules('id_kriteria', 'Kriteria', 'required');
            // $this->form_validation->set_rules('nilai', 'Kriteria', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'id_periode' => $this->input->post('id_periode'),
                    'id_guru' => $this->input->post('id_guru'),
                    // 'id_kriteria' => $this->input->post('id_kriteria'),
                    // 'nilai' => $this->input->post('nilai'),
                );

                $query = $this->model_penilaian->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah data');
                else $message = array('status' => false, 'message' => 'Gagal menambah data');

                $this->session->set_flashdata('message', $message);
                redirect('penilaian');
            }
        }
        $data['pageTitle'] = 'Add penilaian';
        $data['periode'] = $this->model_priode->get()->result();
        $data['guru'] = $this->model_guru->get()->result();
        $data['kriteria'] = $this->model_kriteria->get()->result();
        $data['pageContent'] = $this->load->view('penilaian/penilaianadd', $data, true);
        $this->load->view('template/layout', $data);
    }
    // public function update($id)
    // {

    //     if ($this->input->post('update')) {
    //         $this->form_validation->set_rules('id_guru', 'Nama Guru', 'required');
    //         $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
    //         // $this->form_validation->set_rules('penilaian_upload', 'penilaian Upload', 'required');
    //         $this->form_validation->set_rules('penilaian_penilaian', 'Penilian', 'required');

    //         $this->form_validation->set_message('required', '%s tidak boleh kosong');
    //         if ($this->form_validation->run() === true) {
    //             $config['upload_path']          =  "./admin/img/";
    //             $config['allowed_types']        = 'gif|jpg|jpeg|png|pdf';
    //             // $config['max_size']             = 2000;
    //             // $config['max_width']            = 1024;
    //             // $config['max_height']           = 768;

    //             $this->load->library('upload', $config);

    //             if (!$this->upload->do_upload('berkas')) {
    //                 $error = array('error' => $this->upload->display_errors());
    //                 // return ;
    //                 var_dump($error);
    //                 die;
    //             } else {
    //                 $file = array('upload_data' => $this->upload->data());

    //                 $data = array(
    //                     'id_guru' => $this->input->post('id_guru'),
    //                     'id_kelas' => $this->input->post('id_kelas'),
    //                     'penilaian_upload' => $file['upload_data']['file_name'],
    //                     'penilaian_penilaian' => $this->input->post('penilaian_penilaian'),
    //                 );

    //                 $query = $this->model_penilaian->update($id, $data);
    //                 if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
    //                 else $message = array('status' => false, 'message' => 'Gagal mengubah data');

    //                 $this->session->set_flashdata('message', $message);
    //                 redirect('penilaian');
    //             }
    //         }
    //     }
    //     $data['pageTitle'] = 'Update penilaian';

    //     // $data['penilaian'] = $this->model_penilaian->getjoin()->result();
    //     $data['nilai'] = $this->model_penilaian->joinzj(array('a.id_guru' => $id))->result();
    //     // $data['nilai'] = $this->model_penilaian->getjoinwhere(array('id_guru' => $id))->result();
    //     $data['guru'] = $this->model_guru->get_where(array('id_guru' => $id))->row();
    //     $data['indikator'] = $this->model_indikator->get()->result();
    //     $data['pageContent'] = $this->load->view('penilaian/penilaianupdate', $data, true);
    //     $this->load->view('template/layout', $data);
    // }

    public function update($id)
    {
        $indikator = $this->model_indikator->get()->result();
        foreach ($indikator as $i) :

            $query = $this->db->query("select id_guru, id_indikator from nilai where id_guru='$id' and id_indikator='$i->id_indikator' ");
            if ($query->num_rows() == 0) {
                $data = array(
                    'id_guru' => $id,
                    'id_indikator' => $i->id_indikator,
                );
                $query = $this->model_penilaian->add($data);
            }

        endforeach;
        $data['pageTitle'] = 'Update penilaian';
        $data['guru'] = $this->model_guru->get_where(array('id_guru' => $id))->row();
        $data['penilaian'] = $this->model_penilaian->getjoinwhere(array('a.id_guru' => $id))->result();
        $data['pageContent'] = $this->load->view('penilaian/penilaianupdate', $data, true);
        $this->load->view('template/layout', $data);
    }

    public function edit($id, $id2, $id3)
    {

        if ($this->input->post('update')) {
            $this->form_validation->set_rules('nilai', 'Nilai', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');

            if ($this->form_validation->run() === true) {
                $data = array(
                    'nilai' => $this->input->post('nilai'),
                );

                $query = $this->model_penilaian->update($id2, $data);
                if ($query) $message = array('status' => true, 'message' => 'Berhasil mengubah data');
                else $message = array('status' => false, 'message' => 'Gagal mengubah data');

                $this->session->set_flashdata('message', $message);
                redirect('penilaian/update/' . $id);
            }
        }
        $data['pageTitle'] = 'Update penilaian';
        $data['guru'] = $this->model_penilaian->get_where(array('id_guru' => $id))->row();
        $data['penilaian'] = $this->model_penilaian->get_where(array('id_nilai' => $id2))->row();
        $data['indikator'] = $this->model_indikator->get_where(array('id_indikator' => $id3))->row();
        $data['pageContent'] = $this->load->view('penilaian/nilaiedit', $data, true);
        $this->load->view('template/layout', $data);
    }

    public function delete($id)
    {

        $nilai = $this->model_penilaian->where_guru(array('id_guru' => $id))->result();
        foreach ($nilai as $n) {
            $this->model_penilaian->delete($n->id_nilai);
        }

        // $penilaian = $this->model_penilaian->get_where(array('id_guru' => $id))->row();

        // if (!$penilaian) show_404();
        // $query = $this->model_penilaian->delete($id);
        // if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus data');
        // else  $message = array('status' => false, 'message' => 'Gagal menghapus data');
        // $this->session->set_flashdata('message', $message);
        redirect('penilaian');
    }

    public function upload()
    {
        if ($this->input->post('submit')) {
            $this->form_validation->set_rules('id_guru', 'Nama guru', 'required');
            $this->form_validation->set_rules('id_kelas', 'Kelas', 'required');
            $this->form_validation->set_rules('penilaian_upload', 'penilaian Upload', 'required');
            $this->form_validation->set_rules('penilaian_penilaian', 'Penilaian', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong');
            if ($this->form_validation->run() === true) {
                $data = array(
                    'id_guru' => $this->input->post('id_guru'),
                    'id_kelas' => $this->input->post('id_kelas'),
                    'penilaian_upload' => $this->input->post('penilaian_upload'),
                    'penilaian_penilaian' => $this->input->post('penilaian_penilaian'),
                );

                $query = $this->model_penilaian->add($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambah penilaian');
                else $message = array('status' => false, 'message' => 'Gagal menambah penilaian');

                $this->session->set_flashdata('message', $message);
                redirect('');
            }
        }
    }
    public function penilaian()
    {
        $data['pageTitle'] = 'List Penilaian';
        $data['penilaian'] = $this->model_penilaian->getjoin()->result();
        if ($this->session->userdata('role_id') != "admin") redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('penilaian/penilaianlist', $data, true);
        $this->load->view('template/layout', $data);
    }
}
