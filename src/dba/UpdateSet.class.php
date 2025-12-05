<?php

class UpdateSet {
  private $key;
  private $value;
  
  function __construct($key, $value) {
    $this->key = $key;
    $this->value = $value;
  }
  
  function getQuery($table = "") {
    if ($table != "") {
      $table = DBA\Util::quoteIdentifier($table) . ".";
    }
    return $table . DBA\Util::quoteIdentifier($this->key) . "=?";
  }
  
  function getValue() {
    return $this->value;
  }
}
