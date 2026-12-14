<?php
require_once __DIR__.'/../includes/functions.php';
require_login('user');
csrf_check();
if($_SERVER['REQUEST_METHOD']!=='POST') go('events.php');
$eventId=filter_var($_POST['event_id']??'',FILTER_VALIDATE_INT);
try {
    $pdo->beginTransaction();
    $s=$pdo->prepare('SELECT * FROM events WHERE id=? FOR UPDATE');
    $s->execute([$eventId]);
    $event=$s->fetch();
    if(!$event) throw new RuntimeException('Event not found.');
    if($event['status']!=='Open') throw new RuntimeException('Registration for this event is closed.');
    if($event['event_date']<date('Y-m-d')) throw new RuntimeException('This event has already passed.');
    if($event['registration_deadline']<date('Y-m-d')) throw new RuntimeException('The registration deadline has passed.');
    $s=$pdo->prepare('SELECT COUNT(*) FROM registrations WHERE event_id=? AND status="Approved"');
    $s->execute([$eventId]);
    if($s->fetchColumn()>=$event['max_participants']) throw new RuntimeException('This event is full.');
    $s=$pdo->prepare('SELECT id,status FROM registrations WHERE user_id=? AND event_id=?');
    $s->execute([$_SESSION['user_id'],$eventId]);
    $previous=$s->fetch();
    if($previous && $previous['status']!=='Cancelled') throw new RuntimeException('You already have a registration for this event.');
    if($previous) {
        $s=$pdo->prepare("UPDATE registrations SET status='Pending',registration_date=CURRENT_TIMESTAMP WHERE id=?");
        $s->execute([$previous['id']]);
    } else {
        $s=$pdo->prepare("INSERT INTO registrations(user_id,event_id,status) VALUES(?,?,'Pending')");
        $s->execute([$_SESSION['user_id'],$eventId]);
    }
    $pdo->commit();
    flash('Registration submitted. Its status is Pending.');
} catch(Throwable $e) {
    if($pdo->inTransaction()) $pdo->rollBack();
    flash($e instanceof RuntimeException?$e->getMessage():'Unable to submit registration. Please try again.','danger');
}
go('my_registrations.php');
