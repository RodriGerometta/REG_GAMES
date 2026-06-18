<nav style="background-color:blue;" class=" navbar navbar-expand-lg navbar-light bg-primary">
  <a class="navbar-brand " href="#">  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target
  ="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
  <span class="navbar-toggler-icon"></span>
</button>
<?php if( ($this->session->userdata('logged_in')) and ($perfil_id=='1')) {?>
  <ul class="nav navbar-nav ">

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            Bienvenido <?=$nombre ?>
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="<?php echo base_url('logout');?>">CERRAR SESION</a>
          </div>
        </li>

        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            GESTIONAR PRODUCTOS
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="<?php echo base_url('producto_agrega');?>">AGREGAR PRODUCTO</a>
            <a class="dropdown-item" href="<?php echo base_url('muestraproductos');?>">MUESTRA PRODUCTOS</a>
          </div>
        </li>

        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            GESTIONAR
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="<?php echo base_url('muestrausuarios');?>">TODOS LOS USUARIOS</a>
            <a class="dropdown-item" href="<?php echo base_url('muestraconsultas');?>">CONSULTAS</a>
            <a class="dropdown-item" href="<?php echo base_url('muestraventas');?>">VENTAS</a>
          </div>
        </li>



      </ul>
    </div>

  </ul>

  <!--navbar cliente -->
<?php } else if(($this->session->userdata('logged_in')) and ($perfil_id=='2')) {?>
  <ul class="nav navbar-nav"
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item dropdown active">
        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          Bienvenido <?= $nombre ?>
        </a>
        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
          <a class="dropdown-item" href="<?php echo base_url('logout');?>">CERRAR SESION</a>
        </div>
      </li>

      
      <li class="nav-item active">
        <a class="nav-link disabled" href="<?php echo base_url('accesorios');?>">CARRITO</a>
      </li>
      <li class="nav-item active">
        <a class="nav-link disabled" href="<?php echo base_url('contacto');?>">CONTACTO</a>
      </li>

      
      
    </ul>
    
  </div>

</ul>

<?php } else { ?>

  <!--navbarpublico-->
  <ul class="nav navbar-nav">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item active">
          <a class="nav-link" href="<?php echo base_url();?>">INICIO <span class="sr-only">(current)</span></a>
          
        </li>

        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            JUEGOS
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <a class="dropdown-item" href="<?php echo base_url('disparos');?>">Disparos</a>
            <a class="dropdown-item" href="<?php echo base_url('deportes');?>">Deportes</a>
            <a class="dropdown-item" href="<?php echo base_url('estrategia');?>">Estrategia</a>
          </div>
        </li>

        <li class="nav-item dropdown active">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            INFORMACION
          </a>
          <div class="dropdown-menu" aria-labelledby="navbarDropdown">
            <a class="dropdown-item" href="<?php echo base_url('quienes_somos');?>">QUIENES SOMOS</a>
            <a class="dropdown-item" href="<?php echo base_url('comercializacion');?>">COMERCIALIZACION</a>
            <a class="dropdown-item" href="<?php echo base_url('termino_y_uso');?>">TERMINOS Y USOS</a>
          </div>
        </li>

        <li class="nav-item active">
        <a class="nav-link disabled" href="<?php echo base_url('contacto');?>">CONTACTO</a>
      </li>

        <li class="nav-item active"> 
          <a class="nav-link" href="<?php echo base_url('registrarse');?>">REGISTRARSE  <span class="sr-only">(current)</span></a>
        </li>

        <li class="nav-item active"> 
          <a class="nav-link" href="<?php echo base_url('login');?>">LOGIN  <span class="sr-only">(current)</span></a>
        </li>

      </ul>
    <?php } ?>
    
  </div>
</nav>