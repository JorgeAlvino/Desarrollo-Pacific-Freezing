<?php

namespace Api;

define('TBL_ANIO'             , 'app_anio');
define('TBL_FASE'             , 'app_fase');
define('TBL_FASE_TIPO'        , 'app_fase_tipo');

define('TBL_NIVEL_ACADEMICO'  , 'app_nivel_academico');
define('TBL_NIVEL_TIPO'       , 'app_nivel_tipo');
define('TBL_NIVEL_FASE'       , 'app_nivel_fase');

define('TBL_PERIODO'          , 'app_periodo');
define('TBL_GRADO_BASE'       , 'app_grado_base');
define('TBL_GRADO_ANIO'       , 'app_grado_anio');
define('TBL_SECCION'          , 'app_seccion');
define('TBL_TURNO'            , 'app_turno');
define('TBL_CURSO'						, 'app_curso');
define('TBL_GRADO_HAS_CURSO'  , 'app_grado_has_app_curso');
define('TBL_CURRICULAR'				, 'app_curricular');
define('TBL_NOTA'							, 'app_nota');

define('TBL_CALIFICACION_TIPO', 'app_calificacion_tipo');

define('TBL_LIBRETA'          , 'app_libreta');
define('TBL_LIBRETA_REPORTE'  , 'app_libreta_reporte');

define('TREP_INDICADOR_PADRE'  , 1 );
define('TREP_CAPACIDAD'        , 2 );
define('TREP_PERIODO'          , 3 );
define('TREP_CURSO'            , 4 );
define('TREP_SECCION'          , 5 );
define('TREP_GRADO'            , 6 );

define('TRES_PERIODO'          , 1 );
define('TRES_ANUAL'            , 2 );

define('NO_PARENT', 0);

// Nodos Curricular
define('CNO_ANIO', 1);
define('CNO_FASE', 2);
define('CNO_PERIODO', 3);
define('CNO_CAPACIDAD', 4);
define('CNO_INDICADOR_PADRE', 5);
define('CNO_INDICADOR_HIJO', 6);

class Libretatest{

  # Fase 1
  public function generarLibretaNivelBase( $alu_id, $data, $not_id )
	{
    //if( !empty($alu_id) && $data != "" && is_array($data) && $not_id != "" )
    if( !empty($alu_id) && $data != "" && is_array($data) )
		{
    
      global $db;
      
      $date = new \Zend_Date();  
      
      $select = $db->select()
                   ->from( TBL_LIBRETA )
                   ->where( 'app_alumno_alu_id=?', $alu_id )
                   ->where( 'lib_anio_nombre=?', $date->get('Y') )
                   ;
                   
      $libreta = $db->fetchRow( $select );
      
      if( $libreta )
      {
        $lib_id = $libreta->lib_id;
      }
      else
      {
        $row = array( 'app_alumno_alu_id'  => $alu_id,
                    'lib_anio_nombre'    => $date->get('Y'),
                    'lib_fecha_creacion' => $date->get('YYYY-MM-dd'),
                    'lib_hora_creacion'  => $date->get('hh:mm:ss'),
                    'lib_estado'         => 1
                    );

        $lib_id = \Ds::insert( TBL_LIBRETA, $row );


      } 

      Libreta::generarLibretaNivelSuperior( $alu_id, $data , $not_id , $lib_id) ; 
      
    }
		else
		{
      return false;
    }
  }

  # Fase 2
  public function generarLibretaNivelSuperior( $alu_id, $data , $not_id , $lib_id)
	{
    //if( !empty($alu_id) && $data != "" && is_array($data) && $not_id != "" )
    if( !empty($alu_id) && $data != "" && is_array($data) )
		{
    
      global $db;
      
      $date = new \Zend_Date();  
      
      $select = $db->select()
                   ->from( TBL_LIBRETA )
                   ->where( 'app_alumno_alu_id=?', $alu_id )
                   ->where( 'lib_anio_nombre=?', $date->get('Y') )
                   ;
                   
      $libreta = $db->fetchRow( $select );
      
      if( $libreta )
      {
        $lib_id = $libreta->lib_id;

        if( $data[0] != "" && $data[1] != "" && $data[2] != "" && $data[3] != "" && $data[4] != "" )
        {

          $nivelesProcess = array(
                                  array('id'=>TREP_INDICADOR_PADRE,'nombre'=>'Indicador Padre','tresultado'=>TRES_PERIODO,'limiteMeta'=>14,'listo'=>true),
                                  array('id'=>TREP_CAPACIDAD      ,'nombre'=>'Capacidad'      ,'tresultado'=>TRES_PERIODO,'limiteMeta'=>13,'listo'=>true),
                                  array('id'=>TREP_PERIODO        ,'nombre'=>'Periodo'        ,'tresultado'=>TRES_PERIODO,'limiteMeta'=>12,'listo'=>true),
                                  array('id'=>TREP_CURSO          ,'nombre'=>'Curso'          ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>11,'listo'=>true),
                                  array('id'=>TREP_SECCION        ,'nombre'=>'Seccion'        ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>10,'listo'=>false),
                                  array('id'=>TREP_GRADO          ,'nombre'=>'Grado'          ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>9,'listo'=>false)

                                );

          $cur_id    = $data[0];
          $gra_id    = $data[1];
          $sec_id    = $data[2]; 
          $capind_id = $data[3];
          $peri_id   = $data[4];
          $curri_id  = $data[5];

          $select = $db->select()
                    ->from( array( 'c' => TBL_CURSO  ) )
                    ->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
                    ->where( 'gc.app_curso_cur_id=?', $cur_id)
                    ->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

          $gradoCurso = $db->fetchRow($select);

          if($gradoCurso)
					{

            if($gradoCurso->cur_parent != NO_PARENT)
						{
              $rlib_parent_sub = $gradoCurso->gracur_id;

              $select = $db->select()
                      ->from( array( 'c' => TBL_CURSO  ) )
                      ->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
                      ->where( 'gc.app_curso_cur_id=?', $gradoCurso->cur_parent)
                      ->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

              $gradoCursoProto = $db->fetchRow($select);

              if($gradoCursoProto)
							{

                $gracur_id         = $gradoCursoProto->gracur_id;
                $cur_id            = $gradoCursoProto->cur_id;

              }
							else
							{
                return false;
              }
            }
						else
						{
              $gracur_id       = $gradoCurso->gracur_id;
              $rlib_parent_sub = NO_PARENT;
            }

						
            /*$dataInicialLib    = array( $gra_id, $sec_id, $cur_id );
        
            $codigo_referencia = Libreta::obtenerReporteCodigoReferencia( $dataInicialLib );*/
          
            $curso_capacidad   = \Ds::get( TBL_CAPACIDAD_INDICADOR, 'capind_id', $capind_id );

            $curcap_id         = $curso_capacidad->app_curso_capacidad_curcap_id;

            $metadataApp       = array();


            foreach ($nivelesProcess as $p)
						{            
              if($p['listo'])
							{
                $enlace_codigo = $codigo_referencia['codigo'];

                //$enlace_codigo = "";

                switch ($p['id'])
								{
                  case TREP_INDICADOR_PADRE:
                    
                    $enlace_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id.
                                                     $curcap_id;   

                    $referencia_codigo                  =  $enlace_codigo.$capind_id;                                                               

                    $rlib_parent_sub_before       =  $rlib_parent_sub;
                  break;
                  case TREP_CAPACIDAD:
                    /*$this_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id.
                                                     $curcap_id;*/

                    $enlace_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id;   

                    $referencia_codigo                  =  $enlace_codigo.$curcap_id;                                  


                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                
                  break;
                  case TREP_PERIODO:
                    /*$this_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id;*/

                    $enlace_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id;   

                    $referencia_codigo                  =  $enlace_codigo.$peri_id;                                   

                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                 
                  break;
                  case TREP_CURSO :
                    /*$this_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id; */

                    $enlace_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id;   

                    $referencia_codigo                  =  $enlace_codigo.$gracur_id;                                   

                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                
                  break;
                  case TREP_SECCION:
                    /*$this_codigo                 .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id;*/

                    $enlace_codigo                 .=  $alu_id.
                                                     $gra_id;   

                    $referencia_codigo                  =  $enlace_codigo.$sec_id;                                  

                    $rlib_parent_sub_before       =  NO_PARENT;                                
                  break;
                  case TREP_GRADO:
                   /* $this_codigo                 .=  $alu_id.
                                                     $gra_id;*/

                    $enlace_codigo                 .=  $alu_id;   

                    $referencia_codigo                  =  $enlace_codigo.$gra_id;
                                                     
                    $rlib_parent_sub_before       =  NO_PARENT;                                
                  break;                  
                }

                if($p['id'] > TREP_CURSO )
								{

                  $rlib_parent_sub = NO_PARENT;
                }

                $select  = $db->select()
                              ->from( TBL_LIBRETA_REPORTE )
                              ->where('rlib_codigo_referencia=?',$referencia_codigo)
                              ->where('rlib_parent_sub=?',$rlib_parent_sub);

                $reporte = $db->fetchRow( $select );

                #----------------------------------------------------------------------------------------------------

                if($p['id'] == TREP_INDICADOR_PADRE )
								{

                  # Agregar datos a Metadata
                  array_push( $codigo_referencia['metadata'] , (string)$alu_id);
                  array_push( $codigo_referencia['metadata'] , (string)$gra_id);
                  array_push( $codigo_referencia['metadata'] , (string)$sec_id);
                  array_push( $codigo_referencia['metadata'] , (string)$gracur_id);
                  array_push( $codigo_referencia['metadata'] , (string)$peri_id);
                  array_push( $codigo_referencia['metadata'] , (string)$curcap_id);
                  array_push( $codigo_referencia['metadata'] , (string)$capind_id);

                  $metadataApp = $codigo_referencia['metadata'];
                     
                  if( $reporte )
									{
                    if($not_id!="")
										{
                      $grupoDeNotas = json_decode( $reporte->rlib_notas );

                      $agregar = true;
                      foreach ($grupoDeNotas as $n)
											{
                        if($n==$not_id)
												{
                          $agregar = false;
                          break;
                        }
                      }

                      if($agregar)
											{
                        array_push( $grupoDeNotas,  $not_id);
                      }
                      
                      $rowNot = array( 'rlib_notas' => json_encode($grupoDeNotas) );
                          
                      \Ds::update( TBL_LIBRETA_REPORTE, $rowNot , 'rlib_id', $reporte->rlib_id );

                    }
                  }
									else
									{
										
										$rowNota = array('nt_app_alumno_alu_id' => $alu_id,
																		 'nt_tipo' => '',
																		 'nt_app_curricular_curri_id' => $curri_id,
																		 'app_libreta_lib_id' => $lib_id);
										
                    $codigoMeta   = json_encode($codigo_referencia['metadata']);

                    $grupoDeNotas = array();

                    array_push( $grupoDeNotas,  $not_id); 

                    $rowLib = array(  'app_libreta_lib_id'                  => $lib_id,
                                      'app_libreta_tipo_reporte_trlib_id'   => $p['id'],
                                      'app_libreta_tipo_resultado_tslib_id' => $p['tresultado'],
                                      'rlib_codigo_referencia'              => $referencia_codigo,
                                      'rlib_codigo_enlace'                  => $enlace_codigo,
                                      'rlib_notas'                          => json_encode($grupoDeNotas),
                                      'rlib_metadata'                       => $codigoMeta,
                                      'rlib_parent_sub'                     => $rlib_parent_sub
                                      );        
                        
                    $rlib_id = \Ds::insert( TBL_LIBRETA_REPORTE , $rowLib );
                  }
                }
								else
								{
									// comentado por que se repite
                  /*$select  = $db->select()
                              ->from( TBL_LIBRETA_REPORTE )
                              ->where('rlib_codigo_referencia=?',$referencia_codigo)
                              ->where('rlib_parent_sub=?',$rlib_parent_sub);

                  $reporte = $db->fetchRow( $select );*/

                  //$codMeta = Libreta::obtenerMetadataEnProceso($metadataApp, $p['limiteMeta']+1);

                  /*if($p['id'] != TREP_CURSO ){

                    $rlib_parent_sub = NO_PARENT;
                  }*/

                  $select  = $db->select()
                                    ->from( TBL_LIBRETA_REPORTE )
                                    ->where('rlib_codigo_enlace=?',$referencia_codigo)
                                    ->where('rlib_parent_sub=?',$rlib_parent_sub_before);

                  $rows    = $db->fetchAll( $select );

                  $grupoDeNotas = array();

                  if($rows)
									{
                    foreach ($rows as $r)
										{
                      array_push( $grupoDeNotas,  (string)$r->rlib_id );
                    }
                  }

                  if( $reporte )
									{
                    $rowNot = array( 'rlib_notas' => json_encode($grupoDeNotas) );
                      
                    \Ds::update( TBL_LIBRETA_REPORTE, $rowNot , 'rlib_id', $reporte->rlib_id );
                  }
									else
									{
                    $protoMeta = Libreta::obtenerMetadataEnProceso($metadataApp, $p['limiteMeta'],'-');

                    $codigoMeta = explode('-', $protoMeta);

                    $rowLib = array(    'app_libreta_lib_id'                  => $lib_id,
                                        'app_libreta_tipo_reporte_trlib_id'   => $p['id'],
                                        'app_libreta_tipo_resultado_tslib_id' => $p['tresultado'],
                                        'rlib_codigo_referencia'              => $referencia_codigo,
                                        'rlib_codigo_enlace'                  => $enlace_codigo,
                                        'rlib_notas'                          => json_encode($grupoDeNotas),
                                        'rlib_metadata'                       => json_encode($codigoMeta),
                                        'rlib_parent_sub'                     => $rlib_parent_sub
                                        ); 
                      
                    $rlib_id = \Ds::insert( TBL_LIBRETA_REPORTE , $rowLib );
                  }
                }
              }
            }
          }
					else
					{
            return false;
          }
        }
				else
				{
          return false;
        }      
      }
			else
			{
        return false;
      }      
    }
		else
		{
      return false;
    }
  }

