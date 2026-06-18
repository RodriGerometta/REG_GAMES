<body class="bg-white text-black "> <br>
<?php echo form_open('nuevo_registro',['class'=> 'form-group','role'=>'form', 'id'=>'form_registro']);?>
<?php echo validation_errors(); ?>
  <div class="form-group row container-fluid text-justify">
    <label for="inputNombre3" class="col-sm-2 col-form-label">Nombre</label>
    <div class="col-sm-10">
      <?php echo form_input([ 'type'=>'text','name'=>'nombre', 'class'=>'form-control', 'id'=>'inputNombre3', 'placeholder'=>'Nombre']);?>
    </div>
  </div>
  <div class="form-group row container-fluid text-justify">
    <label for="inputApellido3" class="col-sm-2 col-form-label">Apellido</label>
    <div class="col-sm-10">
      <?php echo form_input(['type'=>'text','name'=>'apellido', 'class'=>'form-control', 'id'=>'inputApellido3', 'placeholder'=>'Apellido']);?>
    </div>
  </div>

  <div class="form-group row container-fluid text-justify">
    <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
      <?php echo form_input(['type'=>'text', 'name'=>'email', 'class'=>'form-control', 'id'=>'inputEmail3', 'placeholder'=>'Email']);?>
    </div>
  </div>
  <div class="form-group row container-fluid text-justify">  
    <label for="inputPassword3" class="col-sm-2 col-form-label">Contraseña</label>
    <div class="col-sm-10">
      <?php echo form_password([ 'type'=>'password', 'name'=>'password', 'class'=>'form-control', 'id'=>'inputPassword3', 'placeholder'=>'Contraseña']);?>
    </div>
  </div>
  <div class="form-group row container-fluid text-justify">  
    <label for="inputPassword3" class="col-sm-2 col-form-label">Repetir Contraseña</label>
    <div class="col-sm-10">
      <?php echo form_password([ 'type'=>'password', 'name'=>'re_password', 'class'=>'form-control', 'id'=>'inputPassword3', 'placeholder'=>'Repetir Contraseña']);?>
    </div>
  </div>

  <div class="form-group row container-fluid text-justify">
    <div class="col-sm-10">
     <?php echo form_button(['type'=>'submit','content'=>'Registrarse',' class'=>'btn btn-primary']);?>
     
    </div>
  </div>
  <?php echo form_Close();?>
</body>