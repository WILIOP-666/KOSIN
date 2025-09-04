<?php
require_once 'BaseController.php';

class KostController extends BaseController {
    private $kostModel;

    public function __construct() {
        parent::__construct();
        $this->kostModel = new KostModel($this->db);
    }

    // Search for kost with filters
    public function search() {
        $city = isset($_GET['city']) ? $_GET['city'] : '';
        $min_price = isset($_GET['min_price']) ? $_GET['min_price'] : '';
        $max_price = isset($_GET['max_price']) ? $_GET['max_price'] : '';
        
        $kost_list = $this->kostModel->getAllKost($city, $min_price, $max_price);
        return $kost_list;
    }

    // Get kost details
    public function getDetails($id) {
        $kost = $this->kostModel->getKostById($id);
        if ($kost) {
            $rooms = $this->kostModel->getRoomsByKostId($id);
            return [
                'kost' => $kost,
                'rooms' => $rooms
            ];
        }
        return null;
    }
}
?>