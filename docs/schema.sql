-- AgentFlow — initialisation MariaDB / MySQL
CREATE DATABASE IF NOT EXISTS agentflow
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE agentflow;

CREATE TABLE IF NOT EXISTS agents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  description TEXT NULL,
  model_key VARCHAR(64) NOT NULL,
  prompt_template TEXT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS runs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  agent_id INT UNSIGNED NOT NULL,
  input_text TEXT NOT NULL,
  status ENUM('queued', 'running', 'done', 'failed') NOT NULL DEFAULT 'queued',
  model_key VARCHAR(64) NOT NULL,
  rendered_prompt TEXT NULL,
  result_text TEXT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_runs_agent FOREIGN KEY (agent_id)
    REFERENCES agents (id) ON DELETE CASCADE,
  INDEX idx_runs_agent (agent_id),
  INDEX idx_runs_status (status)
) ENGINE=InnoDB;
