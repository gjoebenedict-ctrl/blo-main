<?php
// generate_appointment_pdf.php — Agenda-style PDF using palette: #F1EFEC #D4C9BE #123458 #030303
declare(strict_types=1);

error_reporting(E_ALL & ~E_DEPRECATED); // keep strict errors, hide deprecated (belt-and-suspenders)
ini_set('display_errors', '1');

session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/fpdf186/fpdf.php';
define('FPDF_FONTPATH', __DIR__ . '/fpdf186/font/');

if (!isset($_SESSION['employee_id'])) { http_response_code(403); exit('Not authorized'); }

$employeeId = (int)$_SESSION['employee_id'];
$apptId     = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($apptId <= 0) { http_response_code(400); exit('Missing id'); }

/* ---------- UTF-8 → ISO-8859-1 helper (replaces deprecated utf8_decode) ---------- */
function iso_text($s): string {
  if ($s === null) return '';
  $s = (string)$s;
  if ($s === '') return '';
  // Prefer iconv with transliteration; fall back to mb_convert_encoding; last resort: raw string
  if (function_exists('iconv')) {
    $out = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $s);
    if ($out !== false) return $out;
  }
  if (function_exists('mb_convert_encoding')) {
    return @mb_convert_encoding($s, 'ISO-8859-1', 'UTF-8');
  }
  return $s;
}

/* Access policy:
   - Admins can export any appointment
   - Non-admins can export only where they are the preferred lawyer
*/
$role = '';
if ($s = $conn->prepare("SELECT COALESCE(role,'') FROM employees WHERE employee_id = ?")) {
  $s->bind_param('i', $employeeId);
  $s->execute(); $s->bind_result($role); $s->fetch(); $s->close();
}
$isAdmin = in_array(strtolower($role), ['admin','administrator'], true);

$select = "
  SELECT a.appointment_id, a.appointment_date, a.time_slot, a.status,
         a.concerns AS notes, a.outcome AS outcome,
         c.first_name, c.middle_initial, c.last_name,
         CONCAT(c.first_name, ' ', IFNULL(CONCAT(c.middle_initial, '. '), ''), c.last_name) AS client_name,
         TRIM(CONCAT(IFNULL(CONCAT(c.bldg_no, ' '), ''), IFNULL(CONCAT(c.street, ', '), ''),
                    IFNULL(CONCAT(c.barangay, ', '), ''), IFNULL(CONCAT(c.city, ', '), ''),
                    IFNULL(CONCAT(c.region, ', '), ''), IFNULL(c.zip_code, ''))) AS client_address,
         c.email AS client_email, c.cellphone_no AS client_phone,
         e.full_name AS lawyer_name, e.workemail AS lawyer_email, e.workcontactnumber AS lawyer_phone
  FROM appointments a
  JOIN clients c        ON c.client_id = a.client_id
  LEFT JOIN employees e ON e.employee_id = a.preferred_lawyer_id
";

if ($isAdmin) {
  $sql  = $select . " WHERE a.appointment_id = ? LIMIT 1";
  $stmt = $conn->prepare($sql) or die('Prepare failed: '.$conn->error);
  $stmt->bind_param('i', $apptId);
} else {
  $sql  = $select . " WHERE a.appointment_id = ? AND a.preferred_lawyer_id = ? LIMIT 1";
  $stmt = $conn->prepare($sql) or die('Prepare failed: '.$conn->error);
  $stmt->bind_param('ii', $apptId, $employeeId);
}
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { http_response_code(404); exit('Appointment not found or not allowed'); }
$row = $res->fetch_assoc();
$stmt->close();

function t($s){ return ($s === null || $s === '') ? '—' : iso_text((string)$s); }
function humanDate($ymd){ return $ymd ? date('F j, Y', strtotime($ymd)) : '—'; }
function outcomeText($s){ $v = trim((string)$s); return $v === '' ? 'n/a' : $v; }

/* =========================== PDF CLASS =========================== */
class PDF extends FPDF {
  // Palette
  public $cream = [241,239,236]; // #F1EFEC
  public $sand  = [212,201,190]; // #D4C9BE
  public $navy  = [18,52,88];    // #123458
  public $ink   = [3,3,3];       // #030303

  public $line  = [225,221,216];
  public $muted = [106,115,125];

