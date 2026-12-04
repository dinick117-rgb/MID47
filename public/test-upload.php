
<?php

echo "<h2>Diagnóstico de fotografías - MID 47</h2>";

echo "<b>PHP INI utilizado:</b> " . php_ini_loaded_file() . "<br>";

echo "<b>file_uploads:</b> " . ini_get('file_uploads') . "<br>";

echo "<b>upload_tmp_dir:</b> " .
    (ini_get('upload_tmp_dir') ?: 'Sistema predeterminado') . "<br>";

echo "<b>Carpeta temporal real:</b> " . sys_get_temp_dir() . "<br>";

echo "<b>¿Temporal escribible?:</b> " .
    (is_writable(sys_get_temp_dir()) ? 'SI' : 'NO') . "<br>";

echo "<b>Límite por archivo:</b> " . ini_get('upload_max_filesize') . "<br>";

echo "<b>Límite POST:</b> " . ini_get('post_max_size') . "<br>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    echo "<hr><h3>Resultado de la fotografía</h3>";

    if (!isset($_FILES['foto'])) {
        echo "PHP NO recibió el archivo.";
    } else {

        $foto = $_FILES['foto'];

        echo "<pre>";
        print_r($foto);
        echo "</pre>";

        echo "<b>Código de error:</b> " . $foto['error'] . "<br>";

        echo "<b>Archivo temporal válido:</b> " .
            (is_uploaded_file($foto['tmp_name']) ? 'SI' : 'NO') . "<br>";
    }

} else {
?>

<form method="POST" enctype="multipart/form-data">

    <p>Selecciona una fotografía JPG o PNG:</p>

    <input type="file" name="foto" accept="image/*" required>

    <button type="submit">Probar fotografía</button>

</form>

<?php
}
?>
