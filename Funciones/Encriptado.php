<?PHP 
//require_once("../Cnx/config.php");
// Clave secreta para cifrar y descifrar (debe mantenerse segura y fuera del código en producción)
$key = EnigmaChiffriermaschine; // Debe tener 16, 24 o 32 bytes para AES-128/192/256

// Función para cifrar texto
function encrypt($plaintext) {
     $key = $GLOBALS['key'];
    $method = 'AES-256-CBC'; // Modo de cifrado
    $ivLength = openssl_cipher_iv_length($method);
    $iv = openssl_random_pseudo_bytes($ivLength); // Vector de inicialización aleatorio

    $encrypted = openssl_encrypt($plaintext, $method, $key, OPENSSL_RAW_DATA, $iv);
    // Guardamos el IV junto con el texto cifrado para poder descifrar luego
    return base64_encode($iv . $encrypted);
}

// Función para descifrar texto
function decrypt($ciphertext_base64) {
    $key = $GLOBALS['key'];
    $method = 'AES-256-CBC';
    $ciphertext_dec = base64_decode($ciphertext_base64);

    $ivLength = openssl_cipher_iv_length($method);
    $iv = substr($ciphertext_dec, 0, $ivLength);
    $encrypted = substr($ciphertext_dec, $ivLength);

    return openssl_decrypt($encrypted, $method, $key, OPENSSL_RAW_DATA, $iv);
}
/*
// Ejemplo de uso
$textoOriginal = "Mi contraseña super secreta";

// Cifrar
$textoCifrado = encrypt($textoOriginal, $key);
echo "Texto cifrado para almacenar en BD: " . $textoCifrado . "\n";

// Aquí guardarías $textoCifrado en la base de datos (en una columna VARCHAR o TEXT)

// Luego, para recuperar y descifrar:
$textoDescifrado = decrypt($textoCifrado, $key);
echo "Texto descifrado: " . $textoDescifrado . "\n";*/

?>