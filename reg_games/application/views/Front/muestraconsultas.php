<?php if (!$consultas) { ?>

	<div class="container">
		<div class="well">
			<h1>No hay Consultas</h1>
		</div>
		<?php if( ($this->session->userdata('logged_in')) and ($perfil_id == '1') ) { ?>
			<!-- <a type="button" class="btn btn-success" href="<?php //echo base_url('nuevo_registro'); ?>">Agregar</a>
			<a type="button" class="btn btn-danger" href="<?php //echo base_url('muestraeliminados'); ?>">ELIMINADOS</a>
			<br> <br> -->
		<?php } ?>	
	</div>

<?php } else { ?>

	<div class="container">
		<div class="well">
			<h1>Todos los Consultas</h1>
		</div>	
		
		<br> <br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>Id</th>
					<th>Nombre</th>
					<th>Apellido</th>
					<th>Email</th>
					<th>Mensaje</th>
					<th>Leido</th>
					<th>Estado</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach($consultas->result() as $row){ ?>
				<tr>
					<td><?php echo $row->id;  ?></td>
					<td><?php echo $row->nombre;  ?></td>
					<td><?php echo $row->apellido;  ?></td>
					<td><?php echo $row->email;  ?></td>
					<td><?php echo $row->mensaje;  ?></td>
					<td><?php echo $row->leido;  ?></td>
					<td><a href="<?php echo base_url("consultas_leida/$row->id");?>">Leido</a><br>
						<a>--------</a><br>
						<a href="<?php echo base_url("consultas_noleida/$row->id");?>">No leido</a></td>
				</tr>
					
				<?php } ?>
			</tbody>
		</table>	            
	</div>

<?php } ?>