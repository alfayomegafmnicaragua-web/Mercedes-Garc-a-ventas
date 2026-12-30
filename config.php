<?php
session_start();
$db = new PDO('sqlite:'.__DIR__.'/data/tienda.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$db->exec("CREATE TABLE IF NOT EXISTS categorias(id INTEGER PRIMARY KEY, nombre TEXT);
CREATE TABLE IF NOT EXISTS productos(id INTEGER PRIMARY KEY, nombre TEXT, descripcion TEXT, precio REAL, antes REAL, cat_id INTEGER, stock INTEGER, destacado INTEGER, activo INTEGER, foto TEXT);
CREATE TABLE IF NOT EXISTS publicaciones(id INTEGER PRIMARY KEY, titulo TEXT, texto TEXT, tipo TEXT, activo INTEGER, foto TEXT, fecha TEXT);
CREATE TABLE IF NOT EXISTS ajustes(k TEXT PRIMARY KEY, v TEXT)");
if (!q("SELECT 1 FROM ajustes")) {
  foreach (['Hogar y cocina','Electrónica y accesorios','Belleza y cuidado personal','Ropa y accesorios','Juguetes y entretenimiento','Herramientas','Accesorios personales','Otros productos'] as $c) q("INSERT INTO categorias(nombre) VALUES(?)",[$c]);
  foreach (['eslogan'=>'Todo lo que buscas, en un solo lugar','bienvenida'=>'Bienvenido a nuestra tienda de variedades.','moneda'=>'C$','whatsapp'=>'','telefono'=>'','direccion'=>'','facebook'=>'','instagram'=>'','logo'=>'','banner'=>''] as $k=>$v) q("INSERT INTO ajustes VALUES(?,?)",[$k,$v]);
}
function q($sql,$p=[]){global $db;$s=$db->prepare($sql);$s->execute($p);return $s->fetchAll();}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
$A = array_column(q("SELECT * FROM ajustes"),'v','k');
