<?php

namespace App\Exceptions;

use Illuminate\Support\Collection;
use RuntimeException;

class FieldConflictException extends RuntimeException
{
    public function __construct(public Collection $conflicts, public ?string $date = null)
    {
        parent::__construct('Conflito de horário: o campo já está ocupado nesse intervalo.');
    }
}
