<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Test extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('usaha_model'); // Pastikan model sudah di-load
        $this->load->model('Statistik_model');
        $this->load->model('Master_model');
    }
    
    public function index()
    {
        $data['sektor_list'] = $this->usaha_model->get_distinct_sektor();
        $data['kecamatan_list'] = $this->usaha_model->get_distinct_kecamatan();
         $data['kecamatan_lamsel'] = $this->Master_model->getAllKecamatan();
        // $data['kelurahan_list'] = []; // Default kosong, akan diisi via AJAX
        $this->load->view('beranda', $data);
    }
    
    public function berita()
    {
        $this->load->view('berita');
    }
    
    public function beritadetail()
    {
        $this->load->view('beritadetail');
    }
    
    public function beranda_fatur()
    {
        $this->load->view('beranda_fatur');
    }
    
    public function login()
    {
        $this->load->view('login');
    }
    
    // Statistik
    public function statistik() {
        // UBAH DARI GET() MENJADI POST()
        $selected_kecamatan = $this->input->post('kecamatan_filter'); // Ambil dari POST
        $start_date = $this->input->post('start_date'); // Ambil dari POST
        $end_date = $this->input->post('end_date');     // Ambil dari POST

        $data['kecamatan_list'] = $this->Master_model->getAllKecamatan();

        // Penting: Untuk mempertahankan nilai filter di form setelah submit POST
        // kita perlu memastikan $start_date dan $end_date dari POST tetap terisi
        // Ini sudah benar pada kode Anda sebelumnya.
        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;

        if (!empty($selected_kecamatan) || (!empty($start_date) && !empty($end_date))) {
            $data['total_nib'] = $this->Statistik_model->get_total_nib_filtered($selected_kecamatan, $start_date, $end_date);
            $data['total_kbli'] = $this->Statistik_model->get_total_kbli_filtered($selected_kecamatan, $start_date, $end_date);
            $data['skala_usaha_counts'] = $this->Statistik_model->get_skala_usaha_counts_filtered($selected_kecamatan, $start_date, $end_date);
            $data['risiko_proyek_counts'] = $this->Statistik_model->get_risiko_proyek_counts_filtered($selected_kecamatan, $start_date, $end_date);
            $data['pma_pmdn_counts'] = $this->Statistik_model->get_pma_pmdn_counts_filtered($selected_kecamatan, $start_date, $end_date);
        } else {
            // Default data if no filters are applied
            $data['total_nib'] = $this->Statistik_model->get_total_nib();
            $data['total_kbli'] = $this->Statistik_model->get_total_kbli();
            $data['skala_usaha_counts'] = $this->Statistik_model->get_skala_usaha_counts();
            $data['risiko_proyek_counts'] = $this->Statistik_model->get_risiko_proyek_counts();
            $data['pma_pmdn_counts'] = $this->Statistik_model->get_pma_pmdn_counts();
        }
        $data['selected_kecamatan'] = $selected_kecamatan;
        $this->load->view('statistik', $data);
    }
    
    
}