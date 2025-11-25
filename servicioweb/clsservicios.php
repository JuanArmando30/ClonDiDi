<?php
//NOMBRE DE LA CLASE
class clsservicios
{

    // ACCESO DE USUARIOS
    public function Acceso($usu, $pwd)
    {

        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "call Acceso('$usu','$pwd');";

        // -------------------------------------------------
        // Variable para recepción de estatus+datos
        $datos = array();

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);

            if (mysqli_num_rows($renglon) > 0) {
                // Ciclo para lectura de registros
                while ($resultado = mysqli_fetch_assoc($renglon)) {
                    $datos[0]["BAN"] = $resultado["usu_ban"];
                    if ($datos[0]["BAN"] == "1") {
                        // El usuario existe en BD, extraer los demás datos
                        $datos[1]["CVE"] = $resultado["usu_cve_usuario"];
                        $datos[2]["NOM"] = $resultado["usu_nombre"];
                        $datos[3]["USU"] = $resultado["usu_usuario"];
                        $datos[4]["ROL"] = $resultado["rol_nombre"];
                    }
                }
            } else
                $datos[0]["BAN"] = "0";

            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }
    // -------------------------

    // VISTA vwRptArticulos
    public function vwProductos()
    {
        // Variable para recepción de estatus+datos
        $datos = array();

        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "select * from vwProductos;";

        $i = 0; // <------ variable para controlar los registros del arreglo

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);

            // Ciclo para lectura de registros

            while ($resultado = mysqli_fetch_assoc($renglon)) {
                // Vaciado de datos en el arreglo de salida                
                $datos[$i]["clave"] = $resultado["clave"];
                $datos[$i]["nombre"] = $resultado["nombre"];
                $datos[$i]["precio"] = $resultado["precio"];
                $datos[$i]["foto"] = $resultado["foto"];
                $i++;
            }
            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }

    // VISTA vwrptusuarios
    public function vwUsuarios()
    {
        // Variable para recepción de estatus+datos
        $datos = array();

        // Se estructura el comando SQL para ejecutar 
        $cmdSql = "select * from vwUsuarios;";

        $i = 0; // <------ variable para controlar los registros del arreglo

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);

            // Ciclo para lectura de registros

            while ($resultado = mysqli_fetch_assoc($renglon)) {
                // Vaciado de datos en el arreglo de salida                
                $datos[$i]["clave"] = $resultado["clave"];
                $datos[$i]["nombre"] = $resultado["nombre"];
                $datos[$i]["usuario"] = $resultado["usuario"];
                $datos[$i]["email"] = $resultado["email"];
                $datos[$i]["rol"] = $resultado["rol"];
                $i++;
            }
            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }

    // INSCRIBIR USUARIOS
    public function sp_InsUsuario($nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol)
    {

        // Agregar valores predeterminados
        $foto = 'imagenes/usuarios/default.png';
        $estatus = 1;

        // Llamar al procedimiento con 10 parámetros
        $cmdSql = "call sp_InsUsuario('$nom','$pat','$mat','$tel','$mail','$usu','$pwd','$rol','$foto','$estatus');";

        // -------------------------------------------------
        // Variable para recepción de estatus+datos
        $datos = array();

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            // Ejecución del comando SQL y recibir resultados (recordset)
            $renglon = mysqli_query($conn, $cmdSql);

            if (mysqli_num_rows($renglon) > 0) {
                // Ciclo para lectura de registros
                while ($resultado = mysqli_fetch_assoc($renglon)) {
                    $datos[0]["BAN"] = $resultado["usu_ban"];
                }
            } else
                $datos[0]["BAN"] = "0";

            // Cerrar conexión
            mysqli_close($conn);
        }
        // Retornar el arreglo formateado y con los datos de resultado
        return $datos;
    }

    //Eliminar usuarios
    public function delUsuario($cve)
    {
        $datos = array();
        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            $stmt = mysqli_prepare($conn, "DELETE FROM usuario WHERE usu_cve_usuario = ?");
            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "i", $cve);
                if (mysqli_stmt_execute($stmt)) {
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        $datos[0]["BAN"] = "1";
                        $datos[0]["MSG"] = "Usuario eliminado correctamente.";
                    } else {
                        $datos[0]["BAN"] = "0";
                        $datos[0]["MSG"] = "No se encontró el usuario o ya fue eliminado.";
                    }
                } else {
                    $datos[0]["BAN"] = "-1";
                    $datos[0]["MSG"] = "Error en ejecución: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                $datos[0]["BAN"] = "-2";
                $datos[0]["MSG"] = "Error en preparación: " . mysqli_error($conn);
            }
            mysqli_close($conn);
        } else {
            $datos[0]["BAN"] = "-3";
            $datos[0]["MSG"] = "No se pudo conectar a la BD.";
        }
        return $datos;
    }

    // Obtener datos de un usuario específico
    public function getUsuario($cve)
    {
        $datos = array();

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            $stmt = mysqli_prepare($conn, "SELECT usu_cve_usuario, usu_nombre, usu_apellido_paterno, 
                                               usu_apellido_materno, usu_telefono, usu_correo, 
                                               usu_usuario, usu_password, rol_cve_rol 
                                        FROM usuario WHERE usu_cve_usuario = ?");

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "i", $cve);

                if (mysqli_stmt_execute($stmt)) {
                    $result = mysqli_stmt_get_result($stmt);

                    if ($row = mysqli_fetch_assoc($result)) {
                        $datos[0]["BAN"] = "1";
                        $datos[0]["CVE"] = $row["usu_cve_usuario"];
                        $datos[0]["NOM"] = $row["usu_nombre"];
                        $datos[0]["PAT"] = $row["usu_apellido_paterno"];
                        $datos[0]["MAT"] = $row["usu_apellido_materno"];
                        $datos[0]["TEL"] = $row["usu_telefono"];
                        $datos[0]["MAIL"] = $row["usu_correo"];
                        $datos[0]["USU"] = $row["usu_usuario"];
                        $datos[0]["PWD"] = $row["usu_password"];
                        $datos[0]["ROL"] = $row["rol_cve_rol"];
                    } else {
                        $datos[0]["BAN"] = "0";
                        $datos[0]["MSG"] = "Usuario no encontrado.";
                    }
                } else {
                    $datos[0]["BAN"] = "-1";
                    $datos[0]["MSG"] = "Error al ejecutar consulta.";
                }
                mysqli_stmt_close($stmt);
            } else {
                $datos[0]["BAN"] = "-2";
                $datos[0]["MSG"] = "Error al preparar consulta.";
            }
            mysqli_close($conn);
        } else {
            $datos[0]["BAN"] = "-3";
            $datos[0]["MSG"] = "No se pudo conectar a la BD.";
        }

        return $datos;
    }

    // Actualizar usuario
    public function sp_UpdUsuario($cve, $nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol)
    {
        $datos = array();

        if ($conn = mysqli_connect("localhost", "root", "Shuhua30.", "bd_final")) {
            // if($conn = mysqli_connect("dbprogweb.csilcqzfj2jk.us-east-1.rds.amazonaws.com", "admin", "ProgWeb_25.", "BD_PROSOFT") ){
            // Verificar que no exista otro usuario con el mismo nombre completo (excepto el actual)
            $stmt = mysqli_prepare($conn, "SELECT usu_cve_usuario FROM usuario 
                                       WHERE usu_nombre = ? AND usu_apellido_paterno = ? 
                                       AND usu_apellido_materno = ? AND usu_cve_usuario != ?");
            mysqli_stmt_bind_param($stmt, "sssi", $nom, $pat, $mat, $cve);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $datos[0]["BAN"] = "1";
                $datos[0]["MSG"] = "Ya existe otro usuario con el mismo nombre completo.";
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                return $datos;
            }
            mysqli_stmt_close($stmt);

            // Verificar que no exista otro usuario con el mismo nombre de usuario (excepto el actual)
            $stmt = mysqli_prepare($conn, "SELECT usu_cve_usuario FROM usuario 
                                       WHERE usu_usuario = ? AND usu_cve_usuario != ?");
            mysqli_stmt_bind_param($stmt, "si", $usu, $cve);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) > 0) {
                $datos[0]["BAN"] = "2";
                $datos[0]["MSG"] = "El nombre de usuario ya está en uso por otro usuario.";
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                return $datos;
            }
            mysqli_stmt_close($stmt);

            // Verificar que el rol exista
            $stmt = mysqli_prepare($conn, "SELECT rol_cve_rol FROM rol WHERE rol_cve_rol = ?");
            mysqli_stmt_bind_param($stmt, "i", $rol);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 0) {
                $datos[0]["BAN"] = "3";
                $datos[0]["MSG"] = "El rol especificado no existe.";
                mysqli_stmt_close($stmt);
                mysqli_close($conn);
                return $datos;
            }
            mysqli_stmt_close($stmt);

            // Actualizar el usuario
            $stmt = mysqli_prepare($conn, "UPDATE usuario SET usu_nombre = ?, usu_apellido_paterno = ?, 
                                       usu_apellido_materno = ?, usu_telefono = ?, usu_correo = ?, 
                                       usu_usuario = ?, usu_password = ?, rol_cve_rol = ? 
                                       WHERE usu_cve_usuario = ?");

            if ($stmt) {
                mysqli_stmt_bind_param($stmt, "sssssssii", $nom, $pat, $mat, $tel, $mail, $usu, $pwd, $rol, $cve);

                if (mysqli_stmt_execute($stmt)) {
                    if (mysqli_stmt_affected_rows($stmt) > 0) {
                        $datos[0]["BAN"] = "0";
                        $datos[0]["MSG"] = "Usuario actualizado correctamente.";
                    } else {
                        $datos[0]["BAN"] = "4";
                        $datos[0]["MSG"] = "No se realizaron cambios (los datos son idénticos).";
                    }
                } else {
                    $datos[0]["BAN"] = "-1";
                    $datos[0]["MSG"] = "Error al actualizar: " . mysqli_error($conn);
                }
                mysqli_stmt_close($stmt);
            } else {
                $datos[0]["BAN"] = "-2";
                $datos[0]["MSG"] = "Error al preparar consulta: " . mysqli_error($conn);
            }
            mysqli_close($conn);
        } else {
            $datos[0]["BAN"] = "-3";
            $datos[0]["MSG"] = "No se pudo conectar a la BD.";
        }

        return $datos;
    }
}
