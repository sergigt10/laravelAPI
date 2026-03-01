<?php

namespace App\Http\Controllers\Backend;

use App\Events\NoticiaEsborrada;
use App\Http\Controllers\Controller;

use App\Traits\DefaultContent; 
use App\Traits\SlugUnique;
use App\Traits\ManageImage;

use App\Models\Noticia;
use Illuminate\Http\Request;

use App\Events\NoticiaPublicada;

class NoticiaController extends Controller
{
    use DefaultContent; // getFormData, validateData i saveTranslations
    use SlugUnique;
    use ManageImage;

    private const STORAGE_PATH_IMAGES = 'backend/noticies/imatges';
    private $transFields = ['titol', 'descripcio'];

    public function __construct()
    {
        $this->generateImages = true;
        $this->numImages = 1;
        $this->configImatges = [
            'default' => [890, 664]
        ];
    }

    // Llista de noticies
    public function index()
    {
        $noticies = Noticia::orderBy('dia', 'desc')->get();
        return view('backend.noticies.index', compact('noticies'));
    }

    public function create()
    {
        $formData = $this->getFormData();

        return view('backend.noticies.create', $formData)
                ->with('imageManager', $this);
    }

    public function store(Request $request)
    {
        $rules = [
            'dia'          => 'required|date',
            'categoria'    => 'required',
            'actiu'        => 'required'
        ];
        $data = $this->validateData($request, $rules, true, $this->transFields);

        $noticia = new Noticia();
        $noticia->dia = $request->dia;    
        $noticia->categoria = $request->categoria;
        $noticia->actiu = $request->actiu;
        $noticia->slug = $this->createUniqueSlug($request->translations['cat']['titol'], 'noticies');

        // Guardem la imatge
        $this->handleImages($request, $noticia, self::STORAGE_PATH_IMAGES, $this->configImatges['default'][0], $this->configImatges['default'][1], 'fit', false);

        $noticia->save();

        // $request->translations es l'array que es crea en els HTML. Per exemple: translations[cat][titol], translations[esp][titol], ...
        // Gràcies al PHP capta aquesta informació i la converteix en un array multidimensional.
        $this->saveTranslations($noticia, $request->translations);

        // --- Enviem la notícia per WebSocket ---
        // Fem servir broadcast(...) per assegurar que Laravel Reverb ho enviï
        broadcast(new NoticiaPublicada($noticia->fresh()))->toOthers();
        
        return redirect()->route('backend.noticies.index')
                        ->with('estat', 'Notícia creada correctament');
    }

    public function edit(Noticia $noticia)
    {
        $formData = $this->getFormData();

        return view('backend.noticies.edit', $formData)
                ->with('noticia', $noticia)
                ->with('imageManager', $this);
    }

    public function update(Request $request, Noticia $noticia)
    {
        $rules = [
            'dia'          => 'required|date',
            'categoria'    => 'required',
            'actiu'        => 'required'
        ];

        $data = $this->validateData($request, $rules, false, $this->transFields);

        $noticia->dia = $data['dia'];
        $noticia->categoria = $data['categoria'];
        $noticia->actiu = $data['actiu'];

        // Només actualitzem slug si hem modificat el títol
        $titolActual = $noticia->titol; 
        $nouTitol = $request->translations['cat']['titol'];
        if ($titolActual !== $nouTitol) {
            // Pasem l'ID del noticia actual perquè l'ignori
            $noticia->slug = $this->createUniqueSlug($request->translations['cat']['titol'], 'noticies', $noticia->id);
        }

        // Actualitzem imatge
        $this->handleImages($request, $noticia, self::STORAGE_PATH_IMAGES, $this->configImatges['default'][0], $this->configImatges['default'][1], 'fit', true);

        $noticia->save();

        // Actualitzem traduccions. $request->translations es l'array que es crea en els HTML. Per exemple: translations[cat][titol], translations[esp][titol], ...
        // Gràcies al PHP capta aquesta informació i la converteix en un array multidimensional.
        // "cat" => "titol" => "Prova CAT"
        //          "descripcio" => "<p>Prova CAT</p>"
        // ]
        $this->saveTranslations($noticia, $request->translations);

        // --- LA LÒGICA PER AL MÒBIL ---
        if ($noticia->actiu) {
            // Si està activa, enviem la notícia completa per actualitzar-la
            broadcast(new NoticiaPublicada($noticia->fresh()))->toOthers(); 
        } else {
            // Si NO està activa, enviem l'ID a l'esdeveniment d'esborrat
            // Això farà que l'app la tregui de la llista immediatament.
            broadcast(new NoticiaEsborrada($noticia->id))->toOthers();
        }
            
        return redirect()->route('backend.noticies.index')
                        ->with('estat', 'Notícia actualitzada correctament');
    }

    public function destroy(Noticia $noticia)
    {
        // Enviem la notícia abans de borrar-la perquè el WebSocket porti l'ID correcte
        broadcast(new NoticiaEsborrada($noticia->id))->toOthers();

        $this->cleanupImages($noticia); 
        $noticia->delete();
        
        return redirect()->route('backend.noticies.index')
                        ->with('estat', 'Notícia esborrada correctament');
    }
}