<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if(!$this->session->userdata('email'))
        {
            redirect('test');
        }
		$this->load->model('Master_model');
	}

	public function jenisperusahaan()
	{
	    $data['admin'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/jenisperusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addjenisperusahaan()
	{
	    $this->Master_model->addjenisperusahaan();
	    $data['admin'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/jenisperusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editjenisperusahaan()
	{
	    $this->Master_model->editjenisperusahaan();
	    $data['admin'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/jenisperusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletejenisperusahaan()
	{
	    $this->Master_model->deletejenisperusahaan();
	    $data['admin'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/jenisperusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function kecamatan()
	{
	    $data['admin'] = $this->Master_model->getAllKecamatan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kecamatan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	
	public function addkecamatan()
	{
	    $this->Master_model->addkecamatan();
	    $data['admin'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kecamatan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editkecamatan()
	{
	    $this->Master_model->editkecamatan();
	    $data['admin'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kecamatan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletekecamatan()
	{
	    $this->Master_model->deletekecamatan();
	    $data['admin'] = $this->Master_model->getAllKecamatan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kecamatan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function kelurahan()
	{
	    $data['admin'] = $this->Master_model->getAllKelurahan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kelurahan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	
	public function addkelurahan()
	{
	    $this->Master_model->addkelurahan();
	    $data['admin'] = $this->Master_model->getAllKelurahan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kelurahan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editkelurahan()
	{
	    $this->Master_model->editkelurahan();
	    $data['admin'] = $this->Master_model->getAllKelurahan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kelurahan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletekelurahan()
	{
	    $this->Master_model->deletekelurahan();
	    $data['admin'] = $this->Master_model->getAllKelurahan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kelurahan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function sub()
	{
	    $data['admin'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sub', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addsub()
	{
	    $this->Master_model->addsub();
	    $data['admin'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sub', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editsub()
	{
	    $this->Master_model->editsub();
	    $data['admin'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sub', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletesub()
	{
	    $this->Master_model->deletesub();
	    $data['admin'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sub', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function kbli()
	{
	    $data['admin'] = $this->Master_model->getAllkbli();
	    $data['sub'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kbli', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addkbli()
	{
	    $this->Master_model->addkbli();
	    $data['admin'] = $this->Master_model->getAllkbli();
	    $data['sub'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kbli', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editkbli()
	{
	    $this->Master_model->editkbli();
	    $data['admin'] = $this->Master_model->getAllkbli();
	    $data['sub'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kbli', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletekbli()
	{
	    $this->Master_model->deletekbli();
	    $data['admin'] = $this->Master_model->getAllkbli();
	    $data['sub'] = $this->Master_model->getAllSub();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/kbli', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function sektor()
	{
	    $data['admin'] = $this->Master_model->getAllsektor();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sektor', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addsektor()
	{
	    $this->Master_model->addsektor();
	    $data['admin'] = $this->Master_model->getAllsektor();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sektor', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editsektor()
	{
	    $this->Master_model->editsektor();
	    $data['admin'] = $this->Master_model->getAllsektor();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sektor', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletesektor()
	{
	    $this->Master_model->deletesektor();
	    $data['admin'] = $this->Master_model->getAllsektor();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/sektor', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function galery()
	{
	    $data['galery'] = $this->Master_model->gellallPicture();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/galery', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function uploadfoto()
	{
	    $this->Master_model->uploadfoto();
	    
	    $data['galery'] = $this->Master_model->gellallPicture();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/galery', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deletegambar()
	{
	    $this->Master_model->deletegambar();
	    
	    $data['galery'] = $this->Master_model->gellallPicture();
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/galery', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function get_all_kecamatan_json()
    {
        // Ambil semua data kecamatan dari model
        $data['kecamatan'] = $this->Master_model->getAllKecamatan();
    
        // Load tampilan seperti pola function deletegambar()
        $this->load->view('dashboard/headeradmin');
        $this->load->view('beranda', $data);
        $this->load->view('dashboard/footeradmin');
    }


}
