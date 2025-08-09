<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Dashboard extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'dashboard';
		
		$data['total_contact_enquiries'] = $this->db->query("SELECT IFNULL(COUNT(id),0) AS total_contact_enquiries FROM contact_enquiries")->row('total_contact_enquiries');
		$data['total_service_enquiries'] = $this->db->query("SELECT IFNULL(COUNT(ser_id),0) AS total_service_enquiries FROM service_enquiries")->row('total_service_enquiries');
		$data['total_solution_enquiries'] = $this->db->query("SELECT IFNULL(COUNT(sol_id),0) AS total_solution_enquiries FROM solution_enquiries")->row('total_solution_enquiries');
		
		$this->view('home',$data);
	}
}