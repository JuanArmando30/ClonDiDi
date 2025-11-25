<?php
// Validar sesión
if (!isset($_SESSION['cveUsuario'])){
    echo "<script language='javascript'> alert('Acceso DENEGADO, debes iniciar sesión...');</script>";
    echo "<script language='javascript'>document.location.href='inicio.php?op=acceso';</script>";
    exit;
}

$nom = "";
$ap = "";
$am = "";
$tel = "";
$mail = "";  
$usu = "";
$pas = "";
$rol = "";

$datos = "";

/*
//######### HACE USO DEL SERVICIO WEB QUE ESTA PUBLICADO DE MANERA LOCAL ########		 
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
// INSERCION DEL NUEVO USUARIO
if(!empty($_POST["txtNombre"]) && !empty($_POST["txtApePat"]) && 
   !empty($_POST["txtApeMat"]) && !empty($_POST["txtTelefono"]) && 
   !empty($_POST["txtCorreo"]) && !empty($_POST["txtUsuario"]) && 
   !empty($_POST["txtPwd"]) && !empty($_POST["selRol"]))
{
    $nom = htmlspecialchars($_POST["txtNombre"]);
    $ap = htmlspecialchars($_POST["txtApePat"]);
    $am = htmlspecialchars($_POST["txtApeMat"]);
    $tel = htmlspecialchars($_POST["txtTelefono"]);
    $mail = htmlspecialchars($_POST["txtCorreo"]);   
    $usu = htmlspecialchars($_POST["txtUsuario"]);
    $pas = htmlspecialchars($_POST["txtPwd"]);
    $rol = htmlspecialchars($_POST["selRol"]);

    //SE EJECUTA UN MÉTODO DEL SERVICIO WEB, PASANDO SUS PARAMETROS
    $datos = $cliente->sp_InsUsuario($nom, $ap, $am, $tel, $mail, $usu, $pas, $rol);
    
    if((int)$datos[0]["BAN"] == 0) {
        echo '<script language="javascript">alert("Usuario registrado correctamente.")</script>';
        echo '<script language="javascript">document.location.href="?op=rptUsuarios";</script>';
    } else if((int)$datos[0]["BAN"] == 1) {
        echo '<script language="javascript">alert("Usuario no registrado, el nombre ya existe")</script>';
    } else if((int)$datos[0]["BAN"] == 2) {
        echo '<script language="javascript">alert("Usuario no registrado, el usuario ya existe")</script>';
    } else if((int)$datos[0]["BAN"] == 3) {
        echo '<script language="javascript">alert("Usuario no registrado, el rol no existe")</script>';
    }
}
// -----------------------------------------------------------------------------------
?>

<!DOCTYPE html>
<html>
<head>
    <title>Administrador - Registro de Usuario</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <link href="../bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<form method="POST" name="frmRegistrar">    
    <center>
        <div id="container" class="container">
            <h2>Registro de Usuarios</h2>
            <br>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Nombre: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtNombre' placeholder="Nombre(s)" 
                           value="" required>
                </div>    
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Apellido Paterno: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtApePat' placeholder="Apellido paterno" 
                           value="" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Apellido Materno: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtApeMat' placeholder="Apellido materno" 
                           value="" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Teléfono: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtTelefono' placeholder="Teléfono" 
                           value="" required>
                </div>    
            </div>   
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Correo: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtCorreo' placeholder="Correo" 
                           value="" required>
                </div>    
            </div>                    

            <div class='row justify-content-center'>
                <div class="columna col-2">Usuario: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtUsuario' placeholder="Usuario" 
                           value="" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Contraseña: </div>
                <div class="columna col-4">
                    <input type="text" class="form-control" name='txtPwd' placeholder="Contraseña" 
                           value="" required>
                </div>
            </div>
            
            <div class='row justify-content-center'>
                <div class="columna col-2">Rol: </div>
                <div class="columna col-4">
                    <select id="selRol" name="selRol" class="form-control">
                        <option value="1">Administrador</option>
                        <option value="2">Supervisor</option>
                        <option value="3">Cliente</option>
                        <option value="4">Vendedor</option>
                    </select>
                </div>    
            </div>
            
            <br>
            <input type="reset" name="btnLimpiar" class="btn btn-warning" value="Limpiar">
            <input type="submit" name="btnGuardar" class="btn btn-primary" value="Registrar">
            <a href="?op=rptUsuarios" class='btn btn-success'>Regresar</a>
            <br /><br />
        </div>
    </center>
    <script language="javascript" src="bootstrap/css/jquery-1.3.2.min.js"></script>
</form>
</body>
</html>