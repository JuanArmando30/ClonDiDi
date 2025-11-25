<?php
// Validar sesión
if (!isset($_SESSION['cveUsuario'])){
    echo "<script language='javascript'> alert('Acceso DENEGADO, debes iniciar sesión...');</script>";
    echo "<script language='javascript'>document.location.href='inicio.php?op=acceso';</script>";
    exit;
}

$cve = "";
$nom = "";
$ap = "";
$am = "";
$tel = "";
$mail = "";  
$usu = "";
$pas = "";
$rol = "";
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


// -----------------------------------------------------------------------------------
// OBTENER DATOS DEL USUARIO A EDITAR
if(isset($_GET['ne']) && !empty($_GET['ne'])) {
    $cve = htmlspecialchars($_GET['ne']);
    
    // Obtener datos del usuario
    $datosUsuario = $cliente->getUsuario($cve);
    
    if($datosUsuario[0]["BAN"] == "1") {
        $nom = $datosUsuario[0]["NOM"];
        $ap = $datosUsuario[0]["PAT"];
        $am = $datosUsuario[0]["MAT"];
        $tel = $datosUsuario[0]["TEL"];
        $mail = $datosUsuario[0]["MAIL"];
        $usu = $datosUsuario[0]["USU"];
        $pas = $datosUsuario[0]["PWD"];
        $rol = $datosUsuario[0]["ROL"];
    } else {
        echo '<script language="javascript">alert("Error: ' . $datosUsuario[0]["MSG"] . '")</script>';
        echo '<script language="javascript">document.location.href="?op=rptUsuarios";</script>';
        exit;
    }
}

// -----------------------------------------------------------------------------------
// ACTUALIZACIÓN DEL USUARIO
if(!empty($_POST["txtClave"]) && !empty($_POST["txtNombre"]) && 
   !empty($_POST["txtApePat"]) && !empty($_POST["txtApeMat"]) && 
   !empty($_POST["txtTelefono"]) && !empty($_POST["txtCorreo"]) && 
   !empty($_POST["txtUsuario"]) && !empty($_POST["txtPwd"]) && 
   !empty($_POST["selRol"]))
{
    $cve = htmlspecialchars($_POST["txtClave"]);
    $nom = htmlspecialchars($_POST["txtNombre"]);
    $ap = htmlspecialchars($_POST["txtApePat"]);
    $am = htmlspecialchars($_POST["txtApeMat"]);
    $tel = htmlspecialchars($_POST["txtTelefono"]);
    $mail = htmlspecialchars($_POST["txtCorreo"]);   
    $usu = htmlspecialchars($_POST["txtUsuario"]);
    $pas = htmlspecialchars($_POST["txtPwd"]);
    $rol = htmlspecialchars($_POST["selRol"]);

    // Ejecutar método de actualización
    $datos = $cliente->sp_UpdUsuario($cve, $nom, $ap, $am, $tel, $mail, $usu, $pas, $rol);
    
    if((int)$datos[0]["BAN"] == 0) {
        echo '<script language="javascript">alert("Usuario actualizado correctamente.")</script>';
        echo '<script language="javascript">document.location.href="?op=rptUsuarios";</script>';
    } else if((int)$datos[0]["BAN"] == 1) {
        echo '<script language="javascript">alert("Usuario no actualizado, el nombre completo ya existe en otro usuario")</script>';
    } else if((int)$datos[0]["BAN"] == 2) {
        echo '<script language="javascript">alert("Usuario no actualizado, el nombre de usuario ya existe")</script>';
    } else if((int)$datos[0]["BAN"] == 3) {
        echo '<script language="javascript">alert("Usuario no actualizado, el rol no existe")</script>';
    } else if((int)$datos[0]["BAN"] == 4) {
        echo '<script language="javascript">alert("No se realizaron cambios en los datos")</script>';
    } else {
        echo '<script language="javascript">alert("Error: ' . $datos[0]["MSG"] . '")</script>';
    }
}
// -----------------------------------------------------------------------------------
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrador - Modificación de Usuario</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<form method="POST" name="frmActualizar">    
    <center>
        <div id="container" class="container">
            <h2>Modificación de Usuario</h2>
            <br>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Clave: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtClave' placeholder="Clave ..." 
                           value="<?php echo $cve; ?>" readonly style="background-color: #e9ecef;">
                </div>    
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Nombre: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtNombre' placeholder="Nombre(s)" 
                           value="<?php echo $nom; ?>" required>
                </div>    
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Apellido Paterno: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtApePat' placeholder="Apellido paterno" 
                           value="<?php echo $ap; ?>" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Apellido Materno: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtApeMat' placeholder="Apellido materno" 
                           value="<?php echo $am; ?>" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Teléfono: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtTelefono' placeholder="Teléfono" 
                           value="<?php echo $tel; ?>" required>
                </div>    
            </div>   
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Correo: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtCorreo' placeholder="Correo" 
                           value="<?php echo $mail; ?>" required>
                </div>    
            </div>                    

            <div class='row justify-content-center'>
                <div class="columna col-2">Usuario: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtUsuario' placeholder="Usuario" 
                           value="<?php echo $usu; ?>" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Contraseña: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtPwd' placeholder="Contraseña" 
                           value="<?php echo $pas; ?>" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Rol: </div>
                <div class="columna col-4">
                    <select id="selRol" name="selRol" class="form-control">
                        <option value="1" <?php if($rol == 1) echo 'selected'; ?>>Administrador</option>
                        <option value="2" <?php if($rol == 2) echo 'selected'; ?>>Supervisor</option>
                        <option value="3" <?php if($rol == 3) echo 'selected'; ?>>Cliente</option>
                        <option value="4" <?php if($rol == 4) echo 'selected'; ?>>Vendedor</option>
                    </select>
                </div>    
            </div>
            
            <br>
            <input type="reset" name="btnLimpiar" class="btn btn-warning" value="Restablecer">
            <input type="submit" name="btnActualizar" class="btn btn-primary" value="Actualizar">
            <a href="?op=rptUsuarios" class='btn btn-success'>Regresar</a>
            <br /><br />
        </div>
    </center>
    <script language="javascript" src="bootstrap/css/jquery-1.3.2.min.js"></script>
</form>
</body>
</html>