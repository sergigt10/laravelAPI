<?php

    namespace App\Traits;

    use Illuminate\Http\Request;
    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Support\Facades\File;
    use Illuminate\Http\UploadedFile;
    use Intervention\Image\Facades\Image;
    use Illuminate\Support\Facades\Storage;

    trait ManageImage
    {
        protected int $numImages = 1;
        protected ?array $imagesIndexes = null;
        protected ?string $disk = null;
        protected array $configImatges = [];

        /**
         *  Array d'indexs d'imatges [1, 2, ..., N].
         */
        private function getImageIndexes(): array
        {
            // Si ja s'ha carregat, retorna el valor guardat
            if ($this->imagesIndexes !== null) {
                return $this->imagesIndexes;
            }
            // Guarda el valor per futures consultes
            return $this->imagesIndexes = range(1, $this->numImages);
        }
        /**
         *  Obtenim ubicació d'emmagatzematge
         */
        private function getImageStorageDisk(): string
        {
            // Si ja s'ha carregat, retorna el valor guardat
            if ($this->disk !== null) {
                return $this->disk;
            }     
            // Guarda el valor per futures consultes
            return $this->disk = config('backend-settings.disk');
        }

        /**
         *  Retorna l'string de mides formatat per a la vista insert i update. 1920 x 600
         */
        public function getMidesString(string $imatgeKey): string 
        {
            // Busquem si hi ha una clau específica (ex: 'imatge1')
            if (isset($this->configImatges[$imatgeKey])) {
                $mides = $this->configImatges[$imatgeKey];
                return "{$mides[0]} x {$mides[1]}";
            }
            
            // Si no, busquem una configuració per defecte al controlador
            if (isset($this->configImatges['default'])) {
                $mides = $this->configImatges['default'];
                return "{$mides[0]} x {$mides[1]}";
            }

            return ''; // Si no hi ha res, retornem buit
        }

        /**
         *  Gestionar mùltiples imatges (imatge1, imatge2, etc.) i guardem la ruta en el model
         *
         *  @param Request $request Sol·licitud HTTP.
         *  @param Model Model
         *  @param string $storagePath Carpeta d'emmagatzematge.
         *  @param int $width.
         *  @param int $height.
         *  @param string $mode Tipus de reducció d'imatge fit o resize.
         *  @param bool $isUpdate Estem inserint o modificant.
         *  @return Model Retorna una instancia del model.
         * 
         */
        protected function handleImages(Request $request, Model $model, string $storagePath, int $width, int $height, string $mode = 'fit', bool $isUpdate = false): Model
        {
            $imageIndexes = $this->getImageIndexes();

            foreach ($imageIndexes as $index) {
                $imageField = "imatge{$index}";
                // Mirem si ens passen una imatge
                if ($request->hasFile($imageField)) {
                    $this->uploadAndAssign($request, $model, $imageField, $storagePath, $width, $height, $mode, $isUpdate);
                }
            }
            return $model;
        }

        /**
         *  Gestiona la pujada de diverses imatges amb mides i modes personalitzats.
         *  Útil per a controladors amb imatges de diferents proporcions.
         *  @param array $config Exemple: ['imatge1' => [1920, 430, 'fit'], 'imatge2' => [520, 642, 'fit']]
         */
        protected function processMultipleImages(Request $request, Model $model, string $storagePath, array $config, bool $isUpdate = false): Model
        {
            foreach ($config as $field => $settings) {
                if ($request->hasFile($field)) {
                    $width = $settings[0] ?? 200;
                    $height = $settings[1] ?? 200;
                    $mode = $settings[2] ?? 'fit';

                    $this->uploadAndAssign($request, $model, $field, $storagePath, $width, $height, $mode, $isUpdate);
                }
            }
            return $model;
        }

        /**
         *  Lògica interna per gestionar la inserció d'una imatge.
         */
        private function uploadAndAssign(Request $request, Model $model, string $field, string $path, int $width, int $height, string $mode, bool $isUpdate): void
        {
            if ($request->hasFile($field)) {
                // Si és update i hi ha fitxer vell, l'esborrem
                if ($isUpdate && $model->$field) {
                    $this->deleteSingleFile($model->$field);
                }

                // Processem i guardem la nova
                $model->$field = $this->processAndSaveImage(
                    $request->file($field),
                    $path,
                    $width,
                    $height,
                    $mode
                );
            }
        }

        /**
         *  Guardar imatge i retorna la seva ruta guardada
         *  Si el fitxer és un SVG, es guarda directament sense processar.
         */
        protected function processAndSaveImage(UploadedFile $file, string $path, int $width, int $height, string $mode = 'fit'): string
        {
            $extension = $file->getClientOriginalExtension();
            $mimeType = $file->getMimeType();
            $filename = uniqid() . '.' . $extension;
            $disk = $this->getImageStorageDisk();

            // Si és un SVG, el guardem directament per evitar errors amb la llibreria d'imatge
            if ($extension === 'svg' || $mimeType === 'image/svg+xml') {
                $file->storeAs($path, $filename, $disk);
                return $path . '/' . $filename;
            }

            // Si no és SVG, usem Intervention Image per redimensionar
            $img = Image::make($file);

            if ($mode === 'fit') {
                $img->fit($width, $height);
            } else {
                $img->resize($width, $height, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });
            }

            $stream = $img->stream($extension, 90);
            Storage::disk($disk)->put($path . '/' . $filename, $stream->__toString());

            return $path . '/' . $filename;
        }

        /**
         *  Gestiona l'eliminació de imatges marcats en el request.
         *
         *  @param Request $request La petición HTTP.
         *  @param Model $model L'instancia del model (Noticia, etc.).
         *  @param string $storageDisk El dis d'emmagatzematge (e.g., 'public').
         *  @return Model
         */
        protected function requestDeleteImages(Request $request, Model $model): Model
        {
            $imageIndexes = $this->getImageIndexes();
            $disk = $this->getImageStorageDisk();
            
            foreach ($imageIndexes as $index) {
                // del_pdf_1_cat
                $deleteField = "del_img{$index}";
                // imatge2
                $imageColumn = "imatge{$index}";
                // Comprovar si l'usuari a marcat la casella
                if ($request->input($deleteField) === "1") {
                    // Utilizem storage_path() per construir la ruta del fitxer
                    if ($model->$imageColumn && File::exists(storage_path("app/$disk/{$model->$imageColumn}"))) {
                        // Eliminar
                        File::delete(storage_path("app/$disk/{$model->$imageColumn}"));
                    }
                    // Netejem els camps
                    $model->$imageColumn = "";
                }
            }
            return $model;
        }

        /**
         *  Esborra físicament totes les imatges asociades a un model.
         *
         *  @param Model $model L'instancia del model (Noticia, etc.).
         *  @return Model
         */
        protected function cleanupImages(Model $model): Model
        {
            $imageIndexes = $this->getImageIndexes();
            $disk = $this->getImageStorageDisk();
            
            foreach ($imageIndexes as $index) {
                // imatge
                $imageColumn = "imatge{$index}";
                // Obtenir la ruta guardada en el model
                $filePath = $model->$imageColumn;
                // Verificar si existeix la ruta i la imatge
                if ($filePath) {
                    $fullPath = storage_path("app/{$disk}/{$filePath}"); 
                    if (File::exists($fullPath)) {
                        File::delete($fullPath);
                    }
                }
            }
            return $model;
        }

        /**
         *  Esborra un sol fitxer del disc.
         */
        protected function deleteSingleFile(?string $filePath): void
        {
            if (!$filePath) return;

            $disk = $this->getImageStorageDisk();
            $fullPath = storage_path("app/{$disk}/{$filePath}");

            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
        }
    }