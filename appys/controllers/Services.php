<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Services extends Web_Controller {
	public function ui_ux_design_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'ui_ux_design_company';
			$this->view('ui-ux-design-company',$data);
		}
	}
	public function website_design_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'website_design_development_company';
			$this->view('website-design-development-company',$data);
		}
	}
	public function web_application_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'web_application_development_company';
			$this->view('web-application-development-company',$data);
		}
	}
	public function mobile_application_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'mobile_application_development_company';
			$this->view('mobile-application-development-company',$data);
		}
	}
	public function enterprise_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'enterprise_app_development_company';
			$this->view('enterprise-app-development-company',$data);
		}
	}
	public function iot_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'iot_app_development_company';
			$this->view('iot-app-development-company',$data);
		}
	}
	public function on_demand_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'on_demand_app_development_company';
			$this->view('on-demand-app-development-company',$data);
		}
	}
	public function web_mobile_business_consultation_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'web_mobile_business_consultation_company';
			$this->view('web-mobile-business-consultation-company',$data);
		}
	}
	public function hire_dedicated_developers() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'hire_dedicated_developers';
			$this->view('hire-dedicated-developers',$data);
		}
	}
	public function digital_marketing_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'digital_marketing_company';
			$this->view('digital-marketing-company',$data);
		}
	}
	public function managed_services_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'managed_services_company';
			$this->view('managed-services-company',$data);
		}
	}
	public function request_project() {
		// print_a($_POST,1);
		$insert['page'] = $this->input->post('page');
		$form_id = $this->input->post('form_id');
		$insert['page_name'] = ucwords(str_replace('_',' ',$insert['page']));
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required|callback_alpha_dash_space_only|min_length[3]|max_length[126]');
		$this->form_validation->set_rules('page', 'Page', 'trim');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|min_length[10]|max_length[126]');
		$this->form_validation->set_rules('phone', 'Mobile No', 'trim|required|min_length[10]|max_length[16]|callback_valid_phone');
		$this->form_validation->set_rules('country_name', 'Country', 'trim|required|callback_alpha_dash_space_only|min_length[2]|max_length[126]');
		$this->form_validation->set_rules('message', 'Project Description', 'trim|required|min_length[5]|max_length[300]|callback_alpha_dash_space_for_title');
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
			// print_a($data,1);
			$inserted = $this->db->insert('service_enquiries', $data);
			if($inserted) {
				$email = TO_EMAIL;
				$subject = 'New Enquiry from Service - '.$insert['page_name'];
				$message = 'New Enquiry from Service - '.$insert['page_name'];
				$message .= '<p>Details are :</p>';
				$message .= '<p>Name: '.$insert['first_name'].'</p>';
				$message .= '<p>Email: '.$insert['email'].'</p>';
				$message .= '<p>Mobile No: '.$insert['phone'].'</p>';
				$message .= '<p>Service: '.$insert['page_name'].'</p>';
				$message .= '<p>Project Description: '.$insert['message'].'</p>';
				$data['name'] = 'Admin';
				$data['message'] = $message;
				$body = $this->load->view('email_templates/misc_template',$data,TRUE);
				if($this->email($email,$subject,$body) != true) {
					$this->session->set_flashdata('success','Thanks for your inquiry! Our representative will contact you within 12 hours.');
				} else {
					$this->session->set_flashdata('success','Thanks for your inquiry! Our representative will contact you within 12 hours.'); 
				}
			} else {
				$this->session->set_flashdata('error','Something Went Wrong!');
			}
		}
		$this->session->set_flashdata('form_id',$form_id);
		redirect('services/'.create_slug($insert['page_name']).$form_id,'refresh');
	}
}