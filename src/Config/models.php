<?php

declare(strict_types=1);

/**
 * Modèles LLM simulés — liste exclusive côté serveur pour la validation.
 *
 * @return array<string, string> model_key => label
 */
function get_model_catalog(): array
{
    return [
        'gpt-4o-mini' => 'gpt-4o-mini — rapide, économique, bon généraliste',
        'gpt-4.1-mini' => 'gpt-4.1-mini — meilleure qualité, reste rapide',
        'claude-3.5-sonnet' => 'claude-3.5-sonnet — très bon pour rédaction et synthèse',
        'mistral-small' => 'mistral-small — alternatif, bon compromis',
    ];
}

function is_valid_model_key(string $key): bool
{
    return array_key_exists($key, get_model_catalog());
}
