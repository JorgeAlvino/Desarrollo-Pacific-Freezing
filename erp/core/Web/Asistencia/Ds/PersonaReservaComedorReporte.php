<?php
	
	//Entidad de DB:Webapp Table:ws_tarjeta_asistencia

	class Asistencia_Ds_PersonaReservaComedorReporte extends Fw_Ds_Ds
	{
		private $tableName = TBL_PERSONA_RESERVA_COMEDOR_REPORTES;

		function __construct()
		{
			$this->table = $this->tableName;
		}
		
		public function getListadoReporte($datos = ''){
			
			$listaCampos = [
				
				];
			
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_LISTADO_COMEDOR);
			
			$sql = new Fw_Ds_Select();
			
			$sql->select()
				->from(['_prcr' => $this->tableName])
				->joinLeft(['_prs' => TBL_PERSONA], '_prs.prs_id = _prcr.per_res_com_rep__prs_id', ['prs_id', 'prs_nombres' => 'CONCAT_WS(" ", _prs.prs_nombres, _prs.prs_apellido_paterno, _prs.prs_apellido_materno )', 'prs_doi_numero'])
				->joinLeft(['_loc' => TBL_LOCALIDAD], '_loc.loc_id = _prcr.per_res_com_rep__loc_id', ['loc_id', 'loc_nombre'])
				->joinLeft(['_emp' => TBL_EMPRESA], '_emp.emp_id = _prcr.per_res_com_rep__emp_id', ['emp_id', 'emp_nombre'])
				->where('per_res_com_rep_estado != :estado', ['estado' => 'Eliminado'], true);
			
			($tipoUsuario == 3 && $_SESSION[FE_USER_SESSION]['usu_id'] != 1) ? $sql->where('(_prcr.per_res_com_rep_estado != :registrado and  _prcr.per_res_com_rep_estado != :eliminado) or _prcr.per_res_com_rep__prs_id = :persona', ['registrado' => 'Registrado', 'eliminado' => 'Eliminado', 'persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true) : '' ;
			
			($tipoUsuario == 2 && $_SESSION[FE_USER_SESSION]['usu_id'] != 1) ? $sql->where('_prcr.per_res_com_rep__prs_id = :persona ', ['persona' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id']], true) : '' ;
			
			return $this->params('_prcr.per_res_com_rep_id desc', $sql , json_decode($datos['params']) , $listaCampos);
			
		}
	}