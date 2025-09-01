<?php

class Documentos_Fe_Wgt_ContenidoBuscarNotas
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];
		$ruc = $_POST['ruc'];

		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();

		$rsDcnDocumento = $tblDcnDocumento->getRow(['dcu_id' => $idDocumento]);
		$rsDcnDocumentos = $tblDcnDocumento->getNotasByRuc($ruc);

		if($rsDcnDocumento['dcu_nota_dcu_id'] != '')
		{
			$coincidencias = array('[', ']', '"');
			$notasAplicadas = str_replace($coincidencias, "", explode(',', $rsDcnDocumento['dcu_nota_dcu_id']));
			
			foreach($rsDcnDocumentos as $item)
			{
				$rsItemListaNotas['dcu_id'] = $item['dcu_id'];
				$rsItemListaNotas['dcu_usu_id_propietario'] = $item['dcu_usu_id_propietario'];
				$rsItemListaNotas['dcu_serie_numero'] = $item['dcu_serie_numero'];
				$rsItemListaNotas['concepto'] = $item['concepto'];
				$rsItemListaNotas['dcu_importe'] = $item['dcu_importe'];
				$rsItemListaNotas['tim_simbolo'] = $item['tim_simbolo'];
				$rsItemListaNotas['tnc_id'] = $item['tnc_id'];
				$rsItemListaNotas['tnd_id'] = $item['tnd_id'];

				if (in_array($item['dcu_id'], $notasAplicadas))
				{
					$rsItemListaNotas['muestra_boton'] = 1;
				}
				else
				{
					$rsItemListaNotas['muestra_boton'] = 0;
				}
				
				if($rsDcnDocumento['dcu_emp_id']==$item['dcu_emp_id'])
				{
					$listaNotasDisponibles[] = $rsItemListaNotas;
				}
			}
		}
		else
		{
			foreach($rsDcnDocumentos as $item)
			{
				$rsItemListaNotas['dcu_id'] = $item['dcu_id'];
				$rsItemListaNotas['dcu_usu_id_propietario'] = $item['dcu_usu_id_propietario'];
				$rsItemListaNotas['dcu_serie_numero'] = $item['dcu_serie_numero'];
				$rsItemListaNotas['concepto'] = $item['concepto'];
				$rsItemListaNotas['dcu_importe'] = $item['dcu_importe'];
				$rsItemListaNotas['tim_simbolo'] = $item['tim_simbolo'];
				$rsItemListaNotas['tnc_id'] = $item['tnc_id'];
				$rsItemListaNotas['tnd_id'] = $item['tnd_id'];
				
				if($rsDcnDocumento['dcu_emp_id']==$item['dcu_emp_id'])
				{
					$listaNotasDisponibles[] = $rsItemListaNotas;
				}
			}
		}
		
		if ($_SESSION[FE_USER_SESSION]['usu_id'] == $rsDcnDocumento['dcu_usu_id_propietario'])
		{
			$esPropietario = 1;
		}
		else
		{
			$esPropietario = 0;
		}

		$volt= new Volt();
		$volt->test_the_if = true;

		if(count($rsDcnDocumentos) > 0)
		{
			$volt->idDocumento = $idDocumento;
			$volt->esPropietario = $esPropietario;
			$volt->listaNotasDisponibles = $listaNotasDisponibles;
		}

		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_buscar_notas.tpl');
	}
}