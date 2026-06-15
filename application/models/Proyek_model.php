<?php
class Proyek_model extends CI_model
{
    private $potensi; 

    public function __construct()
    {
        parent::__construct();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }
    
// 	public function getAllProyek()
// 	{
// 		$this->potensi->select('tbl_proyek.*, tbl_perusahaan.*, tbl_kelurahan.*, tbl_kecamatan.*, tbl_kbli.*, tbl_sektor.*');
//         $this->potensi->from('tbl_proyek');
//         $this->potensi->join('tbl_kecamatan', 'tbl_kelurahan.id_kecamatan = tbl_kecamatan.id_kecamatan', 'left');
//         $query = $this->potensi->get();
//         return $query->result_array();
// 	}

    public function addproyek()
    {
        $cekproyek = $this->potensi->query("SELECT * from tbl_proyek where id_proyek = '" . $this->input->post('id_proyek') . "'")->row_array();

        if(!$cekproyek)
        {
            $data = [
            "id_proyek" => $this->input->post('id_proyek', true),
			"jenis_proyek" => $this->input->post('jenis_proyek', true),
			"nib" => $this->input->post('nib', true),
			"resiko_proyek" => $this->input->post('resiko_proyek', true),
			"nama_proyek" => $this->input->post('nama_proyek', true),
			"alamat_usaha" => $this->input->post('alamat_usaha', true),
			"kota_usaha" => $this->input->post('kota_usaha', true),
			"id_kelurahan" => $this->input->post('id_kelurahan', true),
			"id_kecamatan" => $this->input->post('id_kecamatan', true),
			"longitude" => $this->input->post('longitude', true),
			"latitude" => $this->input->post('latitude', true),
			"tanggal_pengajuan" => $this->input->post('tanggal_pengajuan', true),
			"kode_kbli" => $this->input->post('kode_kbli', true),
			"id_sektor" => $this->input->post('id_sektor', true),
			"luas_tanah" => $this->input->post('luas_tanah', true),
			"satuan_tanah" => $this->input->post('satuan_tanah', true),
			"jumlah_investasi" => $this->input->post('jumlah_investasi', true),
			"tki" => $this->input->post('tki', true),
			"status" => $this->input->post('statusa', true),
		    ];
		    
		    $this->potensi->insert('tbl_proyek', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
    }
    
    // Mengambil data untuk DataTables
    public function get_data($start, $length, $search) {
        $this->db->select('*');
        $this->db->from('tbl_potensi');

        // Jika ada pencarian
        if (!empty($search)) { 
            $this->db->or_like('nama_proyek', $search); 
            $this->db->or_like('jenis_proyek', $search);
            $this->db->or_like('nib', $search);
            $this->db->or_like('nama_perusahaan', $search);
            $this->db->or_like('tanggal_terbit_oss', $search);
            $this->db->or_like('status_penanaman_modal', $search);
            $this->db->or_like('jenis_perusahaan', $search);
            $this->db->or_like('risiko_proyek', $search);
            $this->db->or_like('skala_usaha', $search);
            $this->db->or_like('alamat_usaha', $search);
            $this->db->or_like('kecamatan_usaha', $search);
            $this->db->or_like('kelurahan_usaha', $search);
            $this->db->or_like('kbli', $search);
            $this->db->or_like('judul_kbli', $search);
            $this->db->or_like('sektor_pembina', $search);
            $this->db->or_like('nama_user', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('no_telepon', $search);
            $this->db->or_like('tki', $search);
            $this->db->or_like('status', $search);
            // Gantilah `column_name` sesuai dengan kolom yang akan dicari
        }

        // Batasi hasil yang diambil sesuai dengan paging DataTables
        $this->db->limit($length, $start);

        $query = $this->db->get();
        return $query->result();
    }

    // Menghitung jumlah data setelah filter pencarian
    public function get_filtered_count($search) {
        $this->db->from('tbl_potensi');
        if (!empty($search)) {
            $this->db->or_like('nama_proyek', $search);  // Gantilah `column_name` sesuai dengan kolom yang akan dicari
            $this->db->or_like('jenis_proyek', $search);
            $this->db->or_like('id_proyek', $search);
            $this->db->or_like('nib', $search);
            $this->db->or_like('nama_perusahaan', $search);
            $this->db->or_like('tanggal_terbit_oss', $search);
            $this->db->or_like('status_penanaman_modal', $search);
            $this->db->or_like('jenis_perusahaan', $search);
            $this->db->or_like('risiko_proyek', $search);
            $this->db->or_like('skala_usaha', $search);
            $this->db->or_like('alamat_usaha', $search);
            $this->db->or_like('kecamatan_usaha', $search);
            $this->db->or_like('kelurahan_usaha', $search);
            $this->db->or_like('kbli', $search);
            $this->db->or_like('judul_kbli', $search);
            $this->db->or_like('sektor_pembina', $search);
            $this->db->or_like('nama_user', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('no_telepon', $search);
            $this->db->or_like('tki', $search);
            $this->db->or_like('status', $search);
        }
        return $this->db->count_all_results();
    }

    // Menghitung total data tanpa filter pencarian
    public function get_total_count() {
        return $this->db->count_all('tbl_potensi');
    }
    
    public function detail()
    {
        $id_proyek = $this->uri->segment(3);
        $this->potensi->select('*');
        $this->potensi->from('tbl_potensi');
        $this->potensi->where('id_proyek', $id_proyek);
        $query = $this->potensi->get();
        return $query->row_array();
    }
    
    public function ubah()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_potensi where id_proyek = '" . $this->input->post('id_proyek') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
			"jenis_proyek" => $this->input->post('jenis_proyek', true),
			"nib" => $this->input->post('nib', true),
			"nama_perusahaan" => $this->input->post('nama_perusahaan', true),
			"tanggal_terbit_oss" => $this->input->post('tanggal_terbit_oss', true),
			"status_penanaman_modal" => $this->input->post('status_penanaman_modal', true),
			"jenis_perusahaan" => $this->input->post('jenis_perusahaan', true),
			"risiko_proyek" => $this->input->post('risiko_proyek', true),
			"nama_proyek" => $this->input->post('nama_proyek', true),
			"skala_usaha" => $this->input->post('skala_usaha', true),
			"alamat_usaha" => $this->input->post('alamat_usaha', true),
			"kab_kota" => $this->input->post('kab_kota', true),
			"kecamatan_usaha" => $this->input->post('kecamatan_usaha', true),
			"kelurahan_usaha" => $this->input->post('kelurahan_usaha', true),
			"longitude" => $this->input->post('longitude', true),
			"latitude" => $this->input->post('latitude', true),
			"tanggal_pengajuan_proyek" => $this->input->post('tanggal_pengajuan_proyek', true),
			"kbli" => $this->input->post('kbli', true),
			"judul_kbli" => $this->input->post('judul_kbli', true),
			"sektor_pembina" => $this->input->post('sektor_pembina', true),
			"nama_user" => $this->input->post('nama_user', true),
			"email" => $this->input->post('email', true),
			"no_telepon" => $this->input->post('no_telepon', true),
			"luas_tanah" => $this->input->post('luas_tanah', true),
			"satuan_tanah" => $this->input->post('satuan_tanah', true),
			"jumlah_investasi" => $this->input->post('jumlah_investasi', true),
			"tki" => $this->input->post('tki', true),
			"status" => $this->input->post('statusa', true)
		    ];

			$this->potensi->where('id_proyek', $this->input->post('id_proyek', true));
            $this->potensi->update('tbl_potensi', $data);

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
