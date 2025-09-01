<?php
//Entidad de DB:Webapp Table:ws_articulo
class Articulos_Ds_Articulo extends Fw_Ds_Ds
{
    private $tableName = TBL_ARTICULO;

    function __construct()
    {
        $this->table = $this->tableName;
    }

    public function estadoArticulo($codigoArticulo)
    {
        $rsArticuloEstado = $this->getAll(array(
            'art_codigo' => $codigoArticulo
        ));

        if (count($rsArticuloEstado) == 0) return 1;

        if (count($rsArticuloEstado) > 0) {
            foreach ($rsArticuloEstado as $item) {
                if ((int) $item['art_estado'] == 1) {
                    return 1;
                }
            }
        }

        return 0;
    }
}
