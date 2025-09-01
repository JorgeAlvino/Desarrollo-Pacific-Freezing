<?php

class Documentos_Fe_Wgt_ListaTipoDocumentos
{
    public function render()
    {
        $idClase = $_POST['idClaseDocumento'];
        $idTipo = $_POST['idTipo'];
        $idFondoDetalle = $_POST['idFondoDetalle'];

        $tblTipoDocumento = new Documentos_Ds_DcnTipoDocumento();

        /*if($idFondoDetalle == '')
		{
			$rsTiposDocumento = $tblTipoDocumento->getAllExcept($idClase, 3, 'tdo_nombre');
		}
		else
		{
			$rsTiposDocumento = $tblTipoDocumento->getAllInOrder(['tdo_cdo_id' => $idClase], 'tdo_nombre');
		}*/

        $rsTiposDocumento = $tblTipoDocumento->getAllInOrder(['tdo_cdo_id' => $idClase, 'tdo_estado' => 1], 'tdo_nombre');

        $volt = new Volt();
        $volt->test_the_if = true;

        $volt->rsTiposDocumento = $rsTiposDocumento;
        $volt->idTipo = $idTipo;

        return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_tipos_documento.tpl');
    }
}
