<?php
require_once('../../config.php');
require_login();

global $USER, $DB;

$context = context_system::instance();
$PAGE->set_context($context);
$PAGE->set_url('/local/recommender/firstlogin.php');
$PAGE->set_title("Recomendador de IA");
$PAGE->set_heading("Recomendador de IA");

// ==== 1. PROCESSAMENTO DO FORMULÁRIO (ANTES DE QUALQUER HTML) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Campos do perfil
    $fields = [
        'learning_interest'   => PARAM_TEXT, // texto curto
        'experience_level'    => PARAM_TEXT, // dropdown
        'professional_area'   => PARAM_TEXT, // dropdown
        'learning_goal'       => PARAM_RAW   // texto longo / textarea
    ];

    foreach ($fields as $shortname => $paramtype) {

        // Valor enviado
        $data = required_param($shortname, $paramtype);

        // Localiza o ID do campo pelo shortname
        $fieldid = $DB->get_field('user_info_field', 'id', ['shortname' => $shortname]);

        if ($fieldid) {
            // Verifica se já existe valor
            $record = $DB->get_record('user_info_data', [
                'userid' => $USER->id,
                'fieldid' => $fieldid
            ]);

            if ($record) {
                $record->data = $data;
                $DB->update_record('user_info_data', $record);
            } else {
                $new = new \stdClass();
                $new->userid = $USER->id;
                $new->fieldid = $fieldid;
                $new->data = $data;
                $DB->insert_record('user_info_data', $new);
            }
        }
    }

    // Redireciona antes de qualquer HTML (CORRETO)
    redirect(new moodle_url('/'), "Informações salvas com sucesso!");
}

// ==== 2. HTML SÓ COMEÇA AQUI ====
echo $OUTPUT->header();
?>

<style>
.modal-backdrop {
    opacity: 0.7 !important;
}
</style>

<!-- Modal (Bootstrap) exibido automaticamente -->
<div class="modal show d-block" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-3">

            <div class="modal-header">
                <h4 class="modal-title">Antes de começarmos 👋</h4>
            </div>

            <div class="modal-body">

                <p>Preencha algumas informações para que a IA recomende os melhores cursos para você.</p>

                <form method="post">

                    <!-- learning_interest → texto curto -->
                    <div class="mb-3">
                        <label class="form-label">Principal interesse de aprendizagem</label>
                        <input type="text" name="learning_interest" class="form-control" required>
                    </div>

                    <!-- experience_level → dropdown -->
                    <div class="mb-3">
                        <label class="form-label">Nível de experiência</label>
                        <select name="experience_level" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                        </select>
                    </div>

                    <!-- professional_area → dropdown -->
                    <div class="mb-3">
                        <label class="form-label">Área profissional</label>
                        <select name="professional_area" class="form-select" required>
                            <option value="">Selecione...</option>
                            <option value="Technology">Technology</option>
                            <option value="Business">Business</option>
                            <option value="Health">Health</option>
                            <option value="Education">Education</option>
                            <option value="Engineering">Engineering</option>
                        </select>
                    </div>

                    <!-- learning_goal → texto longo -->
                    <div class="mb-3">
                        <label class="form-label">Objetivo de aprendizagem</label>
                        <textarea name="learning_goal" class="form-control" rows="4" required></textarea>
                    </div>

                    <button class="btn btn-primary w-100 mt-2">
                        Salvar informações
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

<?php
echo $OUTPUT->footer();
