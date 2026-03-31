<?php

	class Ventas_Ds_VentaEmpresa extends Fw_Ds_Ds
	{
		protected $tableName = TBL_VENTA_EMPRESA;
		protected $tableId = 'ven_emp_id';
		protected $tableEstado = 'ven_emp__edo_id';
		protected $alias = '_ve';
		protected $columnasFiltro = ['ven_emp_id', 'ven_emp__edo_id'];
		protected $columnasSelect = ['ven_emp_id', 'ven_emp_nombre', 'ven_emp_abreviatura'];

		public function getTable() {
			return ['name' => $this->tableName, 'id' => $this->tableId, 'estado' => $this->tableEstado];
		}

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function Listado($datos){
			
			$listaCampos = [
				'ven_emp_id' => '_ve.ven_emp_id',
				'ven_emp__edo_id' => '_ve.ven_emp__edo_id',
				'ven_emp__edo_id_v' => '_ve.ven_emp__edo_id',
				'ven_emp__edo_id_c' => '_ve.ven_emp__edo_id',
				'ven_emp_nombre' => '_ve.ven_emp_nombre',
				'ven_emp_numero_identificacion' => '_ve.ven_emp_numero_identificacion',
				'ven_emp_pais' => '_ve.ven_emp_pais',
				'ven_emp_nombre_v' => '_ve.ven_emp_nombre',
				'ven_emp_nombre_c' => '_ve.ven_emp_nombre'
			];

			$jsonJoin= (is_array($datos['joins'])) ? json_decode(json_encode($datos['joins'])) : json_decode($datos['joins']);

			$joins = [
				'estado' => $jsonJoin->estado ?? true
			];
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->fromNuevo(['_ve' => $this->tableName], [ '*',
					'ven_emp_id_v' => '_ve.ven_emp_id',
					'ven_emp_nombre_v' => '_ve.ven_emp_nombre',
					'ven_emp_tipo_identificacion_v' => '_ve.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_v' => '_ve.ven_emp_numero_identificacion',
					'ven_emp_codigo_postal_v' => '_ve.ven_emp_codigo_postal',
					'ven_emp_direccion_v' => '_ve.ven_emp_direccion',
					'ven_emp_departamento_v' => '_ve.ven_emp_departamento',
					'ven_emp_distrito_v' => '_ve.ven_emp_distrito',
					'ven_emp_pais_v' => '_ve.ven_emp_pais',
					'ven_emp_telefono_v' => '_ve.ven_emp_telefono',
					'ven_emp_contacto_nombre_v' => '_ve.ven_emp_contacto_nombre',
					'ven_emp_contacto_correo_v' => '_ve.ven_emp_contacto_correo',
					'ven_emp_contacto_nombre_segundo_v' => '_ve.ven_emp_contacto_nombre_segundo',
					'ven_emp_contacto_correo_segundo_v' => '_ve.ven_emp_contacto_correo_segundo',
					'ven_emp__edo_id_v' => '_ve.ven_emp__edo_id',
					'ven_emp_id_c' => '_ve.ven_emp_id',
					'ven_emp_nombre_c' => '_ve.ven_emp_nombre',
					'ven_emp_tipo_identificacion_c' => '_ve.ven_emp_tipo_identificacion',
					'ven_emp_numero_identificacion_c' => '_ve.ven_emp_numero_identificacion',
					'ven_emp_codigo_postal_c' => '_ve.ven_emp_codigo_postal',
					'ven_emp_direccion_c' => '_ve.ven_emp_direccion',
					'ven_emp_departamento_c' => '_ve.ven_emp_departamento',
					'ven_emp_distrito_c' => '_ve.ven_emp_distrito',
					'ven_emp_pais_c' => '_ve.ven_emp_pais',
					'ven_emp_telefono_c' => '_ve.ven_emp_telefono',
					'ven_emp_contacto_nombre_c' => '_ve.ven_emp_contacto_nombre',
					'ven_emp_contacto_correo_c' => '_ve.ven_emp_contacto_correo',
					'ven_emp_contacto_nombre_segundo_c' => '_ve.ven_emp_contacto_nombre_segundo',
					'ven_emp_contacto_correo_segundo_c' => '_ve.ven_emp_contacto_correo_segundo',
					'ven_emp__edo_id_c' => '_ve.ven_emp__edo_id'
			]);

			if($joins['estado']){ $sql->joinLeft(['_edo' => TBL_ESTADO], '_edo.edo_id = _ve.ven_emp__edo_id', ['edo_id', 'edo_nombre', 'edo_color']); }

			($datos['id']) ? $sql->where('_ve.ven_emp_id = :id', ['id' => $datos['id']], true) : '';

			return $this->paramsNuevo('_ve.ven_emp_id desc', $sql , json_decode($datos['params']) , $listaCampos);
		}
	}