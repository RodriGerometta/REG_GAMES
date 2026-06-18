<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_controller extends CI_Controller
{
	function __construct()
	{
		
		parent::__construct(); 
		$this->load->model('login_model');
		$this->load->model('usuario_model');

	}

	function index()
{ //Reglas de validación
	$this->form_validation->set_rules('username', 'Email', 'trim|required|xss_clean');
	$this->form_validation->set_rules('password','Password','trim|required|xss_clean|callback__valid_login');
//Mensajes en caso de error
	$this->form_validation->set_message('required', '<div class="alert alert-danger"> El campo %s es requerido</div>');

	if ($this->form_validation->run() == FALSE)
	{ //En caso de que falle la validacion vuelve a cargar la pagina de Login
	$data = array('titulo' => 'Error de datos');
	$this->load->view('partes/head_view',$data);
	$this->load->view('partes/navbar_view');
	$this->load->view('front/login');
	$this->load->view('partes/footer_view');
}
	else
	{ //Pagina que carga despues de loguearse
	//redirect(current_url()); ---> Vuelve a la pagina que estaba antes de
		$this->usuario_logueado();
	}
}



function _valid_login($password)
{
//Se validaron los campos exitosamente. Se valida con la base de datos
	$username = $this->input->post('username');
	$password = $this->input->post('password');
    $pass = md5($password);

 //Consulta a la base
	$result = $this->login_model->valid_user($username, $pass);

	if($result)
{ //Si el resultado es correcto lo asigna a la variable session
	$sess_array = array();
	foreach($result as $row)
	{

		$sess_array = array(
			'id' => $row->id,
			'nombre' => $row->nombre,
			'apellido' => $row->apellido,
			'email' => $row->email,
		    'perfil_id' => $row->perfil_id
		);

		$this->session->set_userdata('logged_in', $sess_array);

		return TRUE;

	}
}else //Sino devuelve que los datos no coinciden
{
	$this->form_validation->set_message('_valid_login', '<div class="alert alert-danger">Usuario o Contraseña invalido, intente nuvamente</div>');
	return false;
}
}

function usuario_logueado()
{

	if($this->session->userdata('logged_in')) 	
 	{
	 $session_data = $this->session->userdata('logged_in');


	 	$dat = array('titulo' => 'Logueado');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];
				
		
	 	
	 		$this->load->view ('partes/head_view', $dat);
			$this->load->view ('partes/navbar_view', $data);
			$this->load->view ('front/proyec');
			$this->load->view ('partes/footer_view');
	 	
	 	//$this->load->view ('front/proyec');
	 	//(($this->load->view ('partes/footer_view');

	 
		//redirect(base_url());
	}
}

function logout()
{
	//destruyo la variable sesion
	$this->session->sess_destroy();
    //direcciono a la pagina principal
	redirect(base_url());
}}
