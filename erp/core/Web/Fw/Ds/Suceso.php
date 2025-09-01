<?php
	
	//Entidad de DB:Webapp Table:ws_suceso

	class Fw_Ds_Suceso extends Fw_Ds_Ds
	{
		private $tableName  = TBL_SUCESO;

		function __construct()
		{
			$this->table = $this->tableName;
		}


		/**
		* @param int $procesoClave: valor de la constante PROC_* que contiene la clave del proceso
		* @param int $procesoValor: id del proceso que se esta trabajando
		* @param int $hito: valor de la constante HITO_* que contiene la clave del Hito
		* @param int $empresaId: id de la empresa del entorno de trabajo
		* @param int $empresaAreaId: id del area de la empresa
		* @param array $data: array de datos a guardar para posterior control *opcional
		* @param string $comentario: comentario adicional del suceso *opcional
		**/

		public function registrarSuceso($procesoClave = '', $procesoValor = '', $hito = '', $empresaId = '', $empresaAreaId = '', $data = array(), $comentario = '')
		{
			if($procesoClave != '' && $procesoValor != '' && $hito != '' && $empresaId != '')
			{
				$fechaHora = new DateTime();

				$datosInsertar = array('suc_fecha_hora' => $fechaHora->format('Y-m-d H:i:s'),
														   'suc_proceso_clave' => $procesoClave,
														   'suc_proceso_valor' => $procesoValor,
														   'suc_hito' => $hito,
														   'suc_usr_id' => $_SESSION[FE_USER_SESSION]['usu_id'],
														   'suc_usr_usuario' => $_SESSION[FE_USER_SESSION]['usu_usuario'],
														   'suc_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'],
														   'suc_prs_persona' => trim($_SESSION[FE_USER_SESSION]['__persona']['prs_nombres'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_paterno'].' '.$_SESSION[FE_USER_SESSION]['__persona']['prs_apellido_materno']),														 
														   'suc_entorno_emp_id' => $empresaId,
														   'suc_entorno_ema_id' => $empresaAreaId,
														   'suc_ip' => bmgIP(),
														   'suc_user_agent' => $_SESSION['user_agent']);
				
				if(is_array($data) && count($data) > 0)
				{
					$datosInsertar['suc_data'] = json_encode($data);
				}

				if($comentario != '')
				{
					$datosInsertar['suc_comentario'] = $comentario;
				}

				$idSuceso = $this->insert($datosInsertar);

				if($idSuceso !== FALSE)
				{
					return $idSuceso;
				}
			}
			
			return FALSE;
		}

		public function registrarSucesoRoot($procesoClave = '', $procesoValor = '', $hito = '', $empresaId = '', $empresaAreaId = '', $data = array(), $comentario = '')
		{
			if($procesoClave != '' && $procesoValor != '' && $hito != '')
			{
				$fechaHora = new DateTime();

				$datosInsertar = array('suc_fecha_hora' => $fechaHora->format('Y-m-d H:i:s'),
														   'suc_proceso_clave' => $procesoClave,
														   'suc_proceso_valor' => $procesoValor,
														   'suc_hito' => $hito,
														   'suc_usr_id' => 0,
														   'suc_usr_usuario' => 'root',
														   'suc_prs_id' => 0,
														   'suc_prs_persona' => 'root',
														   'suc_entorno_emp_id' => $empresaId,
														   'suc_entorno_ema_id' => $empresaAreaId,
														   'suc_ip' => '0.0.0.0',
														   'suc_user_agent' => 'Server');
				
				if(is_array($data) && count($data) > 0)
				{
					$datosInsertar['suc_data'] = json_encode($data);
				}

				if($comentario != '')
				{
					$datosInsertar['suc_comentario'] = $comentario;
				}

				$idSuceso = $this->insert($datosInsertar);

				if($idSuceso !== FALSE)
				{
					return $idSuceso;
				}
			}
			
			return FALSE;
		}
	}