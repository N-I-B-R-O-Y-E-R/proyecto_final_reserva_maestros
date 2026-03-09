 <?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *'); 

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "SELECT id, nombre, tipo, area, estado FROM espacios ORDER BY tipo";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $inventario = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "total_registros" => count($inventario),
        "data" => $inventario
    ]);

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
