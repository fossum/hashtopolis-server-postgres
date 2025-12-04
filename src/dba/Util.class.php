<?php

namespace DBA;

class Util {
  /**
   * Used to cast database objects into their corresponding type
   *
   * @param $obj
   * @param $to_class
   * @return mixed|null
   */
  public static function cast($obj, $to_class) {
    if ($obj == null) {
      return null;
    }
    else if (class_exists($to_class)) {
      $obj_in = serialize($obj);
      $obj_in_split = explode(":", $obj_in);
      unset($obj_in_split[0]);
      unset($obj_in_split[1]);
      unset($obj_in_split[2]);
      $obj_out = 'O:' . strlen($to_class) . ':"' . $to_class . '":' . implode(":", $obj_in_split);
      return unserialize($obj_out);
    }
    else {
      return null;
    }
  }
  
  /**
   * Used to create the full select string of a table query
   * @param $table string
   * @param $dict array
   * @return string
   */
  public static function createPrefixedString($table, $dict) {
    $arr = array();
    foreach ($dict as $key => $val) {
      $arr[] = self::quoteIdentifier($table) . "." . self::quoteIdentifier($key) . " AS " . self::quoteIdentifier("$table.$key");
    }
    return implode(", ", $arr);
  }

  /**
   * Quotes an identifier based on the current database driver.
   *
   * @param string $identifier The identifier to quote.
   * @return string The quoted identifier.
   */
  public static function quoteIdentifier($identifier) {
    if (defined('DBA_DRIVER') && DBA_DRIVER === 'pgsql') {
      return '"' . $identifier . '"';
    }
    return "`" . $identifier . "`";
  }
  
  /**
   * Checks if $search starts with $pattern. Shortcut for strpos==0
   * @param $search string
   * @param $pattern string
   * @return bool
   */
  public static function startsWith($search, $pattern) {
    if (strpos($search, $pattern) === 0) {
      return true;
    }
    return false;
  }
}