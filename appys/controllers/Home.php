<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'home';
		$data['blogs'] = $this->db->query("SELECT b.slug, b.title, b.image_alt_tag, b.image, b.description, bc.title AS blog_category FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_latest = 'Y' AND b.is_deleted = 'N' AND bc.is_deleted = 'N' AND b.published_date <= '".date('Y-m-d')."' ORDER BY b.latest_updated_time DESC LIMIT 3")->result_array();
		$this->view('home',$data);
	}
}