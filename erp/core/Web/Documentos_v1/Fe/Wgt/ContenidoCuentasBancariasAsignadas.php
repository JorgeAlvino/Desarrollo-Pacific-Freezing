<?php

class Documentos_Fe_Wgt_ContenidoCuentasBancariasAsignadas
{
	public function render()
	{
		$idDocumento = $_POST['idDocumento'];

		$tblDcnDocumentoDcnRemitenteCuenta = new Documentos_Ds_DcnDocumentoDcnRemitenteCuenta();
		$rsDocumentoCuentas = $tblDcnDocumentoDcnRemitenteCuenta->getCuentasPorIdDocumento($idDocumento);

		$tblUsuario = new Usuarios_Ds_Usuario();
		$rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
		if ($rsUsuario['usu_nuevo_permiso'] == 0) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioModulo())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], MOD_DOCUMENTOS);
		} elseif ($rsUsuario['usu_nuevo_permiso'] == 1) {
			$tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], $_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], MOD_SUB_DOCUMENTO);
		}

		$volt = new Volt();

		if (count($rsDocumentoCuentas) > 0) {
			$volt->rsDocumentoCuentas = $rsDocumentoCuentas;
		}

		$volt->idTipo = $idTipo;
		$volt->tipoUsuario = $tipoUsuario;

		return $volt->render(DOCUMENTOS_FE_DIR . DS . 'tpl' . DS . 'wgt_contenido_cuentas_bancarias_asignadas.tpl');
	}
}
