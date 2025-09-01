<?php

namespace Rain;

class View
{

	private $colVars;

	public function __construct()
	{
		$this->colVars=array();
	}
	public function set($varName,$value)
	{
		$this->colVars[$varName]=$value;
	}

	public function render($template)
	{
		$route = pathinfo($template);

		$tpl=new Tpl();

		Tpl::configure( 'tpl_dir',  $route['dirname'].DS );
		Tpl::configure( 'tpl_ext',  'tpl' );
		Tpl::configure( 'cache_dir',  CACHE_DIR.DS );

		foreach($this->colVars as $key=>$value)
		{
			$tpl->assign($key,$value);
		}

		return $tpl->draw( $route['filename'],$return_string=true );

	}

}