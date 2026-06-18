<?php class Venta_model extends CI_Model {
	public function __construct() {
		parent::__construct();
	}

	function get_vendidos()
	{
		$this->db->select('*');
		$this->db->from('ventas_detalle');
		//$this->db->join('ventas_cabecera', 'ventas_cabecera.id = ventas_detalle.id');
		$query = $this->db->get();

		if($query->num_rows()>0) {
            return $query;
        } else {
            return FALSE;
        }
	}


}