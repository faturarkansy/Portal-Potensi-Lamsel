<?php
class Sektor_model extends CI_Model {
    public function get_proyek_by_sektor() {
        $this->db->select('
            kl_sektor_pembina as sektor,
            COUNT(*) as total_proyek,
            SUM(jumlah_investasi) as total_investasi,
            SUM(tki) as total_tenaga_kerja,
            GROUP_CONCAT(CONCAT(latitude, ",", longitude) as koordinat,
            GROUP_CONCAT(nama_proyek SEPARATOR "|") as nama_proyek_list
        ');
        $this->db->group_by('kl_sektor_pembina');
        $query = $this->db->get('proyek');
        return $query->result_array();
    }

    public function get_detail_proyek($sektor) {
        $this->db->where('kl_sektor_pembina', $sektor);
        return $this->db->get('proyek')->result_array();
    }
}