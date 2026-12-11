<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Booking extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
        $this->load->model('mdl_booking');
    }

    function index()
    {
        $this->load->view('booking');
    }

    function view_data()
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($this->mdl_booking->view_data()->result_array()));
    }

    function update_data()
    {
        $id = $this->input->post('id');
        if (!$id) {
            echo "Invalid booking id";
            return;
        }
        echo $this->mdl_booking->update_data(array('id' => $id), array(
            'status'      => $this->input->post('status'),
            'drop_reason' => $this->input->post('drop_reason'),
        ));
    }

    function delete_data()
    {
        echo empty($_GET['id']) ? "Not Deleted" : $this->mdl_booking->delete_data(array('id' => $_GET['id']));
    }
}
