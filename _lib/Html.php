<?php

abstract class Html extends Dom_HTMLDocument{
  
  
  public function __construct($title = NULL,
                              $render_type =Dom_Engine::HTML5,
                              $indent_style=Dom_Engine::INDENT_NICE)
  {
    parent::__construct($title,$render_type,$indent_style);
    parent::set_charset('utf-8');
    parent::add_head_content('<meta name="author" content="hostper" />');
    parent::add_head_content('<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">');
    
    parent::add_head_content('<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">');
    parent::add_head_content('<!--[if lt IE 9]>');
    parent::add_head_content('<script src="http://html5shim.googlecode.com/svn/trunk/html5.js"></script>');
    parent::add_head_content('<![endif]-->');
       
    
    $this->contenido=new Dom_Container();
    
  }
    
}