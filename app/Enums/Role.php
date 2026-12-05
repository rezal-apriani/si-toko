<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Petugas = 'petugas';
    case Pimpinan = 'pimpinan';

    // Label yang ditampilkan di antarmuka.

    public function label() : string 
    {
        return match ($this) 
        {
            self::Admin => 'Administrator',
            self::Petugas => 'Petugas',
            self::Pimpinan => 'Pimpinan',
        };
    }
}
