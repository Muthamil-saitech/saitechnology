<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blogs extends Common_Controller {
    public function __construct() {
        parent::__construct();
    }
    public function index()
    {
        $api_key = $this->input->get('api_key');
		if(API_KEY == $api_key) {
            $data['blogs'] = $this->db->query("SELECT b.blog_id, b.blog_cat_id, bc.title AS blog_category, b.title, b.slug, b.image_alt_tag, b.description, b.image FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_deleted = 'N' AND bc.is_deleted = 'N' AND b.published_date <= '".date('Y-m-d')."' ORDER BY b.blog_id DESC")->result_array();
            header('Content-Type: application/json');
            die(json_encode(array('result'=>'true','message'=>'','data'=>$data)));
        } else {
            header("Content-Type:application/json");
			die(json_encode(array('result'=>'false','message'=>'Wrong Blogs')));
        }
    }
    public function detail(){
        $api_key = $this->input->get('api_key');
        $slug = $this->input->get('slug');
        if(API_KEY == $api_key) {
            $data['blog_detail'] = $this->db->query("SELECT b.*, bc.title AS blog_category FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_deleted = 'N' AND bc.is_deleted = 'N' AND b.slug = '".$slug."'")->row_array();
            header('Content-Type: application/json');
            die(json_encode(array('result'=>'true','message'=>'','data'=>$data)));
        } else {
            header("Content-Type:application/json");
			die(json_encode(array('result'=>'false','message'=>'Wrong Blog Detail')));
        }
    }
}
