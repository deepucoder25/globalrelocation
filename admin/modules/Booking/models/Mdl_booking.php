<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Mdl_booking extends CI_Model
{
    private $table = 'bookings';

    function view_data()
    {
        $this->db->order_by('id', 'desc');
        return $this->db->get($this->table);
    }

    function update_data($where, $data)
    {
        $this->db->where($where);
        return $this->db->affected_rows($this->db->update($this->table, $data));
    }

    function delete_data($where)
    {
        $this->db->where($where);
        return $this->db->affected_rows($this->db->delete($this->table));
    }
}
