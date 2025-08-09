<?php 
class Common_Controller extends CI_Controller {
	public function __construct() {
        parent::__construct();
		date_default_timezone_set("Asia/Kolkata");
		$this->load->helper(array('url', 'file', 'form','formatting','security'));
		$this->load->library(array('form_validation'));
	}
	public function num_check($fullname) {
		if(preg_match("/^([\.\s-0-9])+$/i", $fullname)) return true; else return false;
	}
	public function numeric_dash_space($fullname) {
		if (! preg_match("/^([\.\s-0-9_-])+$/i", $fullname)) {
			$this->form_validation->set_message('numeric_dash_space', 'The %s field Should Contain Numbers and . White spaces');
			return FALSE;
		} else {
			return TRUE;
		}
	}
	/* public function valid_phone($phone) {
		if (! preg_match("/^(\+?\d+)(?:\s?\d+)?$/", $phone)) { 
		// if (! preg_match("/^[0-9+ ]+$/", $phone)) { 
			$this->form_validation->set_message('valid_phone', 'Invalid %s.');
			return FALSE;
		} else {
			return TRUE;
		}
	} */
	public function valid_phone($phone) {
		if (! preg_match("/^\+?[1-9]\d{1,16}$/", $phone)) {
			$this->form_validation->set_message('valid_phone', 'The %s field must contain a valid phone number.');
			return FALSE;
		}
		if (preg_match('/^(.)\1*$/', $phone)) {
			$this->form_validation->set_message('valid_phone', 'The %s field contains an invalid phone number.');
			return FALSE;
		}
		return TRUE;
	}
	public function valid_password($password = '') {
		$password = trim($password);
		$regex_lowercase = '/[a-z]/';
		$regex_uppercase = '/[A-Z]/';
		$regex_number = '/[0-9]/';
		$regex_special = '/[!@#$%^&*()\-_=+{};:,<.>ยง~]/';
		if (empty($password)) {
			$this->form_validation->set_message('valid_password', 'The {field} field is required.');
			return FALSE;
		}
		if (preg_match_all($regex_lowercase, $password) < 1) {
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one lowercase letter.');
			return FALSE;
		}
		/* if (preg_match_all($regex_number, $password) < 1) {
			$this->form_validation->set_message('valid_password', 'The {field} field must have at least one number.');
			return FALSE;
		} */
		if (preg_match_all($regex_uppercase, $password) < 1) {
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least one uppercase letter.');
			return FALSE;
		}
		if (preg_match_all($regex_special, $password) < 1) {
			$this->form_validation->set_message('valid_password', 'The {field} field must have at least one special character.' . ' ' . htmlentities('!@#$%^&*()\-_=+{};:,<.>ยง~'));
			return FALSE;
		}
		if (strlen($password) < 5) {
			$this->form_validation->set_message('valid_password', 'The {field} field must be at least 5 characters in length.');
			return FALSE;
		}
		if (strlen($password) > 32) {
			$this->form_validation->set_message('valid_password', 'The {field} field cannot exceed 32 characters in length.');
			return FALSE;
		}
		return TRUE;
	}
	public function alpha_dash_space($fullname) {
		if(! preg_match('/^[a-zA-Z0-9,-_.@# ]*$/', $fullname)) {			
			$this->form_validation->set_message('alpha_dash_space', 'The %s field should contain alphabetical characters, numbers & white spaces');
			return FALSE;
		} else {
			return TRUE;
		}
	}
	/* public function alpha_dash_space_for_title($fullname) {
		if(! preg_match('/^[\sa-zA-Z0-9,-_.@#:! ]*$/', $fullname)) {			
			$this->form_validation->set_message('alpha_dash_space_for_title', 'The %s field Should Contain Alphabets, Numbers, Special Characters (,-_.@:!) & White spaces');
			return FALSE;
		} else {
			return TRUE;
		}
	} */
	public function alpha_dash_space_for_title($fullname) {
		$sanitized_input = strip_tags($fullname);
		if (! preg_match('/^[\sa-zA-Z0-9,-_.@#:! ]*$/', $sanitized_input)) {
			$this->form_validation->set_message('alpha_dash_space_for_title', 'The %s field Should Contain Alphabets, Numbers, Special Characters (,-_.@:!) & White spaces, but no HTML tags.');
			return FALSE;
		}
		if ($fullname !== $sanitized_input) {
			$this->form_validation->set_message('alpha_dash_space_for_title', 'The %s field must not contain HTML tags.');
			return FALSE;
		}
		return TRUE;
	}
	public function alpha_check($fullname) {
		if(preg_match('/^[a-zA-Z,-_.@# ]+$/', $fullname)) return true; else return false;
	}
	public function alpha_dash_check($fullname) {
		if(preg_match('/^[a-zA-Z,-_.@# ]*$/', $fullname)) return true; else return false;
	}
	/* For alphabets */
	public function alpha_dash_space_only($fullname) {
		if(! preg_match('/^[a-zA-Z ]*$/', $fullname)) {			
			$this->form_validation->set_message('alpha_dash_space_only', 'The %s field should contain alphabetical characters and white spaces');
			return FALSE;
		} else {
			return TRUE;
		}
	}
	public function email($email, $subject, $message, $attched_file = false ,$cc=false) {
		$this->load->library('email');
		//if($_SERVER['HTTP_HOST']=='localhost')
		{
			$config['protocol'] = 'smtp';
			$config['smtp_host'] = 'ssl://smtp.gmail.com';
			$config['smtp_port'] =  '465';
			$config['smtp_user'] = SMTP_USER; 
			$config['smtp_pass'] = SMTP_PASS; 
			$config['mailtype']  = 'html';
			$config['charset']   = 'utf-8';
			$config['wordwrap']  = TRUE;
			$this->email->initialize($config);
		}
		if($attched_file!=false) $this->email->attach($attched_file);
		$this->email->set_mailtype("html"); 
		$this->email->set_newline("\r\n");
		$this->email->from(SMTP_USER,WEBSITE_NAME);
		$this->email->to($email);
		if($cc!=false && $cc!='') $this->email->cc($cc);
		$this->email->subject($subject);
		$this->email->message($message);
		if($this->email->send()) { return true; } else { return $this->email->print_debugger(); }
	}
}

class Web_Controller extends Common_Controller {   
    public function view($view, $vars = array()) {
		$this->load->view('header',$vars);
		$this->load->view($view,$vars);
		$this->load->view('footer',$vars);
    } 
}
class Admin_Controller extends Common_Controller { 
    public function view($view, $vars = array()) {
		if(!$this->session->userdata('admin_in')) redirect(ADMIN,'refresh');
		$sessionData = $this->session->userdata('admin_in');
		$vars['session_data'] = $sessionData;
		$this->load->view(ADMIN.'/top',$vars);
		$this->load->view(ADMIN.'/topbar',$vars);
		$this->load->view(ADMIN.'/sidebar',$vars);
		$this->load->view(ADMIN.'/'.$view, $vars);
		$this->load->view(ADMIN.'/footer',$vars);
	}
}