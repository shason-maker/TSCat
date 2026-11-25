<?php
require_once __DIR__ . '/../model/ModelGame.php';

class GameController {
    public function index() {
        $model   = new ModelGame();
        $engines = $model->getEngines();

        $engine_id = isset($_GET['engine']) ? (int)$_GET['engine'] : null;
        $keyword   = isset($_GET['q'])      ? trim($_GET['q'])      : '';

        if ($keyword) {
            $games = $model->searchGames($keyword);
        } elseif ($engine_id) {
            $games = $model->getGamesByEngine($engine_id);
        } else {
            $games = $model->getAllGames();
        }

        require_once __DIR__ . '/../view/game/index.php';
    }

    public function detail() {
        $slug    = isset($_GET['slug']) ? $_GET['slug'] : '';
        $model   = new ModelGame();
        $modelT  = new ModelTranslation();
        $game    = $model->getGameBySlug($slug);

        if (!$game) {
            header("Location: index.php");
            exit;
        }

        // Lấy tất cả bản dịch của game này
        $translations = (new ModelTranslation())->getAllTranslations(['game_id' => $game['id']]);
        require_once __DIR__ . '/../view/game/detail.php';
    }
}
