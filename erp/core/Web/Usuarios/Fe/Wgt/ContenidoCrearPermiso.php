<?php

class Usuarios_Fe_Wgt_ContenidoCrearPermiso
{
    public function render()
    {
        $idUsuario = $_POST['idUsuario'];

        $rsEmpresas = (new Empresas_Ds_Empresa())->getAll(['emp_estado' => 1]);
        $rsModulos = (new Fw_Ds_Modulo())->getAll(['mod_principal_id' => 1, 'mod_estado' => 1, 'mod_visible' => 0]);

        $volt = new Volt();
        $volt->idUsuario = $idUsuario;
        $volt->rsEmpresas = $rsEmpresas;
        $volt->rsModulos = $rsModulos;

        return $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_crear_permiso.tpl');
    }
}
