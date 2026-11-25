<?php
require_once __DIR__ . '/../model/ModelTranslation.php';
require_once __DIR__ . '/../model/ModelGame.php';

class Home {
    public function index() {
        $modelT  = new ModelTranslation();
        $modelG  = new ModelGame();

        $latest  = $modelT->getLatest(8);    // Bản dịch mới nhất
        $free    = $modelT->getFree(4);       // Bản dịch miễn phí
        $engines = $modelG->getEngines();     // Danh sách engine cho filter

        require_once __DIR__ . '/../view/home/index.php';
    }
}
