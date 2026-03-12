<?php

/*
 * Smarty plugin de ejemplo
 * -------------------------------------------------------------
 * Archivo:  modifier.break.php
 * Tipo:     modificador
 * Nombre:   break
 * Detalle:  Permite insertar 'break' dentro de un loop
 * -------------------------------------------------------------
 */ 

function smarty_compiler_break($contents, &$smarty){
   return 'break;';
}