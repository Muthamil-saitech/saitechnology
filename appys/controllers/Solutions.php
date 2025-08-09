<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Solutions extends Web_Controller {
	public function ecommerce_solutions_web_mobile_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'ecommerce_solutions_web_mobile_company';
			$this->view('ecommerce-solutions-web-mobile-company',$data);
		}
	}
	public function hr_operations_apps_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'hr_operations_apps_development_company';
			$this->view('hr-operations-apps-development-company',$data);
		}
	}
	public function power_plant_management_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'power_plant_management_development_company';
			$this->view('power-plant-management-development-company',$data);
		}
	}
	public function real_estate_operations_management_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'real_estate_operations_management_development_company';
			$this->view('real-estate-operations-management-development-company',$data);
		}
	}
	public function alumni_operations_management_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'alumni_operations_management_development_company';
			$this->view('alumni-operations-management-development-company',$data);
		}
	}
	public function opticals_inventory_management_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'opticals_inventory_management_development_company';
			$this->view('opticals-inventory-management-development-company',$data);
		}
	}
	public function custom_crm_product_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'custom_crm_product_development_company';
			$this->view('custom-crm-product-development-company',$data);
		}
	}
	public function weaving_solutions_product_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'weaving_solutions_product_development_company';
			$this->view('weaving-solutions-product-development-company',$data);
		}
	}
	public function taxi_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'taxi_app_development_company';
			$this->view('taxi-app-development-company',$data);
		}
	}
	public function food_delivery_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'food_delivery_app_development_company';
			$this->view('food-delivery-app-development-company',$data);
		}
	}
	public function laundry_operations_app_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'laundry_operations_app_development_company';
			$this->view('laundry-operations-app-development-company',$data);
		}
	}
	public function healthcare_operations_management_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'healthcare_operations_management_development_company';
			$this->view('healthcare-operations-management-development-company',$data);
		}
	}
	public function fintech_product_solutions_development_company() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'fintech_product_solutions_development_company';
			$this->view('fintech-product-solutions-development-company',$data);
		}
	}
	public function ai_powered_video_analytics_security_solutions_for_business() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        } else {
			$data['page'] = 'ai_powered_video_analytics_security_solutions_for_business';
			$this->view('ai-powered-video-analytics-security-solutions-for-business',$data);
		}
	}
	public function request_project() {
		//print_a($_POST,1);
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
			//print_a($data,1);
			$inserted = $this->db->insert('solution_enquiries', $data);
			if($inserted) {
				$email = TO_EMAIL;
				$subject = 'New Enquiry from Solution - '.$insert['page_name'];
				$message = 'New Enquiry from Solution - '.$insert['page_name'];
				$message .= '<p>Details are :</p>';
				$message .= '<p>Name: '.$insert['first_name'].'</p>';
				$message .= '<p>Email: '.$insert['email'].'</p>';
				$message .= '<p>Mobile No: '.$insert['phone'].'</p>';
				$message .= '<p>Solution: '.$insert['page_name'].'</p>';
				$message .= '<p>Project Description: '.$insert['message'].'</p>';
				$data['name'] = 'Admin';
				$data['message'] = $message;
				$body = $this->load->view('email_templates/misc_template',$data,TRUE);
				$this->session->set_flashdata('success','Thanks for your inquiry! Our representative will contact you within 12 hours.');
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
		redirect('solutions/'.create_slug($insert['page_name']).$form_id,'refresh');
	}
}