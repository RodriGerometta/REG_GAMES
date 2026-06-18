<?php if (!$ventas_cabecera) { ?>

	<div class="container">
		<div class="well">
			<h1>No hay ventas</h1>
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
			<h1>Todas las ventas</h1>
		</div>	
		
		<br> <br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th>Id</th>
					<th>Venta</th>
					<th>Producto_id</th>
					<th>Cantidad</th>
					<th>Precio</th>
					<th>Total</th>
					<th>Fecha</th>
					<th>Usuario_id</th>
					
					
				</tr>
			</thead>
			<tbody>
				<?php foreach($ventas_cabecera->result() as $row){ ?>
				<tr>
					<td><?php echo $row->id;  ?></td>
					<td><?php echo $row->venta_id;  ?></td>
					<td><?php echo $row->producto_id;  ?></td>
					<td><?php echo $row->cantidad;  ?></td>
					<td><?php echo $row->precio;  ?></td>
					<td><?php echo $row->total;  ?></td>
					<td><?php echo $row->fecha;  ?></td>
					<td><?php echo $row->usuario_id;  ?></td>
					

				</tr>
					
				<?php } ?>
			</tbody>
		</table>	            
	</div>

<?php } ?>