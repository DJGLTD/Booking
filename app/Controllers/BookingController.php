<?php
namespace App\Controllers;
use App\Models\Auth;
use App\Services\DB;

class BookingController {
  public function index(){
    $this->ensureAuth();
    $stmt = DB::pdo()->prepare("SELECT b.*, t.first_name, t.last_name FROM bookings b JOIN tenants t ON t.id=b.tenant_id WHERE b.organisation_id = ? ORDER BY requested_at DESC");
    $stmt->execute([ $_SESSION['user']['organisation_id'] ]);
    $bookings = $stmt->fetchAll();
    view('bookings/list', ['title'=>'Bookings','bookings'=>$bookings]);
  }
  public function new(){
    $this->ensureAuth();
    view('bookings/new', ['title'=>'New Booking']);
  }
  public function create(){
    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $first = $_POST['firstName']; $last = $_POST['lastName']; $dob = $_POST['dob']; $roomType = $_POST['roomType']; $ni = $_POST['niNumber'] ?? null;
    // TODO: encrypt DOB and NI; compute ni_hash
    $pdo = DB::pdo();
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO tenants (first_name,last_name,dob_enc,identifiers_json,created_by_user_id) VALUES (?,?,?,?,?)");
    $stmt->execute([$first,$last,$dob,"{}",$_SESSION['user']['id']]);
    $tenantId = $pdo->lastInsertId();
    $stmt = $pdo->prepare("INSERT INTO bookings (organisation_id,service_id,room_type,tenant_id,state) VALUES (?,?,?,?,?)");
    $stmt->execute([ $_SESSION['user']['organisation_id'], $_SESSION['user']['service_id'], $roomType, $tenantId, 'PENDING_APPROVAL' ]);
    $id = $pdo->lastInsertId();
    $pdo->commit();
    redirect('/bookings/view?id=' . $id);
  }
  public function view(){
    $this->ensureAuth();
    $id = $_GET['id'] ?? null;
    $stmt = DB::pdo()->prepare("SELECT b.*, t.first_name, t.last_name FROM bookings b JOIN tenants t ON t.id=b.tenant_id WHERE b.id=? LIMIT 1");
    $stmt->execute([$id]); $b = $stmt->fetch();
    if (!$b) { http_response_code(404); exit('Not found'); }
    view('bookings/detail', ['title'=>'Booking','b'=>$b]);
  }
  public function approve(){
    $flags = current_org_flags();
    if (($flags['is_disabled']??0)) { http_response_code(403); exit('Organisation disabled'); }
    if (($flags['financial_stop']??0)) { http_response_code(403); exit('Financial stop: approvals blocked'); }

    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id']; $weekly = $_POST['weeklyRate'];
    $stmt = DB::pdo()->prepare("UPDATE bookings SET billing_schedule='weekly', weekly_rate=?, rate_confirmed_at=NOW(), state='APPROVED_WINDOW_REQUIRED' WHERE id=?");
    $stmt->execute([$weekly,$id]);
    redirect('/bookings/view?id='.$id);
  }
  public function window(){
    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id']; $start = $_POST['windowStart']; $end = $_POST['windowEnd'];
    $stmt = DB::pdo()->prepare("UPDATE bookings SET window_start=?, window_end=? WHERE id=?");
    $stmt->execute([$start,$end,$id]);
    redirect('/bookings/view?id='.$id);
  }
  public function secureRoom(){
    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id'];
    // TODO: QuickBooks draft invoice for 1 night
    $stmt = DB::pdo()->prepare("UPDATE bookings SET secured_at=NOW() WHERE id=?");
    $stmt->execute([$id]);
    redirect('/bookings/view?id='.$id);
  }
  public function checkin(){
    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id'];
    $stmt = DB::pdo()->prepare("UPDATE bookings SET state='ACTIVE', checkin_at=NOW() WHERE id=?");
    $stmt->execute([$id]);
    redirect('/bookings/view?id='.$id);
  }
  public function end(){
    $this->ensureAuth();
    if (!csrf_validate($_POST['_csrf'] ?? '')) { http_response_code(403); exit('Invalid CSRF'); }
    $id = $_POST['id']; $endDate = $_POST['endDate'];
    $stmt = DB::pdo()->prepare("UPDATE bookings SET state='END_SCHEDULED', window_end=? WHERE id=?");
    $stmt->execute([$endDate,$id]);
    redirect('/bookings/view?id='.$id);
  }

  private function ensureAuth(){
    if (!Auth::validateSession()) redirect('/auth/login');
  }
}
