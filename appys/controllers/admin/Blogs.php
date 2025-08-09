<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Blogs extends Admin_Controller {
	public function __construct() {
        parent::__construct();
	}
	public function index() {
		$data['page_name'] = 'blogs';
		$data['blog_categories'] = $this->db->query("SELECT blog_cat_id, title FROM blog_categories WHERE is_deleted = 'N' ORDER BY title")->result_array();
		$this->view('blogs',$data);
	}
	public function load_data() {
		$params = $columns = $totalRecords = $tab_data = array();
		$params = $_REQUEST;
		$where = $sqlTot = $sqlRec = ""; $where_psearch = '';
		
		$blog_cat_id = $this->input->post('blog_cat_id');
		$published_date = $this->input->post('published_date');
		$order = $this->input->post('order[0][column]');
		$dir = $this->input->post('order[0][dir]');
		$column = $this->input->post('columns['.$order.'][name]');
	
		if($blog_cat_id!='') $where .= " AND b.blog_cat_id = '".($blog_cat_id)."'";
		if($published_date!='') $where .= " AND b.published_date = '".date_ymd($published_date)."'";
		if(!empty($params['search']['value'])) { 
			$where .=" AND (b.title LIKE '%".$params['search']['value']."%' OR b.image_alt_tag LIKE '%".$params['search']['value']."%' OR bc.title LIKE '%".$params['search']['value']."%' OR b.description LIKE '%".$params['search']['value']."%')";
		}
		$sql = "SELECT b.blog_id, b.title, b.image_alt_tag, b.image, b.published_date, b.is_latest, bc.title AS blog_category FROM blogs b LEFT JOIN blog_categories bc ON b.blog_cat_id = bc.blog_cat_id WHERE b.is_deleted = 'N' AND bc.is_deleted = 'N'";
		$sqlTot .= $sql;
		$sqlRec .= $sql;
		if(isset($where) && $where != '') {
			$sqlTot .= $where;
			$sqlRec .= $where;
		}
		if($params['length']!=-1)
			$sqlRec .=  " ORDER BY b.blog_id DESC LIMIT ".$params['start']." ,".$params['length']." ";
		else
			$sqlRec .=  " ORDER BY b.blog_id DESC";
		
		$total_blogs = $this->db->query($sql)->num_rows();
		$queryTot = $this->db->query($sqlTot);
		$totalRecords = $queryTot->num_rows();
		$queryRecords = $this->db->query($sqlRec)->result_array();
		$i=1;
		if($queryRecords) { foreach($queryRecords as $k => $data) {
			$row[0] = $i++.')';
			$row[1] = date_dmy($data['published_date']);
			$row[2] = word_wrap($data['title'],40);
			$row[3] = $data['blog_category'];
			$row[4] = word_wrap($data['image_alt_tag'],40);
			$row[5] = '<img src="'.base_url('uploads/blogs/'.$data['image']).'" class="img-fluid">';
			$row[6] = '<input type="checkbox" value="Y" class="form-check" id="is_latest_'.$data['blog_id'].'" onclick="update_latest_status(this.value, '.$data['blog_id'].')" />';
			if($data['is_latest'] == 'Y') {
				$row[6] = '<input type="checkbox" value="N" class="form-check" id="is_latest_'.$data['blog_id'].'" checked onclick="update_latest_status(this.value, '.$data['blog_id'].')"/>';
			}
			$row[6] .= '<div id="latest_msg_'.$data['blog_id'].'"></div>';
			$row[7] = '<a class="btn btn-success" href="'.site_url(ADMIN.'/blogs/add_blog/').$data['blog_id'].'"><i class="mdi mdi-pencil"></i></a> &nbsp;&nbsp;<button type="button" class="btn btn-danger" onclick="delete_data('.$data['blog_id'].');"><i class="mdi mdi-delete"></i></button>';
			$tab_data[] = $row;
		} }
		$json_data = array(
			"draw"            => intval($params['draw']),   
			"recordsTotal"    => intval($totalRecords ),  
			"recordsFiltered" => intval($totalRecords),
			"data"            => $tab_data,
			"total_blogs"     => $total_blogs
		);
		echo json_encode($json_data);
	}
	
	public function add_blog($blog_id = false) {
		if($blog_id != false) { 
			$data['row'] = $this->db->get_where('blogs', array('blog_id' => $blog_id, 'is_deleted' => 'N'))->row_array();
			$data['page_name'] = 'edit_blog';			
		} else {
			$data['page_name'] = 'add_blog';
		}
		$data['blog_categories'] = $this->db->query("SELECT blog_cat_id, title FROM blog_categories WHERE is_deleted = 'N' ORDER BY title")->result_array();
		$this->view('add_blog',$data);
	}
	
	public function add() {
		//print_a($_POST,1);
		$blog_id = $this->input->post('blog_id');
		$old_image = $this->input->post('old_image');
		$this->form_validation->set_rules('title', 'Title', 'trim|required|min_length[3]|max_length[128]|callback_alpha_dash_space_for_title');
		$this->form_validation->set_rules('blog_cat_id', 'Blog Category', 'trim|required');
		$this->form_validation->set_rules('image_alt_tag', 'Image Alt Tag', 'trim|required|max_length[128]|callback_alpha_dash_space');
		$this->form_validation->set_rules('description', 'Description', 'trim|required');
		$this->form_validation->set_rules('published_date', 'Publish Date', 'trim|required');
		if ($this->form_validation->run() == false) {
			$this->session->set_flashdata('posted',$_POST);
			$this->session->set_flashdata('error',validation_errors());
			redirect(ADMIN.'/blogs/add_blog/'. $blog_id,'refresh');
		}
		else {			
			$insert['title'] = $this->input->post('title');
			$insert['blog_cat_id'] = $this->input->post('blog_cat_id');
			$insert['slug'] = create_slug($insert['title']);
			$insert['image_alt_tag'] = $this->input->post('image_alt_tag');
			$insert['description'] = $this->input->post('description');
			$insert['published_date'] = date_ymd($this->input->post('published_date'));
			
			//$check_sql = "SELECT blog_id FROM blogs WHERE blog_cat_id = ".$insert['blog_cat_id']." AND title = '".$insert['title']."'";
			$check_sql = "SELECT blog_id FROM blogs WHERE title = '".$insert['title']."'";
			if($blog_id  != '') { 
				$check_sql .= " AND blog_id != ".$blog_id;
			}
			$check_sql .= " AND is_deleted = 'N' LIMIT 1";
			
			$check = $this->db->query($check_sql)->num_rows();
			if($check > 0) {
				$this->session->set_flashdata('posted',$_POST);
				$this->session->set_flashdata('error',' Blog Already exists!');
				redirect(ADMIN.'/blogs/add_blog/'. $blog_id,'refresh');
			} else  {
		
				$insert_data = $this->security->xss_clean($insert);
				
				if(!empty($_FILES['image']['name'])) {
					$folderPath = dirname($_SERVER["SCRIPT_FILENAME"])."/uploads/blogs/";
					if(!is_dir($folderPath)) mkdir($folderPath, 0777, TRUE);
					$config['upload_path']          = $folderPath;
					$config['allowed_types']        = 'jpg|png|jpeg|JPEG|JPG|PNG';
					$config['max_size']             = "2048";
					$config['encrypt_name'] 		= TRUE;
					$this->load->library('upload', $config);
					if(!$this->upload->do_upload('image')) {
						$this->session->set_flashdata('posted',$_POST);
						$this->session->set_flashdata('error', $this->upload->display_errors());
						redirect(ADMIN.'/blogs/add_blog/'. $blog_id,'refresh');
					}
					else {
						$image = $this->upload->data();
						$image_name = $image['file_name'];
						$insert_data['image'] = $image_name;
						if($image_name!='') @unlink('uploads/blogs/'.$old_image);
					}
				}
				
				if($blog_id  != '') {
					$insert_data['updated_time'] = date('Y-m-d H:i:s');
					$this->db->where('blog_id', $blog_id);
					$this->db->update('blogs', $insert_data);
					$this->session->set_flashdata('success','Updated Successfully!');
				} else {
					$insert_data['created_time'] = date('Y-m-d H:i:s');
					$this->db->insert('blogs', $insert_data);
					$this->session->set_flashdata('success','Added Successfully!');
				}
				redirect(ADMIN.'/blogs','refresh');
			}
		}
	}
	public function delete_data($blog_id = false){
		if($blog_id != false) {
			/* $image = $this->db->query("SELECT image FROM blogs WHERE blog_id = ".$blog_id)->row('image');
			if($image != '') {
				 @unlink('uploads/blogs/'.$image);
			} */
			$update['is_deleted'] = 'Y';
			$this->db->where('blog_id', $blog_id);
			$this->db->update('blogs', $update);
			$this->session->set_flashdata('success','Deleted Successfully!');
		} else {
			$this->session->set_flashdata('error','Try Again');
		}
		redirect(ADMIN.'/blogs','refresh');
	}
	public function update_latest_status() {
		$blog_id = $this->input->post('blog_id');
		$update['is_latest'] = $this->input->post('is_latest');
		$update['latest_updated_time'] = date('Y-m-d H:i:s');
		$html = '';
		if($blog_id != '') {
			$this->db->where('blog_id',$blog_id);
			$result = $this->db->update('blogs',$update);
			if($result) {
				if($update['is_latest'] == 'N'){ $html .= 'Y'; } else { $html .= 'N'; }
			} 
		}
		echo $html;
	}
}