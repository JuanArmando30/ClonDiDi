<?php

if (!isset($_SESSION['cveUsuario'])) {
    echo "<script language='javascript'> alert('Acceso DENEGADO, debes iniciar sesión...');</script>";
    echo "<script language='javascript'>document.location.href='inicio.php?op=acceso';</script>";
}

$totalProductos = 0;
//######### HACE USO DEL SERVICIO WEB QUE ESTA PUBLICADO DE MANERA LOCAL ########		 
//######### HACE USO DEL SERVICIO WEB QUE ESTA PUBLICADO DE MANERA LOCAL ########
/*
$cliente = new SoapClient(null, array(
    'uri' => 'http://3.221.203.17/',
    'location' => 'http://3.221.203.17/1erseg/practica5/servicioweb/servicioweb.php'
));
*/

$cliente = new SoapClient(null, array(
    'uri' => 'http://localhost/',
    'location' => 'http://localhost/progweb/1erseg/final/servicioweb/servicioweb.php'
));

//SE EJECUTA UN MÉTODO DEL SERVICIO WEB, PASANDO SUS PARAMETROS
$consulta = $cliente->vwProductos();

$totalProductos = 3;    //PARA ESTE EJEMPLO SE DEJÓ FIJO MOSTRAR POR RENGLÓN 3 PRODUCTOS

?>

<html>

<head>
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <form name="frmProductos" method="POST">
    <div class="container mt-3">
        <div class="row mb-4">
            <div class="col-md-6 text-start">
                <strong class="fs-4">Artículos disponibles:</strong>
            </div>
            <div class="col-md-6 text-end">
                <a href='?op=bienvenida' class="btn btn-outline-primary btn-sm" title='Regresar al inicio'>
                    Regresar a inicio
                </a>
            </div>
        </div>

        <?php
        $totalProductos = 5; // mostrar 5 por fila
        $i = 0;

        for ($rr = 0; $rr < count($consulta); $rr++) {
            if ($i == 0)
                echo "<div class='row justify-content-center mb-5'>";

            echo "
            <div class='col-12 col-sm-6 col-md-4 col-lg-2 text-center mb-1'>
                <a href='?op=rptarticulos' class='text-decoration-none text-dark'>
                    <div class='card shadow-sm border-0 h-100'>
                        <img src='" . $consulta[$rr]['foto'] . "' class='card-img-top img-fluid rounded-top' style='height:70px; object-fit:cover;'>
                        <div class='card-body p-2'>
                            <h6 class='card-title mb-1'>" . $consulta[$rr]['nombre'] . "</h6>
                            <p class='text-muted mb-0'>$" . $consulta[$rr]['precio'] . "</p>
                        </div>
                    </div>
                </a>
            </div>
            ";

            $i++;

            if ($i == $totalProductos) {
                echo "</div>";
                $i = 0;
            }
        }

        if ($i != 0) {
            echo "</div>";
        }
        ?>
    </div>
</form>


</body>

</html>