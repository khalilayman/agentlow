<?php

declare(strict_types=1);

final class RunSimulation
{
    public static function renderPrompt(string $template, string $agentName, string $inputText): string
    {
        return str_replace(
            ['<agent_name>', '<input_text>'],
            [$agentName, $inputText],
            $template
        );
    }

    public static function fakeResult(string $agentName, string $modelKey, string $inputText): string
    {
        $snippet = mb_strlen($inputText) > 120
            ? mb_substr($inputText, 0, 120) . '…'
            : $inputText;

        return implode("\n", [
            '[Exécution simulée — aucun appel API réel]',
            '',
            'Agent : ' . $agentName,
            'Modèle : ' . $modelKey,
            '',
            'Résumé de l’entrée :',
            '- Extrait : « ' . $snippet . ' »',
            '',
            'Résultat (fictif) :',
            '- Synthèse : traitement simulé aligné avec le prompt rendu.',
            '- Points clés : structure respectée, réponse en français (simulation).',
            '- Prochain pas : valider le scénario métier ou relancer avec un autre texte.',
        ]);
    }
}
