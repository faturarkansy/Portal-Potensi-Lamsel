<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Berita extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		
		if(!$this->session->userdata('email'))
        {
            redirect('test');
        }
		
		$this->load->model('Master_model');
		$this->load->model('Perusahaan_model');
		$this->load->model('Proyek_model');
		$this->load->model('Berita_model');
			$this->load->model('Berita_model');
		$this->load->library('upload');
	
	}
	
	public function index()
	{
	    $data['berita'] = $this->Berita_model->getBerita();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/data_berita', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addberita()
	{
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/berita');
		$this->load->view('dashboard/footeradmin');
	}
	
	public function inputberita()
	{
	    $this->Berita_model->inputberita();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/berita');
		$this->load->view('dashboard/footeradmin');
	}
	
	public function detail()
	{
	    $data['berita'] = $this->Berita_model->detail();
	     if(empty($data['berita']))
	    {
	        	$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			Proses gagal data tidak valid! </div>');
	        redirect('berita');
	        
	    }
	    else
	    {
	         $this->load->view('dashboard/headeradmin');
		    $this->load->view('dashboard/detailberita', $data);
		    $this->load->view('dashboard/footeradmin');  
	    }
	}
	
	public function ubahberita()
	{
	    $this->Berita_model->ubahberita();
	    
		$data['berita'] = $this->Berita_model->getBerita();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/data_berita', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function delete()
	{
	    $this->Berita_model->delete();
	    
		$data['berita'] = $this->Berita_model->getBerita();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/data_berita', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function get_berita_ajax()
    {
        $draw = intval($this->input->post("draw"));
        $start = intval($this->input->post("start"));
        $length = intval($this->input->post("length"));
        $search = $this->input->post("search")['value'];

        $total_records = $this->Berita_model->count_all();
        $filtered_records = $this->Berita_model->count_filtered($search);
        $berita = $this->Berita_model->get_berita($start, $length, $search);

        $data = array();
        foreach($berita as $row) {
            $sub_array = array();
            
            // Format tanggal
            $tanggal = date('l, F j, Y – H:i', strtotime($row->created_at));
            $hari = array(
                'Monday' => 'Senin',
                'Tuesday' => 'Selasa', 
                'Wednesday' => 'Rabu',
                'Thursday' => 'Kamis',
                'Friday' => 'Jumat',
                'Saturday' => 'Sabtu',
                'Sunday' => 'Minggu'
            );
            $bulan = array(
                'January' => 'Januari',
                'February' => 'Februari',
                'March' => 'Maret',
                'April' => 'April',
                'May' => 'Mei',
                'June' => 'Juni',
                'July' => 'Juli',
                'August' => 'Agustus',
                'September' => 'September',
                'October' => 'Oktober',
                'November' => 'November',
                'December' => 'Desember'
            );
            
            $tanggal_formatted = str_replace(array_keys($hari), array_values($hari), $tanggal);
            $tanggal_formatted = str_replace(array_keys($bulan), array_values($bulan), $tanggal_formatted);

            // Buat card HTML
            $card_html = '
            <div class="berita-card d-flex flex-column flex-md-row">
                <div class="col-md-3">
                    <img src="'.base_url().'assets_new/dashboard/images/berita/'.($row->gambar ? $row->gambar : 'berita.jpeg').'" alt="'.$row->judul_berita.'" class="berita-img">
                </div>
                <div class="berita-body col-md-9">
                    <div class="berita-time">'.$row->penulis.' '.$tanggal_formatted.'</div>
                    <a href="'.base_url().'berita/detail/'.$row->id_berita .'" class="berita-link">
                        <h5>'.$row->judul_berita.'</h5>
                    </a>
                    <p>'.substr(strip_tags($row->isi), 0, 200).'...</p>
                </div>
            </div>';
            
            $sub_array[] = $card_html;
            $data[] = $sub_array;
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => $total_records,
            "recordsFiltered" => $filtered_records,
            "data" => $data
        );

        echo json_encode($output);
    }
	
	
}
