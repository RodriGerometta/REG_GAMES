<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Welcome';
$route['quienes_somos'] = 'Welcome/quienessomos';
$route['contacto'] = 'Welcome/contacto';
$route['comercializacion'] = 'Welcome/comercializacion';
$route['termino_y_uso'] = 'Welcome/terminoyuso';
$route['disparos'] = 'Welcome/disparos';
$route['deportes'] = 'Welcome/deportes';
$route['estrategia'] = 'Welcome/estrategia';
$route['registrarse'] = 'Welcome/registrarse';
$route['login'] = 'Welcome/login';

//CONTROLADOR DE USUARIOS
$route['agrega_usuario'] = 'usuario_controller/form_agrega_usuario';
$route['nuevo_registro'] = 'usuario_controller/nuevo_usuario';
$route['muestrausuarios'] = 'usuario_controller';

$route['modificar_usuario/(:num)'] = 'usuario_controller/muestra_usuario/$1';
$route['eliminar_usuario/(:num)'] = 'usuario_controller/eliminar_usuario/$1';
$route['muestraeliminadosusu'] = 'usuario_controller/muestra_eliminadosusu';
$route['usuarios_activa/(:num)'] = 'usuario_controller/activar_usuario/$1';

$route['verifico_modificausuario/(:num)'] = 'usuario_controller/modificar_usuario/$1';

$route['verifico_usuario'] = 'login_controller';
$route['logout'] = 'login_controller/logout';

//CONTROLADORES DE PRODUCTOS
$route['producto_agrega'] = 'producto_controller/form_agrega_producto';
$route['verifico_nuevoproducto'] = 'producto_controller/agrega_producto';
$route['verifico_modificaproductos/(:num)'] = 'producto_controller/modificar_producto/$1';
$route['muestraeliminados'] = 'producto_controller/muestra_eliminados';
$route['muestraproductos'] = 'producto_controller';
$route['productos_elimina/(:num)'] = 'producto_controller/eliminar_producto/$1';
$route['productos_activa/(:num)'] = 'producto_controller/activar_producto/$1';
//para la venta
$route['muestraventas'] = 'producto_controller/mostrar_vendidos';

$route['nueva_consulta'] = 'usuario_controller/nueva_consulta';
$route['muestraconsultas'] = 'usuario_controller/mostrar_consultas';
$route['consultas_leida/(:num)'] = 'usuario_controller/leida_consulta/$1';
$route['consultas_noleida/(:num)'] = 'usuario_controller/leer_consulta/$1';


//para el carrito
$route['accesorios'] = 'carrito_controller/accesorios_';
$route['carrito_agrega'] = 'carrito_controller/add';
$route['carrito_actualiza'] = 'carrito_controller/actualiza_carrito';
$route['carrito_elimina/(:any)'] = 'carrito_controller/remove/$1';
$route['comprar'] = 'carrito_controller/muestra_compra';
$route['confirma_compra'] = 'carrito_controller/guarda_compra';
$route['translate_uri_dashes'] = FALSE;

