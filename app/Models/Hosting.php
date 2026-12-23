<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tabel `hosting` (CI3). */
class Hosting extends Model
{
    protected $table = 'hosting';

    protected $primaryKey = 'id_hosting';

    public $timestamps = false;

    protected $fillable = ['provider', 'email', 'masa_berlaku'];
}
