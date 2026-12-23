<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tabel `sistem_setting` (CI3). */
class SistemSetting extends Model
{
    protected $table = 'sistem_setting';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = ['maintenance'];
}
