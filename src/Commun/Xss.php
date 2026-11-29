<?php

function e(string $contenu) : string {
    return htmlspecialchars(
        $contenu,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8');
}