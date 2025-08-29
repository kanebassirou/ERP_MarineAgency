<?php

if (!function_exists('utf8_fix')) {
    /**
     * Corrige l'encodage UTF-8 d'une chaîne de caractères
     *
     * @param string $string
     * @return string
     */
    function utf8_fix($string)
    {
        if (empty($string)) {
            return $string;
        }

        // Si la chaîne est déjà en UTF-8 valide, la retourner telle quelle
        if (mb_check_encoding($string, 'UTF-8')) {
            return $string;
        }

        // Essayer de convertir depuis Latin-1 vers UTF-8
        $fixed = mb_convert_encoding($string, 'UTF-8', 'ISO-8859-1');

        // Si la conversion a échoué, essayer d'autres encodages
        if ($fixed === $string) {
            $encodings = ['Windows-1252', 'CP1252', 'ISO-8859-15'];
            foreach ($encodings as $encoding) {
                $fixed = mb_convert_encoding($string, 'UTF-8', $encoding);
                if ($fixed !== $string && mb_check_encoding($fixed, 'UTF-8')) {
                    break;
                }
            }
        }

        // Correction manuelle des caractères mal encodés courants
        $charMappings = config('utf8.char_mappings', []);
        if (!empty($charMappings)) {
            $fixed = str_replace(array_keys($charMappings), array_values($charMappings), $fixed);
        }

        return $fixed;
    }
}

if (!function_exists('utf8_fix_array')) {
    /**
     * Corrige l'encodage UTF-8 de tous les éléments d'un tableau
     *
     * @param array $array
     * @return array
     */
    function utf8_fix_array($array)
    {
        if (!is_array($array)) {
            return utf8_fix($array);
        }

        $fixed = [];
        foreach ($array as $key => $value) {
            $fixedKey = is_string($key) ? utf8_fix($key) : $key;
            $fixedValue = is_string($value) ? utf8_fix($value) : (is_array($value) ? utf8_fix_array($value) : $value);
            $fixed[$fixedKey] = $fixedValue;
        }

        return $fixed;
    }
}

if (!function_exists('utf8_fix_model')) {
    /**
     * Corrige l'encodage UTF-8 des attributs d'un modèle Eloquent
     *
     * @param \Illuminate\Database\Eloquent\Model $model
     * @return \Illuminate\Database\Eloquent\Model
     */
    function utf8_fix_model($model)
    {
        if (!$model) {
            return $model;
        }

        $attributes = $model->getAttributes();
        $textColumns = ['name', 'nom', 'prenom', 'description', 'commentaire', 'notes', 'client', 'fournisseur', 'statut'];

        foreach ($attributes as $key => $value) {
            if (is_string($value) && (in_array($key, $textColumns) || str_contains(strtolower($key), 'name') || str_contains(strtolower($key), 'nom'))) {
                $model->$key = utf8_fix($value);
            }
        }

        return $model;
    }
}
