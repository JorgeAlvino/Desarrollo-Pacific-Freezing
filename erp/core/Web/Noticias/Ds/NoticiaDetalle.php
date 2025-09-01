<?php

//Entidad de DB:Webapp Table:ws_noticia_detalle

class Noticias_Ds_NoticiaDetalle extends Fw_Ds_Ds
{
    private $tableName = 'ws_noticia_detalle'; //TBL_NOTICIA_DETALLE;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    function getNoticiasNoLeidas($idNoticia, $idUsuario)
    {
        $sql = new Fw_Ds_Select();
        $sql->select()
            ->from(array('nd' => $this->tableName))
            ->joinLeft(['nda' => TBL_NOTICIA_DETALLE_ADJUNTO], 'nda.nda_nod_id = nd.nod_id')
            ->where('nd.nod_not_id = :idNoticia', array('idNoticia' => $idNoticia), true)
            ->where('nd.nod_estado = :estado', array('estado' => ID_NOTICIA_DETALLE_ESTADO_ACTIVADO), true)
            ->where('nd.nod_eliminado = :eliminado', array('eliminado' => 0), true);
        $sql->order('nod_id desc');
        $sql->prepare();
        $rsNoticiasDetalle = $sql->fetchAll();


        $sql = new Fw_Ds_Select();
        $sql->select()
            ->from(array('ndul' => TBL_NOTICIA_DETALLE_USUARIO_LEIDO), ['ids' => 'group_concat(ndul.nodul_nod_id)'])
            ->where('ndul.nodul_usu_id = :idUsuario', ['idUsuario' => $idUsuario], true);
        $sql->prepare();
        $rsNoticiasLeidas = $sql->fetchRow();
        $idsNoticiaDetalleLeido = explode(',', $rsNoticiasLeidas['ids']);

        foreach ($rsNoticiasDetalle as $key => $item) {
            if (in_array($item['nod_id'], $idsNoticiaDetalleLeido) || $item['nda_eliminado'] == 1) {
                unset($rsNoticiasDetalle[$key]);
            }
        }
        setlocale(LC_ALL,"es_ES");
        
        $meses = array("Enero","Febrero","Marzo","Abril","Mayo","Junio","Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre");
        
        foreach ($rsNoticiasDetalle as $key => $item) {
        	
        $rsNoticiasDetalle[$key]['nod_fecha_publicacion'] =  $meses[date("n", strtotime($item['nod_fecha_created_']))-1].date(" j, Y, g:i a", strtotime($item['nod_fecha_created_']));
        //$rsNoticiasDetalle[$key]['nod_fecha_publicacion'] =  date("Y-m-d", strtotime($item['nod_fecha_created_']));
        	//$newDate = date("Y-m-d", strtotime($item['nod_fecha_created_']));
        	
        	//$rsNoticiasDetalle[$key]['nod_fecha_publicacion'] = strftime("%A, %d de %B de %Y",  strtotime("2023-05-23") );
        	
        	//$rsNoticiasDetalle[$key]['nod_fecha_publicacion'] = (new DateTime($item['nod_fecha_created_']))->format('d/m/Y g:i a');
        }

        return $rsNoticiasDetalle;
    }
}
