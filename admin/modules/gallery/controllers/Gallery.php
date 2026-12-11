<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
class Gallery extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('username')) { redirect('login'); }
        $this->load->model('gallery_mdl');
    }

    function index()
    {
        $this->load->view('index');
    }

    function image_upload()
    {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Title', 'trim');
        
        if (empty($_FILES['image']['name']) && empty($_POST['auto_id'])) {
            $this->form_validation->set_rules('image', 'Image', 'required');
        }
        if ($this->form_validation->run() == TRUE) 
        {
            $data = array();
            $data['title'] = isset($_POST['title']) ? $_POST['title'] : '';
            
            if (!empty($_FILES['image']['name'])) {
                $data['image'] = save_webp($_FILES['image']['tmp_name'], 'gallery', $data['title'] ?: 'packing-and-moving');
                if ($data['image'] === '') {
                    echo "Please upload a JPG, PNG or WEBP image";
                    return;
                }
            }

            if (!empty($_POST['auto_id'])) {
                $where['auto_id'] = $_POST['auto_id'];
                echo $this->gallery_mdl->update_data($where, $data);
            } else {
                $data['status'] = 1;
                echo $this->gallery_mdl->add_data($data);
            }
        }
        else echo ci3_validation_errors();
        // Upload code end
    }
   
    function view_data()
    {
        if (isset($_GET['id']))
	         $where['auto_id']=$_GET['id'];
        else $where = null;
        
        if (isset($_GET['data']))
	        $select=$_GET['data'];
	    else $select="*";
	    
        $return=$this->gallery_mdl->view_data($where,$select);
        $this->output->set_content_type('application/json')->set_output(json_encode($return->result_array()));
    }
    function delete_data()
    {
        if (isset($_GET['id']) && $_GET['id'])
        {
            
            $image_delete_path1 = '';
            $this->db->where('auto_id', $_GET['id']);
            foreach ($this->db->get("gallery")->result() as $row)
            {
                $image_delete_path1="./assets/uploads/gallery/$row->image";
            }
            if(is_file($image_delete_path1)) unlink($image_delete_path1);
            $where['auto_id']=$_GET['id'];
            echo $this->gallery_mdl->delete_data($where);
        }else echo "Not Deleted";
    }
    function update_status()
    {
        if (isset($_GET['id']) && $_GET['id'] && isset($_GET['status']))
        {
            $where['auto_id'] = $_GET['id'];
            $data['status'] = $_GET['status'];
            echo $this->gallery_mdl->update_data($where,$data);
        }else echo "invalid Request";
    }
}
