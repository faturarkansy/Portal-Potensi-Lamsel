<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;


class Upload extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if(!$this->session->userdata('email'))
        {
            redirect('test');
        }
		$this->load->library('upload');
	}

	public function index()
	{
		$this->load->view('new/dashboard/headeradmin');
		$this->load->view('new/dashboard/upload');
		$this->load->view('new/dashboard/footeradmin');
	}

	public function upload()
    {
        error_reporting(0);
        $this->load->library('PHPExcel_old');
        $upload_file = $_FILES['excel_file']['name'];
        $config['upload_path'] = './assets_new/dashboard/images/kecamatan/';
        $config['allowed_types'] = 'xls|xlsx';
        $config['max_size'] = 51200;

        $this->upload->initialize($config);

       
            $file_data = $this->upload->data();
            $file_path = './assets_new/dashboard/images/kecamatan/' . $file_data['file_name'];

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
                    
                $cellValue = $value['E'];
                if (is_numeric($cellValue)) {
                    $tanggal_terbit_oss = Date::excelToDateTimeObject($cellValue)->format('Y-m-d');
                } else {
                    // Kalau ternyata sudah dalam bentuk string tanggal
                    $tanggal_terbit_oss = DateTime::createFromFormat('d/m/Y', trim($cellValue))->format('Y-m-d');
                }

                $temp_data = array(
					'id_proyek' => trim($value['A']),
					'jenis_proyek' => trim($value['B']),
					'nib' => trim($value['C']),
					'nama_perusahaan' => trim($value['D']),
					'tanggal_terbit_oss' => $tanggal_terbit_oss,
					'status_penanaman_modal' => trim($value['F']),
					'jenis_perusahaan' => trim($value['G']),
					'risiko_proyek' => trim($value['H']),
					'nama_proyek' => trim($value['I']),
					'skala_usaha' => trim($value['J']),
					'alamat_usaha' => trim($value['K']),
					'kab_kota' => trim($value['L']),
					'kecamatan_usaha' => trim($value['M']),
					'kelurahan_usaha' => trim($value['N']),
					'longitude' => trim($value['O']),
					'latitude' => trim($value['P']),
					'tanggal_pengajuan_proyek' => trim($value['Q']),
					'kbli' => trim($value['R']),
					'judul_kbli' => trim($value['S']),
					'sektor_pembina' => trim($value['T']),
					'nama_user' => trim($value['U']),
					'email' => trim($value['V']),
					'no_telepon' => trim($value['W']),
					'luas_tanah' => trim($value['X']),
					'satuan_tanah' => trim($value['Y']),
					'jumlah_investasi' => trim($value['Z']),
					'tki' => trim($value['AA'])
                );

                   
                    $temp_result = $this->master->simpan_data($temp_data, 'tbl_potensi'); 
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
                if ((!$sukses_count == 0) || (!$error_count == 0)) {
                    echo 'Results (Total ' . $jml_row . ' baris data) :<br />
                            <font color="#3c763d">' . $sukses_count . ' data baru berhasil ditambah</font>';
                            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                                        Data <br>' . $sukses_count . ' berhasil ditambahkan </div>');
                    if ($sukses_count != 0) {
                        echo '<a data-toggle="collapse" href="#cols_sukses" aria-expanded="false" aria-controls="cols_sukses"> Detail</a><br />';
                    } else {
                        echo '<br />';
                    }
                    echo '<div class="collapse" id="cols_sukses">';
                    foreach ($sukses_msg as $pesan_sukses) {
                        echo '<div class="bs-callout bs-callout-success">' . $pesan_sukses . '</div><br />';

                        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">
                        Data <br>' . $pesan_sukses . ' berhasil ditambahkan </div>');
                    }
                    echo '</div>';

                    echo '<font color="#ce4844" >' . $error_count . ' data tidak bisa ditambahkan </font>';
                    if ($error_count != 0) {
                        echo '<a data-toggle="collapse" href="#cols_error" aria-expanded="false" aria-controls="cols_error">Detail error</a>';
                    }
                    echo '<div class="collapse" id="cols_error">';
                    foreach ($error_msg as $pesan) {
                        echo '<div class="bs-callout bs-callout-danger">' . $pesan . '</div><br />';

                        $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
                        Dat errora <br>' .  $pesan . '  </div>');
                    }
                    echo '</div>';
                }
            }

			$this->load->view('new/dashboard/headeradmin');
			$this->load->view('new/dashboard/upload');
			$this->load->view('new/dashboard/footeradmin');
		}
}


