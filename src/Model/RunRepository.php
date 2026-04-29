<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Config/database.php';

final class RunRepository
{
    public function findAll(): array
    {
        $stmt = db()->query(
            'SELECT r.id, r.agent_id, r.input_text, r.status, r.model_key,
                    r.rendered_prompt, r.result_text, r.created_at,
                    a.name AS agent_name
             FROM runs r
             JOIN agents a ON a.id = r.agent_id
             ORDER BY r.created_at DESC, r.id DESC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare(
            'SELECT r.id, r.agent_id, r.input_text, r.status, r.model_key,
                    r.rendered_prompt, r.result_text, r.created_at,
                    a.name AS agent_name, a.prompt_template AS agent_prompt_template
             FROM runs r
             JOIN agents a ON a.id = r.agent_id
             WHERE r.id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(int $agentId, string $inputText, string $modelKey): int
    {
        $stmt = db()->prepare(
            'INSERT INTO runs (agent_id, input_text, status, model_key)
             VALUES (:agent_id, :input_text, :status, :model_key)'
        );
        $stmt->execute([
            'agent_id' => $agentId,
            'input_text' => $inputText,
            'status' => 'queued',
            'model_key' => $modelKey,
        ]);
        return (int) db()->lastInsertId();
    }

    public function updateProcessed(int $id, string $renderedPrompt, string $resultText): void
    {
        $stmt = db()->prepare(
            'UPDATE runs SET status = :status, rendered_prompt = :rendered_prompt,
             result_text = :result_text WHERE id = :id AND status = :queued'
        );
        $stmt->execute([
            'status' => 'done',
            'rendered_prompt' => $renderedPrompt,
            'result_text' => $resultText,
            'id' => $id,
            'queued' => 'queued',
        ]);
    }
}
