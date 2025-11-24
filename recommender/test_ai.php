<?php
// File: local/recommender/test_ai.php

require('../../config.php');

require_login();

$context = context_system::instance();
require_capability('moodle/site:config', $context);

$PAGE->set_url('/local/recommender/test_ai.php');
$PAGE->set_context($context);
$PAGE->set_title(get_string('aitestpage', 'local_recommender'));
$PAGE->set_heading(get_string('aitestpage', 'local_recommender'));

echo $OUTPUT->header();

echo html_writer::tag('h3', get_string('aitestpage', 'local_recommender'));

// Carrega engine.
require_once(__DIR__ . '/classes/ai/engine.php');

$engine = new \local_recommender\ai\engine();

global $DB;

// Perfil fictício de teste.
$mockprofile = [
    'learning_interest'  => 'technology',
    'experience_level'   => 'Beginner',
    'professional_area'  => 'Technology',
    'learning_goal'      => 'Learn programming basics'
];

// Cursos reais do Moodle.
$courses = $DB->get_records_sql("
    SELECT id, fullname, summary
    FROM {course}
    WHERE id > 1
    ORDER BY fullname ASC
");

$available = [];
foreach ($courses as $c) {
    $available[] = [
        'id'      => $c->id,
        'name'    => $c->fullname,
        'summary' => strip_tags($c->summary)
    ];
}

$config = get_config('local_recommender');

// Monta o prompt de teste.
$prompt = $engine->build_prompt_for_test($mockprofile, $available, $config);

echo html_writer::tag('h4', 'Prompt enviado para a IA:');
echo html_writer::tag('pre', htmlspecialchars($prompt));

// Chama a IA.
try {
    $response = $engine->call_openai_api_for_test($prompt, $config);
} catch (Exception $e) {
    echo html_writer::tag('p', 'Erro ao chamar a IA: ' . $e->getMessage());
    echo $OUTPUT->footer();
    exit;
}

// Mostra resposta bruta.
echo html_writer::tag('h4', 'Resposta bruta da IA:');
echo html_writer::tag('pre', htmlspecialchars($response));

// Interpreta resposta.
$parsed = $engine->parse_openai_response_for_test($response, $available);

echo html_writer::tag('h4', get_string('aitestrun', 'local_recommender'));

if (empty($parsed)) {
    echo html_writer::tag('p', 'Nenhum curso recomendado pela IA.');
} else {
    echo html_writer::start_tag('ul');
    foreach ($parsed as $p) {
        echo html_writer::tag('li', "ID: {$p['id']} - {$p['name']}");
    }
    echo html_writer::end_tag('ul');
}

echo $OUTPUT->footer();
