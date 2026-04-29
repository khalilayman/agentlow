<?php

declare(strict_types=1);

function get_default_prompt_template(): string
{
    return <<<'PROMPT'
Tu es un agent IA spécialisé dans la tâche suivante : <agent_name>.

Objectif :
- Produire un résultat clair, structuré, et actionnable.

Contraintes :
- Répondre en français.
- Utiliser des listes à puces quand c’est pertinent.
- Rester concis.

Texte d’entrée :
<input_text>

Réponse attendue :
- Résultat :
- Points clés :
- Prochain pas :
PROMPT;
}
