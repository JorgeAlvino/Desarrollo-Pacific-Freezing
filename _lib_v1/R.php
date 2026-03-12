<?php

class R
{
  public function insert($table,$data = array())
  {
    if(count($data) > 0)
    {
      
      if(defined('MYSQL_COROUTINE'))
      {
        
        if(MYSQL_COROUTINE===true)
        {
          
          $db = new Phalcon\Db\Adapter\Pdo\Mysql(array(
              'dsn' => 'mysql:unix_socket='.DATA_DIR.'/mysql.sock;dbname='. CORO_SERVER_MYSQL_DATABASE .';charset=utf8;',
              'username' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
          ));
          
          
          $result = $db->insertAsDict($table, $data);
          
  
          if($result)
          {
            $id = $db->lastInsertId();
            
            $db->close();
            
            return $id;
          }
          
          
        }
      }else{
        
        global $db;
    
        $result = $db->insertAsDict($table, $data);
  
        if($result)
        {
          return $db->lastInsertId();
        }
        
      }
    }

    return false;
  }

  public function update($table,$data = array(), $field = '', $value = '')
  {
    if(count($data) > 0 )
    {
      
      if(defined('MYSQL_COROUTINE'))
      {
        if(MYSQL_COROUTINE===true)
        {
          
          $result = false;
        
          $db = new Phalcon\Db\Adapter\Pdo\Mysql(array(
              'dsn' => 'mysql:unix_socket='.DATA_DIR.'/mysql.sock;dbname='. CORO_SERVER_MYSQL_DATABASE .';charset=utf8;',
              'username' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
            ));
            
  
          foreach($data as $key=>$valueField)
          {
            $campos[]=$key;
            $values[]=$valueField;
          }
    
          if(is_array($field))
          {
    
            foreach($field as $key=>$valueField)
            {
              $condictions[]=$key.'=?';
              $binds[]=$valueField;
            }
    
            $strConditions = implode(' and ',$condictions);
    
            $success = $db->update(
                $table,
                $campos,
                $values,
                [
                    "conditions" => $strConditions,
                    "bind"       => $binds
                ]
            );
            
            $result = true;
    
          }elseif($field!=''){
    
            if($value!='')
            {
    
              $db->update(
                  $table,$campos,$values,
                  [
                      "conditions" => $field."=?",
                      "bind"       => [$value]
                  ]
              );
    
              $result = true;
            }
          }
    
          $db->close();
    
          return $result;
          
        }
        
      
      }else{
      
      
        global $db;
        
        //$affected = $db->update($table, $data, $field . ' = ' . $value);
  
        foreach($data as $key=>$valueField)
        {
          $campos[]=$key;
          $values[]=$valueField;
        }
  
        if(is_array($field))
        {
  
          foreach($field as $key=>$valueField)
          {
            $condictions[]=$key.'=?';
            $binds[]=$valueField;
          }
  
          $strConditions = implode(' and ',$condictions);
  
          $success = $db->update(
              $table,
              $campos,
              $values,
              [
                  "conditions" => $strConditions,
                  "bind"       => $binds
              ]
          );
  
        }elseif($field!=''){
  
          if($value!='')
          {
  
            $db->update(
                $table,$campos,$values,
                [
                    "conditions" => $field."=?",
                    "bind"       => [$value]
                ]
            );
  
            return true;
          }
        }
  
        return false;
        
      }

    }

    return false;
  }

  public function delete($table,$field = '', $value = '')
  {
    
    if(defined('MYSQL_COROUTINE'))
    {
      if(MYSQL_COROUTINE===true)
      {
        
        $result = false;
        
        $db = new Phalcon\Db\Adapter\Pdo\Mysql(array(
              'dsn' => 'mysql:unix_socket='.DATA_DIR.'/mysql.sock;dbname='. CORO_SERVER_MYSQL_DATABASE .';charset=utf8;',
              'username' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
            ));
            
        if(is_array($field))
        {
    
          foreach($field as $key=>$valueField)
          {
            $conditions[]=$key.'=?';
            $binds[]=$valueField;
          }
    
          $strConditions = implode(' and ',$conditions);
    
          $success = $db->delete(
              $table,
              $strConditions,
              $binds
    
          );
          
          $result = true;
    
        }elseif($field!=''){
    
          if($value!='')
          {
    
            $db->delete(
                $table,
                $field."=?",
                [$value]
    
            );
    
            $result = true;
          }
        }
  
        
        $db->close();
        
        return $result;
        
      }
      
    }else{
        
  
      global $db;
      
      if(is_array($field))
      {
  
        foreach($field as $key=>$valueField)
        {
          $conditions[]=$key.'=?';
          $binds[]=$valueField;
        }
  
        $strConditions = implode(' and ',$conditions);
  
        $success = $db->delete(
            $table,
            $strConditions,
            $binds
  
        );
  
      }elseif($field!=''){
  
        if($value!='')
        {
  
          $db->delete(
              $table,
              $field."=?",
              [$value]
  
          );
  
          return true;
        }
      }


      return false;
    
    }
  }

  public function get($table,$field = '', $value = '')
  {

    $select = (new Select())
              ->from($table);


    if(is_array($field))
    {

      foreach($field as $key => $val)
      {
        $select->where($key . '=?', $val);
      }

      $rs = $select->fetchRow();

    }else if($field != '' AND $value != '') {

      $select->where($field . '=?', $value);

      $rs = $select->fetchRow();

    }

    if($rs)
    {
      return $rs;
    }

    return false;
  }

  public function getAll($table,$field = '', $value = '',$order='')
  {

    $select = (new Select())
              ->from($table);

    if(is_array($field))
    {
      foreach($field as $key => $val)
      {
        $select->where($key . '  =?', $val);
      }
    }
    elseif($field != '' AND $value != '')
    {
      $select->where($field . ' =?', $value);
    }

    if($order!='')
    {
      $select->order($order);
    }

    $rs = $select->fetchAll();

    if(count($rs) > 0)
    {
      return $rs;
    }

    return false;
  }

  public function rowExists($table,$field = '', $value = '')
  {
    if($field != '' AND $value != '')
    {
      global $db;

      $rs = (new Select())
                ->from($table)
                ->where($field . ' = ?', $value)
                ->fetchRow()
                ;


      if($rs)
      {
        return true;
      }
    }

    return false;
  }

  public function select()
  {

    return (new Select());

  }

  public function exec($sql)
  {
    global $db;
    
    $db->execute($sql);

    return $db->lastInsertId();

  }

  public function query($sql)
  {
    
     if(defined('MYSQL_COROUTINE'))
    {
      if(MYSQL_COROUTINE===true)
      {
        
        
        $db = new Phalcon\Db\Adapter\Pdo\Mysql(array(
              'dsn' => 'mysql:unix_socket='.DATA_DIR.'/mysql.sock;dbname='. CORO_SERVER_MYSQL_DATABASE .';charset=utf8;',
              'username' => CORO_SERVER_MYSQL_USER,
              'password' => CORO_SERVER_MYSQL_PASSWORD,
            ));
            
        $row = $db->fetchAll($sql,\Phalcon\Db::FETCH_OBJ);

        return $row;
            
            
      }
      
    }else{
      
      global $db;
      
  
      $row = $db->fetchAll($sql,\Phalcon\Db::FETCH_OBJ);
  
      return $row;
    }
    
  }


}
