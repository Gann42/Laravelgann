<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Walas extends Model
{
    use HasFactory;

    protected $table = 'datawalas';
    protected $primaryKey = 'idwalas';

    protected $fillable = [
        'jenjang',
        'namakelas',
        'tahunajaran',
        'idguru',
    ];

   public function guru()
{
return $this->belongsTo(Guru::class, 'idguru');
}
public function kelas()
{
return $this->hasMany(Kelas::class, 'idwalas');
}

    public function kbm()
    {
        return $this->hasMany(Kbm::class, 'idwalas', 'idwalas');
    }
}