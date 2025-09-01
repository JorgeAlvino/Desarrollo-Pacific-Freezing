<?php

class Transportes_Fe_GestionTransportes
{
    public function render()
    {
    	
    /*	$html = '
	<map name="image-map">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="180,72,174,160,169,169,157,176,62,205,66,78,72,70" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="199,40,192,155,197,163,204,164,243,157,274,152,315,149,337,147,344,140,350,47,346,40" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="371,41,507,43,511,49,507,139,505,148,496,150,367,147,360,142,357,135,363,45" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="520,145,525,45,529,42,667,45,672,50,672,145,668,152,526,149" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="688,146,689,52,694,45,835,49,837,54,836,147,833,154,690,153" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="854,49,990,52,993,58,997,150,991,157,854,154,849,148,851,54,854,49,990,52" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="1009,153,1010,56,1014,52,1146,56,1151,63,1156,155,1151,161,1018,159" shape="poly">
    <area target="" alt="Ventana Lateral" title="Ventana Lateral" href="" coords="1166,153,1164,62,1166,56,1258,58,1263,65,1263,149,1243,159,1213,162,1167,161" shape="poly">
    <area target="" alt="Parte Lateral" title="Parte Lateral" href="" coords="215,316,210,283,215,262,223,248,238,238,257,233,283,234,297,235,314,246,325,258,331,272,332,286,333,317,632,323,856,328,857,294,865,268,883,252,899,246,918,245,941,246,956,252,968,263,976,279,978,290,978,310,975,328,1198,328,1270,303,1283,303,1298,291,1304,268,1305,205,1303,153,1276,150,1262,159,1241,163,1223,167,1200,168,781,162,373,155,335,155,238,164,152,185,49,216,50,312" shape="poly">
    <area target="" alt="Rueda Delantera" title="Rueda Delantera" href="" coords="277,297,55" shape="circle">
    <area target="" alt="Rueda Trasera" title="Rueda Trasera" href="" coords="915,309,57" shape="circle">
</map>';
		
		// Cargar el HTML en un DOMDocument
		$doc = new DOMDocument();
		libxml_use_internal_errors(true);
		$doc->loadHTML($html);
		libxml_clear_errors();
		
		// Obtener todas las etiquetas <area>
		$areas = $doc->getElementsByTagName('area');
		
		$datos = [];
		
		$tblTransporteMapArea = new Transportes_Ds_TransporteMapArea();
		
		// Recorrer cada <area> y obtener sus atributos
		foreach ($areas as $area) {
			
			$tblTransporteMapArea->insert([
				'tran_map_area__tran_uni_file_id' => 71,
				'tran_map_area_name' => $area->getAttribute('title'),
				'tran_map_area_coords' => $area->getAttribute('coords'),
				'tran_map_area_shape' => $area->getAttribute('shape')
				]);
		    
		}
		    	
  
    	*/

        $volt = new Volt();
        
        $tipoUsuario = (new Usuarios_Ds_UsuarioEmpresaLocalidadModuloPermiso())->getTipoUsuario($_SESSION[FE_USER_SESSION]['usu_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_entorno_trabajo']['emp_id'], 
        																						$_SESSION[FE_USER_SESSION]['__persona_empresa_organizacion_entorno_trabajo']['emo_loc_id'], 
        																						MOD_SUB_GESTION_TRANSPORTES);
		$volt->usuario = $_SESSION[FE_USER_SESSION]['usu_id'];
		
		$tblUsuarioTipo = new Usuarios_Ds_UsuarioTipo();
        $tipoUsuarioFormat = $tblUsuarioTipo->getRow(['ust_id' => $tipoUsuario]);
        
        $volt->tipoUsuario = $tipoUsuario;
        
        $volt->SessionPermiso = $tipoUsuarioFormat['ust_nombre'];
		$volt->SessionSubModulo = 'Gestión de Transportes';
		$volt->SessionModulo = 'Transportes';
		
        sendJson($volt->render(TRANSPORTES_FE_DIR . DS . 'tpl' . DS . 'gestion_transportes.tpl'));
    }
}
