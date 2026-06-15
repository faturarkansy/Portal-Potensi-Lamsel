<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usaha_model extends CI_Model {
    protected $table = 'view_proyek';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function get_distinct_sektor() {
        $this->db->select('deskripsi_sektor, id_huruf');
        $this->db->distinct();
        $this->db->order_by('deskripsi_sektor', 'ASC');
        return $this->db->get($this->table)->result_array();
    }
    
    public function get_all_proyek() {
        return $this->db->get($this->table)->result_array();
    }
    
    public function get_proyek_by_sektor($sektor) {
        $this->db->where('deskripsi_sektor', $sektor);
        return $this->db->get($this->table)->result_array();
    }

    public function get_distinct_kecamatan() {
        $this->db->select('kecamatan_usaha');
        $this->db->distinct();
        $this->db->where('kecamatan_usaha IS NOT NULL');
        $this->db->order_by('kecamatan_usaha', 'ASC');
        return $this->db->get($this->table)->result_array();
    }

    // public function get_kelurahan_by_kecamatan($kecamatan) {
    //     $this->db->select('kelurahan_usaha, AVG(CAST(latitude AS DECIMAL(10,8))) as avg_latitude, AVG(CAST(longitude AS DECIMAL(11,8))) as avg_longitude');
    //     $this->db->where('kecamatan_usaha', $kecamatan);
    //     $this->db->where('kelurahan_usaha IS NOT NULL');
    //     $this->db->where('latitude IS NOT NULL');
    //     $this->db->where('longitude IS NOT NULL');
    //     $this->db->where('latitude !=', 0);
    //     $this->db->where('longitude !=', 0);
    //     $this->db->where('latitude BETWEEN -90 AND 90');
    //     $this->db->where('longitude BETWEEN -180 AND 180');
    //     $this->db->group_by('kelurahan_usaha');
    //     $this->db->order_by('kelurahan_usaha', 'ASC');
    //     return $this->db->get($this->table)->result_array();
    // }
    public function get_kelurahan_by_kecamatan($kecamatan) {
        $this->db->select('kelurahan_usaha, latitude_desa, longitude_desa');
        $this->db->where('kecamatan_usaha', $kecamatan);
        $this->db->where('kelurahan_usaha IS NOT NULL');
        $this->db->where('latitude_desa IS NOT NULL');
        $this->db->where('longitude_desa IS NOT NULL');
        $this->db->where('latitude_desa !=', 0);
        $this->db->where('longitude_desa !=', 0);
        $this->db->where('latitude_desa BETWEEN -90 AND 90');
        $this->db->where('longitude_desa BETWEEN -180 AND 180');
        $this->db->group_by('kelurahan_usaha, latitude_desa, longitude_desa');
        $this->db->order_by('kelurahan_usaha', 'ASC');
        return $this->db->get('view_proyek')->result_array();
    }
    
    
    public function filter_proyek($sektor = null, $kecamatan = null, $kelurahan = null) {
        // Filter sektor
        if ($sektor && $sektor !== 'semua') {
            $this->db->where('deskripsi_sektor', $sektor);
        }
        
        // Filter kecamatan
        if ($kecamatan && $kecamatan !== 'semua') {
            $this->db->where('kecamatan_usaha', $kecamatan);
        }
        
        // Filter kelurahan
        if ($kelurahan && $kelurahan !== 'semua') {
            $this->db->where('kelurahan_usaha', $kelurahan);
        }

        // Validasi koordinat
        $this->db->group_start()
            ->where('latitude IS NOT NULL')
            ->where('longitude IS NOT NULL')
            ->where('latitude !=', 0)
            ->where('longitude !=', 0)
            ->where('latitude BETWEEN -90 AND 90')
            ->where('longitude BETWEEN -180 AND 180')
            ->group_end();
        
        return $this->db->get($this->table)->result_array();
    }
}