<?php

class Main_Fe_Wgt_CodigosPrint
{
	public function render()
	{
		$generator = new \Picqer\Barcode\BarcodeGeneratorPNG();

		$tblTarjetaAsistencia = new Main_Ds_TarjetaAsistencia();

		$rsTarjetasAsistencia = $tblTarjetaAsistencia->getAll();

		if(count($rsTarjetasAsistencia) > 0)
		{
			foreach ($rsTarjetasAsistencia as $item)
			{
				echo '<div style="float:left; padding:40px 80px;"><img src="data:image/png;base64,' . base64_encode($generator->getBarcode($item['taa_codigo'], $generator::TYPE_CODE_128)) . '"><br />'.$item['taa_codigo'].'</div>';
			}
		}
		
	}
}