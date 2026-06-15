<?php


class Model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->default = $this->load->database('default', TRUE);
        $this->load->library('email');
    }


    function simpan_barang($data, $table)
    {
        $this->bebas->insert($table, $data);
        return true;
    }
}
