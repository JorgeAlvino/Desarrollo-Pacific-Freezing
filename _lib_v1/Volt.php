<?php


class Volt
{

	private $colVars;

	public function __construct()
	{
		$this->colVars=array();
	}
	
	public function __set($name, $value)
  {
    $this->colVars[$name] = $value;
  }
	
	/*
	public function set($varName,$value)
	{
		$this->colVars[$varName]=$value;
	}
	*/
	

	public function render($template)
	{
		
		$cachefile=CACHE_DIR.DIRECTORY_SEPARATOR.md5($template).'.php';
		
		$route = pathinfo($template);
		
		if(!file_exists($cacheFile) ||  (filemtime($cachefile) < filemtime($template)))
		{
			
			// Create a compiler
			$compiler = new Phalcon\Mvc\View\Engine\Volt\Compiler();
			
			// Compile a template in a file specifying the destination file
			$compiler->compileFile($template, $cachefile);

		}
		
		extract($this->colVars);
			
		/*
		foreach($this->colVars as $key=>$value)
		{
			${$key} = $value;
			
		}
		*/
		
		ob_start();
    require $cachefile;
    $html = ob_get_clean();
    
    return $html; 
            
		

	}

}