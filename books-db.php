<?php
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_OFF);
$db=@new mysqli('localhost','root','','ipt2_bagtang');
if($db->connect_error){http_response_code(500);echo json_encode(['error'=>'Database connection failed'],JSON_PRETTY_PRINT);exit;}
$r=$db->query('SELECT isbn,title,author,year,copies,available,subtitle,genres,floor,section FROM books');
if(!$r){http_response_code(500);echo json_encode(['error'=>'Unable to retrieve books'],JSON_PRETTY_PRINT);$db->close();exit;}
$out=[];while($x=$r->fetch_assoc()){$out[]=['isbn'=>$x['isbn'],'title'=>$x['title'],'author'=>$x['author'],'year'=>(int)$x['year'],'copies'=>(int)$x['copies'],'available'=>(bool)$x['available'],'subtitle'=>$x['subtitle']===''?null:$x['subtitle'],'genres'=>array_values(array_filter(explode(',',$x['genres']))),'shelf'=>['floor'=>(int)$x['floor'],'section'=>$x['section']]];}
echo json_encode(['count'=>count($out),'books'=>$out],JSON_PRETTY_PRINT);$db->close();
