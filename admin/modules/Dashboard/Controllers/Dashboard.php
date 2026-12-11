<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Dashboard extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
    }
    function index()
    {
    }
    function admin()
    {
        $this->load->view('view');
    }
    function fetch_cards_data()
    {
        $data = array('pending' => $this->db->where('status', 0)->get('reviews')->num_rows());
        foreach (array('bookings' => 'bookings', 'blog' => 'blog', 'reviews' => 'reviews', 'gallery' => 'gallery', 'videogallery' => 'video_gallery') as $key => $table) {
            $data[$key] = $this->db->get($table)->num_rows();
        }
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    function fetch_notifications()
    {
        $recent_bookings = $this->db->order_by('id', 'DESC')->limit(4)->get('bookings')->result_array();

        $notifications = array();

        foreach ($recent_bookings as $b) {
            $name = !empty($b['name']) ? $b['name'] : 'Customer #' . $b['id'];
            $service = (!empty($b['mfrom']) && !empty($b['mto'])) ? ($b['mfrom'] . ' → ' . $b['mto']) : (!empty($b['msg']) ? $b['msg'] : 'New booking request');
            $time = !empty($b['timestamp']) ? date('d M Y h:i A', strtotime($b['timestamp'])) : 'Recently';

            $notifications[] = array(
                'id'       => 'booking_' . $b['id'],
                'type'     => 'booking',
                'title'    => 'New Booking: ' . $name,
                'desc'     => $service,
                'time'     => $time,
                'link'     => '#/booking',
                'icon'     => 'fa-calendar-check-o',
                'bg_color' => 'notif-icon-blue'
            );
        }

        $this->output->set_content_type('application/json')->set_output(json_encode(array(
            'status'        => 'success',
            'notifications' => $notifications,
            'total'         => count($notifications)
        )));
    }
}