  # Devuelve un codi  go de referencia para utilizarse en los promedios.
  public function obtenerReporteCodigoReferencia($data="",$proporcion=""){

    # PASAR POR PARAMETRO 
    /*
      ID GRADO ANIO
      ID SECCION
      ID CURSO
    */

    if($data!="" && is_array( $data )){

      if( $data[0]!=""&&
          $data[1]!=""&&
          $data[2]!="" ){

        $gra_id = $data[0];
        $sec_id = $data[1];
        $cur_id = $data[2];

        global $db;


        $select = $db->select()
                ->from(array('a'=>TBL_ANIO))
                ->joinLeft(array('ga'=>TBL_GRADO_ANIO),'ga.app_anio_anio_id=a.anio_id')
                ->joinLeft(array('gb'=>TBL_GRADO_BASE),'ga.app_grado_base_grb_id=gb.grb_id')
                ->where('ga.gra_id=?',$gra_id);

        $postData = $db->fetchRow( $select );



        if($postData){

          $anio_id = $postData->anio_id;
          $grb_id  = $postData->grb_id;

          $select = $db->select()
                ->from(array('a'=>TBL_ANIO))
                ->joinLeft(array('na'=>TBL_NIVEL_ACADEMICO),'na.app_anio_anio_id=a.anio_id')
                ->joinLeft(array('t'=>TBL_TURNO),'na.app_turno_tur_id=t.tur_id')
                ->joinLeft(array('nt'=>TBL_NIVEL_TIPO),'na.app_nivel_tipo_tnivel_id=nt.tnivel_id')
                ->joinLeft(array('nf'=>TBL_NIVEL_FASE),'nf.app_nivel_academico_nivel_id=na.nivel_id')
                ->joinLeft(array('ft'=>TBL_FASE_TIPO),'nf.app_fase_tipo_fase_id=ft.fase_id')
                ->where('a.anio_id=?',$anio_id);

          $postData = $db->fetchRow( $select );


          if( $postData ){

            $tur_id    = $postData->tur_id;
            $nifa_id   = $postData->nifa_id;


            # CONCATENACION DE CODIGO DE REFERENCIA
            # MODELO A NF T GB GA S GRACUR

            $maximo = 7;

            if($proporcion != ""){

              if($proporcion == 0 || $proporcion >= $maximo || !is_numeric($proporcion) ){
                $hasta = $maximo;
              }else{
                $hasta = $proporcion;
              }

            }else{
              $hasta = $maximo;
            }

            for ($i=1; $i <= $hasta ; $i++) { 
                if ($i == 1) {$codigo .= $anio_id;}
                if ($i == 2) {$codigo .= $nifa_id;}
                if ($i == 3) {$codigo .= $tur_id;}
                if ($i == 4) {$codigo .= $grb_id;}
                if ($i == 5) {$codigo .= $gra_id;}
                if ($i == 6) {$codigo .= $sec_id;}
                if ($i == 7) {$codigo .= $cur_id;}
            }


            $metadata = array();

            for ($i=1; $i <= $maximo ; $i++) { 
                if ($i == 1) {array_push($metadata,(string)$anio_id); }
                if ($i == 2) {array_push($metadata,(string)$nifa_id); }
                if ($i == 3) {array_push($metadata,(string)$tur_id); }
                if ($i == 4) {array_push($metadata,(string)$grb_id); }
                if ($i == 5) {array_push($metadata,(string)$gra_id); }
                if ($i == 6) {array_push($metadata,(string)$sec_id); }
                if ($i == 7) {array_push($metadata,(string)$cur_id); }
            }            

            return $ret = array('codigo'    =>$codigo,
                                'metadata'  =>$metadata
                      );

          }else{
            return false;
          }

        }else{
          return false;
        }
  

      }else{
        return false;
      }


    }else{
      return false;
    }
  }

  public function obtenerMetadataEnProceso($metadata,$limite,$separator=""){

    if(is_array($metadata)){

      $metadataEnString = "";


      $first = true;

      for ($i=0; $i < $limite ; $i++) { 
        
        if($separator!=""){

          if($first){
            $metadataEnString = $metadata[$i];
            $first            = false;
          }else{
            $metadataEnString .= $separator.$metadata[$i];
          }

        }else{

          $metadataEnString .= $metadata[$i];

        }

      }

      if($metadataEnString != ""){
        return $metadataEnString;
      }else{
        return false;
      }
      

    }else{
      return false;
    }

  }

  public function eliminarIndicadorHijo( $data )
  {

    # ELIMINA TODOS LOS REGISTRO ENLAZADOS AL INDICADOR HIJO:

    # 1. OBTIENE TODOS LOS ALUMNOS DE LA SECCION
    # 2. OBTIENE EL GRADO_CURSO PARA COMPRABAR SI ES SUBCURSO
    # 3. SE ITERA LOS ALUMNOS ENCONTRADOS
    #    -> SE OBTIENE EL REPORTE DE LIBRETA DEL ALUMNO EN DONDE SE ENCUENTRA EL INDICADOR HIJO
    #       CON EL CODIGO DE REFERENCIA DEL REPORTE
    #    -> SE OBTIENE LA NOTA A BORRAR CON EL IDNOTA Y EL IDALUMNO
    #    -> SE EXTRAE LA NOTA A BORRAR Y SE ACTUALIZA DEL REPORTE
    #    -> SE ELIMINA LA NOTA
    # 4. SE ELIMINA EL INDICADOR HIJO (CURRI_ID) 


    if( $data != "" && is_array($data) )
    {
      if( $data[0] != "" && $data[1] != "" && $data[2] != "" && $data[3] != "" && $data[4] != "" && $data[5] != ""  && $data[6] != "" )
      {
        $cur_id    = $data[0];
        $gra_id    = $data[1];
        $sec_id    = $data[2];
        $curri_id  = $data[3];   
        $capind_id = $data[4];
        $peri_id   = $data[5];
        //Tipo vista puede ser usado como informacion de referencia
        $tipo_vista= $data[6];
        
        global $db;
    
        $select = $db->select()
                           ->from( array( 'm' => TBL_MATRICULA ))
                           ->joinleft( array( 'a' => TBL_ALUMNO ), 'm.app_alumno_alu_id = a.alu_id' )
                           ->where( 'm.app_seccion_sec_id=?', $sec_id)
                           ;
        $alumnos = $db->fetchAll($select);  

        $select = $db->select()
                  ->from( array( 'c' => TBL_CURSO  ) )
                  ->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
                  ->where( 'gc.app_curso_cur_id=?', $cur_id)
                  ->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

        $gradoCurso = $db->fetchRow($select);

        if($alumnos && $gradoCurso){

          if($gradoCurso->cur_parent != NO_PARENT){
            $rlib_parent_sub = $gradoCurso->gracur_id;

            $select = $db->select()
                    ->from( array( 'c' => TBL_CURSO  ) )
                    ->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
                    ->where( 'gc.app_curso_cur_id=?', $gradoCurso->cur_parent)
                    ->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

            $gradoCursoProto = $db->fetchRow($select);

            if($gradoCursoProto){

              $gracur_id         = $gradoCursoProto->gracur_id;
              $cur_id            = $gradoCursoProto->cur_id;

            }else{
              return false;
            }

          }else{

            $gracur_id       = $gradoCurso->gracur_id;
            $rlib_parent_sub = NO_PARENT;
          }


          foreach($alumnos as $item)
          {
            $data_cod                     = array( $gra_id, $sec_id, $cur_id );
                    
            $codigo_referencia            = Libreta::obtenerReporteCodigoReferencia($data_cod);
            
            $cur_cap                      = \Ds::get( TBL_CAPACIDAD_INDICADOR, 'capind_id', $capind_id );
         
            $codigo_referencia['codigo'] .= $item->alu_id.$gra_id.$sec_id.$gracur_id.$peri_id.$cur_cap->app_curso_capacidad_curcap_id.$capind_id;
           
            # BREAK POINT:: LIBRETA -----------------------------------------------------------------------------

            # Se agregará el valor del gracur_id al promedio del IH cuando el curso del guardado sea un subcurso
            # Objetivo : tener diferentes PROMEDIOS DE IH con un solo Indicador Padre (capind)

            $select  = $db->select()
                          ->from( TBL_LIBRETA_REPORTE )
                          ->where('rlib_codigo_referencia=?',$codigo_referencia['codigo']);

            //$reporte = \Ds::get( TBL_LIBRETA_REPORTE, 'rlib_codigo_referencia', $codigo_referencia['codigo'] );

            $select  ->where('rlib_parent_sub=?',$rlib_parent_sub);

            $reporte = $db->fetchRow( $select );

            #----------------------------------------------------------------------------------------------------

            if($reporte){
              
              $select = $db ->select()
                            ->from( TBL_NOTA )
                            ->where( 'app_alumno_alu_id=?', $item->alu_id )
                            ->where( 'app_curricular_curri_id=?', $curri_id );

              $not_borrar   = $db->fetchRow( $select );

              if($not_borrar){

                //$reporte      = \Ds::get( TBL_LIBRETA_REPORTE, 'rlib_codigo_referencia', $codigo_referencia['codigo'] );  

                $rlib_id      = $reporte->rlib_id;
              
                $rlib_notas   = json_decode($reporte->rlib_notas);
                
                $nuevo_grupo  = array();
                
                foreach( $rlib_notas as $n => $v )
                {
                  if( $not_borrar->not_id != $v)
                  {
                    array_push( $nuevo_grupo, $v );
                  }
                }

                $rowNotas = array( 'rlib_notas' => json_encode($nuevo_grupo) );
                
                \Ds::update( TBL_LIBRETA_REPORTE, $rowNotas, 'rlib_id', $rlib_id );
                
                \Ds::delete( TBL_NOTA, 'not_id', $not_borrar->not_id );

              }

            }

          }
          
          \Ds::delete( TBL_CURRICULAR, 'curri_id', $curri_id);

        }else{
          return false;
        }
        
      }else{
        return false;
      }
      
    }else{
      return false;
    }
  }
  
