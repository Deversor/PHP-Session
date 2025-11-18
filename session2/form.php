<?php session_start(); ?>
<form method="post" action="submit.php">
    <input type="text" name="message" placeholder="Type anything...">
    <button type="submit">Submit</button>
</form>

<?php
if(isset($_SESSION['flash'])){
    echo "<p>".$_SESSION['flash']."</p>";
    unset($_SESSION['flash']);
}
?>
