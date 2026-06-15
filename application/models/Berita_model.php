<?php
class Berita_model extends CI_model
{
    private $potensi; 
    private $table = 'tbl_berita';
    private $column_order = array('id_berita', 'judul_berita', 'isi', 'gambar', 'kategori', 'penulis', 'status', 'views', 'created_at', 'updated_at');
    private $column_search = array('judul_berita', 'isi', 'penulis');
    private $order = array('created_at' => 'desc');

    public function __construct()
    {
        parent::__construct();
        $this->potensi = $this->load->database('poth8892_potensi', TRUE);
    }
    

    public function inputberita()
	{
		$upload_gambar = $_FILES['gambar']['name'];

        if ($upload_gambar) {
            $config1['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
            $config1['max_size'] 		= '2048';
            $config1['upload_path']		= './assets_new/dashboard/images/berita/';

            $this->load->library('upload', $config1);
            $this->upload->initialize($config1);

            if ($this->upload->do_upload('gambar')) {
                $new_gambar = $this->upload->data('file_name');
                
                $data = [
                    "judul_berita" => $this->input->post('judul_berita', true),
                    "isi" => $this->input->post('elm1', true),
                    "gambar" => $new_gambar,
                    "kategori" => $this->input->post('kategori', true),
                    "penulis" => $this->input->post('penulis', true),
                    "status" => $this->input->post('status_berita', true),
                    "views" => '0'
                ];

                $this->potensi->insert('tbl_berita', $data);

                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Proses berhasil, data berhasil ditambahkan! </div>');
            } else {
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
									Data gagal <br>' . $this->upload->display_errors() . ' </div>');
            }
        } else {
            $data = [
                    "judul_berita" => $this->input->post('judul_berita', true),
                    "isi" => $this->input->post('elm1', true),
                    "gambar" => '',
                    "kategori" => $this->input->post('kategori', true),
                    "penulis" => $this->input->post('penulis', true),
                    "status" => $this->input->post('status_berita', true),
                    "views" => '0'
                ];


            $this->potensi->insert('tbl_berita', $data);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
            Proses berhasil, data berhasi! </div>');
        }
	}
	
	public function getBerita()
	{
		return $this->potensi->query("SELECT *
								FROM tbl_berita")->result_array();
	}
	
	public function detail()
    {
        $id_berita = $this->uri->segment(3);
        $this->potensi->select('*');
        $this->potensi->from('tbl_berita');
        $this->potensi->where('id_berita', $id_berita);
        $query = $this->potensi->get();
        return $query->row_array();
    }
    
    public function ubahberita()
	{
	    
		$upload_gambar = $_FILES['gambar']['name'];
		
		$cek = $this->potensi->query("select * from tbl_berita where id_berita = '" . $this->input->post('id_berita', true) . "'")->row_array();
		
		if($cek)
		{
		    //ada gambar
		    if ($upload_gambar) {
                $config1['allowed_types'] 	= 'gif|jpg|png|JPG|GIF|PNG|jpeg|JPEG|jfif|JFIF';
                $config1['max_size'] 		= '2048';
                $config1['upload_path']		= './assets_new/dashboard/images/berita/';
    
                $this->load->library('upload', $config1);
                $this->upload->initialize($config1);
    
                if ($this->upload->do_upload('gambar')) {
                    $new_gambar = $this->upload->data('file_name');
                    
                    $data = [
                        "judul_berita" => $this->input->post('judul_berita', true),
                        "isi" => $this->input->post('elm1', true),
                        "gambar" => $new_gambar,
                        "kategori" => $this->input->post('kategori', true),
                        "penulis" => $this->input->post('penulis', true),
                        "status" => $this->input->post('status_berita', true),
                        "views" => '0'
                    ];
    
                    $this->potensi->where('id_berita', $this->input->post('id_berita', true));
                    $this->potensi->update('tbl_berita', $data);
    
                    $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                    Proses berhasil, data berhasil ditambahkan! </div>');
                } else {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
    									Data gagal <br>' . $this->upload->display_errors() . ' </div>');
                }
            }
		    //ada gambar
		    //gak ada gambar
		    else {
                $data = [
                        "judul_berita" => $this->input->post('judul_berita', true),
                        "isi" => $this->input->post('elm1', true),
                        "kategori" => $this->input->post('kategori', true),
                        "penulis" => $this->input->post('penulis', true),
                        "status" => $this->input->post('status_berita', true),
                        "views" => '0'
                    ];
    
    
                $this->potensi->where('id_berita', $this->input->post('id_berita', true));
                    $this->potensi->update('tbl_berita', $data);
    
                $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                Proses berhasil, data berhasi! </div>');
            }
		    //gak ada gambar
		}
		else
		{
		    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                    Proses gagal, data tidak valid! </div>');
		}
		

        
	}
    
    public function delete()
	{
		$cekjenis = $this->potensi->query("SELECT * from tbl_berita where id_berita = '" . $this->input->post('id_berita') . "'")->row_array();

        if($cekjenis)
        {
            $this->potensi->delete('tbl_berita', ['id_berita' => $this->input->post('id_berita', true)]);

            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Proses berhasil, data berhasil dihapus! </div>');
        }
        else
        {
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
            Proses gagal, data tidak valid! </div>');
        }
	}
	
	private function _get_datatables_query($search = '')
    {
        $this->potensi->from($this->table);
        $this->potensi->where('status', 'publish');

        // Search functionality
        if($search != '') {
            $this->potensi->group_start();
            foreach($this->column_search as $item) {
                $this->potensi->or_like($item, $search);
            }
            $this->potensi->group_end();
        }

        // Ordering
        if(isset($this->order)) {
            foreach($this->order as $key => $value) {
                $this->potensi->order_by($key, $value);
            }
        }
    }
    
    public function get_berita($start, $length, $search = '')
    {
        $this->_get_datatables_query($search);
        if($length != -1) {
            $this->potensi->limit($length, $start);
        }
        $query = $this->potensi->get();
        return $query->result();
    }
    
    public function count_filtered($search = '')
    {
        $this->_get_datatables_query($search);
        $query = $this->potensi->get();
        return $query->num_rows();
    }
    
    public function count_all()
    {
        $this->potensi->from($this->table);
        $this->potensi->where('status', 'publish');
        return $this->potensi->count_all_results();
    }
    
    public function get_berita_by_id($id)
    {
        $this->potensi->where('id', $id);
        $this->potensi->where('status', 'publish');
        $query = $this->potensi->get($this->table);
        return $query->row();
    }
    
    public function get_latest_berita($limit = 5)
    {
        $this->potensi->where('status', 'publish');
        $this->potensi->order_by('created_at', 'desc');
        $this->potensi->limit($limit);
        $query = $this->potensi->get($this->table);
        return $query->result();
    }
    
    public function rekomendasi()
    {
        $id_berita = $this->uri->segment(3);
        $this->potensi->select('*');
        $this->potensi->from('tbl_berita');
        $this->potensi->where('id_berita !=', $id_berita);
        $this->potensi->order_by('created_at', 'desc');
        $this->potensi->limit(3);
        $query = $this->potensi->get();
        return $query->result_array();
    }


}
