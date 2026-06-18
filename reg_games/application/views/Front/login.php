<section class="container-fluid bg-white text-black"><br>

	<div class="container d-flex justify-content-center "><br>
		
		<div class="col-sm-6 col-md-4 col-md-offset-4">
			<h1 class="text-center login-title">Inicie sesión</h1>
			
			<!-- Genera un formulario para loguearse -->
			<div class="form-group">
				<div class="col-sm-10">

					<?php echo form_open('verifico_usuario', ['class' => 'form-signin', 'role' => 'form']); ?>
					<?php echo validation_errors(); ?>
					<br>

					<?php echo form_input([
						'name' => 'username',
						'id' => 'username',
						'class' => 'form-control',
						'placeholder' => 'Email',
						//'required'=>'required',
						//'autofocus'=>'autofocus'
					]); ?>

					<?php echo form_input([
						'type' => 'password',
						'name' => 'password',
						'id' => 'password',
						'class' => 'form-control',
						'placeholder' => 'Password',
						//'required'=>'required',
						//'autofocus'=>'autofocus'
						]); ?> <br>

					<?php echo form_submit('submit', 'Ingresar',"class='btn btn-lg btn-primary btnblock'");
					?> <br>

					
					<p class = "text" > <a href="<?php echo base_url('registrarse');?>">Registrarse</a>


					<?php echo form_close(); ?>

				</div>

			</div>

		</div>
	
</div>

</section>