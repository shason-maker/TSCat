<?php
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelGame.php';

class TranslationController {
    public function index() {
        $model   = new ModelTranslation();
        $modelG  = new ModelGame();
        $engines = $modelG->getEngines();

        // Nhận filter từ URL
        $filters = [
            'engine_id'  => isset($_GET['engine'])   ? (int)$_GET['engine']   : null,
            'joiplay'    => isset($_GET['joiplay'])   ? $_GET['joiplay']       : null,
            'free'       => isset($_GET['free'])      ? $_GET['free']          : null,
            'age_rating' => isset($_GET['age'])       ? $_GET['age']           : null,
        ];

        $translations = $model->getAllTranslations($filters);
        require_once __DIR__ . '/../view/translation/index.php';
    }

    public function detail() {
        $slug  = isset($_GET['slug']) ? $_GET['slug'] : '';
        $model = new ModelTranslation();
        $trans = $model->getTranslationBySlug($slug);

        if (!$trans) {
            header("Location: index.php");
            exit;
        }

        $related = $model->getRelated($trans['game_id'], $trans['id']);
        $reviews = $model->getReviews($trans['id']);

        require_once __DIR__ . '/../view/translation/detail.php';
    }
}
