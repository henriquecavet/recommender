<?php

namespace local_recommender;

defined('MOODLE_INTERNAL') || die();

class observer {

    public static function user_loggedin(\core\event\user_loggedin $event) {
        global $USER, $SESSION, $DB;

        // Evita redirecionar em cada refresh.
        if (!empty($SESSION->recommender_firstlogin_checked)) {
            return;
        }
        $SESSION->recommender_firstlogin_checked = true;

        // Campos obrigatórios
        $requiredshortnames = [
            'learning_interest',
            'experience_level',
            'professional_area',
            'learning_goal'
        ];

        $missing = false;

        // Verifica valores diretamente no banco (CORRETO)
        foreach ($requiredshortnames as $shortname) {

            $sql = "
                SELECT d.data
                FROM {user_info_field} f
                LEFT JOIN {user_info_data} d
                    ON d.fieldid = f.id AND d.userid = :userid
                WHERE f.shortname = :shortname
            ";

            $value = $DB->get_field_sql($sql, [
                'userid'    => $USER->id,
                'shortname' => $shortname
            ]);

            if (empty($value)) {
                $missing = true;
                break;
            }
        }

        // Se faltar algo → abrir modal
        if ($missing) {
            redirect(new \moodle_url('/local/recommender/firstlogin.php'));
        }
    }
}
