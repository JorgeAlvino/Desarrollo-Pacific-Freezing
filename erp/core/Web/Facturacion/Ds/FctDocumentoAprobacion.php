<?php
	
	//Entidad de DB:Webapp Table:ws_fct_documento_aprobacion

	class Facturacion_Ds_FctDocumentoAprobacion extends Fw_Ds_Ds
	{
		private $tableName = TBL_FCT_DOCUMENTO_APROBACION;

		function __construct()
		{
			$this->table = $this->tableName;
		}

		public function getAprobaciones($idFctDocumento = '')
		{
			if($idFctDocumento != '')
			{
				$rsAprobaciones = $this->getAll(['dca_doc_id' => $idFctDocumento]);

				if(count($rsAprobaciones) > 0)
				{
					$tblUsuario = new Usuarios_Ds_Usuario();
					$tblPersona = new Personas_Ds_Persona();

					foreach($rsAprobaciones as $key => $val)
					{
						$fechaAprobacion = new DateTime($val['dca_fecha_registro'] . ' ' . $val['dca_hora_registro']);

						$rsAprobaciones[$key]['fecha_aprobacion_format'] = $fechaAprobacion->format('d/m/Y');
						$rsAprobaciones[$key]['hora_aprobacion_format'] = $fechaAprobacion->format('G:i A');

						$idPersona = $tblUsuario->getIdPersonaByIdUsuario($val['dca_usu_id']);
						$rsUsuarioPersona = $tblPersona->getPersonaOrganizacionAreaCargo($idPersona);

						$rsAprobaciones[$key]['persona'] = $rsUsuarioPersona;
					}
				}

				return $rsAprobaciones;
			}

			return [];
		}
	}