#! /bin/php -c /etc/php.ini 
<?php

require_once(dirname(dirname(__FILE__)) . '/core/mssql_lima.php');

//regCronLog('Inició', 'syncTipoCambio');


$empresaCodigo = '024';

$tblTipoCambio = new Facturacion_Ds_FctTipoMonedaCambio();


$fechaHoy = new DateTime();

$rsTipoCambio = $tblTipoCambio->getRow(['tmc_fecha_registro' => $fechaHoy->format('Y-m-d')]);

if($rsTipoCambio === FALSE)
{
	$listaMonedas = ['ME' => 2, 'MN' => 1];

	$rsSqlTipoCambio = Fw_Ds_MsSqlPivot::mainGetTipoCambio($empresaCodigo . 'BDCONTABILIDAD');

	if(count($rsSqlTipoCambio) > 0)
	{
		$rsSqlTipoCambio = $rsSqlTipoCambio[0];
		
		$datosTipoCambio = ['tmc_tim_id' => $listaMonedas[$rsSqlTipoCambio['TIPOMON_CODIGO']],
												'tmc_fecha' => trim($rsSqlTipoCambio['TIPOCAMB_FECHA']),
												'tmc_compra' => trim(str_replace(',', '.', $rsSqlTipoCambio['TIPOCAMB_COMPRA'])),
												'tmc_compra_eq' => trim(str_replace(',', '.', $rsSqlTipoCambio['TIPOCAMB_EQCOMPRA'])),
												'tmc_venta' => trim(str_replace(',', '.', $rsSqlTipoCambio['TIPOCAMB_VENTA'])),
												'tmc_venta_eq' => trim(str_replace(',', '.', $rsSqlTipoCambio['TIPOCAMB_EQVENTA'])),
												'tmc_fecha_registro' => $fechaHoy->format('Y-m-d'),
												'tmc_hora_registro' => $fechaHoy->format('H:i:s')
											 ];

		var_dump($datosTipoCambio);
    
    $tblTipoCambio->insert($datosTipoCambio);
	}
}
else
{
	echo 'Ya esta registrado el tipo de cambio del día';
}

//regCronLog('Finalizó', 'syncTipoCambio');