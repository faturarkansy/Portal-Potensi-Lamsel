<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->potensi = $this->load->database('poth8892_potensi', TRUE);
		$this->load->library('form_validation');
		
	}


    public function index()
	{
	    $this->load->view('login');
	}

	public function login()
	{
		if (!$this->session->userdata('id_user')) {
				 $this->_login();
		} else {
			$this->load->view('dashboard/headeradmin');
		    $this->load->view('dashboard/index');
			$this->load->view('dashboard/footeradmin');
		}
	}

	private function _login()
	{
		$email = $this->input->post('email');
		$password = $this->input->post('password');
		$user = $this->potensi->get_where('tbl_user', ['email' => $email])->row_array();

		if ($user) {
			$cekuser = $this->potensi->get_where('tbl_user', ['id_user' => $user['id_user']])->row_array();
			if ($cekuser) {
				if ($cekuser['is_aktif'] == "Aktif" && $cekuser['akses_id'] == "Administrator") {
					if (password_verify($password, $cekuser['password'])) {
						$data = [
							'email' => $user['email'],
							'akses_id' => $user['akses_id'],
							'id_user' => $user['id_user'],
							'fullname' => $user['fullname'],
							'nip' => $user['nip']
						];
						$this->session->set_userdata($data);
						$this->load->view('dashboard/headeradmin');
        			    $this->load->view('dashboard/index');
        				$this->load->view('dashboard/footeradmin');
					} else {
						$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
									Wrong password! </div>');
						redirect('auth');
					}
				} else {
					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
								You have no access, you no active! </div>');
					redirect('auth');
				}
    		} 
    		else
    		{
    		    $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
    								Data user tidak tersedia! </div>');
    			redirect('login');
    		}
	    }
	}


	public function logout()
	{
		$this->session->unset_userdata('email');
		$this->session->unset_userdata('akses_id');
		$this->session->unset_userdata('id_user');
		$this->session->unset_userdata('nip');
		$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
	            You have been logged out! </div>');
		redirect('auth');
	}

	public function blocked()
	{
		echo "blocked";
	}
}
