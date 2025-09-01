<?php
	
//Entidad de DB:Webapp Table:ws_ruc

class Fw_Ds_Ruc extends Fw_Ds_DsCdn
{
	private $tableName = 'ws_ruc';

	function __construct()
	{
		global $dbCDN;
		parent::__construct($dbCDN);

		$this->table = $this->tableName;
	}

	public function getEmpresaRuc($ruc = '')
	{
		$rsEmpresa = FALSE;

		if($ruc != '')
		{
			$rsEmpresa = $this->getRow(['ruc' => $ruc]);

			if($rsEmpresa !== FALSE)
			{
				$tblUbigeo = new Main_Ds_Ubigeo();

				$ubigeo = $rsEmpresa['ubigeo'];

				$ubigeoDepartamento = $ubigeo[0].$ubigeo[1];
				$ubigeoProvincia = $ubigeoDepartamento.$ubigeo[2].$ubigeo[3];

				$rsDepartamento = $tblUbigeo->getRow(['ubg_codigo' => $ubigeoDepartamento]);
				$rsProvincia = $tblUbigeo->getRow(['ubg_codigo' => $ubigeoProvincia]);
				$rsDistrito = $tblUbigeo->getRow(['ubg_codigo' => $rsEmpresa['ubigeo']]);

				if($rsEmpresa['tipo_via'] !='-' && $rsEmpresa['tipo_via'] !='----')
	  		{
	  			$direccion.= $rsEmpresa['tipo_via'] . ' ';
	  		}					 
	  								
	  		if($rsEmpresa['nombre_via'] != '-')
	  		{
	  			$direccion.= $rsEmpresa['nombre_via']. ' ';
	  		}
	  			
	  		if($rsEmpresa['numero'] != '-')
	  		{
	  			$direccion.='NRO. ' . $rsEmpresa['numero']. ' ';
	  		}
	  								 
	  		if($rsEmpresa['interior'] != '-')
	  		{
	  			$direccion.='INT. ' . $rsEmpresa['interior'] . ' ';
	  		}
	  			
	  		if($rsEmpresa['departamento'] != '-')
	  		{
	  			$direccion.='DPTO. ' . $rsEmpresa['departamento'] . ' ';
	  		}
	  			
	  		if($rsEmpresa['manzana'] !='-')
	  		{
	  			$direccion.='MZA. ' . $rsEmpresa['manzana'] . ' ';
	  		}
	  			
	  		if($rsEmpresa['lote'] !='-')
	  		{
	  			$direccion.='LOTE. ' . $rsEmpresa['lote'] . ' ';
	  		}
	  			
	  		if($rsEmpresa['zona'] != '-')
	  		{
	  			$direccion.= $rsEmpresa['zona'] . ' ';
	  		}
	  			
	  		if($rsEmpresa['tipo_zona'] != '-')
	  		{
	  			$direccion.= $rsEmpresa['tipo_zona'] . ' ';
	  		}

	  		$rsEmpresa['direccion'] = trim($direccion). ' '.trim(mb_strtoupper($rsDistrito['ubg_nombre'])).'-'.trim(mb_strtoupper($rsProvincia['ubg_nombre'])).'-'.trim(mb_strtoupper($rsDepartamento['ubg_nombre']));
			}
		}

		return $rsEmpresa;
	}

	public function getClientesCodigo($datoValor = '')
	{
		global $dbCDN;

		$sql = new Fw_Ds_Select($dbCDN);

		$sql->select()
				->from(['cl' => $this->tableName]);
					//->where('cli_emp_id = :emp_id',['emp_id' => (int)$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id']], TRUE);
			
		/*if($datoValor != '')
		{
			$sql->where("CONCAT_WS(' ',ruc, razon_social) LIKE :valor", array('valor' => '%'.$datoValor.'%'), TRUE);
		}*/

		$sql->where('ruc LIKE :valor', ['valor' => $datoValor.'%'], TRUE);

		$sql->prepare();

		$rsClientes = $sql->fetchAll();

		$rsFormated = [];

		if($rsClientes !== FALSE)
		{
			foreach($rsClientes as $item)
			{
				$rsFormated[] = ['ruc' => $item['ruc'],
												 'ruc_razon_social' => $item['ruc'].' - '.$item['razon_social'],
												 'razon_social' => $item['razon_social']
												];
			}
		}

		return $rsFormated;
	}
}