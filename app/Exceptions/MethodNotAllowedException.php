<?php

namespace App\Exceptions;

use Exception;

class MethodNotAllowedException extends Exception
{
    protected $allowedMethods;

    public function __construct($allowedMethods = [])
    {
        $this->allowedMethods = array_values(array_unique($allowedMethods));
        parent::__construct('The request method is not allowed for this resource.', 405);
    }

    public function getAllowedMethods()
    {
        return $this->allowedMethods;
    }
}