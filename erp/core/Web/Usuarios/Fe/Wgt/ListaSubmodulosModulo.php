<?php

class Usuarios_Fe_Wgt_ListaSubmodulosModulo
{
    public function render()
    {
        $idModulo = $_POST['idModulo'];

        $tblModulo = new Fw_Ds_Modulo();

        $rsSubmodulos = $tblModulo->getAll(['mod_padre_id' => $idModulo, 'mod_estado' => 1, 'mod_visible' => 0]);

        $volt = new Volt();

        $volt->rsSubmodulos = $rsSubmodulos;

        return $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_submodulos_modulo.tpl');
    }
}
