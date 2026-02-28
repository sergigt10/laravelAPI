<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Noticia;
use App\Http\Resources\NoticiaResource; // Importem el Resource
use Illuminate\Http\Request;

class NoticiaController extends Controller
{
    /**
     *  Llista totes les notícies actives transformades pel Resource.
     */
    public function index(Request $request)
    {
        $query = Noticia::where('actiu', 1)->with('translations');

        // Si l'usuari envia ?categoria=esports, filtrem la consulta
        if ($request->has('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $noticies = $query->orderBy('dia', 'desc')->paginate(10);

        // Resource és com un filtre del que vols mostrar a l'usuari final
        // NoticiaResource::collection gestiona automàticament l'array de notícies
        // ::collection -> S'utilitza quan la teva consulta retorna múltiples registres
        return NoticiaResource::collection($noticies);
    }

    /**
     *  /api/noticies/categoria/{categoria}
     */
    public function perCategoria($categoria)
    {
        $noticies = Noticia::where('actiu', 1)
            ->where('categoria', $categoria)
            ->with('translations')
            ->orderBy('dia', 'desc')
            ->paginate(10);

        return NoticiaResource::collection($noticies);
    }

    /**
     *  Mostra una notícia específica.
     */
    public function show($id)
    {
        $noticia = Noticia::with('translations')->find($id);

        if (!$noticia) {
            return response()->json(['message' => 'Notícia no trobada'], 404);
        }

        // Retornem un sol objecte transformat
        return new NoticiaResource($noticia);
    }
}