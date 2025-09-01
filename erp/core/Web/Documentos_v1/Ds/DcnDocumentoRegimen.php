<?php
	
//Entidad de DB:Webapp Table:ws_dcn_documento_regimen

class Documentos_Ds_DcnDocumentoRegimen extends Fw_Ds_Ds
{
	private $tableName = 'ws_dcn_documento_regimen';

	function __construct()
	{
		$this->table = $this->tableName;
	}

	public function mantenimientoRegimen($datosArray = [], $idDocumento = '')
	{
		if(is_array($datosArray) && $idDocumento != '')
		{
			$rsDcnDocumentoRegimen = $this->getRow(['dcr_dcu_id' => $idDocumento]);

			if($rsDcnDocumentoRegimen !== FALSE)
			{
				$this->update($datosArray, ['conditions' => 'dcr_id = ?', 'bind' => [$rsDcnDocumentoRegimen['dcr_id']]]);
			}
			else
			{
				$this->insert($datosArray);
			}
			return TRUE;
		}
		return FALSE;
	}

	public function consultaTipoRegimen($idDocumento = '')
	{
		if($idDocumento != '')
		{
			$rsDcnDocumentoRegimen = $this->getRow(['dcr_dcu_id' => $idDocumento]);

			if($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == ID_REGIMEN_DETRACCION)
			{
				$tipoRegimen = ['monto_detraccion' => $rsDcnDocumentoRegimen['drc_monto_pct'], 'monto_retencion' => '- - -'];
			}
			elseif($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == ID_REGIMEN_RETENCION)
			{
				$tipoRegimen = ['monto_detraccion' => '- - -', 'monto_retencion' => $rsDcnDocumentoRegimen['drc_monto_pct']];
			}
			elseif($rsDcnDocumentoRegimen['dcr_tipo_regimen'] == ID_REGIMEN_PERCEPCION)
			{
				$tipoRegimen = ['monto_detraccion' => '- - -', 'monto_retencion' => '- - -'];
			}
			else
			{
				$tipoRegimen = 1;
			}

			return $tipoRegimen;
		}
	}
}