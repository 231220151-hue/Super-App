<?php

$result = "";
$message = "";
$key = "";
$algorithm = "caesar";

/* =========================
   CAESAR CIPHER
========================= */
function caesar_cipher($text, $key, $is_encrypt = true)
{
    $result = "";

    if (!$is_encrypt) {
        $key = -$key;
    }

    for ($i = 0; $i < strlen($text); $i++) {

        $char = $text[$i];

        // Hanya huruf yang digeser
        if (ctype_alpha($char)) {

            $ascii_offset = ctype_upper($char) ? 65 : 97;

            $shifted = (ord($char) - $ascii_offset + $key) % 26;

            if ($shifted < 0) {
                $shifted += 26;
            }

            $result .= chr($shifted + $ascii_offset);

        } else {

            // Spasi, angka, simbol tidak diubah
            $result .= $char;
        }
    }

    return $result;
}

/* =========================
   VIGENERE CIPHER
========================= */
function vigenere_cipher($text, $key, $is_encrypt = true)
{
    $result = "";

    $key = strtoupper($key);
    $key_length = strlen($key);

    $key_index = 0;

    for ($i = 0; $i < strlen($text); $i++) {

        $char = $text[$i];

        if (ctype_alpha($char)) {

            $ascii_offset = ctype_upper($char) ? 65 : 97;

            $text_pos = ord(strtoupper($char)) - 65;
            $key_pos  = ord($key[$key_index % $key_length]) - 65;

            if ($is_encrypt) {
                $new_pos = ($text_pos + $key_pos) % 26;
            } else {
                $new_pos = ($text_pos - $key_pos + 26) % 26;
            }

            $result .= chr($new_pos + $ascii_offset);

            $key_index++;

        } else {

            $result .= $char;
        }
    }

    return $result;
}

/* =========================
   PROCESS FORM
========================= */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $message   = $_POST["message"];
    $algorithm = $_POST["algorithm"];

    // ENKRIPSI
    if (isset($_POST["encrypt"])) {

        if ($algorithm == "caesar") {

            $key    = intval($_POST["key"]);
            $result = caesar_cipher($message, $key, true);

        } else {

            $key    = $_POST["vigenere_key"];
            $result = vigenere_cipher($message, $key, true);
        }
    }

    // DEKRIPSI
    if (isset($_POST["decrypt"])) {

        if ($algorithm == "caesar") {

            $key    = intval($_POST["key"]);
            $result = caesar_cipher($message, $key, false);

        } else {

            $key    = $_POST["vigenere_key"];
            $result = vigenere_cipher($message, $key, false);
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0"
    >

    <title>Aplikasi Kriptografi</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:linear-gradient(135deg, #1e3c72, #2a5298);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .container{
            width:100%;
            max-width:600px;
            background:white;
            padding:30px;
            border-radius:18px;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .title{
            text-align:center;
            margin-bottom:25px;
        }

        .title h1{
            color:#1e3c72;
            margin-bottom:8px;
        }

        .title p{
            color:#666;
            font-size:14px;
        }

        .form-group{
            margin-bottom:18px;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#333;
        }

        textarea,
        input,
        select{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:10px;
            font-size:15px;
            transition:0.3s;
        }

        textarea:focus,
        input:focus,
        select:focus{
            border-color:#2a5298;
            outline:none;
            box-shadow:0 0 5px rgba(42,82,152,0.4);
        }

        textarea{
            resize:none;
        }

        .button-group{
            display:flex;
            gap:15px;
            margin-top:20px;
        }

        button{
            flex:1;
            padding:12px;
            border:none;
            border-radius:10px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        .encrypt-btn{
            background:#28a745;
            color:white;
        }

        .encrypt-btn:hover{
            background:#218838;
        }

        .decrypt-btn{
            background:#dc3545;
            color:white;
        }

        .decrypt-btn:hover{
            background:#c82333;
        }

        .result{
            margin-top:25px;
            background:#f4f7fb;
            border-left:5px solid #2a5298;
            padding:20px;
            border-radius:10px;
        }

        .result h3{
            margin-bottom:10px;
            color:#1e3c72;
        }

        .result p{
            line-height:1.6;
            word-wrap:break-word;
            color:#333;
        }

        .footer{
            text-align:center;
            margin-top:20px;
            font-size:13px;
            color:#888;
        }

    </style>

</head>

<body>

    <div class="container">

        <div class="title">

            <h1>Aplikasi Kriptografi</h1>

            <p>
                Enkripsi & Dekripsi Caesar Cipher dan Vigenère Cipher
            </p>

        </div>

        <form method="POST">

            <!-- PESAN -->
            <div class="form-group">

                <label>Pesan</label>

                <textarea
                    name="message"
                    rows="5"
                    placeholder="Masukkan pesan..."
                    required
                ><?= htmlspecialchars($message) ?></textarea>

            </div>

            <!-- PILIH ALGORITMA -->
            <div class="form-group">

                <label>Pilih Algoritma</label>

                <select name="algorithm">

                    <option 
                        value="caesar"
                        <?= ($algorithm == "caesar") ? "selected" : "" ?>
                    >
                        Caesar Cipher
                    </option>

                    <option 
                        value="vigenere"
                        <?= ($algorithm == "vigenere") ? "selected" : "" ?>
                    >
                        Vigenère Cipher
                    </option>

                </select>

            </div>

            <!-- KEY CAESAR -->
            <div class="form-group">

                <label>Key Caesar (Angka)</label>

                <input
                    type="number"
                    name="key"
                    placeholder="Contoh: 3"
                    value="<?= htmlspecialchars($key) ?>"
                >

            </div>

            <!-- KEY VIGENERE -->
            <div class="form-group">

                <label>Key Vigenère (Huruf)</label>

                <input
                    type="text"
                    name="vigenere_key"
                    placeholder="Contoh: SECRET"
                >

            </div>

            <!-- BUTTON -->
            <div class="button-group">

                <button
                    type="submit"
                    name="encrypt"
                    class="encrypt-btn"
                >
                    Enkripsi
                </button>

                <button
                    type="submit"
                    name="decrypt"
                    class="decrypt-btn"
                >
                    Dekripsi
                </button>

            </div>

        </form>

        <!-- HASIL -->
        <?php if($result != ""): ?>

            <div class="result">

                <h3>Hasil</h3>

                <p><?= htmlspecialchars($result) ?></p>

            </div>

        <?php endif; ?>

        <div class="footer">
            Caesar Cipher & Vigenère Cipher - PHP Web App
        </div>

    </div>

</body>
</html>