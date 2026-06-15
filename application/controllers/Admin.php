<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Admin_model');
		
		if(!$this->session->userdata('email'))
        {
            redirect('test');
        }
	}

	public function index()
	{
	    $data['admin'] = $this->Admin_model->getAllAdmin();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/admin', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addadmin()
	{
	    $this->Admin_model->addadmin();
	    $data['admin'] = $this->Admin_model->getAllAdmin();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/admin', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function editadmin()
	{
	    $this->Admin_model->editadmin();
	    $data['admin'] = $this->Admin_model->getAllAdmin();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/admin', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function deleteadmin()
	{
	    $this->Admin_model->deleteadmin();
	    $data['admin'] = $this->Admin_model->getAllAdmin();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/admin', $data);
		$this->load->view('dashboard/footeradmin');
	}	
}
