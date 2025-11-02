<?php

namespace iutnc\deefy\exception;

use Exception;

class InvalidPropertyNameException extends Exception {
    public function __construct($propertyName) {
        parent::__construct("Invalid property name: " . $propertyName);
    }
}