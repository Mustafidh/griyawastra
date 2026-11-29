<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{

		$this->load->model('Mdashboard');

		$data['total_produk'] = $this->Mdashboard->get_total_produk();
        $data['total_pengguna'] = $this->Mdashboard->get_total_pengguna();
        $data['total_penyewaan'] = $this->Mdashboard->get_total_penyewaan();

		$this->load->view('templates/header');
		$this->load->view('index', $data);
		$this->load->view('templates/footer');
	}

	public function logout() {
        $this->session->sess_destroy();
        redirect('http://localhost/griyawastra/member', 'refresh');
    }
}
