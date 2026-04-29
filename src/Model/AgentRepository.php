<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/Config/database.php';

final class AgentRepository
{
    public function findAll(): array
    {
        $stmt = db()->query(
            'SELECT id, name, description, model_key, prompt_template, created_at
             FROM agents ORDER BY created_at DESC, id DESC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = db()->prepare(
            'SELECT id, name, description, model_key, prompt_template, created_at
             FROM agents WHERE id = :id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $description, string $modelKey, string $promptTemplate): int
    {
        $stmt = db()->prepare(
            'INSERT INTO agents (name, description, model_key, prompt_template)
             VALUES (:name, :description, :model_key, :prompt_template)'
        );
        $stmt->execute([
            'name' => $name,
            'description' => $description,
            'model_key' => $modelKey,
            'prompt_template' => $promptTemplate,
        ]);
        return (int) db()->lastInsertId();
    }
}
