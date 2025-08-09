<?php defined('BASEPATH') OR exit('No direct script access allowed');
class About extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'about';
		$this->view('about',$data);
	}
}