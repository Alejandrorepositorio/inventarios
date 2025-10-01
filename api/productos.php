<?php
require '../conexion.php';
header('Content-Type: application/json');
$method=$_SERVER['REQUEST_METHOD'];

switch($method){
  case 'POST':
    $d=$_POST;

    if($d['id']){
      // Actualizar producto existente 
      $sql="UPDATE productos SET codigo=?,nombre=?,categoria_id=?,precio=?,stock=? WHERE id=?";
      $pdo->prepare($sql)->execute([$d['codigo'],$d['nombre'],$d['categoria_id'],$d['precio'],$d['stock'],$d['id']]);
    }else{
      // Insertar nuevo producto 
      $sql="INSERT INTO productos(codigo,nombre,categoria_id,precio,stock) VALUES(?,?,?,?,?)";
      $pdo->prepare($sql)->execute([$d['codigo'],$d['nombre'],$d['categoria_id'],$d['precio'],$d['stock']]);
    }
    echo json_encode(['success'=>true]); break;

  case 'DELETE':
    parse_str(file_get_contents('php://input'),$del);
    //Eliminar producto por ID
    $pdo->prepare("DELETE FROM productos WHERE id=?")->execute([$del['id']]);
    echo json_encode(['success'=>true]); break;
}