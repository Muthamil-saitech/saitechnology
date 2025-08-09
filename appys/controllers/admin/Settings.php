<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Settings extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$session_data = $this->session->userdata('admin_in');
		$data['page_name'] = 'settings';
		$data['row'] = $this->db->get_where('users',array('user_id'=>$session_data->user_id))->row_array();
		$this->view('settings',$data);
	}
	public function update() {
		$session_data = $this->session->userdata('admin_in');
		$user_id = $this->input->post('user_id');
		$this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[3]|max_length[128]|callback_alpha_dash_space_only');
		$this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|min_length[10]|max_length[128]');
		$this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[5]|max_length[32]|callback_valid_password');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
			redirect(ADMIN.'/settings','refresh');
		}
		else {
			if($user_id!='') {
				$update['name'] = $this->input->post('name'); 
				$update['email'] = $this->input->post('email'); 
				if($this->input->post('password')!='') $update['password'] = encode($this->input->post('password')); 
				$update_data = $this->security->xss_clean($update);
				
				$check = $this->db->query("SELECT user_id FROM users WHERE user_id != ".$user_id." AND email = '".$update['email']."' LIMIT 1")->num_rows();
				if($check > 0) {
					$this->session->set_flashdata('posted',$_POST);
					$this->session->set_flashdata('error','Email Already Exists!');
					
				} else {
					$this->db->where('user_id', $user_id);
					$this->db->update('users', $update_data);
					$this->sess_admin_data('users',$session_data->user_id,'user_id');
					$this->session->set_flashdata('success', 'Details Updated');
				}
			} else {
				$this->session->set_flashdata('posted',$_POST);
				$this->session->set_flashdata('error','Try Again');
			}
			redirect(ADMIN . '/settings', 'refresh');
		}
	}
	public function sess_admin_data($tablename,$id=false,$columnname=false) {  
		$this->db->select('*');
		$this->db->from($tablename);
		$this->db->where($columnname, $id);
		$this->db->limit(1);
		$query = $this->db->get();
		if($query->num_rows() > 0) { 
			$sess_row = $query->row();
			$this->session->set_userdata('admin_in', $sess_row);
			return true;
		}
	}
}