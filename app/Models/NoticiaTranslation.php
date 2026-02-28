<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoticiaTranslation extends Model
{
    public $timestamps = false;
    protected $table = 'noticia_translations';
    protected $fillable = [
        'blog_id',
        'locale', 
        'titol', 
        'descripcio'
    ];

    // Relació amb el blog
    public function blog()
    {
        return $this->belongsTo(Noticia::class);
    }
}