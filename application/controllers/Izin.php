<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Izin extends CI_Controller {
	public function index(){
		$query = $this->model_utama->view_where('mod_alamat',array('id_alamat' => 1));
		$data['iden'] = $this->model_utama->view_where('identitas',array('id_identitas' => 1))->row_array();
		$row = $query->row_array();
		$data['title'] = 'Permohonan Izin';
		$data['description'] = 'Permohonan Izin';
		$data['keywords'] = 'Permohonan Izin';
		$data['rows'] = $row;
		$get_prov = $this->db->select('*')->from('wilayah_provinsi')->get();
   		$data['provinsi'] = $get_prov->result();

		$this->load->helper('captcha');
		$vals = array(
            'img_path'	 => './captcha/',
            'img_url'	 => base_url().'captcha/',
            'font_path' => './asset/Tahoma.ttf',
            'font_size'     => 17,
            'img_width'	 => '150',
            'img_height' => 45,
            'border' => 0, 
            'word_length'   => 5,
            'expiration' => 7200
        );

        $cap = create_captcha($vals);
        $data['image'] = $cap['image'];
        $this->session->set_userdata('mycaptcha', $cap['word']);
		$this->template->load(template().'/template',template().'/izin',$data);
	}



	function add_ajax_kab($id_prov)
	{
    	$query = $this->db->get_where('wilayah_kabupaten',array('provinsi_id'=>$id_prov));
    	$data = "<option value=''>- Select Kabupaten -</option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}
  
	function add_ajax_kec($id_kab)
	{
    	$query = $this->db->get_where('wilayah_kecamatan',array('kabupaten_id'=>$id_kab));
    	$data = "<option value=''> - Pilih Kecamatan - </option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}
  
	function add_ajax_des($id_kec)
	{
    	$query = $this->db->get_where('wilayah_desa',array('kecamatan_id'=>$id_kec));
    	$data = "<option value=''> - Pilih Desa - </option>";
    	foreach ($query->result() as $value) {
        	$data .= "<option value='".$value->id."'>".$value->nama."</option>";
    	}
    	echo $data;
	}

	function tracking(){
		$this->template->load(template().'/template',template().'/tracking',$data);

	}

	function hasil(){
		$data['kiriman'] = $this->input->post('kode');
					$data['title'] = "Hasil Pencarian ";

		$this->template->load(template().'/template',template().'/hasil_tracking',$data);

	}

	function kirimmm(){
		if (isset($_POST['submit'])){
				
 $kode = $this->input->post('acak');
				$data = array('permohonan'=>$this->input->post('permohonan'),
	                            'ktp'=>$this->input->post('a'),
	                            'nama'=>$this->input->post('b'),
	                            'pekerjaan'=>$this->input->post('c'),
	                            'alamat'=>$this->input->post('d'),
	                            'provinsi'=>$this->input->post('e'),
	                            'kabupaten'=>$this->input->post('f'),
	                            'kecamatan'=>$this->input->post('g'),
	                            'desa'=>$this->input->post('h'),
	                            'hp'=>$this->input->post('i'),
	                            'kode'=>$this->input->post('acak'),
	                            'status'=>"On Progress",
	                            'tanggal'=>date('Y-m-d'),
	                            'jam'=>date('H:i:s'));
				$this->model_utama->insert('permohonan',$data);

				echo $this->session->set_flashdata('message', '<span class="flat-input"><div class="alert alert-success"><center>Data Permohonan Izin sudah terkirim, Secepat nya kami akan memvalidasi data anda dan data anda Untuk melakukan tracking status permohonan anda silahankan masukan kode ini  <b>'.$kode.'</b> ke halaman tracking </center></div></span>');
			redirect('izin');
		}
	}
}
