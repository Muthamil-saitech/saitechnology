<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Service_enquiries extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'service_enquiries';
		$this->view('service_enquiries',$data);
	}
	public function load_data() {
		$params = $columns = $totalRecords = $tab_data = array();
		$params = $_REQUEST;
		$where = $sqlTot = $sqlRec = ""; $where_psearch = '';
		
		$order = $this->input->post('order[0][column]');
		$dir = $this->input->post('order[0][dir]');
		$column = $this->input->post('columns['.$order.'][name]');
	
		if(!empty($params['search']['value'])) { 
			$where .=" AND (first_name LIKE '%".$params['search']['value']."%' OR country_name LIKE '%".$params['search']['value']."%' OR phone LIKE '%".$params['search']['value']."%' OR email LIKE '%".$params['search']['value']."%' OR message LIKE '%".$params['search']['value']."%' OR page_name LIKE '%".$params['search']['value']."%')";
		}
		$sql = "SELECT * FROM service_enquiries WHERE ser_id != ' '";
		$sqlTot .= $sql;
		$sqlRec .= $sql;
		
		if(isset($where) && $where != '') {
			$sqlTot .= $where;
			$sqlRec .= $where;
		}
		if($params['length']!=-1)
			$sqlRec .=  " ORDER BY ser_id DESC LIMIT ".$params['start']." ,".$params['length']." ";
		else
			$sqlRec .=  " ORDER BY ser_id DESC";
		$total_enquiries = $this->db->query($sql)->num_rows();
		$queryTot = $this->db->query($sqlTot);
		$totalRecords = $queryTot->num_rows();
		$queryRecords = $this->db->query($sqlRec)->result_array();
		$i=1;
		if($queryRecords) { foreach($queryRecords as $k => $data) {
			$row[0] = $i++.')';
			$row[1] = $data['page_name'];
			$row[2] = $data['first_name'];
			$row[3] = $data['email'];
			$row[4] = $data['phone'];
			$row[5] = word_wrap($data['message'],40);
			$row[6] = $data['country_name'];
			$row[7] = '<button type="button" class="btn btn-danger" onclick="delete_data('.$data['ser_id'].');"><i class="mdi mdi-delete"></i></button>';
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
	
	public function delete_data($ser_id = false){
		if($ser_id != false) {
			$this->db->where('ser_id', $ser_id);
			$this->db->delete('service_enquiries');
			$this->session->set_flashdata('success','Deleted Successfully!');
		} else {
			$this->session->set_flashdata('error','Try Again');
		}
		redirect(ADMIN.'/service_enquiries','refresh');
	}
}