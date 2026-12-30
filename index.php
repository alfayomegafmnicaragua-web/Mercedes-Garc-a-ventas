<?php require 'config.php';
$prods = q("SELECT p.*,c.nombre cat FROM productos p LEFT JOIN categorias c ON c.id=p.cat_id WHERE activo=1 ORDER BY p.id DESC");
$pubs = q("SELECT * FROM publicaciones WHERE activo=1 ORDER BY fecha DESC,id DESC");
$una = null; foreach($pubs as $x) if($x['id']==($_GET['pub']??0)) $una=$x;
$wa = preg_replace('/\D/','',$A['whatsapp']);
function ficha($p){global $A;$m=e($A['moneda']);?>
<article class="prod" data-c="<?=e($p['cat_id'])?>" data-t="<?=e($p['nombre'].' '.$p['descripcion'])?>">
<?php if($p['foto']):?><img src="<?=e($p['foto'])?>" alt="<?=e($p['nombre'])?>" loading="lazy"><?php endif?>
<small><?=e($p['cat'])?></small><h3><?=e($p['nombre'])?></h3><p><?=e($p['descripcion'])?></p>
<p class="precio"><?=$m.number_format($p['precio'],2)?> <?php if($p['antes']>$p['precio']):?><s><?=$m.number_format($p['antes'],2)?></s><?php endif?></p>
<p><?=$p['stock']>0?'Disponible':'Agotado'?></p>
<button onclick="add(<?=$p['id']?>)" <?=$p['stock']>0?'':'disabled'?>>Agregar al carrito</button>
<button class="sec" onclick="consultar(<?=$p['id']?>)">Consultar</button></article><?php }
function post($x){?><article class="prod"><?php if($x['foto']):?><img src="<?=e($x['foto'])?>" alt=""><?php endif?><small><?=e($x['tipo'])?>, <?=date('d/m/Y',strtotime($x['fecha']))?></small><h3><?=e($x['titulo'])?></h3><a href="?pub=<?=$x['id']?>">Leer publicación</a></article><?php }
?><!doctype html><html lang="es"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mercedes Garcia Tienda</title><link rel="stylesheet" href="style.css">
<header><a href="./" class="marca"><?=$A['logo']?'<img src="'.e($A['logo']).'" alt="Mercedes Garcia Tienda">':'MERCEDES GARCIA TIENDA'?></a>
<nav><a href="./#catalogo">Productos</a><a href="./#ofertas">Ofertas</a><a href="./#publicaciones">Publicaciones</a><a href="./#contacto">Contacto</a><button onclick="carrito.showModal()">Carrito (<span id="n">0</span>)</button></nav></header>
<main>
<?php if($una): $url=(($_SERVER['HTTPS']??'')?'https':'http').'://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];?>
<section class="detalle"><h1><?=e($una['titulo'])?></h1><p><?=e($una['tipo'])?>, <?=date('d/m/Y',strtotime($una['fecha']))?></p>
<?php if($una['foto']):?><img src="<?=e($una['foto'])?>" alt=""><?php endif?><p><?=nl2br(e($una['texto']))?></p>
<a class="btn" href="https://wa.me/?text=<?=rawurlencode($una['titulo'].' '.$url)?>">Compartir en WhatsApp</a> <a class="btn" href="https://www.facebook.com/sharer/sharer.php?u=<?=rawurlencode($url)?>">Compartir en Facebook</a></section>
<?php else:?>
<div class="hero" <?php if($A['banner']):?>style="background-image:linear-gradient(#2b1538bb,#2b1538bb),url('<?=e($A['banner'])?>')"<?php endif?>><h1><?=e($A['eslogan'])?></h1><p><?=e($A['bienvenida'])?></p><a class="btn" href="#catalogo">Explorar productos</a></div>
<?php foreach(['Productos destacados'=>fn($p)=>$p['destacado'],'Ofertas especiales'=>fn($p)=>$p['antes']>$p['precio']] as $t=>$f): $l=array_filter($prods,$f); if($l):?>
<section <?=$t[0]=='O'?'id="ofertas"':''?>><h2><?=$t?></h2><div class="grid"><?php foreach($l as $p) ficha($p)?></div></section><?php endif; endforeach?>
<section id="catalogo"><h2>Catálogo</h2><input id="bus" type="search" placeholder="Buscar productos" oninput="filtrar()"> <select id="cat" onchange="filtrar()"><option value="">Todas las categorías</option><?php foreach(q("SELECT * FROM categorias ORDER BY nombre") as $c):?><option value="<?=$c['id']?>"><?=e($c['nombre'])?></option><?php endforeach?></select>
<div class="grid" id="todos"><?php foreach($prods as $p) ficha($p)?></div></section>
<section id="publicaciones"><h2>Publicaciones y novedades</h2><div class="grid"><?php foreach($pubs as $x) post($x)?></div></section>
<?php endif?></main>
<footer id="contacto"><h2>Mercedes Garcia Tienda</h2><p><?=e($A['direccion'])?></p><p><?=e($A['telefono'])?></p>
<?php foreach(['facebook'=>'Facebook','instagram'=>'Instagram'] as $k=>$t) if(preg_match('#^https?://#',$A[$k])) echo '<a href="'.e($A[$k]).'">'.$t.'</a> ';?></footer>
<?php if($wa):?><a class="flota" href="https://wa.me/<?=$wa?>">WhatsApp</a><?php endif?>
<dialog id="carrito"><h2>Su pedido</h2><div id="items"></div><button onclick="enviar()">Enviar pedido por WhatsApp</button> <button class="sec" onclick="carrito.close()">Cerrar</button></dialog>
<script>
const P=<?=json_encode((object)array_column($prods,null,'id'),JSON_HEX_TAG)?>,M=<?=json_encode($A['moneda'],JSON_HEX_TAG)?>,WA="<?=$wa?>";
let C={};try{C=JSON.parse(localStorage.carrito||'{}')}catch(x){}
const $=i=>document.getElementById(i),f=v=>M+v.toFixed(2);
function set(i,n){if(n>0&&P[i]&&P[i].stock>0)C[i]=Math.min(n,P[i].stock);else delete C[i];pintar()}
function add(i){set(i,(C[i]||0)+1)}
function pintar(){let t=0,n=0;$('items').textContent='';for(const i in C){const p=P[i];if(!p||p.stock<1){delete C[i];continue}const c=C[i]=Math.min(C[i],p.stock),s=c*p.precio;t+=s;n+=c;
const d=document.createElement('p');d.append(p.nombre+': '+f(s)+' ');for(const[l,v]of[['−',c-1],[c,null],['+',c+1],['Quitar',0]]){const b=document.createElement(v===null?'span':'button');b.textContent=' '+l+' ';if(v!==null)b.onclick=()=>set(i,v);d.append(b)}$('items').append(d)}
const d=document.createElement('h3');d.textContent=n?'Total: '+f(t):'El carrito está vacío';$('items').append(d);$('n').textContent=n;try{localStorage.carrito=JSON.stringify(C)}catch(x){}}
function abrir(m){if(!WA)return alert('La tienda aún no ha configurado su WhatsApp.');open('https://wa.me/'+WA+'?text='+encodeURIComponent(m))}
function consultar(i){abrir('Hola, quiero consultar por: '+P[i].nombre)}
function enviar(){let t=0,m='Hola, quiero hacer este pedido:\n';for(const i in C){const s=C[i]*P[i].precio;t+=s;m+=C[i]+' x '+P[i].nombre+' = '+f(s)+'\n'}if(t||Object.keys(C).length)abrir(m+'Total: '+f(t))}
function filtrar(){const t=$('bus').value.toLowerCase(),c=$('cat').value;for(const a of $('todos').children)a.hidden=!a.dataset.t.toLowerCase().includes(t)||(c&&a.dataset.c!==c)}
pintar()
</script>
