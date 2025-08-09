<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Email_templates extends Web_Controller {
	public function __construct() {
		parent::__construct();
	}
	public function template() {
		$data['name'] = 'Admin';
		$data['message'] = 'Your form was submitted';
		$this->load->view('email_templates/misc_template',$data);
	}
	public function donation_receipt() {
		$this->load->view('email_templates/donation_receipt');
	}
}