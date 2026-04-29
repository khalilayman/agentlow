<?php

declare(strict_types=1);

require_once __DIR__ . '/BaseController.php';
require_once dirname(__DIR__) . '/Model/AgentRepository.php';
require_once dirname(__DIR__) . '/Config/models.php';

use App\Http\Request;
use App\Http\Response;

final class AgentController extends BaseController
{
    public function __construct(
        private readonly AgentRepository $agents = new AgentRepository()
    ) {
    }

    public function index(): void
    {
        $this->view('agents/index', ['agents' => $this->agents->findAll()]);
    }

    public function newForm(): void
    {
        require_once dirname(__DIR__) . '/Config/default_prompt.php';
        $this->view('agents/new', [
            'models' => get_model_catalog(),
            'defaultPrompt' => get_default_prompt_template(),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function create(): void
    {
        if (Request::method() !== 'POST') {
            $this->badRequest('Méthode non autorisée.');
        }

        $name = Request::postString('name');
        $description = Request::postString('description');
        $modelKey = Request::postString('model_key');
        $promptTemplate = Request::postString('prompt_template');

        $errors = [];
        if ($name === '') {
            $errors[] = 'Le nom est obligatoire.';
        }
        if (!is_valid_model_key($modelKey)) {
            $errors[] = 'Modèle LLM invalide ou non autorisé.';
        }
        if ($promptTemplate === '') {
            $errors[] = 'Le prompt est obligatoire.';
        }

        if ($errors !== []) {
            require_once dirname(__DIR__) . '/Config/default_prompt.php';
            Response::status(400);
            $this->view('agents/new', [
                'models' => get_model_catalog(),
                'defaultPrompt' => $promptTemplate !== '' ? $promptTemplate : get_default_prompt_template(),
                'errors' => $errors,
                'old' => [
                    'name' => $name,
                    'description' => $description,
                    'model_key' => $modelKey,
                    'prompt_template' => $promptTemplate,
                ],
            ]);
            return;
        }

        $id = $this->agents->create($name, $description, $modelKey, $promptTemplate);
        $this->redirectToPath('/agents/show', ['id' => $id]);
    }

    public function show(): void
    {
        $id = Request::queryString('id', '');
        if ($id === '' || !ctype_digit($id)) {
            $this->notFound('Agent introuvable.');
        }
        $agent = $this->agents->findById((int) $id);
        if ($agent === null) {
            $this->notFound('Agent introuvable.');
        }
        $this->view('agents/show', [
            'agent' => $agent,
            'models' => get_model_catalog(),
            'errors' => [],
        ]);
    }
}
