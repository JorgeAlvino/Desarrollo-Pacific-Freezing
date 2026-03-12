<?php

namespace Api;

define('TBL_LOCAL'    , 'amb_local');
define('TBL_EDIFICIO' , 'amb_edificio');
define('TBL_PISO'     , 'amb_piso');
define('TBL_AMBIENTE' , 'amb_ambiente');
define('EST_ACT'      , 1);

class Ambientes{

  public function generarLocal()
  {
    global $db;
    
    $select = $db->select()
                 ->from( TBL_LOCAL )
                 ->where('local_estado=?',EST_ACT);
                 ;
    $locales = $db->fetchAll( $select );
    
    if($locales){
    
      return $locales;
    
    }else{
      return false;
    }
  }

  public function generarEdificios( $idLocal )
  {
    if( $idLocal != "" )
    {
      global $db;
  
      $select = $db->select()
                 ->from( TBL_EDIFICIO )
                 ->where( 'amb_local_local_id =?', $idLocal )
                 ->where('ed_estado=?',EST_ACT);
                 ;
      $edificios = $db->fetchAll( $select );
 
      if( $edificios != "" )
      {
        return $edificios;
      
      }else{
        return false;
      }
       
    }else{
      return false;
    }
  }
  
  public function generarPisos( $idEdificio )
  {
    if( $idEdificio != "" )
    {
      global $db;
      
      $select = $db->select()
                   ->from( TBL_PISO )
                   ->where( 'amb_edificio_ed_id =?', $idEdificio )
                   ->where('piso_estado=?',EST_ACT);
                   ;
      $pisos = $db->fetchAll( $select );
      
      if( $pisos != "" ){
        
        return $pisos;
      
      }else{
        return false;
      }
      
    }else{
      return false;
    }
  }
  
  public function generarAmbientes( $idPiso , $item = "" )
  {
    if( $idPiso != "" )
    {
      global $db;
      
      
      $select = $db->select()
                   ->from( TBL_AMBIENTE )
                   ->where( 'amb_piso_piso_id =?', $idPiso )
                   ->where( 'amb_estado_uso =?', AMB_DISPONIBLE )
                   ->where( 'amb_estado=?',EST_ACT);
                   ;
      $ambientes = $db->fetchAll( $select );
      
      if($item != "" ){
        if( $item->amb_ambiente_ambi_id != "" ){
          $ambiente = \Ds::get( TBL_AMBIENTE, 'ambi_id', $item->amb_ambiente_ambi_id );
        
          if($ambiente){
          
            if(is_array($ambientes)){
              array_push( $ambientes, $ambiente );
            }else{
              $ambientes = array( $ambiente );
            }
            
          }
        }
      }
      
      if( $ambientes )
      {
        return $ambientes;
      
      }else{
        return false;
      }
   
    }else{
      return false;
    }
  }
  
  public function actualizarAmbiente()
  {
    
  }
}