  public $X0 = 15; public $Y0 = 15; public $WPage = 210; public $HPage = 297;
  public $colX = 0; // section column anchor

  // Rounded rectangle helper
  function RRect($x,$y,$w,$h,$r,$style=''){
    $k=$this->k; $hp=$this->h; $op=($style=='F'?'f':(($style=='FD'||$style=='DF')?'B':'S'));
    $MyArc = 4/3*(sqrt(2)-1)*$r;
    $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k));
    $this->_out(sprintf('%.2F %.2F l',($x+$w-$r)*$k,($hp-$y)*$k));
    $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
      ($x+$w-$r+$MyArc)*$k,($hp-$y)*$k, ($x+$w)*$k,($hp-($y+$r-$MyArc))*$k, ($x+$w)*$k,($hp-($y+$r))*$k));
    $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-($y+$h-$r))*$k));
    $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
      ($x+$w)*$k,($hp-($y+$h-$r+$MyArc))*$k, ($x+$w-$r+$MyArc)*$k,($hp-($y+$h))*$k, ($x+$w-$r)*$k,($hp-($y+$h))*$k));
    $this->_out(sprintf('%.2F %.2F l',($x+$r)*$k,($hp-($y+$h))*$k));
    $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
      ($x+$r-$MyArc)*$k,($hp-($y+$h))*$k, $x*$k,($hp-($y+$h-$r+$MyArc))*$k, $x*$k,($hp-($y+$h-$r))*$k));
    $this->_out(sprintf('%.2F %.2F l',$x*$k,($hp-($y+$r))*$k));
    $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
      $x*$k,($hp-($y+$r-$MyArc))*$k, ($x+$r-$MyArc)*$k,($hp-$y)*$k, ($x+$r)*$k,($hp-$y)*$k));
    $this->_out($op);
  }

  // Top banner
  function DrawHeader($title='Appointment Details'){
    $this->SetFillColor($this->navy[0],$this->navy[1],$this->navy[2]);
    $this->RRect(0,0,$this->WPage,42,0,'F');
    $this->SetTextColor(255,255,255);
    $this->SetFont('Arial','B',26);
    $this->SetXY($this->X0, 14);
    $this->Cell(0,10,iso_text($title),0,1,'L');
  }

  // Right-side small info card (no box below it)
  function SidebarCard($x,$y,$w,$title,$rows){
    $this->SetFillColor($this->cream[0],$this->cream[1],$this->cream[2]);
    $this->RRect($x,$y,$w,9,4,'F');
    $this->SetTextColor($this->navy[0],$this->navy[1],$this->navy[2]);
    $this->SetFont('Arial','B',12);
    $this->SetXY($x+6,$y+2.2);
    $this->Cell($w-12,5,iso_text($title),0,1,'L');

    $lineY = $y + 12;
    foreach($rows as $kv){
      $this->SetFont('Arial','B',9.5);
      $this->SetTextColor($this->muted[0],$this->muted[1],$this->muted[2]);
      $this->SetXY($x+6,$lineY);
      $this->Cell($w-12,4,iso_text($kv[0]),0,1,'L');

      $this->SetFont('Arial','',11);
      $this->SetTextColor($this->ink[0],$this->ink[1],$this->ink[2]);
      $this->SetXY($x+6,$lineY+4.2);
      $this->Cell($w-12,5.8,iso_text($kv[1]),0,1,'L');

      $lineY += 11.6;
    }
    return $lineY;
  }

  // Outcome card (simple header + text; NO box/ruled lines)
  function OutcomeCard($x,$y,$w,$text,$title='Outcome'){
    $this->SetFillColor($this->cream[0],$this->cream[1],$this->cream[2]);
    $this->RRect($x,$y,$w,9,4,'F');
    $this->SetTextColor($this->navy[0],$this->navy[1],$this->navy[2]);
    $this->SetFont('Arial','B',12);
    $this->SetXY($x+6,$y+2.2);
    $this->Cell($w-12,5,iso_text($title),0,1,'L');

    $this->SetTextColor($this->ink[0],$this->ink[1],$this->ink[2]);
    $this->SetFont('Arial','',11);
    $this->SetXY($x+6, $y+13.2);
    $this->MultiCell($w-12, 5.8, iso_text($text), 0, 'L');
    return $this->GetY();
  }

  // Left-side sections
  function SectionCard($x,$y,$w,$title){
    $this->SetFillColor($this->cream[0],$this->cream[1],$this->cream[2]);
    $this->RRect($x,$y,$w,9,6,'F');
    $this->SetTextColor($this->navy[0],$this->navy[1],$this->navy[2]);
    $this->SetFont('Arial','B',12.5);
    $this->SetXY($x+8,$y+1.9);
    $this->Cell($w-16,5.5,iso_text($title),0,1,'L');

    $this->colX = $x + 8;
    $contentY = $y + 12.5;
    $this->SetXY($this->colX, $contentY);
    return $contentY;
  }

  function KV($label,$value,$w,$lh=5.8){
    $this->SetX($this->colX);
    $this->SetFont('Arial','B',9.5);
    $this->SetTextColor($this->muted[0],$this->muted[1],$this->muted[2]);
    $this->Cell(30,$lh,iso_text($label),0,0,'L');

    $this->SetFont('Arial','',11);
    $this->SetTextColor($this->ink[0],$this->ink[1],$this->ink[2]);
    $this->MultiCell($w-30,$lh,iso_text($value),0,'L');
  }

  // Footer — exact copy requested
  function Footer(){
    $this->SetY(-14);
    $this->SetTextColor(140,150,155);
    $this->SetFont('Arial','',9.5);
    $this->Cell(0,7,iso_text('Banico Law Office / Makati City, Philippines'),0,0,'C');
  }
}

