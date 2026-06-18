<?php
class Usuario_controller extends CI_Controller{
	function __construct()
	{
		parent::__construct();
		$this ->load->model('usuario_model');
		$this ->load->model('consulta_model');
	}
	
	private function _veri_log(){
		if ($this->session->userdata('logged_in'))
		{
			return TRUE;
		}
		else{
			return FALSE;
		}

		}

	function index()

	{
//obtengo el usuario mediante su id//

		if ($this->_veri_log()){
	$data = array ('titulo' => 'usuarios');

	$session_data = $this->session->userdata('logged_in');
	$data['perfil_id'] = $session_data['perfil_id'];
	$data['nombre'] = $session_data['nombre'];

	$dat = array('usuarios'=> $this->usuario_model->get_usuarios());

	$this->load->view('partes/head_view',$data);
	$this->load->view('partes/navbar_view',$data);
	$this->load->view('front/muestrausuarios',$dat);
	$this->load->view('partes/footer_view');
}
else{
	redirect('login','refresh');
}

}


	function form_agrega_usuario()  	//Si se modifica, modificar (agrega_usuario) tambien
		{
			if($this->_veri_log()){
			$data = array('titulo' => 'Agregar Usuario');
		
			$session_data = $this->session->userdata('logged_in');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];

			$this->load->view('partes/head_view', $data);
			$this->load->view('partes/navbar_view', $data);
			$this->load->view('front/registrarse');
			$this->load->view('partes/footer_view');
			}else{
			redirect('login', 'refresh');}
		}

	function nuevo_usuario()
	{
		$this->form_validation->set_rules('nombre','Nombre','required');
		$this->form_validation->set_rules('apellido','Apellido','required');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[usuarios.email]');
		$this->form_validation->set_rules('password','Contraseña','required');
		$this->form_validation->set_rules('re_password', 'Repetir contraseña', 'required|matches[password]');
		
		$this->form_validation->set_message('required','<div class="alert alert-danger"> El campo %s es obligatorio</div>');
		$this->form_validation->set_message('is_unique','<div class="alert alert-danger">El campo %s ya existe</div>');
		$this->form_validation->set_message('valid_email','<div class="alert alert-danger">El campo %s debe ser un Email valido</div>');
		$this->form_validation->set_message('matches','<div class="alert alert-danger">Las Contraseñas ingresadas no coinciden</div>');

		$pass = $this->input->post('re_password',true);

		$data = array(
			'nombre'=>$this->input->post('nombre',true),
			'apellido'=>$this->input->post('apellido',true),
			'email'=>$this->input->post('email',true),
			'perfil_id'=>'2',
			'password'=>md5($pass)

			);

		
		if($this->form_validation->run()== FALSE)
		{
			$data = array('titulo' => 'Error de formulario');

			$session_data = $this->session->userdata('logged_in');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];

			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/registrarse');
			$this->load->view('partes/footer_view');
		}
		else
		{
			
			$usuario = $this->usuario_model->add_user($data);
	      	

			redirect('login');

		}
	}



		/**
	    * Muestra para modificar un usuario
	    */
		function muestra_modificar()
		{
			$id = $this->uri->segment(2);
			$datos_usuario = $this->usuario_model->edit_usuario($id);

			if ($datos_usuario != FALSE) {
				foreach ($datos_usuario->result() as $row) 
				{
					$nombre = $row->nombre;
					$apellido = $row->apellido;
					$email = $row->email;
					$perfil_id = $row->perfil_id;
					//$password = $row->password;
				}

				$dat = array('usuario' =>$datos_usuario,
					'id'=>$id,
					'nombre'=>$nombre,
					'apellido'=>$apellido,
					'email'=>$email,
					'perfil_id'=>$perfil_id,
					//'password'=>$password
				);
			} 
			else 
			{
				return FALSE;
			}

			if($this->_veri_log()){
			$data = array('titulo' => 'Modificar Usuario');
			$session_data = $this->session->userdata('logged_in');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];

			$this->load->view('partes/head_view', $data);
			$this->load->view('partes/navbar_view');
			$this->load->view('front/modificausuarios', $dat);
			$this->load->view('partes/footer_view');
			}else{
			redirect('login', 'refresh');}
		}

		/**
	    * Muestra para modificar un usuario
	    */
		function modificar_usuario()
		{
			//Genero las reglas de validacion
			$this->form_validation->set_rules('nombre', 'Nombre', 'required');
			$this->form_validation->set_rules('apellido', 'Apellido', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
			$this->form_validation->set_rules('perfil_id','Perfil_id','numeric|required');

			//Mensaje de error si no pasan las reglas
			$this->form_validation->set_message('required','<div class="alert alert-danger">El campo %s es obligatorio</div>');
			$this->form_validation->set_message('numeric','<div class="alert alert-danger">El campo %s debe ser numerico</div>');
			$this->form_validation->set_message('is_unique','<div class="alert alert-danger">El campo %s ya existe</div>');

			$id = $this->uri->segment(2);
			$datos_usuario = $this->usuario_model->edit_usuario($id);

			foreach ($datos_usuario->result() as $row) 
				{
					$nombre = $row->nombre;
					$apellido = $row->apellido;
					$email = $row->email;
					$perfil_id = $row->perfil_id;
					
				}

			//Preparo los datos para guardar en la base, en caso de que pase la validacion
			$dat = array(
					'id'=>$id,
					'nombre'=>$nombre,
					'apellido'=>$apellido,
					'email'=>$email,
					'perfil_id'=>$perfil_id,
			);

			//Si no pasa la validacion de datos
			if ($this->form_validation->run() == FALSE)
			{
				//Muestra la página de registro con el título de error
				$data = array('titulo' => 'Error de formulario');
			
				$session_data = $this->session->userdata('logged_in');
				$data['perfil_id'] = $session_data['perfil_id'];
				$data['nombre'] = $session_data['nombre'];

				$this->load->view('partes/head_view', $data);
				$this->load->view('partes/navbar_view');
				$this->load->view('front/modificausuarios', $dat);
				$this->load->view('partes/footer_view');		
			}
			
			else 	//Pasa la validacion
			{
				//Envio array al metodo update_usuario para registro de datos
				$usuario = $this->usuario_model->update_usuario($id, $dat);

				//Redirecciono a la pagina de usuarios
				redirect('muestrausuarios');
			}
		}

		/**
	    * Muestra para modificar un usuario
	    */
		/*function eliminar_usuario()
		{
			$id = $this->uri->segment(2);
			$datos_usuario = $this->usuario_model->delete_usuario($id);

			//Redirecciono a la pagina de usuarios
				redirect('muestrausuarios');
		}*/

		function eliminar_usuario(){
	    	$id = $this->uri->segment(2); 
	    	$data = array(
	    		'baja'=>'SI'
	    	);

	    	$this->usuario_model->estado_usuario($id, $data);
	    	redirect('muestrausuarios', 'refresh');
	    }

	    function activar_usuario(){
	    	$id = $this->uri->segment(2);
	    	$data = array(
	    		'baja'=>'NO'
	    	);

	    	$this->usuario_model->estado_usuario($id, $data);
	    	redirect('muestrausuarios', 'refresh');
	    }

		 function muestra_eliminadosusu()
	    {    	
	    	if($this->_veri_log()){
	    	$data = array('titulo' => 'Usuarios eliminados');
			$session_data = $this->session->userdata('logged_in');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];
			
			$dat = array(
		        'usuarios' => $this->usuario_model->not_active_usuarios()
			);

			$this->load->view('partes/head_view', $data);
			$this->load->view('partes/navbar_view');
			$this->load->view('front/muestraeliminadosusu', $dat);
			$this->load->view('partes/footer_view');
			}else{
			redirect('login', 'refresh');}
		}

		function nueva_consulta()
	{
		$this->form_validation->set_rules('nombre','Nombre','required');
		$this->form_validation->set_rules('apellido','Apellido','required');
		$this->form_validation->set_rules('email','Email','required|valid_email');
		$this->form_validation->set_rules('mensaje','Mensaje','required');
		
		$this->form_validation->set_message('required','<div class="alert alert-danger"> El campo %s es obligatorio</div>');
		$this->form_validation->set_message('valid_email','<div class="alert alert-danger">El campo %s debe ser un email valido</div>');
		
		$data = array(
			'nombre'=>$this->input->post('nombre',true),
			'apellido'=>$this->input->post('apellido',true),
			'email'=>$this->input->post('email',true),
			'mensaje'=>$this->input->post('mensaje',true),
			'leido'=>'NO'
			);

		
		if($this->form_validation->run()== FALSE)
		{
			$data = array('titulo' => 'Error de formulario');

			$session_data = $this->session->userdata('logged_in');
			$data['perfil_id'] = $session_data['perfil_id'];
			$data['nombre'] = $session_data['nombre'];
			$data['apellido'] = $session_data['apellido'];
			$data['email'] = $session_data['email'];

			$this->load->view('partes/head_view',$data);
			$this->load->view('partes/navbar_view',$data);
			$this->load->view('front/contacto',$data);
			$this->load->view('partes/footer_view');
		}
		else
		{
			$this->form_validation->set_message('<div class="alert alert-danger"> El campo %s es obligatorio</div>');
			$usuario = $this->consulta_model->add_user($data);
			redirect('contacto');
			
		
		}
	}




		function mostrar_consultas()

	{
//obtengo el usuario mediante su id//

		if ($this->_veri_log()){
	$data = array ('titulo' => 'usuarios');

	$session_data = $this->session->userdata('logged_in');
	$data['perfil_id'] = $session_data['perfil_id'];
	$data['nombre'] = $session_data['nombre'];

	$dat = array('consultas'=> $this->consulta_model->get_consultas());

	$this->load->view('partes/head_view',$data);
	$this->load->view('partes/navbar_view',$data);
	$this->load->view('front/muestraconsultas',$dat);
	$this->load->view('partes/footer_view');
}
else{
	redirect('login','refresh');
}

}

function leida_consulta(){
	    	$id = $this->uri->segment(2); 
	    	$data = array(
	    		'leido'=>'SI'
	    	);

	    	$this->consulta_model->estado_consulta($id, $data);
	    	redirect('muestraconsultas', 'refresh');
	    }

	    function leer_consulta(){
	    	$id = $this->uri->segment(2);
	    	$data = array(
	    		'leido'=>'NO'
	    	);

	    	$this->consulta_model->estado_consulta($id, $data);
	    	redirect('muestraconsultas', 'refresh');
	    }
}