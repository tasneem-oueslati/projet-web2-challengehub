<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../../config/database.php";
require_once __DIR__ . "/../models/Defi.php";

class HomeController {

    public function index(){

        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? '';
        $category_custom = $_GET['category_custom'] ?? '';
        $sort = $_GET['sort'] ?? 'date_desc';

        $defiModel = new Defi();

        $defis = $defiModel->getFilteredDefis(
            $keyword,
            $category,
            $category_custom,
            $sort
        );

        return $defis;
    }

}
