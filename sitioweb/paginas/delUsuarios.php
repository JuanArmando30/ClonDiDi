<?php
// Validar sesión
if (!isset($_SESSION['cveUsuario'])) {
    echo "<script language='javascript'> alert('Acceso DENEGADO, debes iniciar sesión...');</script>";
    echo "<script language='javascript'>document.location.href='inicio.php?op=acceso';</script>";
    exit;
}

// Verificar que se recibió el parámetro 'ne' (número de empleado/clave)
if (isset($_GET['ne']) && !empty($_GET['ne'])) {

    $clave = htmlspecialchars($_GET['ne']);

    /*
    // Conexión al servicio web
    $cliente = new SoapClient(null, array(
        'uri' => 'http://3.221.203.17/',
        'location' => 'http://3.221.203.17/1erseg/practica5/servicioweb/servicioweb.php'
    ));
    */
    
    $cliente = new SoapClient(null, array(
        'uri' => 'http://localhost/',
        'location' => 'http://localhost/progweb/1erseg/final/servicioweb/servicioweb.php'
    ));
    

    // Llamar al método delUsuario del servicio web
    $resultado = $cliente->delUsuario($clave);

    // Procesar el resultado
    if ($resultado[0]["BAN"] == "1") {
        echo "<script language='javascript'>alert('" . $resultado[0]["MSG"] . "');</script>";
        echo "<script language='javascript'>document.location.href='?op=rptUsuarios';</script>";
    } else {
        echo "<script language='javascript'>alert('Error: " . $resultado[0]["MSG"] . "');</script>";
        echo "<script language='javascript'>document.location.href='?op=rptUsuarios';</script>";
    }
} else {
    echo "<script language='javascript'>alert('No se especificó el usuario a eliminar.');</script>";
    echo "<script language='javascript'>document.location.href='?op=rptUsuarios';</script>";
}
