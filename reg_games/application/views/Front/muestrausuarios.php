<?php if (!$usuarios) { ?>

	<div class="container">
		<div class="well">
			<h1>No hay Usuarios</h1>
		</div>
		<?php if( ($this->session->userdata('logged_in')) and ($perfil_id == '1') ) { ?>
			<a type="button" class="btn btn-success" href="<?php echo base_url('nuevo_registro'); ?>">Agregar</a>
			<a type="button" class="btn btn-danger" href="<?php echo base_url('muestraeliminadosusu'); ?>">ELIMINADOS</a>
			<br> <br>
		<?php } ?>	
	</div>

<?php } else { ?>

	<div class="container">
		<div class="well">
			<h1>Todos los Usuarios</h1>
		</div>	
		<a type="button" class="btn btn-success" href="<?php echo base_url('nuevo_registro'); ?>">Agregar</a>
		<a type="button" class="btn btn-danger" href="<?php echo base_url('muestraeliminadosusu'); ?>">DADOS DE BAJA</a>
		<br> <br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>Id</th>
					<th>Nombre</th>
					<th>Apellido</th>
					<th>Email</th>
					<th>Perfil_id</th>
					<th>Baja</th>
					<th>Modificar</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($usuarios->result() as $row){ ?>
				<tr>
					<td><?php echo $row->id;  ?></td>
					<td><?php echo $row->nombre;  ?></td>
					<td><?php echo $row->apellido;  ?></td>
					<td><?php echo $row->email;  ?></td>
					<td><?php echo $row->perfil_id;  ?></td>
					<td><?php echo $row->baja;  ?></td>
					<td><a type="button" class="btn btn-dark" href="<?php echo base_url("verifico_modificausuario/$row->id");?>">Modificar</a>|<a type="button" class="btn btn-danger" href="<?php echo base_url("eliminar_usuario/$row->id");?>">Eliminar</a></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>	            
	</div>

<?php } ?>