<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Tabel `backup_setting` (CI3). */
class BackupSetting extends Model
{
    protected $table = 'backup_setting';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = ['switch', 'day_backup'];
}
