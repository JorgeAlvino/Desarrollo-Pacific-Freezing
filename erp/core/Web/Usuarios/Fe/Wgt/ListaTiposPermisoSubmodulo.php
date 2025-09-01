<?php

class Usuarios_Fe_Wgt_ListaTiposPermisoSubmodulo
{
    public function render()
    {
        $idSubmodulo = $_POST['idSubmodulo'];

        $rsTiposPermisoSubmodulo = [];

        $default = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];

        if ($idSubmodulo == 8) {
            //8 Listado Pedidos
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 2, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 31) {
            //31 Listado Servicios
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'ADMINISTRADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 2, 'permiso_nombre' => 'CONTADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 3, 'permiso_nombre' => 'ENCARGADO',];
        } elseif ($idSubmodulo == 17 || $idSubmodulo == 63) {
            //17 Listado
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 2, 'permiso_nombre' => 'SUPERVISOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 3, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 25) {
            //25 Listado de permisos
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 2, 'permiso_nombre' => 'SUPERVISOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 3, 'permiso_nombre' => 'SUPERVISOR - ADMINISTRADOR',];
        } elseif ($idSubmodulo == 30) {
            //30 Listado de Comisiones
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 2, 'permiso_nombre' => 'SUPERVISOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 3, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 34 || $idSubmodulo == 51) {
            //34 Listado de documentos
            //51 Listado de documentos - nuevos
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_RECEPCIONISTA, 'permiso_nombre' => 'RECEPCIONISTA',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_OPERADOR, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_CONTADOR, 'permiso_nombre' => 'CONTADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_GERENCIAL, 'permiso_nombre' => 'GERENCIAL',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ALMACENERO, 'permiso_nombre' => 'ALMACENERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR_PLANTA, 'permiso_nombre' => 'ADMINISTRADOR DE PLANTA',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 39) {
            //39 Programación de pagos
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_GERENCIAL, 'permiso_nombre' => 'GERENCIAL',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
        } elseif ($idSubmodulo == 44) {
            //44 Listado órdenes pago
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_CONTADOR, 'permiso_nombre' => 'CONTADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_GERENCIAL, 'permiso_nombre' => 'GERENCIAL',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR_PLANTA, 'permiso_nombre' => 'ADMINISTRADOR DE PLANTA',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 47) {
            //47 Cuentas bancarias
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_GERENCIAL, 'permiso_nombre' => 'GERENCIAL',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR_PLANTA, 'permiso_nombre' => 'ADMINISTRADOR DE PLANTA',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 42) {
            //42 Listado de fondos
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_OPERADOR, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 43) {
            //43 Listado de rendiciones
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_OPERADOR, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_CONTADOR, 'permiso_nombre' => 'CONTADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_GERENCIAL, 'permiso_nombre' => 'GERENCIAL',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_FINANCIERO, 'permiso_nombre' => 'FINANCIERO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } elseif ($idSubmodulo == 46) {
            //46 Listado de encuestas
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => 1, 'permiso_nombre' => 'BÁSICO',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_OPERADOR, 'permiso_nombre' => 'OPERADOR',];
            $rsTiposPermisoSubmodulo[] = ['permiso_id' => ID_USUARIO_ADMINISTRADOR, 'permiso_nombre' => 'ADMINISTRADOR',];
        } else {
            $rsTiposPermisoSubmodulo[] = $default;
        }

        $volt = new Volt();

        $volt->rsTiposPermisoSubmodulo = $rsTiposPermisoSubmodulo;

        return $volt->render(USUARIOS_FE_DIR . DS . 'tpl' . DS . 'wgt_lista_tipos_permiso_submodulo.tpl');
    }
}
