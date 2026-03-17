 <?php
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$newCartItems = $data['cartItems'];
$total = $data['total'];

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

foreach ($newCartItems as $item) {
    $found = false;
    foreach ($_SESSION['cart'] as &$existingItem) {
        if ($existingItem['id'] == $item['id']) {
            $existingItem['quantity'] += $item['quantity'];
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}

$_SESSION['total'] = floatval(str_replace(',', '', $_SESSION['total'])) + floatval(str_replace(',', '', $total));

http_response_code(200);
echo json_encode(array('message' => 'Cart details stored successfully.'));
?>
