<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Blog_categories extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'blog_categories';
		$this->view('blog_categories',$data);
	}
	public function load_data() {
		$params = $columns = $totalRecords = $tab_data = array();
		$params = $_REQUEST;
		$where = $sqlTot = $sqlRec = ""; $where_psearch = '';
		
		$order = $this->input->post('order[0][column]');
		$dir = $this->input->post('order[0][dir]');
		$column = $this->input->post('columns['.$order.'][name]');
	
		if(!empty($params['search']['value'])) { 
			$where .=" AND (title LIKE '%".$params['search']['value']."%')";
		}
		$sql = "SELECT blog_cat_id, title FROM blog_categories WHERE is_deleted = 'N'";
		$sqlTot .= $sql;
		$sqlRec .= $sql;
		if(isset($where) && $where != '') {
			$sqlTot .= $where;
			$sqlRec .= $where;
		}
		if($params['length']!=-1)
			$sqlRec .=  " ORDER BY blog_cat_id DESC LIMIT ".$params['start']." ,".$params['length']." ";
		else
			$sqlRec .=  " ORDER BY blog_cat_id DESC";
		
		$total_blog_categories = $this->db->query($sql)->num_rows();
		$queryTot = $this->db->query($sqlTot);
		$totalRecords = $queryTot->num_rows();
		$queryRecords = $this->db->query($sqlRec)->result_array();
		$i=1;
		if($queryRecords) { foreach($queryRecords as $k => $data) {
			$title = "'".$data['title']."'";
			$row[0] = $i++.')';
			$row[1] = $data['title'];
			$row[2] = '<a class="btn btn-success text-white" onclick="edit_data('.$data['blog_cat_id'].','.$title.');"><i class="mdi mdi-pencil"></i></a>';
			$row[2] .= '&nbsp;&nbsp;<button type="button" class="btn btn-danger" onclick="delete_data('.$data['blog_cat_id'].');"><i class="mdi mdi-delete"></i></button>';
			
			$tab_data[] = $row;
		} }
		$json_data = array(
			"draw"            			=> intval($params['draw']),   
			"recordsTotal"    			=> intval($totalRecords ),  
			"recordsFiltered" 			=> intval($totalRecords),
			"data"            			=> $tab_data,
			"total_blog_categories"     => intval($total_blog_categories),
		);
		echo json_encode($json_data);
	}
	
	public function add() {
		//print_a($_POST,1);
		$blog_cat_id = $this->input->post('blog_cat_id');
		$this->form_validation->set_rules('title', 'Blog Category', 'trim|required|min_length[3]|max_length[128]|callback_alpha_dash_space');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
		}
		else {			
			$insert['title'] = $this->input->post('title');
			$insert['slug'] = create_slug($insert['title']);
			
			$check_sql = "SELECT blog_cat_id FROM blog_categories WHERE title = '".$insert['title']."'";
			if($blog_cat_id  != '') { $check_sql .= " AND blog_cat_id != ".$blog_cat_id; }
			$check_sql .= " AND is_deleted = 'N' LIMIT 1";
			$check = $this->db->query($check_sql)->num_rows();
			if($check > 0) {
				$this->session->set_flashdata('posted',$_POST);
				$this->session->set_flashdata('error','Blog Category Already exists!');
			} else  {
				$insert_data = $this->security->xss_clean($insert);
				if($blog_cat_id  != '') {
					$insert_data['updated_time'] = date('Y-m-d H:i:s');
					$this->db->where('blog_cat_id', $blog_cat_id);
					$this->db->update('blog_categories', $insert_data);
					$this->session->set_flashdata('success','Updated Successfully!');
				} else {
					$insert_data['created_time'] = date('Y-m-d H:i:s');
					$this->db->insert('blog_categories', $insert_data);
					$this->session->set_flashdata('success','Added Successfully!');
				}
			}
		}
		redirect(ADMIN.'/blog_categories','refresh');
	}
	public function delete_data($blog_cat_id = false){
		if($blog_cat_id != false) {
			$check = $this->db->select('blog_cat_id')->from('blogs')->where('blog_cat_id', $blog_cat_id)->where('is_deleted','N')->limit('1')->get()->num_rows();
			if($check > 0) { 
				$this->session->set_flashdata('error', "You can't delete! This Category has Blog(s).");
			} else {
				$update['is_deleted'] = 'Y';
				$this->db->where('blog_cat_id', $blog_cat_id);
				$this->db->update('blog_categories', $update);
				$this->session->set_flashdata('success','Deleted Successfully!');
			}
		} else {
			$this->session->set_flashdata('error','Try Again');
		}
		redirect(ADMIN.'/blog_categories','refresh');
	}
}