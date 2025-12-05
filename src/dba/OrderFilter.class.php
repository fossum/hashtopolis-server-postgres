<?php

namespace DBA;

class OrderFilter extends Order {
  private $by;
  private $type;
  /**
   * @var AbstractModelFactory
   */
  private $factory;
  
  function __construct($by, $type, $factory = null) {
    $this->by = $by;
    $this->type = $type;
    $this->factory = $factory;
  }
  
  function getQueryString($table = "") {
    if ($table != "") {
      $table = Util::quoteIdentifier($table) . ".";
    }
    if ($this->factory != null) {
      $table = Util::quoteIdentifier($this->factory->getModelTable()) . ".";
    }
    
    if (defined('DBA_DRIVER') && DBA_DRIVER === 'pgsql') {
      // Postgres does not support LIMIT offset, count
      // It uses LIMIT count OFFSET offset
      if (preg_match('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', $this->type, $matches)) {
        $offset = $matches[1];
        $count = $matches[2];
        $newType = preg_replace('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', "LIMIT $count OFFSET $offset", $this->type);
        return $table . Util::quoteIdentifier($this->by) . " " . $newType;
      }
      return $table . Util::quoteIdentifier($this->by) . " " . $this->type;
    }
    return $table . Util::quoteIdentifier($this->by) . " " . $this->type;
  }
}


