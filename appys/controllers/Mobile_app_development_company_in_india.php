<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mobile_app_development_company_in_india extends Web_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'mobile_app_development_company_in_india';
		$this->view('mobile-app-development-company-in-india',$data);
	}
	public function submit_enquires() {
		//print_a($_POST,1);
		$form_id = $this->input->post('form_id');
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required|callback_alpha_dash_space_only|min_length[3]|max_length[126]');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|min_length[10]|max_length[126]');
		$this->form_validation->set_rules('phone', 'Mobile No', 'trim|required|min_length[10]|max_length[16]|callback_valid_phone');
		$this->form_validation->set_rules('country_name', 'Country', 'trim|required|callback_alpha_dash_space_only|min_length[2]|max_length[126]');
		$this->form_validation->set_rules('message', 'Requirements', 'trim|required|min_length[5]|max_length[300]|callback_alpha_dash_space_for_title');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted_'.$form_id,$_POST);
			$this->session->set_flashdata('error',validation_errors());
		} else { 
			$insert['first_name'] = $this->input->post('first_name');
			$insert['email'] = $this->input->post('email');
			$insert['phone'] = $this->input->post('phone');
			$insert['country_name'] = $this->input->post('country_name');
			$insert['message'] = $this->input->post('message');
			$insert['created_time'] = date('Y-m-d H:i:s');
			$data = $this->security->xss_clean($insert);
			$inserted = $this->db->insert('mobile_app_india_enquiries', $data);
			if($inserted) {
				$email = TO_EMAIL;
				$subject = 'New Enquiry from Mobile App Development';
				$message = 'New Enquiry from Mobile App Development';
				$message .= '<p>Details are :</p>';
				$message .= '<p>Name: '.$insert['first_name'].'</p>';
				$message .= '<p>Email: '.$insert['email'].'</p>';
				$message .= '<p>Mobile No: '.$insert['phone'].'</p>';
				$message .= '<p>Country: '.$insert['country_name'].'</p>';
				$message .= '<p>Requirements: '.$insert['message'].'</p>';
				$data['name'] = 'Admin';
				$data['message'] = $message;
				$body = $this->load->view('email_templates/misc_template',$data,TRUE);
				if($this->email($email,$subject,$body) != true) {
					$this->session->set_flashdata('success','Your requirements has been recorded!');
				} else {
					$this->session->set_flashdata('success','Your requirements was sent successfully.'); 
				}	
			} else {
				$this->session->set_flashdata('error','Something Went Wrong!');
			}
		}
		$this->session->set_flashdata('form_id',$form_id);
		redirect('mobile-app-development-company-in-india'.$form_id,'refresh');
	}
}