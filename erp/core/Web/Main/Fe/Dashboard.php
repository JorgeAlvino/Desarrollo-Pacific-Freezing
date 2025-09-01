<?php

class Main_Fe_Dashboard
{
	public function render()
	{
		if (!bmgLogged(FE_USER_SESSION)) {
			bmgRedirect('/main/login');
		}

		header('Content-Type: application/json');
		
		$volt = new Volt();

		$tblUsuarioModulo = new Usuarios_Ds_UsuarioModulo();
		$tblDcnDocumento = new Documentos_Ds_DcnDocumento();
		$tblFondo = new Fondos_Ds_Fondo();
		$tblPrpOrdenPago = new Programacion_Ds_PrpOrdenPago();
		$tblPrpProgramacion = new Programacion_Ds_PrpProgramacion();
		$tblNoticia = new Noticias_Ds_Noticia();
		$tblNoticiaDetalle = new Noticias_Ds_NoticiaDetalle();

		$rsModulos = $tblUsuarioModulo->getListaUsuarioModulosActivos($_SESSION[FE_USER_SESSION]['usu_id']);
		$documentosPendientes = $tblDcnDocumento->getDocumentosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
		$fondosPendientes = $tblFondo->getFondosPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
		$ordenesPagoPendientes = $tblPrpOrdenPago->getOrdenesPagoPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
		$programacionesPendientes = $tblPrpProgramacion->getProgramacionesPendientes($_SESSION[FE_USER_SESSION]['usu_id']);
		$rsNoticia = $tblNoticia->getRow(['not_estado' => 1, 'not_eliminado' => 0]);
		$rsNoticiaDetalle = $tblNoticiaDetalle->getNoticiasNoLeidas($rsNoticia['not_id'], $_SESSION[FE_USER_SESSION]['usu_id']);
		
		
		$tblTareaTag = new Tareas_Ds_TareaTag();
        
        $rsTags = $tblTareaTag->getAll(['tart_prs_id' => $_SESSION[FE_USER_SESSION]['__persona']['prs_id'], 'tart_eliminado' => 0]);
        
        $tblUsuario = new Usuarios_Ds_Usuario();
        
        $rsUsuario = $tblUsuario->getRow(['usu_id' => $_SESSION[FE_USER_SESSION]['usu_id']]);
        
        $volt->rsTags = $rsTags;
        $volt->filterstring = $rsUsuario['usu_filter_dashboard'];
        $volt->filters = json_decode($rsUsuario['usu_filter_dashboard'])[0];

		$volt->rsModulos = $rsModulos;
		$volt->documentosPendientes = json_encode($documentosPendientes);
		$volt->fondosPendientes = json_encode($fondosPendientes);
		$volt->ordenesPagoPendientes = json_encode($ordenesPagoPendientes);
		$volt->programacionesPendientes = json_encode($programacionesPendientes);
		$volt->rsNoticia = $rsNoticia;
		$volt->rsNoticiaDetalle = $rsNoticiaDetalle;
		
		// Session //
		
		$volt->SessionPermiso = 'Usuario';
		$volt->SessionSubModulo = 'DashBoard';
		$volt->SessionModulo = 'DashBoard';
		

		sendJson($volt->render(MAIN_FE_DIR . DS . 'tpl' . DS . 'dashboard.tpl'));
	}
}
