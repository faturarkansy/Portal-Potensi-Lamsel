<?php
class Admin_model extends CI_model
{
    private $potensi; 

    public function __construct()
    {
        parent::__construct();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }
    
	public function getAllAdmin()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_user")->result_array();
	}

	public function addadmin()
	{
		$cekadmin = $this->potensi->query("SELECT * from tbl_user where nip = '" . $this->input->post('nip') . "' or email = '" . $this->input->post('email') . "' or username = '" . $this->input->post('username') . "'")->row_array();

		if($cekadmin)
		{
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			Proses gagal, data telah tersedia! </div>');
		}
		else
		{
			$data = [
				"nip" => $this->input->post('nip', true),
				"fullname" => $this->input->post('fullname', true),
				"username" => $this->input->post('username', true),
				"password" => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				"is_aktif" => $this->input->post('is_aktif', true),
				"akses_id" => $this->input->post('akses_id', true),
				"email" => $this->input->post('email', true),
				"no_telepon" => $this->input->post('no_telepon', true),
				"keterangan" => $this->input->post('keterangan', true)
			];

			$this->potensi->insert('tbl_user', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
		}
	}
	
	
	public function editadmin()
	{
		$cekadmin = $this->potensi->query("SELECT * from tbl_user where id_user = '" . $this->input->post('id_user') . "'")->row_array();

        if($cekadmin)
        {
            if(!$this->input->post('password'))
            {
                $password = $cekadmin['password'];
            }
            else
            {
                $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            
            
            $data = [
				"nip" => $this->input->post('nip', true),
				"fullname" => $this->input->post('fullname', true),
				"username" => $this->input->post('username', true),
				"password" => $password,
				"is_aktif" => $this->input->post('is_aktif', true),
				"akses_id" => $this->input->post('akses_id', true),
				"email" => $this->input->post('email', true),
				"no_telepon" => $this->input->post('no_telepon', true),
				"keterangan" => $this->input->post('keterangan', true)
			];

			$this->potensi->where('id_user', $this->input->post('id_user', true));
            $this->potensi->update('tbl_user', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function deleteadmin()
	{
		$cekadmin = $this->potensi->query("SELECT * from tbl_user where id_user = '" . $this->input->post('id_user') . "'")->row_array();

        if($cekadmin)
        {
            $this->potensi->delete('tbl_user', ['id_user' => $this->input->post('id_user', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
}