  public function generarPromedio( $data , $nota)
  {
    if( $data != "" && is_array($data) )
    {
      if( $data[0] != "" && $data[1] != "" && $data[2] != "" && $data[3] != "" )
      {

        $nivelesProcess = array(
                                  array('id'=>TREP_INDICADOR_PADRE,'nombre'=>'Indicador Padre','tresultado'=>TRES_PERIODO,'limiteMeta'=>14,'postPromedio'=>PROM_ROUND ,'listo'=>true),
                                  array('id'=>TREP_CAPACIDAD      ,'nombre'=>'Capacidad'      ,'tresultado'=>TRES_PERIODO,'limiteMeta'=>13,'postPromedio'=>PROM_ROUND ,'listo'=>true),
                                  array('id'=>TREP_PERIODO        ,'nombre'=>'Periodo'        ,'tresultado'=>TRES_PERIODO,'limiteMeta'=>12,'postPromedio'=>PROM_SLICE ,'listo'=>true),
                                  array('id'=>TREP_CURSO          ,'nombre'=>'Curso'          ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>11,'postPromedio'=>PROM_NORMAL,'listo'=>true),
                                  array('id'=>TREP_SECCION        ,'nombre'=>'Seccion'        ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>10,'postPromedio'=>PROM_NORMAL,'listo'=>false),
                                  array('id'=>TREP_GRADO          ,'nombre'=>'Grado'          ,'tresultado'=>TRES_ANUAL  ,'limiteMeta'=>9 ,'postPromedio'=>PROM_NORMAL,'listo'=>false)

                                );

        global $db;
        
        # PREPARAR DATA
        $gra_id  = $data[0];  
        $sec_id  = $data[1]; 
        $cur_id  = $data[2];
        $peri_id = $data[3];
       
        $select = $db->select()
                     ->from( array( 'no' => TBL_NOTA ) )
                     ->joinleft( array( 'cu' => TBL_CURRICULAR ), 'no.app_curricular_curri_id = cu.curri_id' )
                     ->joinleft( array( 'ci' => TBL_CAPACIDAD_INDICADOR ), 'cu.app_capacidad_indicador_capind_ind = ci.capind_id' )
                     ->where( 'no.not_id =?', $nota);
										 
										 
        $dataCodigo = $db->fetchRow( $select );

        $select = $db->select()
                  ->from( array( 'c' => TBL_CURSO  ) )
                  ->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
                  ->where( 'gc.app_curso_cur_id=?', $cur_id)
                  ->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

        $gradoCurso = $db->fetchRow($select);
				
        if($dataCodigo && $gradoCurso)
				{
          if($gradoCurso->cur_parent != NO_PARENT)
					{
            $rlib_parent_sub = $gradoCurso->gracur_id;

            $select = $db->select()
													->from( array( 'c' => TBL_CURSO  ) )
													->joinleft( array( 'gc' => TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id')
													->where( 'gc.app_curso_cur_id=?', $gradoCurso->cur_parent)
													->where( 'gc.app_grado_anio_gra_id=?', $gra_id);

            $gradoCursoProto = $db->fetchRow($select);

            if($gradoCursoProto)
						{
              $gracur_id         = $gradoCursoProto->gracur_id;
              $cur_id            = $gradoCursoProto->cur_id;
            }
						else
						{
              return false;
            }
          }
					else
					{
            $gracur_id       = $gradoCurso->gracur_id;
            $rlib_parent_sub = NO_PARENT;
          }

          $alu_id    = $dataCodigo->app_alumno_alu_id;
          $curcap_id = $dataCodigo->app_curso_capacidad_curcap_id;
          $capind_id = $dataCodigo->capind_id;
          $gracur_id = $gradoCurso->gracur_id;

          $dataInicialLib = array( $gra_id , $sec_id, $cur_id );
        
          $codigo_referencia = Libreta::obtenerReporteCodigoReferencia( $dataInicialLib );

          if($codigo_referencia)
					{
            $promedioItems = array();

            foreach ($nivelesProcess as $p)
						{            
              if($p['listo'])
							{
                $enlace_codigo = $codigo_referencia['codigo'];

                switch ($p['id'])
								{
                  case TREP_INDICADOR_PADRE:									
                    $enlace_codigo               .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id.
                                                     $curcap_id;   

                    $referencia_codigo            =  $enlace_codigo.$capind_id;                                                               

                    $rlib_parent_sub_before       =  $rlib_parent_sub;
                  break;
                  case TREP_CAPACIDAD:
                    $enlace_codigo               .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id.
                                                     $peri_id;   

                    $referencia_codigo            =  $enlace_codigo.$curcap_id;                                  


                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                
                  break;
                  case TREP_PERIODO:
                    $enlace_codigo               .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id.
                                                     $gracur_id;   

                    $referencia_codigo            =  $enlace_codigo.$peri_id;                                   

                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                 
                  break;
                  case TREP_CURSO :
                    $enlace_codigo               .=  $alu_id.
                                                     $gra_id.
                                                     $sec_id;   

                    $referencia_codigo            =  $enlace_codigo.$gracur_id;                                   

                    $rlib_parent_sub_before       =  $rlib_parent_sub;                                
                  break;
                  case TREP_SECCION:
                    $enlace_codigo               .=  $alu_id.
                                                     $gra_id;   

                    $referencia_codigo            =  $enlace_codigo.$sec_id;                                  

                    $rlib_parent_sub_before       =  NO_PARENT;                                
                  break;
                  case TREP_GRADO:
                    $enlace_codigo               .=  $alu_id;   

                    $referencia_codigo            =  $enlace_codigo.$gra_id;
                                                     
                    $rlib_parent_sub_before       =  NO_PARENT;                                
                  break;                  
                }

                if($p['id'] > TREP_CURSO )
								{
                  $rlib_parent_sub = NO_PARENT;
                }

                # BUSCAR EL REPORTE

                $select  = $db->select()
                              ->from( TBL_LIBRETA_REPORTE )
                              ->where('rlib_codigo_referencia=?',$referencia_codigo)
                              ->where('rlib_parent_sub=?',$rlib_parent_sub);

                $reporte = $db->fetchRow( $select );
								
                #----------------------------------------------------------------------------------------------------

                if( $reporte && $reporte->rlib_notas != "" )
								{
                  array_push($promedioItems, $reporte->rlib_id);

                  $grupoDeNotas = json_decode($reporte->rlib_notas);

                  if(is_array($grupoDeNotas))
									{
                    if(count($grupoDeNotas)>0)
										{
                      $dividir = 0;
                      $sum = 0;

                      foreach ( $grupoDeNotas as $n => $v )
                      {                           
                        if($p['id'] == TREP_INDICADOR_PADRE )
												{
                          $select = $db->select()    
                                       ->from( array( 'n' => TBL_NOTA ) )
                                       ->join( array( 'c' => TBL_CURRICULAR ), 'n.app_curricular_curri_id = c.curri_id' )
                                       ->where( 'n.not_id =?', $v )
                                       ;
                          $dataNota = $db->fetchRow( $select );
                          
                          if( $dataNota )
                          {
                            if( $dataNota->not_valor != "" && $dataNota->not_valor != null )
                            {
                              $sum += intval($dataNota->not_valor)*$dataNota->curri_peso;
                              
                              // CANTIDAD DE INDICADORES SE ESTABLECE EN FUNCION AL PESO DEL INDICADOR PADRE
                              $dividir += $dataNota->curri_peso;

                              //$chain .= $dataNota->not_valor." x ".$dataNota->curri_peso." + ";
                            }
                          }
													else
													{
                            $ret = array('status' => 1, 'error' => "Error Crítico: No se encontró la nota indicada." );

                            return $ret;
                          }
                        }
												else
												{
                          $select = $db->select()    
                                       ->from( array( 'lr' => TBL_LIBRETA_REPORTE ) )
                                       ->where( 'lr.rlib_id =?', $v )
                                       ;
                          $dataNota = $db->fetchRow( $select );
                          
                          if( $dataNota )
                          {
                            if( $dataNota->rlib_resultado != "" && $dataNota->rlib_resultado != null )
                            {
                              $sum += intval($dataNota->rlib_resultado);
                              
                              // CANTIDAD DE INDICADORES SE ESTABLECE EN FUNCION AL PESO DEL INDICADOR PADRE
                              $dividir += 1;

                              //$chain .= $dataNota->rlib_resultado." x ".$dataNota->curri_peso." + ";
                            }
                          }
													else
													{
                            $ret = array('status' => 1, 'error' => "Error Crítico: No se encontró la nota indicada." );

                            return $ret;
                          } 
                        }
                      }

                      // EJECUTAR PROMEDIO AQUI //

                      if( $dividir == 0)
											{
                        $promedio = null;
                      }
											else
											{
                        $promedio = $sum/$dividir;
                      }
											
                      switch ($p['postPromedio'])
											{
                        case PROM_ROUND:
                          $promedio =  round($promedio) ; 
                        break;
                        
                        case PROM_SLICE:
                          $promedio =  intval($promedio); 
                        break;

                        case PROM_NORMAL:
                          $promedio = $promedio ; 
                        break;
                      }

                      if( $promedio == 0)
											{
                        $promedio = null;
                      }

                      $row = array( 'rlib_resultado' => $promedio ); 

                      \Ds::update( TBL_LIBRETA_REPORTE, $row, 'rlib_id', $reporte->rlib_id );

                      $ret = array('status' => 2,'promedioItems'=>$promedioItems);
                    }
										else
										{
                      $ret = array('status' => 1, 'error' => "Error Crítico: Se encontró un grupo de notas vació." );

                      return $ret;
                    }
                  }
									else
									{
                    $ret = array('status' => 1, 'error' => "Error Crítico: La información en el reporte està corrupta." );

                    return $ret;
                  }
                }
								else
								{
                  $ret = array('status' => 1, 'error' => "Error Crítico: No se encontró el reporte." );

                  return $ret;
                }
              }
            }
          }
					else
					{
            $ret = array('status' => 1, 'error' => "No se ha encontrado la ubicación de la nota." );
          }
        }
				else
				{          
          $ret = array('status' => 1, 'error' => "No se ha encontrado el indicador ni el curso." );
        }        
      }
			else
			{
        $ret = array('status' => 1, 'error' => "La información de la nota es insuficiente.Inténtelo nuevamente." );
      }    
    }
		else
		{
      $ret = array('status' => 1, 'error' => "La información de la nota es insuficiente.Inténtelo nuevamente." );
    }

    return $ret;
  }
	
	#Funciones que procesan de una nueva manera las notas DVL
	
	public function procesarCurricularArbol($tipoNodo, $data, $procesar = TRUE)
	{
		
		if($data['nodoId'] != '' AND $data['parentId'] >= 0 AND $data['cursoId'] != '')
		{
			global $db;
			
			$selectCurricular = $db->select()
														 ->from(array('c' => TBL_CURRICULAR));
				
			switch ($tipoNodo)
			{
				case CNO_ANIO:
					$curricularNodoId = CNO_ANIO;
				break;
				case CNO_FASE:
					$curricularNodoId = CNO_FASE;
				break;
				case CNO_PERIODO:
					$curricularNodoId = CNO_PERIODO;
				break;
				case CNO_CAPACIDAD:
					$curricularNodoId = CNO_CAPACIDAD;
				break;
				case CNO_INDICADOR_PADRE:
					$curricularNodoId = CNO_INDICADOR_PADRE;
				break;
				case CNO_INDICADOR_HIJO:
					$curricularNodoId = CNO_INDICADOR_HIJO;
				break;		
			}
			
			$selectCurricular->where('curri_cno_id = ?', $curricularNodoId)
											 ->where('curri_nodo_id = ?', $data['nodoId'])											 
											 ->where('gracur_id = ?', $data['cursoId'])
											 ->where('curri_parent_sub = ?', $data['parentId']);
											 
			/*if($data['idSeccion'] != '')
			{
				$selectCurricular->where('app_seccion_sec_id = ?', $data['idSeccion']);
			}*/
			
			$rsCurricular = $db->fetchRow($selectCurricular);
			
			if($rsCurricular)
			{
				return $rsCurricular;
			}
			else
			{
				if($procesar)
				{
					$dataCurricular = array('curri_cno_id' => $curricularNodoId,
																	'curri_nodo_id' => $data['nodoId'],
																	'curri_parent_sub' => $data['parentId'],
																	'gracur_id' => $data['cursoId']													
																	);
					
					$db->insert(TBL_CURRICULAR, $dataCurricular);
					
					$idCurricular = $db->lastInsertId();
					
					$selectCurricularNew = $db->select()
																		->from(TBL_CURRICULAR)
																		->where('curri_id = ?', $idCurricular);
																 
					$rsCurricular = $db->fetchRow($selectCurricularNew);
					
					if($rsCurricular)
					{
						return $rsCurricular;
					}
					else
					{
						return FALSE;
					}
				}
				else
				{
					return FALSE;
				}
			}
		}
		else
		{
			return FALSE;
		}
	}
		
	public function eliminarCurricularArbol($tipoNodo, $data, $recursive = FALSE)
	{
		if($data['nodoId'] != '' AND $data['cursoId'] != '')
		{
			global $db;
			
			$selectCurricular = $db->select()
														 ->from(array('c' => TBL_CURRICULAR));
				
			switch ($tipoNodo)
			{
				case CNO_ANIO:
					$curricularNodoId = CNO_ANIO;
				break;
				case CNO_FASE:
					$curricularNodoId = CNO_FASE;
				break;
				case CNO_PERIODO:
					$curricularNodoId = CNO_PERIODO;
				break;
				case CNO_CAPACIDAD:
					$curricularNodoId = CNO_CAPACIDAD;
				break;
				case CNO_INDICADOR_PADRE:
					$curricularNodoId = CNO_INDICADOR_PADRE;
				break;
				case CNO_INDICADOR_HIJO:
					$curricularNodoId = CNO_INDICADOR_HIJO;
				break;		
			}
			
			$selectCurricular->where('curri_cno_id = ?', $curricularNodoId)
											 ->where('curri_nodo_id = ?', $data['nodoId'])											 
											 ->where('gracur_id = ?', $data['cursoId']);
			
			$rsCurricular = $db->fetchRow($selectCurricular);
			
			if($rsCurricular)
			{
				$db->delete(TBL_CURRICULAR, 'curri_id = ' . $rsCurricular->curri_id);
				
				Libreta::eliminarCurricularNotas($rsCurricular->curri_id);				
			}
		}
	}
		
	public function procesarNotaArbol($data)
	{
		
		if($data['idAlumno'] != '' AND $data['idCurricular'] != '' AND $data['idSeccion'] != '' AND $data['idParent'] >= 0)
		{
			global $db;
			
			$selectNota = $db->select()
											 ->from(array('n' => TBL_NOTA))
											 ->where('app_curricular_curri_id = ?', $data['idCurricular'])
											 ->where('app_alumno_alu_id = ?', $data['idAlumno'])
											 ->where('app_seccion_sec_id = ?', $data['idSeccion'])
											 ->where('nt_parent_id = ?', $data['idParent']);
											
			if($data['idGrupo'] != '')
			{
				$selectNota->where('app_grupo_estudio_gru_id = ?', $data['idGrupo']);
			}
			
			$rsNota = $db->fetchRow($selectNota);
			
			if($rsNota)
			{
				return $rsNota;
			}
			else
			{
				$dataNota = array('app_curricular_curri_id' => $data['idCurricular'],
													'app_alumno_alu_id' => $data['idAlumno'],
													'app_seccion_sec_id' => $data['idSeccion'],
													'app_grupo_estudio_gru_id' => $data['idGrupo'],
													'nt_parent_id' => $data['idParent']);
													
				$db->insert(TBL_NOTA, $dataNota);
				
				$idNota = $db->lastInsertId();
				
				$selectNotaNew = $db->select()
														->from(TBL_NOTA)
														->where('nt_id = ?', $idNota);
														
				$rsNota = $db->fetchRow($selectNotaNew);
				
				if($rsNota)
				{
					return $rsNota;
				}
				else
				{
					return FALSE;
				}				
			}
		}
		else
		{
			return FALSE;
		}
	}
	
	public function getNota($data)
	{		
		if($data['idAlumno'] != '' AND $data['idCurricular'] != '' /*AND $data['idSeccion'] != '' AND $data['idParent'] >= 0*/)
		{
			global $db;
			
			$selectNota = $db->select()
											 ->from(array('n' => TBL_NOTA))
											 ->where('app_curricular_curri_id = ?', $data['idCurricular'])
											 ->where('app_alumno_alu_id = ?', $data['idAlumno'])
											 //->where('app_seccion_sec_id = ?', $data['idSeccion'])
											 /*->where('nt_parent_id = ?', $data['idParent'])*/;
											
			if($data['idSeccion'] != '')
			{
				$selectNota->where('app_seccion_sec_id = ?', $data['idSeccion']);
			}
			
			if($data['idGrupo'] != '')
			{
				$selectNota->where('app_grupo_estudio_gru_id = ?', $data['idGrupo']);
			}
			$rsNota = $db->fetchRow($selectNota);
			
			if($rsNota)
			{
				return $rsNota;
			}
			else
			{
				return FALSE;
			}
		}
		else
		{
			return FALSE;
		}
	}
		
	public function eliminarCurricularNotas($idCurricular = '')
	{
		if($idCurricular != '')
		{
			global $db;
			
			$db->delete(TBL_NOTA, 'app_curricular_curri_id = '. $idCurricular);
		}
	}
		
	public function procesarRegistroNotas($data)
	{
		if($data['idAlumno'] != '' AND $data['idAnio'] != '' AND $data['idGradoCurso'] != '' AND $data['idSeccion'] != '' AND $data['idFase'] != '' AND $data['idPeriodo'] != '')
		{
			global $db;
			
			$curricularAnio = Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $data['idAnio'], 'parentId' => 0, 'cursoId' => $data['idGradoCurso']), FALSE);
			
			if($curricularAnio !== FALSE)
			{
				$notaAnio = Libreta::procesarNotaArbol(array('idAlumno' => $data['idAlumno'], 'idCurricular' => $curricularAnio->curri_id, 'idSeccion' => $data['idSeccion'], 'idGrupo' => $data['idGrupo'], 'idParent' => 0));
				
				if($notaAnio !== FALSE)
				{
					$curricularFase = Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $data['idFase'], 'parentId' => $curricularAnio->curri_id, 'cursoId' => $data['idGradoCurso']), FALSE);
					
					if($curricularFase !== FALSE)
					{
						$notaFase = Libreta::procesarNotaArbol(array('idAlumno' => $data['idAlumno'], 'idCurricular' => $curricularFase->curri_id, 'idSeccion' => $data['idSeccion'], 'idGrupo' => $data['idGrupo'], 'idParent' => $notaAnio->nt_id));
						
						if($notaFase !== FALSE)
						{
							$curricularPeriodo = Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $data['idPeriodo'], 'parentId' => $curricularFase->curri_id, 'cursoId' => $data['idGradoCurso']), FALSE);
							
							if($curricularPeriodo !== FALSE)
							{
								$notaPeriodo = Libreta::procesarNotaArbol(array('idAlumno' => $data['idAlumno'], 'idCurricular' => $curricularPeriodo->curri_id, 'idSeccion' => $data['idSeccion'], 'idGrupo' => $data['idGrupo'], 'idParent' => $notaFase->nt_id));
								
								if($notaPeriodo !== FALSE)
								{
									$selectCurricularCapacidades = $db->select()
																									  ->from(TBL_CURRICULAR)
																										->where('curri_parent_sub = ?', $curricularPeriodo->curri_id);
									
									$rsCurricularCapacidades = $db->fetchAll($selectCurricularCapacidades);
									
									if(count($rsCurricularCapacidades) > 0)
									{
										foreach($rsCurricularCapacidades as $curricularCapacidad)
										{
											$notaCapacidad = Libreta::procesarNotaArbol(array('idAlumno' => $data['idAlumno'], 'idCurricular' => $curricularCapacidad->curri_id, 'idSeccion' => $data['idSeccion'], 'idGrupo' => $data['idGrupo'], 'idParent' => $notaPeriodo->nt_id));
											
											if($notaCapacidad !== FALSE)
											{
												$selectCurricularIndicadores = $db->select()
																												  ->from(TBL_CURRICULAR)
																												  ->where('curri_parent_sub = ?', $curricularCapacidad->curri_id);
												
												$rsCurricularIndicadores = $db->fetchAll($selectCurricularIndicadores);
												
												if(count($rsCurricularIndicadores) > 0)
												{
													foreach($rsCurricularIndicadores as $curricularIndicador)
													{
														$notaIndicador = Libreta::procesarNotaArbol(array('idAlumno' => $data['idAlumno'], 'idCurricular' => $curricularIndicador->curri_id, 'idSeccion' => $data['idSeccion'], 'idGrupo' => $data['idGrupo'], 'idParent' => $notaCapacidad->nt_id));
														
														if($notaIndicador !== FALSE)
														{
															//Ojo aqui se procesara los indicadores hijos
														}
													}
												}
											}											
										}
									}									
								}
							}
						}
					}
				}
			}
		}
		else
		{
			return FALSE;
		}
	}

	public function registrarNota($data)
	{
		if($data['idPeriodo'] != '' AND $data['idGrado'] != '' AND $data['idCurso'] != '' /*AND $data['idSeccion'] != ''*/ AND $data['nota']['idNota'] != '')
		{
			global $db;
			
			$selectNota = $db->select()
											 ->from(TBL_NOTA)
											 ->where('nt_id = ?', $data['nota']['idNota']);
			
			if($data['idSeccion'] != '')
			{
				$selectNota->where('app_seccion_sec_id = ?', $data['idSeccion']);
			}
			
			if($data['idGrupo'] != '')
			{
				$selectNota->where('app_grupo_estudio_gru_id = ?', $data['idGrupo']);
			}
			
			$rsNota = $db->fetchRow($selectNota);
			
			if($rsNota)
			{
				if($data['nota']['valorNota'] != '')
				{
					if($data['idTipoCalificacion'] == 2) // cuantitativo
					{
						if($data['nota']['valorNota'] > 0 AND $data['nota']['valorNota'] < 21)
						{
							$nota = $data['nota']['valorNota'];
						}
						else
						{
							$nota = new \Zend_Db_Expr('NULL');
						}
					}
					else //cualitativo
					{
						$datosValidos = array('AD', 'A', 'B', 'C', '+', '-');
						
						if(in_array($data['nota']['valorNota'], $datosValidos))
						{
							$nota = $data['nota']['valorNota'];
						}
						else
						{
							$nota = new \Zend_Db_Expr('NULL');
						}
					}
					
				}
				else
				{
					$nota = new \Zend_Db_Expr('NULL');
				}
				
				$db->update(TBL_NOTA, array('nt_valor' => $nota), 'nt_id = ' . $data['nota']['idNota']);					
				
				return $rsNota->app_alumno_alu_id;
			}
		}
	}
	
	public function registrarPromedios($idAlumno, $data)
	{
		if($idAlumno != '' AND $data['idCurso'] != '' AND $data['idFase'] != '' AND $data['idPeriodo'] != ''/* AND $data['idSeccion'] != ''*/)
		{
			global $db;
			
			$selectDataFase = $db->select()
													 ->from(TBL_CURRICULAR)
													 ->where('curri_cno_id = ?', CNO_FASE)
													 ->where('curri_nodo_id = ?', $data['idFase'])
													 ->where('gracur_id = ?', $data['idCurso']);
							 
			$rsFase = $db->fetchRow($selectDataFase);
			
			if($rsFase)
			{
				//$curricularAnio = Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $rsFase->curri_parent_sub, 'parentId' => 0, 'cursoId' => $data['idCurso']), FALSE);
				
				$selectAnio = $db->select()
												 ->from(TBL_CURRICULAR)
												 ->where('curri_id = ?', $rsFase->curri_parent_sub);
				
				$curricularAnio = $db->fetchRow($selectAnio);
				
				//if($curricularAnio !== FALSE)
				if($curricularAnio)
				{
					$curricularFase = Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $data['idFase'], 'parentId' => $curricularAnio->curri_id, 'cursoId' => $data['idCurso']), FALSE);
					
					if($curricularFase !== FALSE)
					{
						//$curricularPeriodo = Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $data['idPeriodo'], 'parentId' => $curricularFase->curri_id, 'cursoId' => $data['idCurso']), FALSE);
						$selectPeriodo = $db->select()
																->from(array('c' => TBL_CURRICULAR))
																->joinLeft(array('n' => TBL_NOTA), 'n.app_curricular_curri_id = c.curri_id')
																->where('c.curri_cno_id = ?', CNO_PERIODO)
																->where('c.curri_nodo_id = ?', $data['idPeriodo'])
																->where('c.curri_parent_sub = ?', $curricularFase->curri_id)
																->where('n.app_alumno_alu_id = ?', $idAlumno);
						
						if($data['idSeccion'] != '')
						{
							$selectPeriodo->where('n.app_seccion_sec_id = ?', $data['idSeccion']);
						}
						
						if($data['idGrupo'] != '')
						{
							$selectPeriodo->where('n.app_grupo_estudio_gru_id = ?', $data['idGrupo']);
						}
						
						$curricularPeriodo = $db->fetchRow($selectPeriodo);
												
						//if($curricularPeriodo !== FALSE)
						if($curricularPeriodo)
						{							
							$selectCapacidades = $db->select()
																			->from(array('c' => TBL_CURRICULAR))
																			->joinLeft(array('n' => TBL_NOTA), 'n.app_curricular_curri_id = c.curri_id')
																			->where('c.curri_cno_id = ?', CNO_CAPACIDAD)
																			->where('c.curri_parent_sub = ?', $curricularPeriodo->curri_id)
																			->where('n.app_alumno_alu_id = ?', $idAlumno);
							
							if($data['idSeccion'] != '')
							{
								$selectCapacidades->where('n.app_seccion_sec_id = ?', $data['idSeccion']);
							}
							
							if($data['idGrupo'] != '')
							{
								$selectCapacidades->where('n.app_grupo_estudio_gru_id = ?', $data['idGrupo']);
							}
						
							$rsCapacidades = $db->fetchAll($selectCapacidades);
							
							if(count($rsCapacidades) > 0)
							{
								foreach($rsCapacidades as $itemCapacidad)
								{
									$selectIndicadoresPadre = $db->select()
																								 ->from(array('c' => TBL_CURRICULAR))
																								 ->joinLeft(array('n' => TBL_NOTA), 'n.app_curricular_curri_id = c.curri_id')
																								 ->where('c.curri_cno_id = ?', CNO_INDICADOR_PADRE)
																								 ->where('c.curri_parent_sub = ?', $itemCapacidad->curri_id)
																								 ->where('n.app_alumno_alu_id = ?', $idAlumno);
									
									if($data['idSeccion'] != '')
									{
										$selectIndicadoresPadre->where('n.app_seccion_sec_id = ?', $data['idSeccion']);
									}
									
									if($data['idGrupo'] != '')
									{
										$selectIndicadoresPadre->where('n.app_grupo_estudio_gru_id = ?', $data['idGrupo']);
									}
									
									$rsIndicadoresPadre = $db->fetchAll($selectIndicadoresPadre);
										
									$listaNotaIndicadores = array();
										
									if(count($rsIndicadoresPadre) > 0)
									{											
										foreach($rsIndicadoresPadre as $itemIndicadorPadre)
										{
											// OJO AQUI CALCULAR PROMEDIOS DE LOS INDICADORES HIJO
											if($itemIndicadorPadre->nt_valor != '')
											{
												$listaNotaIndicadores[] = $itemIndicadorPadre->nt_valor;
											}
										}
									}
										
									if(count($listaNotaIndicadores) > 0)
									{
										$totalNotasIndicador = 0;
										
										foreach($listaNotaIndicadores as $key => $item)
										{
											$totalNotasIndicador = $totalNotasIndicador + $item;
										}
											
										$notaCapacidad = $totalNotasIndicador/count($listaNotaIndicadores);
											
										if($notaCapacidad > 0)
										{
											$db->update(TBL_NOTA, array('nt_valor' => floor($notaCapacidad)), 'nt_id = ' . $itemCapacidad->nt_id);
											//echo 'P-c: ' . $notaCapacidad;
										}
									}										
								}
							}							
						
							$rsCapacidades = $db->fetchAll($selectCapacidades);
							
							$listaNotasCapacidades = array();
							
							if(count($rsCapacidades) > 0)
							{
								foreach($rsCapacidades as $itemCapacidad)
								{
									if($itemCapacidad->nt_valor != '')
									{
										$listaNotasCapacidades[] = $itemCapacidad->nt_valor;
									}
								}
								
								if(count($listaNotasCapacidades) > 0)
								{
									$totalNotasCapacidad = 0;
										
									foreach($listaNotasCapacidades as $key => $item)
									{
										$totalNotasCapacidad = $totalNotasCapacidad + $item;
									}
										
									$notaPeriodo = $totalNotasCapacidad/count($listaNotasCapacidades);
										
									if($notaPeriodo > 0)
									{
										$db->update(TBL_NOTA, array('nt_valor' => round($notaPeriodo, 0)), 'nt_id = ' . $curricularPeriodo->nt_id);
										//echo 'P-p: ' . $notaPeriodo;
									}
								}								
							}
						}
						else
						{
							echo 'no periodo';
						}
					}
					else
					{
						echo 'no fase 2';
					}
				}
				else
				{
					echo 'no anio';
				}
			}
			else
			{
				echo 'no fase';
			}
		}
	}	
	
	public function obtenerPromedioSeccion($data)
	{
		$promedio = '';
		
		if($data['idGrado'] != '' AND $data['idFase'] != '' AND $data['idPeriodo'] != '' AND $data['idSeccion'] != '' AND $data['idAnio'] != '')
		{
			global $db;
			
			$select = $db->select()
	                  ->from( array( 'c' => TBL_CURSO  ) )
	                  ->join( array( 'gc'=> TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(gracur_orden_reporte AS SIGNED)')))
	                  ->join( array( 'ga'=> TBL_GRADO_ANIO),'gc.app_grado_anio_gra_id=ga.gra_id')
	                  ->join( array( 'ct'=> TBL_CALIFICACION_TIPO),'ga.app_calificacion_tipo_tcali_id=ct.tcali_id')
	                  ->where('gc.gracur_orden_reporte > ?', 0)
	                  ->where( 'ga.gra_id=?', $data['idGrado'])
	                  //->where( 'c.cur_parent=?', NO_PARENT)
	                  ->order('orden ASC');

   		$gradosCurso = $db->fetchAll($select);
			
			$listaIdsPeriodos = array();
			
			if($gradosCurso)
			{
				foreach ($gradosCurso as $rsGradoCurso )
				{
					$curricularAnio = Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $data['idAnio'], 'parentId' => 0, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
					
					if($curricularAnio !== FALSE)
					{
						$curricularFase = Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $data['idFase'], 'parentId' => $curricularAnio->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
						
						if($curricularFase !== FALSE)
						{
							$curricularPeriodo = Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $data['idPeriodo'], 'parentId' => $curricularFase->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
								
							if($curricularPeriodo !== FALSE)
							{
								$listaIdsPeriodos[] = $curricularPeriodo->curri_id;
							}
						}
					}
				}
			}
			
			if(count($listaIdsPeriodos) > 0)
			{
				$listaIds = implode(',', $listaIdsPeriodos);
				
				$selectPromedios = $db->select()
														  ->from(array('n' => TBL_NOTA), array('*', 'nota' => new \Zend_Db_Expr('CAST(nt_valor AS SIGNED)')))
															->where('app_curricular_curri_id IN (' . $listaIds . ')')
															->where('nt_valor IS NOT NULL')
															->where('app_seccion_sec_id = ?', $data['idSeccion']);
				
				$rsPromedios = $db->fetchAll($selectPromedios);
				
				if(count($rsPromedios) > 0)
				{
					$acumulador = 0;
					$contador = 0;
					
					foreach($rsPromedios as $item)
					{
						$acumulador = $acumulador + $item->nota;
						$contador += 1;
					}
					
					if($acumulador > 0)
					{
						$promedio = bmgToDecimal(round($acumulador / $contador, 2),2);
					}
				}
			}
		}		
		return $promedio;
	}  
	
	public function obtenerNroOrdenMeritoGrado($idAlumno, $data)
	{
		$nroOrdenMeritoGrado = '';
		
		if( $idAlumno != '' AND $data['idGrado'] != '' AND $data['idFase'] != '' AND $data['idPeriodo'] != '' AND $data['idSeccion'] != '' AND $data['idAnio'] != '')
		{
			global $db;
			
			$select = $db->select()
	                  ->from( array( 'c' => TBL_CURSO  ) )
	                  ->join( array( 'gc'=> TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(gracur_orden_reporte AS SIGNED)')))
	                  ->join( array( 'ga'=> TBL_GRADO_ANIO),'gc.app_grado_anio_gra_id=ga.gra_id')
	                  ->join( array( 'ct'=> TBL_CALIFICACION_TIPO),'ga.app_calificacion_tipo_tcali_id=ct.tcali_id')
	                  ->where('gc.gracur_orden_reporte > ?', 0)
	                  ->where( 'ga.gra_id=?', $data['idGrado'])
	                  //->where( 'c.cur_parent=?', NO_PARENT)
	                  ->order('orden ASC');

   		$gradosCurso = $db->fetchAll($select);
			
			$listaIdsPeriodos = array();
			
			if($gradosCurso)
			{
				foreach ($gradosCurso as $rsGradoCurso )
				{
					$curricularAnio = Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $data['idAnio'], 'parentId' => 0, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
					
					if($curricularAnio !== FALSE)
					{
						$curricularFase = Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $data['idFase'], 'parentId' => $curricularAnio->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
						
						if($curricularFase !== FALSE)
						{
							$curricularPeriodo = Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $data['idPeriodo'], 'parentId' => $curricularFase->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
								
							if($curricularPeriodo !== FALSE)
							{
								$listaIdsPeriodos[] = $curricularPeriodo->curri_id;
							}
						}
					}
				}
			}
			
			if(count($listaIdsPeriodos) > 0)
			{
				$listaIds = implode(',', $listaIdsPeriodos);
				
				$selectPromedios = $db->select()
														  ->from(array('n' => TBL_NOTA), array('app_alumno_alu_id', 'promedio' => new \Zend_Db_Expr('AVG(CAST(nt_valor AS SIGNED))')))
															->where('app_curricular_curri_id IN (' . $listaIds . ')')
															->group('app_alumno_alu_id')
															->order('promedio DESC');
				
				$rsPromedios = $db->fetchAll($selectPromedios);
				
				if(count($rsPromedios) > 0)
				{
					$nroOrdenMeritoGrado = 0;
					
					foreach($rsPromedios as $item)
					{
						$nroOrdenMeritoGrado += 1;
						
						if($item->app_alumno_alu_id == $idAlumno)
						{
							break;
						}
					}
				}
			}
		}
		return $nroOrdenMeritoGrado;
	}

  //Funciones Adicionales para reportes
  public function obtenerArbolCurricularCurso($data)
  {
    //datos necesarios
    /*
    $rsGradoCurso => datos del grado y curso
    $idAnio, $idGradoCurso, $idSeccion, $idFase, $idPeriodo
    */

    if($data['rsGradoCurso'] != '' AND $data['idAnio'] != '' AND $data['idGrado'] != '' AND $data['idSeccion'] != '' AND $data['idFase'] != '' AND $data['idPeriodo'] != '' AND $data['idNivel'] != '')
    {
      $rsGradoCurso = $data['rsGradoCurso'];
      $idAnio = $data['idAnio'];
      $idGrado = $data['idGrado'];
      $idSeccion = $data['idSeccion'];
      $idFase = $data['idFase'];
      $idAnio = $data['idAnio'];
      $idPeriodo = $data['idPeriodo'];
      $idNivel = $data['idNivel'];

      global $db;

      $listadoSubCursos = array();

      $selectSubCursos = $db->select()
                            ->from( array( 'c' => TBL_CURSO  ) )
                            ->join( array( 'gc'=> TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(gracur_orden_reporte AS SIGNED)')))
                            ->join( array( 'ga'=> TBL_GRADO_ANIO),'gc.app_grado_anio_gra_id=ga.gra_id')
                            ->join( array( 'ct'=> TBL_CALIFICACION_TIPO),'ga.app_calificacion_tipo_tcali_id=ct.tcali_id')
                            ->where('gc.gracur_orden_reporte > ?', 0)
                            ->where( 'ga.gra_id=?', $idGrado)
                            ->where( 'c.cur_parent=?', $rsGradoCurso->cur_id)
                            ->order('orden ASC')
                            ;

      $gradoSubCursos = $db->fetchAll($selectSubCursos);

      if(count($gradoSubCursos) > 0)
      {
        foreach($gradoSubCursos as $rsGradoSubCurso)
        {
          $selectGrupos = $db->select()
                              ->from(TBL_GRUPO_ESTUDIO)
                              ->where('app_periodo_peri_id = ?', $idPeriodo)
                              ->where('app_curso_cur_id = ?', $rsGradoSubCurso->cur_id)
                              ->where('app_anio_anio_id = ?', $idAnio)
                              ->where('app_grado_anio_gra_id = ?', $idGrado)
                              ->where('app_nivel_academico_nivel_id = ?', $idNivel)
                              ->where('gru_estado = ?', 1);
              
          $rsGrupos = $db->fetchAll($selectGrupos);
                
          $subCurricularAnio = \Api\Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $idAnio, 'parentId' => 0, 'cursoId' => $rsGradoSubCurso->gracur_id), FALSE);

          if($subCurricularAnio !== FALSE)
          {
            $subCurricularFase = \Api\Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $idFase, 'parentId' => $subCurricularAnio->curri_id, 'cursoId' => $rsGradoSubCurso->gracur_id), FALSE);
                  
            if($subCurricularFase !== FALSE)
            {
              $subCurricularPeriodo = \Api\Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $idPeriodo, 'parentId' => $subCurricularFase->curri_id, 'cursoId' => $rsGradoSubCurso->gracur_id), FALSE);
                      
              if($subCurricularPeriodo !== FALSE)
              {
                $gradoSubCurso = new \stdClass();
                $gradoSubCurso->gracur_id = $rsGradoSubCurso->gracur_id;
                $gradoSubCurso->cur_nombre = $rsGradoSubCurso->cur_nombre;
                $gradoSubCurso->periodo_curri_id = $subCurricularPeriodo->curri_id;
                $gradoSubCurso->fase_curri_id = $subCurricularFase->curri_id;
                $gradoSubCurso->anio_curri_id = $subCurricularAnio->curri_id;
                $gradoSubCurso->cursoPadre = $rsGradoCurso->cur_id;

                $selectSubCapacidades = $db->select()
                                           ->from(array('cu' => TBL_CURRICULAR))
                                           ->joinLeft(array('cc' => TBL_CURSO_CAPACIDAD), 'cu.curri_nodo_id = cc.curcap_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(curcap_orden AS SIGNED)')))
                                           ->joinLeft(array('ca' => TBL_CAPACIDAD), 'cc.app_capacidad_cap_id = ca.cap_id')
                                           ->where('curri_parent_sub = ? ', $subCurricularPeriodo->curri_id)
                                           ->where('cc.curcap_orden > ?', 0)
                                           ->order('orden ASC');
                    
                $rsSubCapacidades = $db->fetchAll($selectSubCapacidades); 

                if(count($rsSubCapacidades) > 0)
                {
                  foreach($rsSubCapacidades as $subCapacidad)
                  {
                    $subCursoCapacidad = new \stdClass();
                    $subCursoCapacidad->curcap_id = $subCapacidad->curcap_id;
                    $subCursoCapacidad->cap_nombre = $subCapacidad->cap_nombre;
                    $subCursoCapacidad->curri_id = $subCapacidad->curri_id;
                    $subCursoCapacidad->cursoPadre = $rsGradoCurso->cur_id;
              
                    $selectSubIndicadores = $db->select()
                                               ->from(array('cu' => TBL_CURRICULAR))
                                               ->joinLeft(array('ci' => TBL_CAPACIDAD_INDICADOR), 'cu.curri_nodo_id = ci.capind_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(capind_orden AS SIGNED)')))
                                               ->joinLeft(array('in' => TBL_INDICADOR), 'ci.app_indicador_ind_id = in.ind_id')
                                               ->where('curri_parent_sub = ?', $subCapacidad->curri_id)
                                               ->where('ci.capind_orden > ?', 0)
                                               ->order('orden ASC');
                                                
                    $rsSubIndicadores = $db->fetchAll($selectSubIndicadores);
                            
                    if(count($rsSubIndicadores) > 0)
                    {
                      foreach($rsSubIndicadores as $subIndicador)
                      {
                        //ojo con los indicadores hijo
                        $subCapacidadIndicador = new \stdClass();
                        $subCapacidadIndicador->capind_id = $subIndicador->capind_id;
                        $subCapacidadIndicador->ind_nombre = $subIndicador->ind_nombre;
                        $subCapacidadIndicador->curri_id = $subIndicador->curri_id;
                        $subCapacidadIndicador->cursoPadre = $rsGradoCurso->cur_id;
                                
                        $subCursoCapacidad->indicadores[] = $subCapacidadIndicador;
                      }
                    }

                    $gradoSubCurso->capacidades[] = $subCursoCapacidad;
                  }
                }
                        
                $gradoSubCurso->grupos = $rsGrupos;

                $listadoSubCursos[] = $gradoSubCurso;
            
              }
            }
          }
        }
      }    

      $curricularAnio = \Api\Libreta::procesarCurricularArbol(CNO_ANIO, array('nodoId' => $idAnio, 'parentId' => 0, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
        
      if($curricularAnio !== FALSE)
      {
        $curricularFase = \Api\Libreta::procesarCurricularArbol(CNO_FASE, array('nodoId' => $idFase, 'parentId' => $curricularAnio->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
            
        if($curricularFase !== FALSE)
        {
          $curricularPeriodo = \Api\Libreta::procesarCurricularArbol(CNO_PERIODO, array('nodoId' => $idPeriodo, 'parentId' => $curricularFase->curri_id, 'cursoId' => $rsGradoCurso->gracur_id), FALSE);
                 
          if($curricularPeriodo !== FALSE)
          {
            $gradoCurso = new \stdClass();
            $gradoCurso->gracur_id = $rsGradoCurso->gracur_id;
            $gradoCurso->cur_nombre = $rsGradoCurso->cur_nombre;
            $gradoCurso->periodo_curri_id = $curricularPeriodo->curri_id;
            $gradoCurso->fase_curri_id = $curricularFase->curri_id;
            $gradoCurso->anio_curri_id = $curricularAnio->curri_id;
            $gradoCurso->cursoPadre = $rsGradoCurso->cur_id;
                    
            $selectCapacidades = $db->select()
                                    ->from(array('cu' => TBL_CURRICULAR))
                                    ->joinLeft(array('cc' => TBL_CURSO_CAPACIDAD), 'cu.curri_nodo_id = cc.curcap_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(curcap_orden AS SIGNED)')))
                                    ->joinLeft(array('ca' => TBL_CAPACIDAD), 'cc.app_capacidad_cap_id = ca.cap_id')
                                    ->where('curri_parent_sub = ? ', $curricularPeriodo->curri_id)
                                    ->where('cc.curcap_orden > ?', 0)
                                    ->order('orden ASC');
                
            $rsCapacidades = $db->fetchAll($selectCapacidades);
                                      
            if(count($rsCapacidades) > 0)
            {
              foreach($rsCapacidades as $capacidad)
              {
                $cursoCapacidad = new \stdClass();
                $cursoCapacidad->curcap_id = $capacidad->curcap_id;
                $cursoCapacidad->cap_nombre = $capacidad->cap_nombre;
                $cursoCapacidad->curri_id = $capacidad->curri_id;
                $cursoCapacidad->cursoPadre = $rsGradoCurso->cur_id;
                        
                $selectIndicadores = $db->select()
                                        ->from(array('cu' => TBL_CURRICULAR))
                                        ->joinLeft(array('ci' => TBL_CAPACIDAD_INDICADOR), 'cu.curri_nodo_id = ci.capind_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(capind_orden AS SIGNED)')))
                                        ->joinLeft(array('in' => TBL_INDICADOR), 'ci.app_indicador_ind_id = in.ind_id')
                                        ->where('curri_parent_sub = ?', $capacidad->curri_id)
                                        ->where('ci.capind_orden > ?', 0)
                                         ->order('orden ASC');
                                            
                $rsIndicadores = $db->fetchAll($selectIndicadores);
                        
                if(count($rsIndicadores) > 0)
                {
                  foreach($rsIndicadores as $indicador)
                  {
                    //ojo con los indicadores hijo
                    $capacidadIndicador = new \stdClass();
                    $capacidadIndicador->capind_id = $indicador->capind_id;
                    $capacidadIndicador->ind_nombre = $indicador->ind_nombre;
                    $capacidadIndicador->curri_id = $indicador->curri_id;
                    $capacidadIndicador->cursoPadre = $rsGradoCurso->cur_id;
                           
                    $cursoCapacidad->indicadores[] = $capacidadIndicador;
                  }
                }
                        
                $gradoCurso->capacidades[] = $cursoCapacidad;
              }
            }

            $gradoCurso->sub_cursos = $listadoSubCursos;

            return $gradoCurso;
          }
        }
      }

      return FALSE;
    }
    else
    {
      return FALSE;
    }
  }

  public function getNotaCurso($data)
  {

    if(is_bool($data['esCualitativo']) AND $data['rsCurso'] != '' AND $data['idAlumno'] != '' AND $data['idSeccion'] != ''  AND $data['listaIdsGruposEstudioAlumno'] != '')
    {
      $esCualitativo = $data['esCualitativo'];
      $rsCurso = $data['rsCurso'];
      $idAlumno = $data['idAlumno'];
      $idSeccion = $data['idSeccion'];
      //$grupo = $data['grupo'];
      $listaIdsGruposEstudioAlumno = $data['listaIdsGruposEstudioAlumno'];

      if($esCualitativo)
      {
        $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCurso->periodo_curri_id, 'idSeccion' => $idSeccion));
        
        if($rsNota !== FALSE)
        {
          $rsCurso->nt_valor = $rsNota->nt_valor;
          $rsCurso->tiene_sub_cursos = 0;
        }
        else
        {
          $rsCurso->nt_valor = '';
        }
                
        if($rsCurso->nt_valor == '')
        {
          $listaSubCursoNotas = array();

          if(count($rsCurso->sub_cursos) > 0)
          {
            foreach($rsCurso->sub_cursos as $itemSubCurso)
            {
              $subCurso = clone $itemSubCurso;

              $subCursoValido = FALSE;

              foreach($subCurso->grupos as $grupo)
              {
                if(is_array($listaIdsGruposEstudioAlumno[$rsCurso->cursoPadre]))
                {
                  if(in_array($grupo->gru_id, $listaIdsGruposEstudioAlumno[$rsCurso->cursoPadre]))
                  {
                    $rsCurso->tiene_sub_cursos = 1;

                    $subCursoValido = TRUE;

                    $rsSubNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $subCurso->periodo_curri_id, 'idGrupo' => $grupo->gru_id));
                            
                    if($rsSubNota !== FALSE)
                    {
                      $listaSubCursoNotas[] = $rsSubNota->nt_valor;

                      $subCurso->nt_valor = $rsSubNota->nt_valor;

                      if(count($subCurso->capacidades) > 0)
                      {
                        foreach($subCurso->capacidades as $rsCapacidad)
                        {
                          $rsSubNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCapacidad->curri_id, 'idGrupo' => $grupo->gru_id));
                                  
                          if($rsSubNota !== FALSE)
                          {
                            $rsCapacidad->nt_valor = $rsSubNota->nt_valor;
                          }
                          else
                          {
                            $rsCapacidad->nt_valor = '';
                          }
                                    
                          if(count($rsCapacidad->indicadores) > 0)
                          {
                            foreach($rsCapacidad->indicadores as $rsIndicador)
                            {
                              $rsSubNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsIndicador->curri_id, 'idGrupo' => $grupo->gru_id));
                                    
                              if($rsSubNota !== FALSE)
                              {
                                $rsIndicador->nt_valor = $rsSubNota->nt_valor;
                              }
                              else
                              {
                                $rsIndicador->nt_valor = '';
                              }
                            }
                          }
                        }
                      }
                    }
                  }
                }
              }

              if($subCursoValido)
              {
                $rsCurso->sub_cursos_validos[] = $subCurso;
              }
            }

            if(count($listaSubCursoNotas) > 0)
            {
              @asort($listaSubCursoNotas);

              $rsCurso->nt_valor = $listaSubCursoNotas[0];
            }
          }
        }

        foreach($rsCurso->capacidades as $rsCapacidad)
        {
          $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCapacidad->curri_id, 'idSeccion' => $idSeccion));
                      
          if($rsNota !== FALSE)
          {
            $rsCapacidad->nt_valor = $rsNota->nt_valor;
          }
          else
          {
            $rsCapacidad->nt_valor = '';
          }
                        
          if(count($rsCapacidad->indicadores) > 0)
          {
            foreach($rsCapacidad->indicadores as $rsIndicador)
            {
              $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsIndicador->curri_id, 'idSeccion' => $idSeccion));
                      
              if($rsNota !== FALSE)
              {
                $rsIndicador->nt_valor = $rsNota->nt_valor;
              }
              else
              {
                $rsIndicador->nt_valor = '';
              }
            }
          }
        }
      }
      else //Es cuantitativo
      {
        $listado_sub_cursos = array();

        $listaSubNotas = array();

        $notaCurso = '';
        
        /*if($rsCurso->gracur_id == 481 and $idAlumno == 929)
        {
          var_dump($listaIdsGruposEstudioAlumno);
        }*/

        if(count($rsCurso->sub_cursos) > 0)
        {
          foreach($rsCurso->sub_cursos as $subCurso)
          { 
            if(count($subCurso->grupos) > 0)
            {
              foreach($subCurso->grupos as $grupo)
              {
                if(is_array($listaIdsGruposEstudioAlumno[$rsCurso->cursoPadre]))
                {
                  if(in_array($grupo->gru_id, $listaIdsGruposEstudioAlumno[$rsCurso->cursoPadre]))
                  {
                    /*if($idPeriodo == $rsPeriodo->peri_id)
                    {
                      $listado_sub_cursos[] = $subCurso;
                    }*/

                    $listado_sub_cursos[] = $subCurso;

                    $rsSubNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $subCurso->periodo_curri_id, 'idGrupo' => $grupo->gru_id));
                    
                    if($rsSubNota !== FALSE)
                    {
                      if($rsSubNota->nt_valor != '')
                      {
                        $listaSubNotas[] = $rsSubNota->nt_valor;
                      }
                      else
                      {
                        $listaSubNotas[] = '';
                      }
                    }
                  }
                }
              }
            }
          }
        }

        if(count($listaSubNotas) > 0)
        {
          $contadorSubNota = 0;
          
          $acumuladorSubNota = 0;
                       
          foreach($listaSubNotas as $subNota)
          {
            if($subNota != '')
            {
              $contadorSubNota += 1;

              $acumuladorSubNota = $acumuladorSubNota + $subNota;
            }
          }
                          
          if($contadorSubNota > 0)
          {
            //$rsCurso->nt_valor = round($acumuladorSubNota / $contadorSubNota, 0);
            $notaCurso = round($acumuladorSubNota / $contadorSubNota, 0);
            //var_dump($notaCurso);
          }
        }

        $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCurso->periodo_curri_id, 'idSeccion' => $idSeccion));
         
        if($rsNota !== FALSE)
        {                 
          if($rsNota->nt_valor == '')
          {
            $rsNota->nt_valor = $notaCurso;
          }
          /*else 
          {
          }*/
            $rsCurso->nt_valor = $rsNota->nt_valor;
        }
        else
        {
          $rsCurso->nt_valor = $notaCurso;
        }
                
        if(count($listado_sub_cursos) > 0)
        {
          foreach($listado_sub_cursos as $rsSubCurso)
          {
            if(count($rsSubCurso->capacidades) > 0)
            {
              foreach($rsSubCurso->capacidades as $rsCapacidad)
              {
                $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCapacidad->curri_id, 'idSeccion' => $idSeccion));
                        
                if($rsNota !== FALSE)
                {
                  $rsCapacidad->nt_valor = $rsNota->nt_valor;
                }
                else
                {
                  $rsCapacidad->nt_valor = '';
                }
                       
                $contadorFilas += 1;
                
                $rsCurso->sub_capacidades[] = $rsCapacidad;
              }
            }
          }
        }

        if(count($rsCurso->capacidades) > 0)
        {
          foreach($rsCurso->capacidades as $rsCapacidad)
          {
            $rsNota = \Api\Libreta::getNota(array('idAlumno' => $idAlumno, 'idCurricular' => $rsCapacidad->curri_id, 'idSeccion' => $idSeccion));
                     
            if($rsNota !== FALSE)
            {
              $rsCapacidad->nt_valor = $rsNota->nt_valor;
            }
            else
            {
              $rsCapacidad->nt_valor = '';
            }
                      
            $contadorFilas += 1;
          }
        }
      }

      return $rsCurso;
    }

    return FALSE;
  }

  public function obtenerPromedios($data)
  {

    if(is_bool($data['esCualitativo']) AND $data['idAnio'] != '' AND $data['idGrado'] != '' AND $data['idFase'] != '' AND $data['idNivel'] != '' AND $data['idPeriodo'] != '' AND $data['idNivelAcademico'] != '')
    {

      $idAnio = $data['idAnio'];
      $idGrado = $data['idGrado'];
      $idFase = $data['idFase'];
      $idNivel = $data['idNivel'];
      $idPeriodo = $data['idPeriodo'];
      $esCualitativo = $data['esCualitativo'];
      $idNivelAcademico = $data['idNivelAcademico'];
      $idSeccion = $data['idSeccion'];
      $idAlumno = $data['idAlumno'];
      $ordenMeritoTotal = $data['ordenMeritoTotal'];

      $listaPromediosGradoOrden = array();
      $listaPromediosGrado = array();
      
      $listaOrdenMerito = array();

      $listadoAlumnos = array();

      global $db;

      $selectGradoCurso = $db->select()
                             ->from( array( 'c' => TBL_CURSO  ) )
                             ->join( array( 'gc'=> TBL_GRADO_HAS_CURSO ), 'c.cur_id = gc.app_curso_cur_id', array('*', 'orden' => new \Zend_Db_Expr('CAST(gracur_orden_reporte AS SIGNED)')))
                             ->join( array( 'ga'=> TBL_GRADO_ANIO),'gc.app_grado_anio_gra_id=ga.gra_id')
                             ->join( array( 'ct'=> TBL_CALIFICACION_TIPO),'ga.app_calificacion_tipo_tcali_id=ct.tcali_id')
                             ->where('gc.gracur_orden_reporte > ?', 0)
                             ->where( 'ga.gra_id=?', $idGrado)
                             ->where( 'c.cur_parent=?', NO_PARENT)
                             ->order('orden ASC');

      $rsGradosCursos = $db->fetchAll($selectGradoCurso);

      $selectSecciones  = $db->select()
                              ->from(array("s"=>TBL_SECCION))
                              ->join(array("ft" =>TBL_FASE_TIPO),'s.app_fase_tipo_fase_id=ft.fase_id')
                              ->join(array("nf"=>TBL_NIVEL_FASE),'ft.fase_id=nf.app_fase_tipo_fase_id')
                              ->where("s.app_grado_anio_gra_id=?",$idGrado)
                              ->where("nf.app_nivel_academico_nivel_id=?",$idNivelAcademico);
      
      if($idSeccion != '')
      {
        $selectSecciones->where('s.sec_id = ?', $idSeccion);
      }

      $rsSecciones = $db->fetchAll($selectSecciones);

      if(count($rsSecciones) > 0)
      {
        foreach($rsSecciones as $rsSeccion)
        {
          $listaPromediosSeccionOrden = array();
          $listaPromediosSeccion = array();
          
          $contadorPromedios = 0;
          $acumuladorPromedios = 0;

          if(count($rsGradosCursos) > 0)
          {
            $listaCursos = array();

            foreach($rsGradosCursos as $rsGradoCurso)
            {
              $datosArbolCurricular = array('rsGradoCurso' => $rsGradoCurso,
                                            'idAnio' => $idAnio,
                                            'idGrado' => $idGrado,
                                            'idSeccion' => $rsSeccion->sec_id,
                                            'idFase' => $idFase,
                                            'idPeriodo' => $idPeriodo,
                                            'idNivel' => $idNivel);
        
              $arbolCurricularCurso = \Api\Libreta::obtenerArbolCurricularCurso($datosArbolCurricular);

              if($arbolCurricularCurso !== FALSE)
              {
                $listaCursos[] = $arbolCurricularCurso;
              }
            }

            $selectAlumnos = $db->select()
                                 ->from( array( 's' => TBL_SECCION ), array('sec_id', 'sec_nombre') )
                                 ->joinLeft( array( 'm' => TBL_MATRICULA ), 'm.app_seccion_sec_id = s.sec_id', array('mat_nro_orden') )
                                 ->joinLeft( array( 'a' => TBL_ALUMNO ), 'm.app_alumno_alu_id = a.alu_id', array('alu_id') )
                                 ->joinLeft( array( 'p' => TBL_PERSONA ), 'a.app_persona_pers_id = p.pers_id', array('pers_apellido_paterno', 'pers_apellido_materno', 'pers_nombres', '') )
                                 ->where( 's.sec_id=?', $rsSeccion->sec_id )
                                 ->order( 'm.mat_nro_orden ASC')
                                 ->order( 'p.pers_apellido_paterno ASC');
          
            $rsAlumnos = $db->fetchAll($selectAlumnos);

            if(count($rsAlumnos) > 0)
            {
              foreach($rsAlumnos as $rsAlumno)
              {
                $selectGrupoAlumno = $db->select()
                                        ->from(array( 'gh' => TBL_ALUMNO_HAS_GRUPO_ESTUDIO ))
                                        ->join(array( 'ge' => TBL_GRUPO_ESTUDIO ), 'ge.gru_id = gh.app_grupo_estudio_gru_id')
                                        ->joinLeft(array('cu' => TBL_CURSO), 'ge.app_curso_cur_id = cu.cur_id', array('cur_parent'))
                                        ->where('gh.app_alumno_alu_id = ?', $rsAlumno->alu_id);
                    
                $gruposEstudioAlumno = $db->fetchAll( $selectGrupoAlumno );
                
                $listaIdsGruposEstudioAlumno = array();

                if(count($gruposEstudioAlumno) > 0)
                {
                  foreach($gruposEstudioAlumno as $itmGrupoEstudioAlumno)
                  {
                    //$listaIdsGruposEstudioAlumno[] = $itmGrupoEstudioAlumno->app_grupo_estudio_gru_id;
                    $listaIdsGruposEstudioAlumno[$itmGrupoEstudioAlumno->cur_parent][] = $itmGrupoEstudioAlumno->app_grupo_estudio_gru_id;
                  }
                }

                $contadorNota = 0;
                $acumuladorNota = 0;
                $cursosDesaprobados = 0;

                foreach ($listaCursos as $kRsCurso => $rsCurso)
                {
                  $rsCloneCurso = clone $rsCurso;

                  $datosNotaCurso = array('esCualitativo' => $esCualitativo,
                                          'rsCurso' => $rsCloneCurso,
                                          'idAlumno' => $rsAlumno->alu_id,
                                          'idSeccion' => $rsSeccion->sec_id,
                                          'listaIdsGruposEstudioAlumno' => $listaIdsGruposEstudioAlumno);

                  $notaCurso = \Api\Libretatest::getNotaCurso($datosNotaCurso);
                  //print_r($notaCurso);exit();
                  if($notaCurso !== FALSE)
                  {
                    if($notaCurso->nt_valor != '')
                    {
                      $contadorNota += 1;
                      $acumuladorNota = $acumuladorNota + $notaCurso->nt_valor;

                      if($notaCurso->nt_valor <= 10)
                      {
                        $cursosDesaprobados += 1;
                      }
                    }

                    $rsAlumno->listaCursos[] = array('gracur_id' => $notaCurso->gracur_id,
                                                      'cur_nombre' => $notaCurso->cur_nombre,
                                                      'nota' => $notaCurso->nt_valor);                    
                  }
                }

                if($contadorNota > 0)
                {
                  $rsAlumno->promedio = bmgToDecimal(round(($acumuladorNota / $contadorNota), 2), 2);

                  $rsAlumno->puntaje = $acumuladorNota;

                  $listaPromediosGrado[] = $rsAlumno->promedio;

                  if(!in_array($rsAlumno->promedio, $listaPromediosGradoOrden))
                  {
                    $listaPromediosGradoOrden[] = $rsAlumno->promedio;
                  }

                  $contadorPromedios += 1;                  
                  $acumuladorPromedios = $acumuladorPromedios + $rsAlumno->promedio;
                }

                $rsAlumno->desaprobados = $cursosDesaprobados;

                if($idAlumno == $rsAlumno->alu_id)
                {
                  $alumnoActual = $rsAlumno;
                }

                if($ordenMeritoTotal == 1)
                {
                  $listadoAlumnos[] = array('sec_id' => $rsAlumno->sec_id,
                                            'sec_nombre' => $rsAlumno->sec_nombre,
                                            'mat_nro_orden' => $rsAlumno->mat_nro_orden,
                                            'alu_id' => $rsAlumno->alu_id,
                                            'pers_apellido_paterno' => $rsAlumno->pers_apellido_paterno,
                                            'pers_apellido_materno' => $rsAlumno->pers_apellido_materno,
                                            'pers_nombres' => $rsAlumno->pers_nombres,
                                            'promedio' => $rsAlumno->promedio,
                                            'puntaje' => $rsAlumno->puntaje,
                                            'tercio' => '',
                                            'puesto' => '',
                                            'desaprobados' => $rsAlumno->desaprobados,
                                            'listaCursos' => $rsAlumno->listaCursos);
                  /*$listadoAlumnos[] = array('promedio' => $rsAlumno->promedio,
                                            'puntaje' => $rsAlumno->puntaje,
                                            );*/
                }
              }
            }
          }

          if($contadorPromedios > 0)
          {
            $rsSeccion->promedio = bmgToDecimal(round(($acumuladorPromedios / $contadorPromedios), 2), 2);
          }

          if($idSeccion == $rsSeccion->sec_id)
          {
            $seccionActual = $rsSeccion;
          }

        }
      }      
      
      rsort($listaPromediosGrado);

      rsort($listaPromediosGradoOrden);

      $contadorOrdenMerito = 0;

      if(count($listaPromediosGrado) > 0)
      {
        foreach($listaPromediosGrado as $key => $val)
        {
          $contadorOrdenMerito += 1;
          
          if($listaOrdenMerito[$val] == '')
          {
            $listaOrdenMerito[$val] = $contadorOrdenMerito;            
          }
        }
      }

      //print_r($listaOrdenMerito);
      /*print_r($listaPromediosGrado);
      print_r($listaPromediosGradoOrden);*/
      print_r($alumnoActual);

      if($seccionActual != '' AND $alumnoActual != '')
      {
        $KeyOrdenGrado = array_search($alumnoActual->promedio, $listaPromediosGradoOrden);

        if($KeyOrdenGrado !== FALSE)
        {
          $ordenGrado = $KeyOrdenGrado + 1;
        }

        $datosPromedio = array('promedio_salon' => $seccionActual->promedio,
                               'orden_grado' => $ordenGrado);

        return $datosPromedio;
      }

      if($ordenMeritoTotal == 1)
      {
        $tercio = array_chunk($listaPromediosGradoOrden, 3);
        $tercio = array_chunk($listaPromediosGradoOrden, floor(count($listaPromediosGradoOrden) / 3) + 1);
        
        usort($listadoAlumnos, array('\Api\Libreta', 'ordename'));
        
        
        $contadorAlumno = 0;

        foreach($listadoAlumnos as $keyAlumno => $valAlumno)
        {
          $contadorAlumno += 1;

          $listadoAlumnos[$keyAlumno]['nro_orden'] = $contadorAlumno;

          if(in_array($valAlumno['promedio'], $tercio[0]))
          {
            $listadoAlumnos[$keyAlumno]['tercio'] = 'Superior';
          }

// CBR 18.12.15

					if(is_array($tercio[1]))
					{
	          if(in_array($valAlumno['promedio'], $tercio[1]))
	          {
	            $listadoAlumnos[$keyAlumno]['tercio'] = 'Medio';
	          }
					}

          //$listadoAlumnos[$keyAlumno]['puesto'] = array_search($valAlumno['promedio'], $listaPromediosGradoOrden) + 1;
          $listadoAlumnos[$keyAlumno]['puesto'] = $listaOrdenMerito[$valAlumno['promedio']];
        }
        
        return $listadoAlumnos;
      }

    }
    else
    {
      return FALSE;
    }
  }

  public function ordename($a, $b)
  {
    return $b['puntaje'] - $a['puntaje'];
  }
}
