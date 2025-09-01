<?php

	class Ventas_Ds_VentaProgramacionOrdenProduccionProducto extends Fw_Ds_Ds
	{
		private $tableName = TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION_PRODUCTO;
		private $tableId = 'ven_prog_ord_prod_prodc_id';
		private $tableEstado = 'ven_prog_ord_prod_prodc_estado';

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos, $q){

			$listaCampos = [
				'ven_ord_prod_prodc_titulo' => '_vopp.ven_ord_prod_prodc_titulo',
				'art_codigo' => '_a.art_codigo',
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->fromNuevo(['_vpopp' => $this->tableName], ['*', 'cantidad_disponible' => 'ven_prog_ord_prod_prodc_cantidad'])
				->joinLeft(['_vpop' => TBL_VENTA_PROGRAMACION_ORDEN_PRODUCCION], '_vpop.ven_prog_ord_prod_id = _vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id')
				->joinLeft(['_vop' => TBL_VENTA_ORDEN_PRODUCCION], '_vop.ven_ord_prod_id = _vpop.ven_prog_ord_prod__ven_ord_prod_id')
				->joinLeft(['_vopp' => TBL_VENTA_ORDEN_PRODUCCION_PRODUCTO], '_vopp.ven_ord_prod_prodc_id = _vpopp.ven_prog_ord_prod_prodc__ven_ord_prod_prodc_id')
				->joinLeft(['_vp' => TBL_VENTA_PRODUCTO], '_vp.ven_prod_id = _vopp.ven_ord_prod_prodc__ven_prod_id')
				->joinLeft(['_a' => TBL_ARTICULO], '_a.art_id = _vp.ven_prod__art_id')
				->where('_vpop.ven_prog_ord_prod_estado != "Eliminado"', [], false)
				->where('_vpopp.ven_prog_ord_prod_prodc_estado != "Eliminado"', [], false);

			($datos['id']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc_id = :id', ['id' => $datos['id']], true) : '';
			($datos['programacion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_prog_id = :programacion', ['programacion' => $datos['programacion']], true) : '';
			($datos['programacionOrdenProduccion']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id = :programacionOrdenProduccion', ['programacionOrdenProduccion' => $datos['programacionOrdenProduccion']], true) : '';
			($datos['programacionOrdenProducciones']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc__ven_prog_ord_prod_id in ('.$datos['programacionOrdenProducciones'].')', [], false) : '';
			($datos['ordenProduccion']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id = :ordenProduccion', ['ordenProduccion' => $datos['ordenProduccion']], true) : '';
			($datos['ordenProducciones']) ? $sql->where('_vpop.ven_prog_ord_prod__ven_ord_prod_id in ('.$datos['ordenProducciones'].')', [], false) : '';
			($datos['excel']) ? $sql->where('_vpopp.ven_prog_ord_prod_prodc_excel = :excel', ['excel' => $datos['excel']], true) : '';

			return $this->paramsNuevo('_vpopp.ven_prog_ord_prod_prodc_id asc', $sql , json_decode($datos['params']) , $listaCampos);

		}
	}
