
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Upload_model extends CI_Model {

    public function insert_file($data) {
        return $this->db->insert('files', $data);
    }

    public function get_files() {
        return $this->db->order_by('id', 'DESC')->get('files')->result();
    }

    public function delete_file($id) {
        return $this->db->where('id', $id)->delete('files');
    }
}