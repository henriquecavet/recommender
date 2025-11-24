<?php
// File: local/recommender/db/install.php

defined('MOODLE_INTERNAL') || die();

/**
 * Executed when the plugin is installed.
 * Creates user profile fields and adds a custom menu item.
 *
 * @return bool
 */
function xmldb_local_recommender_install() {
    global $DB;

    // ============================================================
    // 1) CRIAÇÃO DA CATEGORIA E CAMPOS DO PERFIL
    // ============================================================

    // Category name (from lang).
    $categoryname = get_string('catname', 'local_recommender');

    // Create category if it does not exist.
    $categoryid = $DB->get_field('user_info_category', 'id', ['name' => $categoryname]);
    if (!$categoryid) {
        $categoryid = $DB->insert_record('user_info_category', (object)[
            'name'      => $categoryname,
            'sortorder' => 1
        ]);
    }

    // Fields definitions.
    $fields = [
        [
            'shortname'   => 'learning_interest',
            'name'        => get_string('field_learning_interest', 'local_recommender'),
            'datatype'    => 'text',
            'description' => get_string('field_learning_interest_desc', 'local_recommender'),
            'required'    => 0,
        ],
        [
            'shortname'   => 'experience_level',
            'name'        => get_string('field_experience_level', 'local_recommender'),
            'datatype'    => 'menu',
            'description' => get_string('field_experience_level_desc', 'local_recommender'),
            'options'     => "Beginner\nIntermediate\nAdvanced",
            'required'    => 0,
        ],
        [
            'shortname'   => 'professional_area',
            'name'        => get_string('field_professional_area', 'local_recommender'),
            'datatype'    => 'menu',
            'description' => get_string('field_professional_area_desc', 'local_recommender'),
            'options'     => "Technology\nBusiness\nEducation\nHealth\nMarketing\nOther",
            'required'    => 0,
        ],
        [
            'shortname'   => 'learning_goal',
            'name'        => get_string('field_learning_goal', 'local_recommender'),
            'datatype'    => 'textarea',
            'description' => get_string('field_learning_goal_desc', 'local_recommender'),
            'required'    => 0,
        ]
    ];

    foreach ($fields as $field) {
        if (!$DB->record_exists('user_info_field', ['shortname' => $field['shortname']])) {

            $record = (object)[
                'shortname'          => $field['shortname'],
                'name'               => $field['name'],
                'datatype'           => $field['datatype'],
                'description'        => $field['description'],
                'descriptionformat'  => 1,
                'categoryid'         => $categoryid,
                'required'           => $field['required'],
                'locked'             => 0,
                'visible'            => 1,
                'forceunique'        => 0,
                'signup'             => 0,
                'sortorder'          => 1,
            ];

            $fieldid = $DB->insert_record('user_info_field', $record);

            if ($field['datatype'] === 'menu' && !empty($field['options'])) {
                $DB->set_field('user_info_field', 'param1', $field['options'], ['id' => $fieldid]);
            }
        }
    }

    // ============================================================
    // 2) ADICIONAR ITEM AO MENU PERSONALIZADO DO MOODLE
    // ============================================================

    $label = "Cursos recomendados";
    $url   = "/local/recommender/";

    // Linha completa
    $newitem = $label . " | " . $url;

    // Pega menu atual
    $currentmenu = get_config('core', 'custommenuitems');

    // Evita duplicação
    if (!empty($currentmenu) && strpos($currentmenu, $newitem) !== false) {
        return true;
    }

    // Adiciona ao menu existente
    if (!empty($currentmenu)) {
        $updatedmenu = $currentmenu . "\n" . $newitem;
    } else {
        $updatedmenu = $newitem;
    }

    // Salva no config do Moodle
    set_config('custommenuitems', $updatedmenu);

    return true;
}
