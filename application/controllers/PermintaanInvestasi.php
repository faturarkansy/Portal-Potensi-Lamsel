<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PermintaanInvestasi extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('PermintaanInvestasi_model');
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'email']);
    }

    public function index() {
        $this->load->view('beranda');
    }

    public function simpan_ajax() {
        $this->output->set_content_type('application/json');
    
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('nomor_telepon', 'Nomor Telepon', 'required|trim');
        $this->form_validation->set_rules('sektor_investasi', 'Sektor Investasi', 'required');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
        $this->form_validation->set_rules('sektor_perusahaan', 'Sektor Perusahaan', 'required');
        $this->form_validation->set_rules('informasi_dibutuhkan', 'Informasi yang Dibutuhkan', 'required');
        $this->form_validation->set_rules('perusahaan', 'Perusahaan', 'trim');
        $this->form_validation->set_rules('estimasi_area', 'Estimasi Area', 'trim|numeric');
        $this->form_validation->set_rules('catatan_tambahan', 'Catatan Tambahan', 'trim');
    
        if ($this->form_validation->run() === FALSE) {
            http_response_code(200);
            $response = [
                'status' => 'error',
                'message' => 'Mohon periksa kembali data yang Anda masukkan.',
                'errors' => $this->form_validation->error_array()
            ];
            echo json_encode($response);
            exit; // ← WAJIB agar tidak lanjut ke view/output lain
        }
    
        $data = [
            'nama' => $this->input->post('nama', TRUE),
            'perusahaan' => $this->input->post('perusahaan', TRUE),
            'email' => $this->input->post('email', TRUE),
            'nomor_telepon' => $this->input->post('nomor_telepon', TRUE),
            'sektor_investasi' => $this->input->post('sektor_investasi', TRUE),
            'lokasi' => $this->input->post('lokasi', TRUE),
            'sektor_perusahaan' => $this->input->post('sektor_perusahaan', TRUE),
            'informasi_dibutuhkan' => $this->input->post('informasi_dibutuhkan', TRUE),
            'estimasi_area' => $this->input->post('estimasi_area', TRUE),
            'catatan_tambahan' => $this->input->post('catatan_tambahan', TRUE),
            'tanggal_dibuat' => date('Y-m-d H:i:s'),
            'status' => 'Diajukan'
        ];
    
        try {
            $inserted = $this->PermintaanInvestasi_model->insert($data);
    
            http_response_code(200);
            if ($inserted) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Permintaan investasi berhasil dikirim. Kami akan segera menghubungi Anda.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Gagal menyimpan data. Silakan coba lagi.'
                ]);
            }
            exit;
        } catch (Exception $e) {
            log_message('error', 'PermintaanInvestasi Error: ' . $e->getMessage());
            http_response_code(200);
            echo json_encode([
                'status' => 'error',
                'message' => 'Terjadi kesalahan sistem. Silakan coba lagi.'
            ]);
            exit;
        }
    }
    
    public function admin()
    {
        $this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/permintaan');
		$this->load->view('dashboard/footeradmin');
    }
    
    public function get_data()
    {
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search')['value'];
    
        $data = $this->PermintaanInvestasi_model->get_data($start, $length, $search);
        $total_filtered = $this->PermintaanInvestasi_model->get_filtered_count($search);
        $total_records = $this->PermintaanInvestasi_model->get_total_count();
    
        $response = [
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_filtered,
            'data' => $data
        ];
    
        echo json_encode($response);
    }
    
    public function detail()
    {
        $data['dtl'] = $this->PermintaanInvestasi_model->detail();
	    
	    if(empty( $data['dtl']))
	    {
	        	$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			Proses gagal data tidak valid! </div>');
	        redirect('PermintaanInvestasi');
	    }
	    else
	    {
	        $this->load->view('dashboard/headeradmin');
	    	$this->load->view('dashboard/detailpermintaan', $data);
		    $this->load->view('dashboard/footeradmin'); 
	    }
    }
    
     public function ubah()
	{
	    $this->PermintaanInvestasi_model->ubah();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/permintaan');
		$this->load->view('dashboard/footeradmin');
	}
    
}
