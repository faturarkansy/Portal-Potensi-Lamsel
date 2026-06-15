<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Proyek extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Master_model');
		$this->load->model('Perusahaan_model');
		$this->load->model('Proyek_model');
		$this->load->library('upload');
		
		if(!$this->session->userdata('email'))
        {
            redirect('test');
        }
	}
	
	public function index()
	{
	   // $data['admin'] = $this->Perusahaan_model->getAllProyek();
	   
	    $data['perusahaan'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
	    $data['kelurahan'] = $this->Master_model->getAllKelurahan();
	    $data['kbli'] = $this->Master_model->getAllkbli();
	    $data['sektor'] = $this->Master_model->getAllsektor();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/proyek', $data);
		$this->load->view('dashboard/footeradmin');
	}
	
	public function inputv2()
	{
	    $data['perusahaan'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
	    $data['kelurahan'] = $this->Master_model->getAllKelurahan();
	    $data['kbli'] = $this->Master_model->getAllkbli();
	    $data['sektor'] = $this->Master_model->getAllsektor();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/proyekv2');
		$this->load->view('dashboard/footeradmin');
	}
	
	public function addproyek()
	{
	   // $data['admin'] = $this->Perusahaan_model->getAllProyek();
	   
	   
	   $this->Dashboard_proyek_model->addproyek();
	   
	   $data['perusahaan'] = $this->Perusahaan_model->getAllPerusahaan();
	   $data['kecamatan'] = $this->Master_model->getAllKecamatan();
	   $data['kelurahan'] = $this->Master_model->getAllKelurahan();
	   $data['kbli'] = $this->Master_model->getAllkbli();
	   $data['sektor'] = $this->Master_model->getAllsektor();
	   
	   $this->load->view('dashboard/headeradmin');
	   $this->load->view('dashboard/proyek', $data);
	   $this->load->view('dashboard/footeradmin');
	}
	
	public function upload()
    {
        error_reporting(0);

        $this->load->library('Excel');
        $upload_file = $_FILES['nama_file']['name'];
        $config['upload_path'] = './assets_new/file_upload/';
        $config['allowed_types'] = 'xls|xlsx';
        $config['max_size'] = 10240000;

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('nama_file')) {
            $this->load->view('beranda'); 
        } else {
            $file_data = $this->upload->data();
            $file_path = './assets_new/file_upload/' . $file_data['file_name'];

            $objPHPExcel = PHPExcel_IOFactory::load($file_path);
            $objPHPExcel->setActiveSheetIndex(0);
            $cell_collection = $objPHPExcel->getActiveSheet()->getCellCollection();
            $jml_row = $objPHPExcel->getActiveSheet()->getHighestRow() - 1;
            foreach ($cell_collection as $cell) {
                $column = $objPHPExcel->getActiveSheet()->getCell($cell)->getColumn();
                $row = $objPHPExcel->getActiveSheet()->getCell($cell)->getRow();
                $data_value = $objPHPExcel->getActiveSheet()->getCell($cell)->getValue();
                if ($row == 1) {
                    $header[$row][$column] = $data_value;
                } else {
                    $arr_data[$row][$column] = $data_value;
                }
            }
            if ($arr_data) {
                $sukses_count = 0;
                $sukses_msg = '';
                $error_count = 0;
                $error_msg = array();
                $sukses_msg = array();
                foreach ($arr_data as $key => $value) {
                
                    $temp_data = array(
                        'id_proyek' => trim($value['B']),
						'jenis_proyek' => trim($value['C']),
						'nib' => trim($value['D']),
						'nama_perusahaan' => trim($value['E']),
						'tanggal_terbit_oss' => trim($value['F']),
						'status_penanaman_modal' => trim($value['G']),
						'jenis_perusahaan' => trim($value['H']),
						'risiko_proyek' => trim($value['I']),
						'nama_proyek' => trim($value['J']),
						'skala_usaha' => trim($value['K']),
						'alamat_usaha' => trim($value['L']),
						'kab_kota' => trim($value['M']),
						'kecamatan_usaha' => trim($value['N']),
						'kelurahan_usaha' => trim($value['O']),
						'longitude' => trim($value['P']),
						'latitude' => trim($value['Q']),
						'tanggal_pengajuan_proyek' => trim($value['R']),
						'kbli' => trim($value['S']),
						'judul_kbli' => trim($value['T']),
						'sektor_pembina' => trim($value['U']),
						'nama_user' => trim($value['V']),
						'email' => trim($value['W']),
						'no_telepon' => trim($value['X']),
						'luas_tanah' => trim($value['Y']),
						'satuan_tanah' => trim($value['Z']),
						'jumlah_investasi' => trim($value['AA']),
						'tki' => trim($value['AB'])
                    );
                    
                    $cekproyek = $this->db->query("SELECT * from tbl_potensi where id_proyek = '" . trim($value['B']) . "'")->row_array();
                    
                    if($cekproyek){
                        $this->db->where('id_proyek', trim($value['B']));
                        $this->db->update('tbl_potensi', $temp_data);
                        
                        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                                            Data berhasil diubah!</div>');
                    }
                    else
                    {
                        $temp_result = $this->db->insert('tbl_potensi', $temp_data);
                        
                        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                                            Data berhasil ditambah!</div>');
                        
                        if ($temp_result) {
                            if ($temp_result['code'] == 0) {
                                ++$sukses_count;
                                $sukses_msg[] = '<strong>Sukses ' . trim($value['A']) . '</strong> berhasil ditambahkan';
                                //echo'<script>location.reload();</script>';
                            } else {
                                ++$error_count;
                                $error_msg[] = '<strong>Error ' . $temp_result['code'] . ' (' . trim($value['A']) . ')</strong> ' . $temp_result['message'];
                            }
                        } else {
                            echo '<div class="bs-callout bs-callout-danger"><h4>Error ' . $temp_result['code'] . '</h4>' . $temp_result['message'] . '</div></div>';
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                                            Data gagal <br>' . $temp_result['code']. ' </div>');
                            break;
                        }
                    }
                    
                    
                    
                }
            }
            redirect('proyek/inputv2');
        }
    }
    
     public function get_data()
    {
      
        $draw = $this->input->post('draw');
        $start = $this->input->post('start');
        $length = $this->input->post('length');
        $search = $this->input->post('search')['value'];
    
        $data = $this->Proyek_model->get_data($start, $length, $search);
        $total_filtered = $this->Proyek_model->get_filtered_count($search);
        $total_records = $this->Proyek_model->get_total_count();
    
        $response = [
            'draw' => $draw,
            'recordsTotal' => $total_records,
            'recordsFiltered' => $total_filtered,
            'data' => $data
        ];
    
        echo json_encode($response);
    }
    
    public function detail()
	{
	    
	    $data['dtl'] = $this->Proyek_model->detail();
	    
	    if(empty( $data['dtl']))
	    {
	        	$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			Proses gagal data tidak valid! </div>');
	        redirect('proyek');
	        
	    }
	    else
	    {
	        $this->load->view('dashboard/headeradmin');
	    	$this->load->view('dashboard/detail_proyek', $data);
		    $this->load->view('dashboard/footeradmin'); 
	    }
	}
	
	public function ubah()
	{
	    
	    $this->Proyek_model->ubah();
	    $data['perusahaan'] = $this->Perusahaan_model->getAllPerusahaan();
	    $data['kecamatan'] = $this->Master_model->getAllKecamatan();
	    $data['kelurahan'] = $this->Master_model->getAllKelurahan();
	    $data['kbli'] = $this->Master_model->getAllkbli();
	    $data['sektor'] = $this->Master_model->getAllsektor();
	    
		$this->load->view('dashboard/headeradmin');
		$this->load->view('dashboard/proyek', $data);
		$this->load->view('dashboard/footeradmin');
	}
    
    
}
