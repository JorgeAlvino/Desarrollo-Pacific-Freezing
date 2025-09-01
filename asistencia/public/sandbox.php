<?php

if (isset($_SERVER['HTTP_X_FORWARD_FOR']))
    {
      $ip = $_SERVER['HTTP_X_FORWARD_FOR'];
    } else {
      $ip = $_SERVER['REMOTE_ADDR'];
    }
    
    
  echo $ip;