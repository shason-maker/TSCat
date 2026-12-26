<?php
require_once __DIR__ . '/../model/ModelGame.php';
require_once __DIR__ . '/../model/ModelTranslation.php';

class GameController {
    public function index() {
        $model   = new ModelGame();
        $engines = $model->getEngines();

        $engine_id = isset($_GET['engine']) ? (int)$_GET['engine'] : null;
        $keyword   = isset($_GET['q'])      ? trim($_GET['q'])      : '';

        if ($keyword !== '') {
            $games = $model->searchGames($keyword);
        } elseif ($engine_id) {
            $games = $model->getGamesByEngine($engine_id);
        } else {
            $games = $model->getAllGames();
        }

        require_once __DIR__ . '/../view/game/index.php';
    }

    public function detail() {
        $slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
        if ($slug === '') {
            throw new InvalidArgumentException("Thiếu mã định danh game cần xem.");
        }

        $model = new ModelGame();
        $game  = $model->getGameBySlug($slug);

        if (!$game) {
            throw new RuntimeException("Không tìm thấy tựa game bạn yêu cầu.", 404);
        }

        $modelT       = new ModelTranslation();
        $translations = $modelT->getAllTranslations(['game_id' => $game['id']]);
        if (!empty($translations)) {
            redirect('ban-dich/' . urlencode($translations[0]['slug']));
        }
        $screenshots  = $model->getScreenshots($game['id']);
        require_once __DIR__ . '/../view/game/detail.php';
    }
}
