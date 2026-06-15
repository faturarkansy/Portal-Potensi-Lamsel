<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PermintaanInvestasi_model extends CI_Model {

    protected $table = 'permintaan_investasi'; // ⬅️ Tambahkan ini

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }
    
    public function get_data($start, $length, $search) {
        $this->db->select('*');
        $this->db->from('permintaan_investasi');

        // Jika ada pencarian
        if (!empty($search)) { 
            $this->db->or_like('id', $search); 
            $this->db->or_like('nama', $search);
            $this->db->or_like('estimasi_area', $search);
            $this->db->or_like('perusahaan', $search);
            $this->db->or_like('lokasi', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('sektor_investasi', $search);
            $this->db->or_like('nomor_telepon', $search);
            $this->db->or_like('informasi_dibutuhkan', $search);
            $this->db->or_like('sektor_perusahaan', $search);
            $this->db->or_like('catatan_tambahan', $search);
            $this->db->or_like('tanggal_dibuat', $search);
            // Gantilah `column_name` sesuai dengan kolom yang akan dicari
        }

        // Batasi hasil yang diambil sesuai dengan paging DataTables
        $this->db->limit($length, $start);

        $query = $this->db->get();
        return $query->result();
    }

    // Menghitung jumlah data setelah filter pencarian
    public function get_filtered_count($search) {
        $this->db->from('permintaan_investasi');
        if (!empty($search)) {
            $this->db->or_like('id', $search); 
            $this->db->or_like('nama', $search);
            $this->db->or_like('estimasi_area', $search);
            $this->db->or_like('perusahaan', $search);
            $this->db->or_like('lokasi', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('sektor_investasi', $search);
            $this->db->or_like('nomor_telepon', $search);
            $this->db->or_like('informasi_dibutuhkan', $search);
            $this->db->or_like('sektor_perusahaan', $search);
            $this->db->or_like('catatan_tambahan', $search);
            $this->db->or_like('tanggal_dibuat', $search);
        }
        return $this->db->count_all_results();
    }

    // Menghitung total data tanpa filter pencarian
    public function get_total_count() {
        return $this->db->count_all('permintaan_investasi');
    }
    
    public function detail()
    {
        $id = $this->uri->segment(3);
        $this->potensi->select('*');
        $this->potensi->from('permintaan_investasi');
        $this->potensi->where('id', $id);
        $query = $this->potensi->get();
        return $query->row_array();
    }
    
    public function ubah()
	{
		$cekjenis = $this->potensi->query("SELECT * from permintaan_investasi where id = '" . $this->input->post('id') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
			"status" => $this->input->post('statusa', true)
		    ];

			$this->potensi->where('id', $this->input->post('id', true));
            $this->potensi->update('permintaan_investasi', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
    
}
