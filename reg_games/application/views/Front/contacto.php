<body class="bg-dark text-white text-justify">
<div class="container-fluid">
  <div class="row">
<div class="col-sm-2"></div>
    <div class="col-sm-8">

<h1 style="Font-size:33px; text-align:center">Contacto</h1>

<p style="Font-size:21px ; text-align:justify">Atención al cliente: rodrigogerometta@hotmail.com
Llámanos al: 3794-632153 (Lunes a viernes 10:00-14:00 y 16:00-18:00)</p>
<br>


  </div>
  </div>
  </div>
<section class="container">
<?php echo form_open('nueva_consulta',['class'=> 'form-group','role'=>'form', 'id'=>'form_registro']);?>
<?php echo validation_errors(); ?>
  <div class="form-group row container-fluid text-justify">
    <label for="inputNombre3" class="col-sm-2 col-form-label">Nombre</label>
    <div class="col-sm-10">
      <?php echo form_input([ 'type'=>'text',
      'name'=>'nombre', 
      'class'=>'form-control', 
      'id'=>'nombre', 
      'placeholder'=>'Nombre',
      'value'=>"$nombre"]);?>
    </div>
  </div>
  <div class="form-group row container-fluid text-justify">
    <label for="inputApellido3" class="col-sm-2 col-form-label">Apellido</label>
    <div class="col-sm-10">
      <?php echo form_input(['type'=>'text',
      'name'=>'apellido', 
      'class'=>'form-control', 
      'id'=>'apellido', 
      'placeholder'=>'Apellido',
      'value'=>"$apellido"]);?>
    </div>
  </div>

  <div class="form-group row container-fluid text-justify">
    <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
      <?php echo form_input(['type'=>'text', 
      'name'=>'email', 
      'class'=>'form-control', 
      'id'=>'inputEmail3', 
      'placeholder'=>'Email',
      'value'=>"$email"]);?>
    </div>
  </div>
  
   <div class="form-group row container-fluid text-justify">
    <label for="inputText3" class="col-sm-2 col-form-label">Mensaje</label>
    <div class="col-sm-10">
    <?php echo form_input(['type'=>'text', 
    'name'=>'mensaje', 
    'class'=>'form-control', 
    'id'=>'inputText3', 
    'placeholder'=>'Mensaje']);?>
  </div>
    
  <div>
  <?php echo form_button ([ 'type'=>'submit','content'=>'Enviar', 'class'=>'btn btn-primary']);?>
</div>
<?php echo form_Close();?>
</section>
</body>