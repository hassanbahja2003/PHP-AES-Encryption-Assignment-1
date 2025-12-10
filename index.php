<?php

$key = "12345678901234567890123456789012"; 
$iv  = "1234567890123456"; 
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $text = $_POST["text"] ?? "";

    if (isset($_POST["encrypt"])) {
        $encrypted = openssl_encrypt($text, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
        $result = base64_encode($encrypted);
    }


    if (isset($_POST["decrypt"])) {
        $decoded = base64_decode($text);
        $decrypted = openssl_decrypt($decoded, "AES-256-CBC", $key, OPENSSL_RAW_DATA, $iv);
        $result = $decrypted;
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>AES Encrypt </title>
</head>
<body>
<div class="container">
<h2>PHP AES Encryption Assignment 1 </h2>

<form method="post">
    <textarea name="text" rows="5" cols="50" placeholder="Enter text here: ">
        <?php echo isset($_POST['text']) ? htmlspecialchars($_POST['text']) : ''; ?>
</textarea>
    <br><br>

    <button type="submit" name="encrypt">تشفير</button>
    <button type="submit" name="decrypt">فك التشفير</button>
</form>

<?php if ($result !== ""): ?>
    <h3>النتيجة:</h3>
    <textarea rows="5" cols="50"><?php echo htmlspecialchars($result); ?></textarea>
<?php endif; ?>


</div>
<style>
    body {
        background-color: #f0f4f7;
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        direction: rtl;
    }

    .container {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 450px;
    }

    h2 {
        color: #0077b6;
        margin-bottom: 20px;
    }

    textarea {
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #ccc;
        margin-top: 10px;
        font-size: 16px;
        background: #f9fbfc;
    }

    button {
        background-color: #0077b6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin: 10px 5px;
        transition: 0.3s;
    }

    button:hover {
        background-color: #023e8a;
    }

    h3 {
        color: #023e8a;
        margin-top: 20px;
    }
</style>

</body>
</html>
