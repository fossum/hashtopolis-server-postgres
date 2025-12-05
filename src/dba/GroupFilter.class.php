<?php

namespace DBA;

class GroupFilter extends Group {
  private $by;
  /**
   * @var AbstractModelFactory
   */
  private $factory;
  
  function __construct($by, $factory = null) {
    $this->by = $by;
    $this->factory = $factory;
  }
  
  function getQueryString($table = "") {
    if ($table != "") {
      $table = Util::quoteIdentifier($table) . ".";
    }
    if ($this->factory != null) {
      $table = Util::quoteIdentifier($this->factory->getModelTable()) . ".";
    }
    
    return $table . Util::quoteIdentifier($this->by) . " ";
  }
}


