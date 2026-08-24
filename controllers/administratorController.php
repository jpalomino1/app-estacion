<?php 
 
require_once 'models/User.php'; 
 
if(!isset($_SESSION['id_usuario'])){ 
 
    header("Location: ?slug=login"); 
    exit(); 
 
} 
 
$usuario = getUserById($_SESSION['id_usuario']); 
 
if($usuario[3] != "admin-estacion"){ 
 
    header("Location: ?slug=panel"); 
    exit(); 
 
} 
 
// consul la cant total de usuarios registrados en la tabla de los usedrs
$query = "SELECT COUNT(*) FROM Usuario"; 
 
$resultado = dbQuery($query); 
 
$usuarios = $resultado[0][0]; 
 
// consulta la cantidad de clientes diferentes que hay en tracker
// DISTINCT evita contar dos veces la misma ipp
$query = "SELECT COUNT(DISTINCT ip) FROM tracker"; 
 
$resultado = dbQuery($query); 
 
$clientes = $resultado[0][0]; 
 
$tpl = loadTPL("administrator"); 
 
$tpl = setVarTPL("usuarios", $usuarios, $tpl); 
 
$tpl = setVarTPL("clientes", $clientes, $tpl); 
 
printTPL($tpl); 
 
?>