<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once dirname(__DIR__) . '/Model/AgentRepository.php';
require_once dirname(__DIR__) . '/Model/RunRepository.php';
require_once dirname(__DIR__) . '/Model/RunSimulation.php';
require_once dirname(__DIR__) . '/Config/models.php';

use App\Http\Request;

final class RunController extends BaseController
{
    public function __construct(
        private readonly RunRepository $runs = new RunRepository(),
        private readonly AgentRepository $agents = new AgentRepository()
    ) {
    }

    public function index(): void
    {
        $this->view('runs/index', ['runs' => $this->runs->findAll()]);
    }

    public function create(): void
    {
        if (Request::method() !== 'POST') {
            $this->badRequest('Méthode non autorisée.');
        }

        $agentId = Request::postInt('agent_id');
        $inputText = Request::postString('input_text');

        if ($agentId === null || $inputText === '') {
            $this->badRequest('Agent et texte d’entrée sont obligatoires.');
        }

        $agent = $this->agents->findById($agentId);
        if ($agent === null) {
            $this->notFound('Agent introuvable.');
        }

        if (!is_valid_model_key($agent['model_key'])) {
            $this->badRequest('L’agent a un modèle invalide (données incohérentes).');
        }

        $runId = $this->runs->create($agentId, $inputText, $agent['model_key']);
        $this->redirectToPath('/runs/show', ['id' => $runId]);
    }

    public function show(): void
    {
        $id = Request::queryString('id', '');
        if ($id === '' || !ctype_digit($id)) {
            $this->notFound('Exécution introuvable.');
        }

        $runId = (int) $id;
        $run = $this->runs->findById($runId);
        if ($run === null) {
            $this->notFound('Exécution introuvable.');
        }

        if ($run['status'] === 'queued') {
            $rendered = RunSimulation::renderPrompt(
                (string) $run['agent_prompt_template'],
                (string) $run['agent_name'],
                (string) $run['input_text']
            );
            $result = RunSimulation::fakeResult(
                (string) $run['agent_name'],
                (string) $run['model_key'],
                (string) $run['input_text']
            );
            $this->runs->updateProcessed($runId, $rendered, $result);
            $run = $this->runs->findById($runId) ?? $run;
        }

        $this->view('runs/show', ['run' => $run]);
    }
}
