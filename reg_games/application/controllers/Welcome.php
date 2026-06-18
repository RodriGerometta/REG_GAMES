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
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		$data['titulo']='proyec';
		$session_data = $this->session->userdata('logged_in');
		$data['perfil_id'] = $session_data['perfil_id'];
		$data['nombre'] = $session_data['nombre'];

		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/proyec');
		$this->load->view('partes/footer_view');
	}

	public function quienessomos()
	{
		$data['titulo']='quienessomos';
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/quienessomos.php');
			$this->load->view('partes/footer_view');
	}

	public function contacto()
	{
		$data['titulo']='contacto';
		$session_data = $this->session->userdata('logged_in');
		$data['perfil_id'] = $session_data['perfil_id'];
		$data['nombre'] = $session_data['nombre'];
		$data['apellido'] = $session_data['apellido'];
		$data['email'] = $session_data['email'];
		
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/contacto.php',$data);
			$this->load->view('partes/footer_view');
	}

	public function comercializacion()
	{
		$data['titulo']='comercializacion';

			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/comercializacion.php');
			$this->load->view('partes/footer_view');
	}

	public function terminoyuso()
	{
		$data['titulo']='terminoyuso';
		
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/terminoyuso.php');
			$this->load->view('partes/footer_view');
	}

	public function disparos()
	{
		$data['titulo']='disparos';
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/disparos.php');
			$this->load->view('partes/footer_view');
		
	}
 

	public function deportes()
	{
		$data['titulo']='deportes';
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/deportes.php');
			$this->load->view('partes/footer_view');
		
	}

	public function estrategia()
	{
		$data['titulo']='estrategia';
			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/estrategia.php');
			$this->load->view('partes/footer_view');
		
	}

	public function registrarse()
	{
		$data['titulo']='registrarse';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/registrarse.php');
		$this->load->view('partes/footer_view');
	}

	public function login()
	{
		$data['titulo']='login';
		$data['perfil_id']=$this->session->userdata('perfil_id');
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/login.php');
		$this->load->view('partes/footer_view');
	}

	public function agregaproductos()
	{
		$data['titulo']='agregaproductos';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view',$data);
		$this->load->view('front/agregaproductos.php');
		$this->load->view('partes/footer_view');
	}

	public function carritoparte()
	{
		$data['titulo']='carritoparte';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/carritoparte.php');
		$this->load->view('partes/footer_view');
	}

	public function compra()
	{
		$data['titulo']='compra';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/compra.php');
		$this->load->view('partes/footer_view');
	}

	public function compralista()
	{
		$data['titulo']='compralista';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/compralista.php');
		$this->load->view('partes/footer_view');
	}

	public function electrodomesticos()
	{
		$data['titulo']='electrodomesticos';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/electrodomesticos.php');
		$this->load->view('partes/footer_view');
	}

	public function modificaproducto()
	{
		$data['titulo']='modificaproducto';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/modificaproducto.php');
		$this->load->view('partes/footer_view');
	}

	public function muestraelectrodomesticos()
	{
		$data['titulo']='muestraelectrodomesticos';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/muestraelectrodomesticos.php');
		$this->load->view('partes/footer_view');
	}

	public function muestraeliminados()
	{
		$data['titulo']='muestraeliminados';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/muestraeliminados.php');
		$this->load->view('partes/footer_view');
	}	

	public function muestraproducto()
	{
		$data['titulo']='muestraproducto';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/muestraproducto.php');
		$this->load->view('partes/footer_view');
	}	

	public function muestraventas()
	{
		$data['titulo']='muestraventas';
		$this->load->view('partes/head_view',$data);
		$this->load->view('partes/navbar_view');
		$this->load->view('front/muestraventas.php');
		$this->load->view('partes/footer_view');
	}
}