/* =========================== BUILD =========================== */
$pdf = new PDF('P','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->DrawHeader('Appointment Details');

// Grid
$gutter = 8;
$leftX  = $pdf->X0;
$rightW = 62;
$rightX = 210 - 15 - $rightW;
$leftW  = $rightX - $leftX - $gutter;

/* Align the first row of headers */
$sectionY = 48;

// RIGHT: Details then Outcome (no box)
$sideY = $sectionY;
$sideY = $pdf->SidebarCard($rightX, $sideY, $rightW, 'Details', [
  ['Date',   humanDate($row['appointment_date'])],
  ['Time',   t($row['time_slot'])],
  ['Status', ucfirst(strtolower($row['status'] ?? '—'))],
  ['Facilitator', t($row['lawyer_name'] ?: '—')],
]);
$sideY += 4;
$pdf->OutcomeCard($rightX, $sideY, $rightW, outcomeText($row['outcome']));

// LEFT: Purpose
$y = $sectionY;
$pdf->SectionCard($leftX, $y, $leftW, 'Purpose of Meeting');
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor($pdf->ink[0],$pdf->ink[1],$pdf->ink[2]);
$pdf->MultiCell($leftW-16,6, iso_text(
  $row['notes'] ? (string)$row['notes']
                : "Write a brief description of the purpose of this meeting. What do you hope to achieve? What are the goals?"
), 0, 'L');

// LEFT: Client
$y = $pdf->GetY() + 7;
$pdf->SectionCard($leftX, $y, $leftW, 'Client');
$pdf->KV('Name',    t($row['client_name']),   $leftW-16);
$pdf->KV('Email',   t($row['client_email']),  $leftW-16);
$pdf->KV('Mobile',  t($row['client_phone']),  $leftW-16);
$pdf->KV('Address', t($row['client_address']),$leftW-16);

// LEFT: Handling Lawyer
$y = $pdf->GetY() + 6;
$pdf->SectionCard($leftX, $y, $leftW, 'Handling Lawyer');
$pdf->KV('Name',   t($row['lawyer_name'] ?: '—'),  $leftW-16);
$pdf->KV('Email',  t($row['lawyer_email'] ?: '—'), $leftW-16);
$pdf->KV('Mobile', t($row['lawyer_phone'] ?: '—'), $leftW-16);

// LEFT: Appointment
$y = $pdf->GetY() + 6;
$pdf->SectionCard($leftX, $y, $leftW, 'Appointment');
$pdf->KV('Date',    humanDate($row['appointment_date']),        $leftW-16);
$pdf->KV('Time',    t($row['time_slot']),                       $leftW-16);
$pdf->KV('Status',  ucfirst(strtolower($row['status'] ?? '—')), $leftW-16);
$pdf->KV('Details', t($row['notes'] ?: '—'),                    $leftW-16);

// Output
$filename = 'appointment_' . (int)$row['appointment_id'] . '.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$pdf->Output('D', $filename);
exit;
