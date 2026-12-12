<?php
$data = json_decode(file_get_contents(__DIR__ . '/books.json'), true);
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
if (json_last_error() !== JSON_ERROR_NONE) die('Invalid JSON: ' . h(json_last_error_msg()));
$books=$data['books'] ?? []; $copies=0; $available=0;
foreach($books as $b){ $copies+=(int)$b['copies']; if(!empty($b['available'])) $available++; }
?><!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>SLCB Library Catalog</title>
<style>body{font-family:Arial;background:#f3f5f8;padding:25px}main{max-width:1100px;margin:auto;background:white;padding:25px;border-radius:9px}h1{color:#183b63}table{width:100%;border-collapse:collapse}th,td{padding:10px;border:1px solid #ddd;text-align:left}th{background:#183b63;color:white}tr:nth-child(even){background:#f5f7fa}</style></head><body><main>
<h1><?=h($data['library'] ?? 'Library Catalog')?></h1><p><?=count($books)?> books | <?=$copies?> total copies | <?=$available?> available books</p>
<table><tr><th>Title</th><th>Author</th><th>Year</th><th>Genres</th><th>Shelf</th><th>Status</th></tr>
<?php foreach($books as $b): ?><tr><td><?=h($b['title'])?><?php if(!empty($b['subtitle'])): ?><br><small><?=h($b['subtitle'])?></small><?php endif;?></td><td><?=h($b['author'])?></td><td><?=h($b['year'])?></td><td><?=h(implode(', ',$b['genres']))?></td><td>Floor <?=h($b['shelf']['floor'])?> <?=h($b['shelf']['section'])?></td><td><?=!empty($b['available'])?'Available':'Borrowed'?></td></tr><?php endforeach;?></table></main></body></html>