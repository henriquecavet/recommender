<?php
// File: local/recommender/lang/pt_br/local_recommender.php

defined('MOODLE_INTERNAL') || die();

/**
 * Strings em português para local_recommender.
 *
 * @package   local_recommender
 */

$string['pluginname'] = 'Recomendador de cursos';

$string['recommender:view'] = 'Visualizar recomendações de cursos';

// Privacidade.
$string['privacy:metadata'] = 'Este plugin não armazena informações pessoais adicionais.';

// Configurações.
$string['setting_apiurl'] = 'URL da API de IA';
$string['setting_apiurl_desc'] = 'Endpoint HTTP da API de IA (por exemplo, URL de chat completions da OpenAI).';

$string['setting_apikey'] = 'Chave de API';
$string['setting_apikey_desc'] = 'Chave de autenticação (token) usada para acessar a API de IA.';

$string['setting_apimodel'] = 'Modelo de IA';
$string['setting_apimodel_desc'] = 'Nome do modelo de IA (por exemplo: gpt-4o-mini, gpt-4o, etc.).';

$string['setting_prompttemplate'] = 'Template de prompt';
$string['setting_prompttemplate_desc'] = 'Texto base enviado para a IA. O JSON do perfil do usuário e a lista de cursos serão anexados automaticamente.';

$string['setting_maxcourses'] = 'Número máximo de cursos';
$string['setting_maxcourses_desc'] = 'Quantidade máxima de cursos recomendados pela IA (usado como dica no prompt).';

// Categoria e campos de perfil.
$string['catname'] = 'Recomendador de IA';

$string['field_learning_interest'] = 'Principal interesse de aprendizagem';
$string['field_learning_interest_desc'] = 'Qual assunto principal você tem mais interesse em aprender?';

$string['field_experience_level'] = 'Nível de experiência';
$string['field_experience_level_desc'] = 'Selecione o seu nível de experiência.';

$string['field_professional_area'] = 'Área profissional';
$string['field_professional_area_desc'] = 'Qual área melhor descreve sua atuação profissional?';

$string['field_learning_goal'] = 'Objetivo de aprendizagem';
$string['field_learning_goal_desc'] = 'Descreva seus objetivos de aprendizagem atuais.';

// Erros.
$string['aiapicallfailed'] = 'Falha ao chamar a API de IA.';
$string['aiemptyresponse'] = 'A API de IA retornou uma resposta vazia.';

// Teste da IA.
$string['testai'] = 'Testar IA';
$string['aitestpage'] = 'Página de teste da IA';
$string['aitestrun'] = 'Resultado do teste da IA:';

// Menu superior
$string['recommendedcourses'] = 'Cursos recomendados';