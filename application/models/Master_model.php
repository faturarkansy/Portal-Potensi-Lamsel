<?php
class Master_model extends CI_model
{
    private $potensi; 

    public function __construct()
    {
        parent::__construct();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }
    
	public function getAllJenisPerusahaan()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_jenis_perusahaan")->result_array();
	}
	
	public function addjenisperusahaan()
	{
		$data = [
			"jenis_perusahaan" => $this->input->post('jenis_perusahaan', true),
			"keterangan" => $this->input->post('keterangan', true)
		];

		$this->potensi->insert('tbl_jenis_perusahaan', $data);

		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
		Proses berhasil, data berhasil ditambahkan! </div>');
	}
	
	public function editjenisperusahaan()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_jenis_perusahaan where id_jenisperusahaan = '" . $this->input->post('id_jenisperusahaan') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
			"jenis_perusahaan" => $this->input->post('jenis_perusahaan', true),
			"keterangan" => $this->input->post('keterangan', true)
		    ];

			$this->potensi->where('id_jenisperusahaan', $this->input->post('id_jenisperusahaan', true));
            $this->potensi->update('tbl_jenis_perusahaan', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function deletejenisperusahaan()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_jenis_perusahaan where id_jenisperusahaan = '" . $this->input->post('id_jenisperusahaan') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_jenis_perusahaan', ['id_jenisperusahaan' => $this->input->post('id_jenisperusahaan', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function getAllKecamatan()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_kecamatan")->result_array();
	}
	
	public function addkecamatan()
	{
		$upload_gambar = $_FILES['gambar']['name'];

        if ($upload_gambar) {
            $config['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
            $config['max_size'] 		= '1024';
            $config['upload_path']		= './assets_new/dashboard/images/kecamatan/';

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $new_gambar = $this->upload->data('file_name');
                
                $data = [
                    "nama_kecamatan" => $this->input->post('nama_kecamatan', true),
                    "camat" => $this->input->post('camat', true),
                    "wakil_camat" => $this->input->post('wakil_camat', true),
                    "no_telepon" => $this->input->post('no_telepon', true),
                    "email" => $this->input->post('email', true),
                    "situs" => $this->input->post('situs', true),
                    "gambar" => $new_gambar,
                    "deskripsi" => $this->input->post('deskripsi', true)
                ];

                $this->potensi->insert('tbl_kecamatan', $data);

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Proses berhasil, data berhasil ditambahkan! </div>');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
									Data gagal <br>' . $this->upload->display_errors() . ' </div>');
            }
        } else {
           $data = [
                    "nama_kecamatan" => $this->input->post('nama_kecamatan', true),
                    "camat" => $this->input->post('camat', true),
                    "wakil_camat" => $this->input->post('wakil_camat', true),
                    "no_telepon" => $this->input->post('no_telepon', true),
                    "email" => $this->input->post('email', true),
                    "situs" => $this->input->post('situs', true),
                    "deskripsi" => $this->input->post('deskripsi', true)
                ];

            $this->potensi->insert('tbl_kecamatan', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Proses berhasil, data berhasi! </div>');
        }
	}
	
	
	public function editkecamatan()
	{
		$upload_gambar = $_FILES['gambar']['name'];

        $cek = $this->potensi->query("select * from tbl_kecamatan where id_kecamatan = '" . $this->input->post('id_kecamatan', true) . "'")->row_array();

        if($cek)
        {
            if($upload_gambar)
            {
                // ada gambar
                $config1['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
                $config1['max_size'] 		= '1024';
                $config1['upload_path']		= './assets_new/dashboard/images/kecamatan/';

                // $this->load->library('upload', $config);
                $this->load->library('upload', $config1);
				$this->upload->initialize($config1);

                if ($this->upload->do_upload('gambar')) {
                    $new_gambar = $this->upload->data('file_name');
                    
                    $data = [
                        "nama_kecamatan" => $this->input->post('nama_kecamatan', true),
                        "camat" => $this->input->post('camat', true),
                        "wakil_camat" => $this->input->post('wakil_camat', true),
                        "no_telepon" => $this->input->post('no_telepon', true),
                        "email" => $this->input->post('email', true),
                        "situs" => $this->input->post('situs', true),
                        "gambar" => $new_gambar,
                        "deskripsi" => $this->input->post('deskripsi', true)
                    ];

                    $this->potensi->where('id_kecamatan', $this->input->post('id_kecamatan', true));
                    $this->potensi->update('tbl_kecamatan', $data);

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                                                Data berhasil diubah! <br> </div>');

                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                                        Data gagal <br>' . $this->upload->display_errors() . ' </div>');
                }
            }
            else
            {
                // nggak ada gambar
                $data = [
                        "nama_kecamatan" => $this->input->post('nama_kecamatan', true),
                        "camat" => $this->input->post('camat', true),
                        "wakil_camat" => $this->input->post('wakil_camat', true),
                        "no_telepon" => $this->input->post('no_telepon', true),
                        "email" => $this->input->post('email', true),
                        "situs" => $this->input->post('situs', true),
                        "deskripsi" => $this->input->post('deskripsi', true)
                    ];

                    $this->potensi->where('id_kecamatan', $this->input->post('id_kecamatan', true));
                    $this->potensi->update('tbl_kecamatan', $data);

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Data berhasil diubah! <br> </div>');

            }
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function deletekecamatan()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_kecamatan where id_kecamatan = '" . $this->input->post('id_kecamatan') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_kecamatan', ['id_kecamatan' => $this->input->post('id_kecamatan', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function getAllKelurahan()
	{
		$this->potensi->select('tbl_kelurahan.*, tbl_kecamatan.nama_kecamatan');
        $this->potensi->from('tbl_kelurahan');
        $this->potensi->join('tbl_kecamatan', 'tbl_kelurahan.id_kecamatan = tbl_kecamatan.id_kecamatan', 'left');
        $query = $this->potensi->get();
        return $query->result_array();
	}
	
	public function addkelurahan()
	{
		$upload_gambar = $_FILES['gambar']['name'];

        if ($upload_gambar) {
            $config['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
            $config['max_size'] 		= '1024';
            $config['upload_path']		= './assets_new/dashboard/images/kelurahan/';

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('gambar')) {
                $new_gambar = $this->upload->data('file_name');
                
                $data = [
                    "id_kecamatan" => $this->input->post('id_kecamatan', true),
                    "nama_kelurahan" => $this->input->post('nama_kelurahan', true),
                    "lurah" => $this->input->post('lurah', true),
                    "wakil_lurah" => $this->input->post('wakil_lurah', true),
                    "no_telepon" => $this->input->post('no_telepon', true),
                    "email" => $this->input->post('email', true),
                    "situs" => $this->input->post('situs', true),
                    "gambar" => $new_gambar,
                    "deskripsi" => $this->input->post('deskripsi', true)
                ];

                $this->potensi->insert('tbl_kelurahan', $data);

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Proses berhasil, data berhasil ditambahkan! </div>');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
									Data gagal <br>' . $this->upload->display_errors() . ' </div>');
            }
        } else {
           $data = [
                    "id_kecamatan" => $this->input->post('id_kecamatan', true),
                    "nama_kelurahan" => $this->input->post('nama_kelurahan', true),
                    "lurah" => $this->input->post('lurah', true),
                    "wakil_lurah" => $this->input->post('wakil_lurah', true),
                    "no_telepon" => $this->input->post('no_telepon', true),
                    "email" => $this->input->post('email', true),
                    "situs" => $this->input->post('situs', true),
                    "deskripsi" => $this->input->post('deskripsi', true)
                ];

                $this->potensi->insert('tbl_kelurahan', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Proses berhasil, data berhasi! </div>');
        }
	}
	
	public function editkelurahan()
	{
		$upload_gambar = $_FILES['gambar']['name'];

        $cek = $this->potensi->query("select * from tbl_kelurahan where id_kelurahan = '" . $this->input->post('id_kelurahan', true) . "'")->row_array();

        if($cek)
        {
            if($upload_gambar)
            {
                // ada gambar
                $config1['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
                $config1['max_size'] 		= '1024';
                $config1['upload_path']		= './assets_new/dashboard/images/kelurahan/';

                // $this->load->library('upload', $config);
                $this->load->library('upload', $config1);
				$this->upload->initialize($config1);

                if ($this->upload->do_upload('gambar')) {
                    $new_gambar = $this->upload->data('file_name');
                    
                    $data = [
                        "id_kecamatan" => $this->input->post('id_kecamatan', true),
                        "nama_kelurahan" => $this->input->post('nama_kelurahan', true),
                        "lurah" => $this->input->post('lurah', true),
                        "wakil_lurah" => $this->input->post('wakil_lurah', true),
                        "no_telepon" => $this->input->post('no_telepon', true),
                        "email" => $this->input->post('email', true),
                        "situs" => $this->input->post('situs', true),
                        "gambar" => $new_gambar,
                        "deskripsi" => $this->input->post('deskripsi', true)
                    ];

                    $this->potensi->where('id_kelurahan', $this->input->post('id_kelurahan', true));
                    $this->potensi->update('tbl_kelurahan', $data);

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                                                Data berhasil diubah! <br> </div>');

                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                                        Data gagal <br>' . $this->upload->display_errors() . ' </div>');
                }
            }
            else
            {
                // nggak ada gambar
                $data = [
                        "id_kecamatan" => $this->input->post('id_kecamatan', true),
                        "nama_kelurahan" => $this->input->post('nama_kelurahan', true),
                        "lurah" => $this->input->post('lurah', true),
                        "wakil_lurah" => $this->input->post('wakil_lurah', true),
                        "no_telepon" => $this->input->post('no_telepon', true),
                        "email" => $this->input->post('email', true),
                        "situs" => $this->input->post('situs', true),
                        "deskripsi" => $this->input->post('deskripsi', true)
                    ];

                    $this->potensi->where('id_kelurahan', $this->input->post('id_kelurahan', true));
                    $this->potensi->update('tbl_kelurahan', $data);

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Data berhasil diubah! <br> </div>');

            }
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function deletekelurahan()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_kelurahan where id_kelurahan = '" . $this->input->post('id_kelurahan') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_kelurahan', ['id_kelurahan' => $this->input->post('id_kelurahan', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function getAllSub()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_sub")->result_array();
	}
	
	public function addsub()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sub where kode_sub = '" . $this->input->post('kode_sub') . "'")->row_array();

        if(!$cekjenis)
        {
            $data = [
            "kode_sub" => $this->input->post('kode_sub', true),
			"sub_kategori" => $this->input->post('sub_kategori', true),
			"deskripsi" => $this->input->post('deskripsi', true)
		    ];
		    
		    $this->potensi->insert('tbl_sub', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function editsub()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sub where kode_sub = '" . $this->input->post('kode_sub') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
			"kode_sub" => $this->input->post('kode_sub', true),
			"sub_kategori" => $this->input->post('sub_kategori', true),
			"deskripsi" => $this->input->post('deskripsi', true)
		    ];
		    
		    $this->potensi->where('kode_sub', $this->input->post('kode_sub', true));
            $this->potensi->update('tbl_sub', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function deletesub()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sub where kode_sub = '" . $this->input->post('kode_sub') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_sub', ['kode_sub' => $this->input->post('kode_sub', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function getAllKbli()
	{
		$this->potensi->select('tbl_kbli.*, tbl_sub.kode_sub, tbl_sub.sub_kategori');
        $this->potensi->from('tbl_kbli');
        $this->potensi->join('tbl_sub', 'tbl_kbli.kode_sub = tbl_sub.kode_sub', 'left');
        $query = $this->potensi->get();
        return $query->result_array();
	}
	
	public function addkbli()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_kbli where kode_kbli = '" . $this->input->post('kode_kbli') . "'")->row_array();

        if(!$cekjenis)
        {
            $data = [
            "kode_kbli" => $this->input->post('kode_kbli', true),
			"judul_kbli" => $this->input->post('judul_kbli', true),
			"tahun" => $this->input->post('tahun', true),
			"uraian_kbli" => $this->input->post('uraian_kbli', true),
			"kode_sub" => $this->input->post('kode_sub', true)
		    ];
		    
		    $this->potensi->insert('tbl_kbli', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function editkbli()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_kbli where kode_kbli = '" . $this->input->post('kode_kbli') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
			"judul_kbli" => $this->input->post('judul_kbli', true),
			"tahun" => $this->input->post('tahun', true),
			"uraian_kbli" => $this->input->post('uraian_kbli', true),
			"kode_sub" => $this->input->post('kode_sub', true)
		    ];
		    
		    $this->potensi->where('kode_kbli', $this->input->post('kode_kbli', true));
            $this->potensi->update('tbl_kbli', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function deletekbli()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_kbli where kode_kbli = '" . $this->input->post('kode_kbli') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_kbli', ['kode_kbli' => $this->input->post('kode_kbli', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	public function getAllSektor()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_sektor")->result_array();
	}
	
	public function addsektor()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sektor where id_sektor = '" . $this->input->post('id_sektor') . "'")->row_array();

        if(!$cekjenis)
        {
            $data = [
            "nama_sektor" => $this->input->post('nama_sektor', true)
		    ];
		    
		    $this->potensi->insert('tbl_sektor', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil ditambahkan! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function editsektor()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sektor where id_sektor = '" . $this->input->post('id_sektor') . "'")->row_array();

        if($cekjenis)
        {
            $data = [
            "nama_sektor" => $this->input->post('nama_sektor', true)
		    ];
		    
		    $this->potensi->where('id_sektor', $this->input->post('id_sektor', true));
            $this->potensi->update('tbl_sektor', $data);

			$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
			Proses berhasil, data berhasil diubah! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data sudah tersedia atau tidak valid! </div>');
        }
	}
	
	public function deletesektor()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_sektor where id_sektor = '" . $this->input->post('id_sektor') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_sektor', ['id_sektor' => $this->input->post('id_sektor', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}

    function simpan_data($data, $table)
    {
        $this->potensi->insert($table, $data);
        return true;
    }
    
    public function gellallPicture()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_galery order by created_at desc")->result_array();
	}
	
	public function uploadfoto()
	{
		$upload_gambar = $_FILES['gambar']['name'];

            if($upload_gambar)
            {
                
                $config1['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
                $config1['max_size'] 		= '1024';
                $config1['upload_path']		= './assets_new/dashboard/images/berita/';

                
                $this->load->library('upload', $config1);
				$this->upload->initialize($config1);

                if ($this->upload->do_upload('gambar')) {
                    $new_gambar = $this->upload->data('file_name');
                    
                    $data = [
                        "nama_gambar" => $this->input->post('nama_gambar', true),
                        "link" => 'https://potensilamsel.my.id/assets_new/dashboard/images/berita/' . $new_gambar
                    ];

                   $this->potensi->insert('tbl_galery', $data);

                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                                                Data berhasil diubah! <br> </div>');

                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                                        Data gagal <br>' . $this->upload->display_errors() . ' </div>');
                }
            }
	}
	
	public function deletegambar()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_galery where id_gambar = '" . $this->input->post('id_gambar') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_galery', ['id_gambar' => $this->input->post('id_gambar', true)]);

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
