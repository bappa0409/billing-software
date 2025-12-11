<?php

namespace App\Auth;

use Illuminate\Foundation\Auth\User as Authenticatable;

class OracleUser extends Authenticatable
{
    protected $attributes;

    public function __construct(array $attributes)
    {
        $this->attributes = $attributes;
    }

    /**
     * Override the identifier column name.
     */
    public function getAuthIdentifierName()
    {
        return 'USER_NAME';  // your Oracle unique identifier column
    }

    /**
     * Return the identifier value.
     */
    public function getAuthIdentifier()
    {
        return $this->attributes['USER_NAME'];
    }

    /**
     * Return the password for authentication.
     */
    public function getAuthPassword()
    {
        return $this->attributes['USER_PASSWORD'];
    }

    /**
     * Magic getter to access attributes like properties.
     */
    public function __get($key)
    {
        return $this->attributes[$key] ?? null;
    }
}
