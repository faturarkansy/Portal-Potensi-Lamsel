<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perusahaan extends CI_Controller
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
	}
	
	public function index()
	{
	    $data['admin'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['jenis'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/perusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addperusahaan()
	{
	    $this->Perusahaan_model->addperusahaan();
	    $data['admin'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['jenis'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/perusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editperusahaan()
	{
	    $this->Perusahaan_model->editperusahaan();
	    $data['admin'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['jenis'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/perusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deleteperusahaan()
	{
	    $this->Perusahaan_model->deleteperusahaan();
	    $data['admin'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['jenis'] = $this->Master_model->getAllJenisPerusahaan();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/perusahaan', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
}
