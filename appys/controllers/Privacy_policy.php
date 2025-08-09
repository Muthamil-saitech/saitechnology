<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Privacy_policy extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'privacy-policy';
		$this->view('privacy-policy',$data);
	}
}