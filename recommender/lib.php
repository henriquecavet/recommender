<?php
// File: local/recommender/lib.php

defined('MOODLE_INTERNAL') || die();

/**
 * Add "Cursos recomendados" to the custom menu (Boost top menu),
 * but ONLY if required fields are empty.
 *
 * @param custom_menu $menu
 */
function local_recommender_extend_custom_menu(custom_menu $menu) {
    global $USER, $DB;

    // Não mostrar para visitantes
    if (!isloggedin() || isguestuser()) {
        return;
    }

    // Campos obrigatórios
    $requiredshortnames = [
        'learning_interest',
        'experience_level',
        'professional_area',
        'learning_goal'
    ];

    $missing = false;

    // Verifica dados do usuário
    foreach ($requiredshortnames as $shortname) {

        // Pega o campo
        $sql = "
            SELECT d.data
            FROM {user_info_field} f
            LEFT JOIN {user_info_data} d
                ON d.fieldid = f.id AND d.userid = :userid
            WHERE f.shortname = :short
        ";

        $value = $DB->get_field_sql($sql, [
            'userid' => $USER->id,
            'short'  => $shortname
        ]);

        if (empty($value)) {
            $missing = true;
            break;
        }
    }

    // Se NÃO estiver faltando nada → não mostra o menu
    if (!$missing) {
        return;
    }

    // Caso tenha coisas faltando → adiciona item ao menu
    $label = get_string('recommendedcourses', 'local_recommender');
    $url = new moodle_url('/local/recommender/firstlogin.php');

    // Evita duplicação
    if ($menu->find('local_recommender_menu')) {
        return;
    }

    $node = $menu->add($label, $url, $label, 1000);
    $node->id = 'local_recommender_menu';
}
