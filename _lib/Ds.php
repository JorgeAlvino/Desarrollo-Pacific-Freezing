<?php

class Ds
{


  public function insert($table,$data = array())
  {
  	if(count($data) > 0)
    {
      global $db;

      $affected = $db->insert($table, $data);

      if($affected > 0)
      {
        return $db->lastInsertId();
      }
    }

    return false;
  }

  public function update($table,$data = array(), $field = '', $value = '')
  {
    if(count($data) > 0 )
    {
      global $db;

      //$affected = $db->update($table, $data, $field . ' = ' . $value);

      if($field!='')
      {
        if($value!='')
        {
          $where = $db->quoteInto($field.'=?',$value);
          
          $affected = $db->update($table, $data, $where);
        }
      }else{
        $affected = $db->update($table, $data);
      }

      if($affected > 0)
      {
        return true;
      }
    }

    return false;
  }

  public function delete($table,$field = '', $value = '')
  {
    if($field != '' AND $value != '')
    {
      global $db;

      $affected = $db->delete($table, $field . ' = ' . $value);

      if($affected > 0)
      {
        return true;
      }
    }

    return false;
  }

  public function get($table,$field = '', $value = '')
  {
    global $db;

    $select = $db->select()
      ->from($table);

    if(is_array($field))
    {
      foreach($field as $key => $val)
      {
        $select->where($key . '  =?', $val);
      }

    }else if($field != '' AND $value != '')
    {

      $select->where($field . ' = ? ', $value);

    }

    $rs = $db->fetchRow($select);

    if($rs)
    {
      return $rs;
    }

    return false;
  }

  public function getAll($table,$field = '', $value = '',$order='')
  {
    global $db;

    $select = $db->select()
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

    $rs = $db->fetchAll($select);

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

      $select = $db->select()
        ->from($table, array($field))
        ->where($field . ' = ?', $value);

      $rs = $db->fetchRow($select);

      if($rs)
      {
        return true;
      }
    }

    return false;
  }


}