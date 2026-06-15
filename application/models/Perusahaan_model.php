<?php
class Perusahaan_model extends CI_model
{
    private $potensi; 

    public function __construct()
    {
        parent::__construct();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }
    
	public function getAllPerusahaan()
	{
		$this->potensi->select('tbl_perusahaan.*, tbl_jenis_perusahaan.*');
        $this->potensi->from('tbl_perusahaan');
        $this->potensi->join('tbl_jenis_perusahaan', 'tbl_perusahaan.id_jenisperusahaan = tbl_jenis_perusahaan.id_jenisperusahaan', 'left');
        $query = $this->potensi->get();
        return $query->result_array();
	}
	
	public function addperusahaan()
	{
		$cek = $this->potensi->query("SELECT * from tbl_perusahaan where nib = '" . $this->input->post('nib') . "'")->row_array();

        if(!$cek)
        {
            $data = [
            "nib" => $this->input->post('nib', true),
			"nama_perusahaan" => $this->input->post('nama_perusahaan', true),
			"tanggal_terbit" => $this->input->post('tanggal_terbit', true),
			"uraian_status" => $this->input->post('uraian_status', true),
			"skala_usaha" => $this->input->post('skala_usaha', true),
			"id_jenisperusahaan" => $this->input->post('id_jenisperusahaan', true),
			"email" => $this->input->post('email', true),
			"no_telepon" => $this->input->post('no_telepon', true),
			"nama_user" => $this->input->post('nama_user', true)
		    ];
		    
		    $this->potensi->insert('tbl_perusahaan', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function editperusahaan()
	{
		$cek = $this->potensi->query("SELECT * from tbl_perusahaan where nib = '" . $this->input->post('nib') . "'")->row_array();

        if($cek)
        {
            $data = [
			"nama_perusahaan" => $this->input->post('nama_perusahaan', true),
			"tanggal_terbit" => $this->input->post('tanggal_terbit', true),
			"uraian_status" => $this->input->post('uraian_status', true),
			"skala_usaha" => $this->input->post('skala_usaha', true),
			"id_jenisperusahaan" => $this->input->post('id_jenisperusahaan', true),
			"email" => $this->input->post('email', true),
			"no_telepon" => $this->input->post('no_telepon', true),
			"nama_user" => $this->input->post('nama_user', true)
		    ];
		    
		    $this->potensi->where('nib', $this->input->post('nib', true));
            $this->potensi->update('tbl_perusahaan', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function deleteperusahaan()
	{
		$cek = $this->potensi->query("SELECT * from tbl_perusahaan where nib = '" . $this->input->post('nib') . "'")->row_array();

        if($cek)
        {
			$this->potensi->delete('tbl_perusahaan', ['nib' => $this->input->post('nib', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	
	
}
