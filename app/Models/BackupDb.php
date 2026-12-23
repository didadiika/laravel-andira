<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/** Tabel `backup_db` (CI3). */
class BackupDb extends Model
{
    use HasUuids;

    protected $table = 'backup_db';

    protected $primaryKey = 'id_backup';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = ['date_time', 'folder', 'nama_file', 'link_file', 'uploaded_to'];
}
