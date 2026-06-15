<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik_model extends CI_Model {

    // Helper function to apply common filters
    private function _apply_filters($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->from('view_proyek');
        if (!empty($kecamatan)) {
            $this->db->where('kecamatan_usaha', $kecamatan);
        }
        
        if (!empty($start_date) && !empty($end_date)) {
            // Convert 'YYYY-MM-DD' from HTML input to 'dd/mm/yyyy' for MySQL comparison
            // Use STR_TO_DATE to convert the database string format to a comparable date format
            // Or convert input dates to a comparable format like YYYY-MM-DD if possible in DB
            
            // OPTION 1: Convert input dates to dd/mm/yyyy if DB comparison is directly string-based (less robust)
            // $start_date_formatted = date('d/m/Y', strtotime($start_date));
            // $end_date_formatted = date('d/m/Y', strtotime($end_date));
            // $this->db->where('tanggal_terbit_oss >=', $start_date_formatted);
            // $this->db->where('tanggal_terbit_oss <=', $end_date_formatted);

            // OPTION 2: More robust - convert DB column string to date for comparison with YYYY-MM-DD input
            // This assumes tanggal_terbit_oss can be parsed by MySQL's STR_TO_DATE
            $this->db->where("STR_TO_DATE(tanggal_terbit_oss, '%d/%m/%Y') >= ", $start_date);
            $this->db->where("STR_TO_DATE(tanggal_terbit_oss, '%d/%m/%Y') <= ", $end_date);
        }
    }

    public function get_skala_usaha_counts() {
        $this->db->select('skala_usaha, COUNT(*) as count');
        $this->db->from('view_proyek');
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_skala_usaha_counts_filtered($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->select('skala_usaha, COUNT(*) as count');
        $this->_apply_filters($kecamatan, $start_date, $end_date); // Apply filters
        $this->db->group_by('skala_usaha');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_risiko_proyek_counts() {
        $this->db->select('risiko_proyek, COUNT(*) as count');
        $this->db->from('view_proyek');
        $this->db->group_by('risiko_proyek');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_risiko_proyek_counts_filtered($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->select('risiko_proyek, COUNT(*) as count');
        $this->_apply_filters($kecamatan, $start_date, $end_date); // Apply filters
        $this->db->group_by('risiko_proyek');
        $query = $this->db->get();
        return $query->result_array();
    }
    
    public function get_pma_pmdn_counts() {
        $this->db->select('status_penanaman_modal, COUNT(*) as count');
        $this->db->from('view_proyek');
        $this->db->where_in('status_penanaman_modal', ['PMDN', 'PMA']);
        $this->db->group_by('status_penanaman_modal');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_pma_pmdn_counts_filtered($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->select('status_penanaman_modal, COUNT(*) as count');
        $this->_apply_filters($kecamatan, $start_date, $end_date); // Apply filters
        $this->db->where_in('status_penanaman_modal', ['PMDN', 'PMA']);
        $this->db->group_by('status_penanaman_modal');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_total_nib() {
        $this->db->select('DISTINCT(nib)');
        $this->db->from('view_proyek');
        $this->db->where('nib IS NOT NULL');
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function get_total_nib_filtered($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->select('DISTINCT(nib)');
        $this->_apply_filters($kecamatan, $start_date, $end_date); // Apply filters
        $this->db->where('nib IS NOT NULL'); // Keep this specific condition
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function get_total_kbli() {
        $this->db->select('DISTINCT(kbli)');
        $this->db->from('view_proyek');
        $this->db->where('kbli IS NOT NULL');
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function get_total_kbli_filtered($kecamatan = null, $start_date = null, $end_date = null) {
        $this->db->select('DISTINCT(kbli)');
        $this->_apply_filters($kecamatan, $start_date, $end_date); // Apply filters
        $this->db->where('kbli IS NOT NULL'); // Keep this specific condition
        $query = $this->db->get();
        return $query->num_rows();
    }
}