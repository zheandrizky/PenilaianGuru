<?php defined('BASEPATH') || exit('No direct script access allowed');

class Repairment extends MY_Controller
{

    /**
     * Setup the required libraries etc.
     *
     * @retun void
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_users');
        $this->load->model('model_guru');
        // $this->load->model('Model_category');
        // $this->load->model('Model_kegiatan');
        // $this->load->model('Model_sekolah');
        // $this->load->model('Model_nilai');
        // $this->load->helper('tgl_indo');
    }

    public function print_doc($id)
    {
        $data['record'] = $this->db->get_where('guru', ['id_guru' => $id])->row();
        // $data['service'] = [];
        // $data['total'] = 0;

        $this->load->library('Artisan');
        $data['doc_url'] = $data['record']->nama_guru;

        $data['guru'] = $this->model_guru->ambil_id_guru($id);
        $data['nilai'] = $this->model_guru->get_niai_guru($id);
        $report = 'v_laporan_pdf';
        $sertifikat = 'sertifikat';
        $this->artisan->preview($data, $report, $sertifikat);
    }
}
