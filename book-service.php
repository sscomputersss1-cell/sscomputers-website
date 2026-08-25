<?php
header('Content-Type: application/json; charset=utf-8');
$configFile=__DIR__.'/../config/config.php';
if(!file_exists($configFile)){http_response_code(503);echo json_encode(['error'=>'Database is not configured yet.']);exit;}
$c=require $configFile;
try{$pdo=new PDO("mysql:host={$c['host']};dbname={$c['db']};charset={$c['charset']}",$c['user'],$c['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}catch(Throwable $e){http_response_code(500);echo json_encode(['error'=>'Database connection failed.']);exit;}
$in=json_decode(file_get_contents('php://input'),true)??[];
$name=trim($in['name']??'');$phone=trim($in['phone']??'');$service=trim($in['service']??'');$problem=trim($in['problem']??'');
if($name===''||$phone===''||$service===''||$problem===''){http_response_code(422);echo json_encode(['error'=>'Please complete the required fields.']);exit;}
$id='SSC-'.date('Ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)),0,6));
$stmt=$pdo->prepare('INSERT INTO bookings (booking_id,name,phone,email,service,preferred_date,preferred_time,address,problem,status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,NOW())');
$stmt->execute([$id,$name,$phone,trim($in['email']??''),$service,$in['date']??null,$in['time']??'',trim($in['address']??''),$problem,'Pending']);
echo json_encode(['booking_id'=>$id]);
