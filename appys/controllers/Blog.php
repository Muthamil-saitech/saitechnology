<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Blog extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			if($this->uri->segment(2) == true && is_numeric($this->uri->segment(2)) == false) { // For Blog Detail Page
				$slug = $this->uri->segment(2);
				$blog = $this->db->query("SELECT b.*, bc.title AS blog_category FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_deleted = 'N' AND bc.is_deleted = 'N' AND b.slug = '".$slug."'")->row_array();
				$data['page'] = $blog['title'];
				$data['row'] = $blog;
				$this->view('blog-detail', $data);
			} else {
				$data['page'] = 'blog';
				$this->view('blog',$data);
			}
		}
	}
	public function load_blogs($page = 0) {
		$data['page'] = 'load_blogs';
		$this->load->library('pagination');
		$total_rows = $this->db->query("SELECT IFNULL(COUNT(blog_id), 0) AS total_rows FROM blogs WHERE is_deleted = 'N' AND published_date <= '".date('Y-m-d')."'")->row('total_rows');
		$config['base_url'] = site_url('blog/load_blogs');
		$config['total_rows'] = $total_rows;
		$config['per_page'] = 6; 
		$config['use_page_numbers'] = TRUE; 
		$config['uri_segment'] = 3;
		$config['full_tag_open'] ='<ul class="paginationn">';
		$config['full_tag_close'] ='</ul>';
		$config['num_tag_open'] ='<li class="page-item">';
		$config['num_tag_close'] ='</li>';
		$config['cur_tag_open'] ='<li class="page-item"><a href="#" class="page-link active">';
		$config['cur_tag_close'] ='</a></li>';
		$config['first_link'] = 'First';
		$config['last_link'] = 'Last';
		$config['next_link'] = '<i class="fa-solid fa-angles-right"></i>';
		$config['prev_link'] = '<i class="fa-solid fa-angles-left"></i>';
		$config['first_tag_open'] ='<li class="page-item">';
		$config['first_tag_close'] ='</li>';
		$config['last_tag_open'] ='<li class="page-item">';
		$config['last_tag_close'] ='</li>';
		$config['next_tag_open'] ='<li class="page-item">';
		$config['next_tag_close'] ='</li>';
		$config['prev_tag_open'] ='<li class="page-item">';
		$config['prev_tag_close'] ='</li>';
		$this->pagination->initialize($config);
		$data['links'] = $this->pagination->create_links();
		// $offset = ($page > 0) ? (($page - 1) * $config['per_page']) : 0;
		if($page>0){
            $offset = ($page-1)*$config['per_page'];
        }else {
            $offset = $page * $config['per_page'];
        }
		$limit = $config['per_page'];
		$data['blogs'] = $this->db->query("SELECT b.slug, b.title, b.image_alt_tag, b.image, b.description, bc.title AS blog_category FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_deleted = 'N' AND bc.is_deleted = 'N' AND b.published_date <= '" . date('Y-m-d') . "' ORDER BY b.blog_id DESC LIMIT " . $offset . ", " . $limit)->result_array();
		// echo $this->db->last_query();exit;
		// print_r($data['links']);exit;
		$this->load->view('load-blogs',$data);
    }
}