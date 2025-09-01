<?php


class Documentos_Fe_Wgt_VistaPreviaGuia
{
    public function render()
    {
        $volt = new Volt();

        $idGuia = $_POST['idKey'];
		$tbl_guias = new Documentos_Ds_DcnDocumentoGuia();
		
		$guia=$tbl_guias->getRow(["guir_id"=>$idGuia]);
        $data = $guia;
        $json = json_decode($guia['guir_content_json']);
        $data['file'] = $json->file;
        $data['observacion'] = $json->observacion;
        $data['fecha_emision'] = $json->fecha_emision;
        $data['company']['ruc'] = $json->company->ruc;
        $data['company']['razonSocial'] = $json->company->razonSocial;
        $data['company']['nombreComercial'] = $json->company->nombreComercial;
        $data['company']['address'] = $json->company->address;
        $data['destinatario']['tipoDoc'] = $json->destinatario->tipoDoc;
        $data['destinatario']['numDoc'] = $json->destinatario->numDoc;
        $data['destinatario']['rznSocial'] = $json->destinatario->rznSocial;
        $data['destinatario']['address'] = $json->destinatario->address;
        $data['envio']['codTraslado'] = $json->envio->codTraslado;
        $data['envio']['desTraslado'] = $json->envio->desTraslado;
        $data['envio']['isIndTrasbordo'] = $json->envio->isIndTrasbordo;
        $data['envio']['modTraslado'] = $json->envio->modTraslado;
        $data['envio']['pesoTotal'] = $json->envio->pesoTotal;
        $data['partida']['direccion'] = $json->envio->partida->direccion;
        $data['llegada']['direccion'] = $json->envio->llegada->direccion;
        $detalles = [];
        $i = 1;
        foreach($json->details as $detail){
        	$detalle = array(
        		'item'=>$i,
        		'codigo'=>$detail->codigo,
        		'descripcion'=>$detail->descripcion,
        		'unidad'=>$detail->unidad,
        		'cantidad'=>$detail->cantidad,
        	);
        	$detalles[]=$detalle;
        	$i = $i + 1;
        }
        $data['detalles']=$detalles;
        $volt->guia = $data;
        $volt->json =json_encode($json);
        return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_vista_previa_guia.tpl');
    }
}