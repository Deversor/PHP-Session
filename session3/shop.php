<?php
session_start();

if(!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if(isset($_POST['add'])) {
    $_SESSION['cart'][] = $_POST['add'];
}
?>
<h2>Shopping Items</h2>

<form method="post">
    <button name="add" value="Shoes" type="submit">Add Shoes</button>
    <button name="add" value="T-shirt" type="submit">Add T-shirt</button>
</form>

<h2>Your Cart:</h2>
<ul>
<?php
foreach($_SESSION['cart'] as $c){
    echo "<li>$c</li>";
}
?>
</ul>
