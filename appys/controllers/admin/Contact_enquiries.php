<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Contact_enquiries extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'contact_enquiries';
		$this->view('contact_enquiries',$data);
	}
	public function load_data() {
		$params = $columns = $totalRecords = $tab_data = array();
		$params = $_REQUEST;
		$where = $sqlTot = $sqlRec = ""; $where_psearch = '';
		
		$order = $this->input->post('order[0][column]');
		$dir = $this->input->post('order[0][dir]');
		$column = $this->input->post('columns['.$order.'][name]');
	
		if(!empty($params['search']['value'])) { 
			$where .=" AND (first_name LIKE '%".$params['search']['value']."%' OR last_name LIKE '%".$params['search']['value']."%' OR phone LIKE '%".$params['search']['value']."%' OR email LIKE '%".$params['search']['value']."%' OR CONCAT(TRIM(first_name),' ',TRIM(last_name)) LIKE '%".$params['search']['value']."%' OR message LIKE '%".$params['search']['value']."%')";
		}
		$sql = "SELECT * FROM contact_enquiries WHERE id != ' '";
		$sqlTot .= $sql;
		$sqlRec .= $sql;
		
		if(isset($where) && $where != '') {
			$sqlTot .= $where;
			$sqlRec .= $where;
		}
		if($params['length']!=-1)
			$sqlRec .=  " ORDER BY id DESC LIMIT ".$params['start']." ,".$params['length']." ";
		else
			$sqlRec .=  " ORDER BY id DESC";
		$total_enquiries = $this->db->query($sql)->num_rows();
		$queryTot = $this->db->query($sqlTot);
		$totalRecords = $queryTot->num_rows();
		$queryRecords = $this->db->query($sqlRec)->result_array();
		$i=1;
		if($queryRecords) { foreach($queryRecords as $k => $data) {
			$row[0] = $i++.')';
			$row[1] = $data['first_name'].' '.$data['last_name'];
			$row[2] = $data['email'];
			$row[3] = $data['phone'];
			$row[4] = word_wrap($data['message'],40);
			$row[5] = '<button type="button" class="btn btn-danger" onclick="delete_enquiry('.$data['id'].');"><i class="mdi mdi-delete"></i></button>';
			$tab_data[] = $row;
		} }
		$json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($totalRecords ),  
			"recordsFiltered" => intval($totalRecords),
			"total_enquiries" => intval($total_enquiries),
			"data"            => $tab_data
		);
		echo json_encode($json_data);
	}
	
	public function delete_enquiry($id = false){
		if($id != false) {
			$this->db->where('id', $id);
			$this->db->delete('contact_enquiries');
			$this->session->set_flashdata('success','Deleted Successfully!');
		} else {
			$this->session->set_flashdata('error','Try Again');
		}
		redirect(ADMIN.'/contact_enquiries','refresh');
	}
}