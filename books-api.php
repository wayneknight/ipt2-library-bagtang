<?php
header('Content-Type: application/json; charset=utf-8');
$data=json_decode(file_get_contents(__DIR__.'/books.json'),true);
if(json_last_error()!==JSON_ERROR_NONE){http_response_code(500);echo json_encode(['error'=>'Invalid JSON: '.json_last_error_msg()],JSON_PRETTY_PRINT);exit;}
$books=$data['books']??[];
if(isset($_GET['genre']) && $_GET['genre']!==''){ $g=strtolower(trim($_GET['genre'])); $books=array_filter($books,function($b)use($g){foreach($b['genres']??[] as $x)if(strtolower($x)===$g)return true;return false;});}
if(isset($_GET['available']) && in_array(strtolower($_GET['available']),['true','false'],true)){ $a=strtolower($_GET['available'])==='true';$books=array_filter($books,fn($b)=>(bool)($b['available']??false)===$a);}
$books=array_values($books);echo json_encode(['count'=>count($books),'books'=>$books],JSON_PRETTY_PRINT);
