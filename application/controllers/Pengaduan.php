<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pengaduan extends CI_Controller {
	public function index(){
		$query = $this->model_utama->view_where('mod_alamat',array('id_alamat' => 1));
		$data['iden'] = $this->model_utama->view_where('identitas',array('id_identitas' => 1))->row_array();
		$row = $query->row_array();
		$data['title'] = 'Pengaduan';
		$data['description'] = 'Silahkan Mengisi Form Dibawah ini untuk melakukan Pengaduan';
		$data['keywords'] = 'Pengaduan, kontak, kritik, saran, pesan';
		$data['rows'] = $row;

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
		$this->template->load(template().'/template',template().'/pengaduan',$data);
	}

	function kirim(){
		if (isset($_POST['submit'])){
				$data = array('nama_lengkap'=>cetak($this->input->post('a')),
	                            'email'=>cetak($this->input->post('b')),
	                            'hp'=>cetak($this->input->post('c')),
	                            'alamat'=>cetak($this->input->post('d')),
	                            'pengaduan'=>cetak($this->input->post('e')),
	                            'tanggal'=>date('Y-m-d'),
	                            'jam'=>date('H:i:s'));
				$this->model_utama->insert('pengaduan',$data);
				echo $this->session->set_flashdata('message', '<span class="flat-input"><div class="alert alert-success"><center>Pengaduan terkirim!, akan kami respon via email!</center></div></span>');

			redirect('pengaduan');
		}
	}
}
