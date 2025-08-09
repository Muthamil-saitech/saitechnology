<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Terms_and_conditions extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'terms-and-conditions';
		$this->view('terms-and-conditions',$data);
	}
}