<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Map extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('usaha_model');
    }
    
    public function index() {
        $data['sektor_list'] = $this->usaha_model->get_distinct_sektor();
        $this->load->view('map_view', $data);
    }
    
    public function filter_proyek() {
        $sektor = $this->input->get('sektor');
        $kecamatan = $this->input->get('kecamatan');
        
        $data = $this->usaha_model->filter_proyek($sektor, $kecamatan);
        
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }

    public function get_kelurahan() {
        if ($this->input->post('kecamatan')) {
            $kecamatan = $this->input->post('kecamatan');
            $kelurahan_list = $this->usaha_model->get_kelurahan_by_kecamatan($kecamatan);
            echo json_encode($kelurahan_list);
        } else {
            echo json_encode([]);
        }
    }
}