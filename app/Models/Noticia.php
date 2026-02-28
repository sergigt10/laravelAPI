<?php

namespace App\Models;

use App\Models\BaseModel;
use Carbon\Carbon;

class Noticia extends BaseModel
{
    protected $table = 'noticies';
    protected $fillable = [
        'slug', 
        'imatge1', 
        'dia', 
        'categoria',
        'actiu'
    ];

    protected $casts = [
        'dia' => 'date',
    ];

    /**
     *  Se llama desde la vista como $noticia->dia_formatat
     */
    public function getDiaFormatatAttribute()
    {
        if (!$this->dia) return null;

        $data = Carbon::parse($this->dia)
            ->locale(app()->getLocale()) // Idioma actual de la web
            ->translatedFormat('F d, Y');

        return ucfirst($data);
    }

    // Filtrar per categoria
    public function scopeDeCategoria($query, $categoria) {
        if ($categoria) {
            return $query->where('categoria', $categoria);
        }
        return $query;
    }

    // Relació amb les seves traduccions
    public function translations()
    {
        return $this->hasMany(NoticiaTranslation::class);
    }
}
