<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lokasi_model extends CI_Model
{

    public $table = 'tbl_lokasi';
    public $id = 'id_fasilitas';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    function json()
    {
        $aksesid = $this->session->userdata('akses_id');
        $kddesa = $this->session->userdata('unit_id');
        $this->datatables->select('id_fasilitas,fasilitas,alamat,ket,latitude,longitude,luas_lahan,foto,tbl_lokasi.set_id,set_pustaka.set_name,set_kategori.kat_name');
        $this->datatables->from('tbl_lokasi');
        $this->datatables->join('set_pustaka','set_pustaka.set_id=tbl_lokasi.set_id','left');
        $this->datatables->join('set_kategori','set_kategori.id_kat=set_pustaka.id_kat','left');
        if ($aksesid==3) {
            $this->datatables->where('kd_desa',$kddesa);
        }
        $this->datatables->add_column('action', anchor(site_url('lokasi/update/$1'), '<i class="fa fa-pencil-square-o" aria-hidden="true"></i>', 'class="btn btn-success btn-sm"') . " " . anchor(site_url('lokasi/delete/$1'), '<i class="fa fa-trash-o" aria-hidden="true"></i>', 'class="btn btn-danger btn-sm" onclick="javasciprt: return confirm(\'Are You Sure ?\')"'), 'id_fasilitas');
        return $this->datatables->generate();
    }

    // get all
    function get_all()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }

    // get all
    function get_lokasi()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->get($this->table)->row();
    }

    // get total rows
    function total_rows($q = NULL)
    {
        $this->db->like('id_fasilitas', $q);
        $this->db->or_like('fasilitas', $q);
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    function total_row_all()
    {
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    function total_row_desa()
    {
        $kddesa = $this->session->userdata('unit_id');
        $this->db->where('kd_desa',$kddesa);
        $this->db->from($this->table);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL)
    {
        $this->db->order_by($this->id, $this->order);
        $this->db->like('id_fasilitas', $q);
        $this->db->or_like('fasilitas', $q);
        $this->db->limit($limit, $start);
        return $this->db->get($this->table)->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }
}

        // $this->datatables->where('id_fasilitas!=','1');
        // $this->datatables->add_column('is_aktif', '$1', 'rename_string_is_aktif(is_aktif)');
        // $this->db->or_like('is_aktif', $q);
        // $this->db->or_like('is_aktif', $q);
        // $this->db->where('unit_kategori','BIDANG');
        // $this->db->where('is_aktif','y');
