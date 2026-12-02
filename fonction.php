<?php

/**
 * Summary of get_projets
 * @return array
 */
function get_projets(){
    $fichier = __DIR__ . '/data/projets.json';
    if(!file_exists($fichier))
        return [];

    $json_content = file_get_contents($fichier);
    $projets = json_decode($json_content,true);

    return is_array($projets) ? $projets : [];
}

/**
 * Summary of get_competences
 * @return array
 */
function get_competences(){
    $fichier = __DIR__ . '/data/competences.json';
    if(!file_exists($fichier))
        return [];

    $json_content = file_get_contents($fichier);
    $competences = json_decode($json_content,true);

    return is_array($competences) ? $competences : [];
}

/**
 * Summary of get_status_projes
 * @param mixed $projet
 * @return string
 */
function get_status_projes($projet){
    if($projet['disponible'])
        return "terminer";

    return "en cours";
}