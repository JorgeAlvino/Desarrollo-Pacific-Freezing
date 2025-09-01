<?php

class Noticias_Fe_Wgt_ContenidoEditarNoticiaDetalle
{
    public function render()
    {
        $idItem = $_POST['idItem'];

        $tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

        $item = $tblNoticiaDetalle->getRow(['nod_id' => $idItem]);
        
        $tblNoticiaDetalleAdjunto = new Noticias_Ds_NoticiaDetalleAdjunto();
        
        $adjunto = $tblNoticiaDetalleAdjunto->getRow(['nda_nod_id' => $item['nod_id'],'nda_eliminado' => 0]);

        $volt = new Volt();

        $volt->item = $item;
        $volt->adjunto = $adjunto;

        echo $volt->render(NOTICIAS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_editar_noticia_detalle.tpl');
    }
}
