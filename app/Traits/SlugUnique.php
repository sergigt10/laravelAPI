<?php

    namespace App\Traits;

    use Illuminate\Support\Str;
    use Illuminate\Support\Facades\DB;

    trait SlugUnique
    {
        /**
         *  Genera un únic Slug
         *
         *  @param string $title El títol original.
         *  @param string $table Nom de la taula a la base de dades.
         *  @param int|null $id ID actual per ignorar update.
         *  @return string
         */
        public function createUniqueSlug(string $title, string $table, ?int $id = null): string
        {
            $slug = Str::slug($title);
            $originalSlug = $slug;
            $count = 1;

            // Bucle per mirar si ja existeix a la base de dades
            while (DB::table($table)
                ->where('slug', $slug)
                ->when($id, function ($query, $id) {
                    return $query->where('id', '!=', $id);
                })
                ->exists()
            ) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }

            return $slug;
        }
    }