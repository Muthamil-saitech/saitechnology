<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Seo_content extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'seo_content';
		$this->view('seo_content',$data);
	}
	public function load_data() {
		$params = $columns = $totalRecords = $tab_data = array();
		$params = $_REQUEST;
		$where = $sqlTot = $sqlRec = ""; $where_psearch = '';
		
		$order = $this->input->post('order[0][column]');
		$dir = $this->input->post('order[0][dir]');
		$column = $this->input->post('columns['.$order.'][name]');
	
		if(!empty($params['search']['value'])) { 
			$where .=" AND (page_name LIKE '%".$params['search']['value']."%' OR page_link LIKE '%".$params['search']['value']."%' OR meta_title LIKE '%".$params['search']['value']."%' OR meta_keywords LIKE '%".$params['search']['value']."%' OR meta_description LIKE '%".$params['search']['value']."%')";
		}
		$sql = "SELECT * FROM seo_content WHERE id != ' '";
		$sqlTot .= $sql;
		$sqlRec .= $sql;
		
		if(isset($where) && $where != '') {
			$sqlTot .= $where;
			$sqlRec .= $where;
		}
		if($params['length']!=-1)
			$sqlRec .=  " ORDER BY id ASC LIMIT ".$params['start']." ,".$params['length']." ";
		else
			$sqlRec .=  " ORDER BY id ASC";
		$total_seo_content = $this->db->query($sql)->num_rows();
		$queryTot = $this->db->query($sqlTot);
		$totalRecords = $queryTot->num_rows();
		$queryRecords = $this->db->query($sqlRec)->result_array();
		$i=1;
		if($queryRecords) { foreach($queryRecords as $k => $data) {
			$row[0] = $i++.')';
			$row[1] = $data['page_name'];
			$row[2] = word_wrap($data['meta_title'],40);
			if(strlen($data['meta_description']) > 180) { 
				$row[3] = word_wrap(substr($data['meta_description'], 0, 180).'...',60); 
			} else { 
				$row[3] = word_wrap($data['meta_description'],60);
			}
			//$row[4] = word_wrap($data['meta_keywords'],40);
			$row[4] = '<a class="btn btn-success" href="'.site_url(ADMIN.'/seo_content/edit_seo/').$data['id'].'"><i class="mdi mdi-pencil"></i></a>';
			$tab_data[] = $row;
		} }
		$json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($totalRecords ),  
			"recordsFiltered" => intval($totalRecords),
			"total_seo_content" => intval($total_seo_content),
			"data"            => $tab_data
		);
		echo json_encode($json_data);
	}
	
	public function edit_seo($id=false) {
		if($id != false) { 
			$data['page_name'] = 'edit_seo';
			$data['row'] = $this->db->get_where('seo_content', array('id' => $id))->row_array();			
		} else {
			$data['page_name'] = 'a';
		}
		$this->view('edit_seo',$data);
	}
	
	public function edit() {
		//print_a($_POST,1);
		$id = $this->input->post('id');
		$this->form_validation->set_rules('page_name', 'page_name', 'trim|required|alpha_numeric_spaces');
		$this->form_validation->set_rules('meta_title', 'Meta Title', 'trim|required');
		$this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|required');
		$this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'trim|callback_alpha_dash_space_only');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
			redirect(ADMIN.'/seo_content/edit_seo/'. $id,'refresh');
		}
		else { 
			$update['page_name'] = $this->input->post('page_name');
			$update['page_link'] = create_slug($update['page_name']);
			$update['page'] = strtolower(str_replace(' ','_',$update['page_name']));
			$update['meta_title'] = $this->input->post('meta_title');
			$update['meta_description'] = $this->input->post('meta_description');
			$update['meta_keywords'] = $this->input->post('meta_keywords');
			$update['updated_time'] = date('Y-m-d H:i:s');
			
			$check_sql = "SELECT id FROM seo_content WHERE page_name = '".$update['page_name']."'";
			if($id  != '') { 
				$check_sql .= " AND id != ".$id;
			}
			$check_sql .= " AND is_deleted = 'N' LIMIT 1";
	
			$check = $this->db->query($check_sql)->num_rows();
			if($check > 0) {
				$this->session->set_flashdata('posted',$_POST);
				$this->session->set_flashdata('error',' Page Name Already exists!');
				redirect(ADMIN.'/seo_content/edit_seo/'. $id,'refresh');
			} else  {
				$update_data = $this->security->xss_clean($update);
				if($id != false) {
					$this->db->where('id', $id);
					$this->db->update('seo_content', $update_data);
					$this->session->set_flashdata('success','Updated Successfully!');
				}else {
					$this->db->insert('seo_content', $update_data);
					$this->session->set_flashdata('success','Added Successfully!');
				}	
				redirect(ADMIN.'/seo_content','refresh');
			}
		}
	}
	
	/* Following are not in use 
	public function add_seo() {
		$data['page_name'] = 'add_page';
		$this->view('add_seo',$data);
	}
	
	public function add() {
		//print_a($_POST,1);
		$this->form_validation->set_rules('page', 'Page Name', 'trim|required|max_length[64]|alpha_dash|is_unique[seo_content.page]');
		$this->form_validation->set_rules('meta_title', 'Meta Title', 'trim|required');
		$this->form_validation->set_rules('meta_description', 'Meta Description', 'trim|required');
		$this->form_validation->set_rules('meta_keywords', 'Meta Keywords', 'trim|callback_alpha_dash_space');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
			redirect(ADMIN.'/seo_content/add_seo','refresh');
		}
		else { 
			$insert['page'] = strtolower($this->input->post('page'));
			$insert['page_name'] = ucwords(str_replace('_',' ',$insert['page']));
			$insert['page_link'] = create_slug($insert['page_name']);
			$insert['meta_title'] = $this->input->post('meta_title');
			$insert['meta_description'] = $this->input->post('meta_description');
			$insert['meta_keywords'] = $this->input->post('meta_keywords');
			$insert['updated_time'] = date('Y-m-d H:i:s');
			
			$insert_data = $this->security->xss_clean($insert);
			$this->db->insert('seo_content', $insert_data);
			
			$this->session->set_flashdata('success','Added Successfully!');
			redirect(ADMIN.'/seo_content','refresh');
		}
	} */
}