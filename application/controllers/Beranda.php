<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Beranda extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->library('upload');
    }

    public function index()
    {
        // Ambil data kecamatan dari database untuk isian form dan popup peta
        $this->load->model('Master_model');
        $data['kecamatan_lamsel'] = $this->Master_model->getAllKecamatan();

        $this->load->view('beranda', $data);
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

                    $temp_result = $this->db->insert('tbl_potensi', $temp_data);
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
    }
}

?>