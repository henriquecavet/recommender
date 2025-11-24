<?php
require('../../config.php');

require_login();

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url('/local/recommender/index.php');

$PAGE->set_title('Cursos recomendados');
$PAGE->set_heading('Cursos recomendados');

require_capability('local/recommender:view', $context);

$renderer = $PAGE->get_renderer('local_recommender');

require_once(__DIR__ . '/classes/ai/engine.php');

$engine = new \local_recommender\ai\engine();
$recommendations = $engine->get_recommendations($USER->id);

echo $OUTPUT->header();
echo $renderer->render_recommendations($recommendations);
echo $OUTPUT->footer();
