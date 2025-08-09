<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Contact extends Web_Controller {
	public function index() {
		$queryString = $this->input->get(null, true);
        if (!empty($queryString)) {
            redirect('not_found');
        }
		$data['page'] = 'contact';
		$this->view('contact',$data);
	}
	public function submit_enquiries() {
		//print_a($_POST,1);
		$this->form_validation->set_rules('first_name', 'First Name', 'trim|required|callback_alpha_dash_space_only|min_length[3]|max_length[126]');
		$this->form_validation->set_rules('last_name', 'Last Name', 'trim|callback_alpha_dash_space_only|min_length[3]|max_length[126]');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|min_length[10]|max_length[126]');
		$this->form_validation->set_rules('phone', 'Phone', 'trim|required|min_length[10]|max_length[16]|callback_valid_phone');
		$this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[5]|max_length[300]|callback_alpha_dash_space_for_title');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
			redirect('contact#contact-us-form','refresh');
		}
		else { 
			$insert['first_name'] = $this->input->post('first_name');
			$insert['last_name'] = $this->input->post('last_name');
			$insert['email'] = $this->input->post('email');
			$insert['phone'] = $this->input->post('phone');
			$insert['message'] = $this->input->post('message');
			$insert['created_time'] = date('Y-m-d H:i:s');
			
			$data = $this->security->xss_clean($insert);
			//print_a($data,1);
			$inserted = $this->db->insert('contact_enquiries', $data);
			if($inserted) {
				$email = TO_EMAIL;
				$subject = 'New Enquiry';
				$message = 'New Enquiry';
				$message .= '<p>Details are :</p>';
				$message .= '<p>Name: '.$insert['first_name'].' '.$insert['last_name'].'</p>';
				$message .= '<p>Email: '.$insert['email'].'</p>';
				$message .= '<p>Phone No: '.$insert['phone'].'</p>';
				$message .= '<p>Enquiry: '.$insert['message'].'</p>';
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
			redirect('contact#contact-us-form','refresh');
		}
		
	}
}