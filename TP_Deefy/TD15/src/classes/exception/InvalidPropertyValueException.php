<?php

namespace iutnc\deefy\exception;

use Exception;

class InvalidPropertyValueException extends Exception {
    public function __construct($propertyName) {
        parent::__construct("Invalid property name: " . $propertyName);
    }
}