<?php
// generate_appt_pdf.php — Appointment PDF (clean header, no top divider)
// Palette: #F1EFEC  #D4C9BE  #123458  #030303

declare(strict_types=1);
error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/fpdf186/fpdf.php';
define('FPDF_FONTPATH', __DIR__ . '/fpdf186/font/');

if (!isset($_SESSION['employee_id'])) { http_response_code(403); exit('Not authorized'); }

/* ---------- text encoders (UTF-8 -> ISO-8859-1 for FPDF) ---------- */
function normalize_smart_chars(string $s): string {
  // Replace common UTF-8 punctuation not in Latin-1
  $map = [
    "’" => "'", "‘" => "'", "‚" => ",",
    "“" => '"', "”" => '"', "„" => '"',
    "—" => "-",  "–" => "-",  "•" => "*",
    "…" => "...", "™" => "(TM)", "®" => "(R)", "©" => "(C)",
    " " => " ",   // NBSP -> space
  ];
  return strtr($s, $map);
}
/** Convert UTF-8 text to ISO-8859-1 for FPDF without utf8_decode() (deprecated in PHP 8.2) */
function enc(?string $s): string {
  if ($s === null || $s === '') return '';
  $s = (string)$s;
  // ensure we are in UTF-8
  if (!mb_detect_encoding($s, 'UTF-8', true)) {
    $s = mb_convert_encoding($s, 'UTF-8');
  }
  $s = normalize_smart_chars($s);

  // Try iconv with transliteration
  $out = @iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $s);
  if ($out !== false) return $out;

  // Fallback to mb_convert_encoding (drops unsupported chars)
  $out = @mb_convert_encoding($s, 'ISO-8859-1', 'UTF-8');
  if ($out !== false) return $out;

  // Last resort: strip bytes outside Latin-1
  $out = preg_replace('/[^\x00-\xFF]/', '', $s) ?? '';
  return $out;
}

/* ---------- helpers ---------- */
function t($s){ return ($s === null || $s === '') ? '-' : enc((string)$s); }
function slug(string $s): string { $s = preg_replace('/[^a-z0-9]+/i','-', trim($s)); return $s !== '' ? trim($s,'-') : 'appointment'; }
function client_display_name(array $r): string {
  $ln = trim((string)($r['last_name'] ?? '')); $fn = trim((string)($r['first_name'] ?? '')); $mi = trim((string)($r['middle_initial'] ?? ''));
  return trim($ln . ', ' . $fn . ($mi!=='' ? ' '.strtoupper($mi[0]).'.' : ''));
}
function build_cancel_meta(?string $role, ?string $name, ?string $at): string {
  $role = trim((string)$role);
  $name = trim((string)$name);
  $when = trim((string)$at) !== '' ? (' on ' . date('M j, Y g:i a', strtotime((string)$at))) : '';
  $roleOut = $role !== '' ? ucfirst(strtolower($role)) : '-';
  $nameOut = $name !== '' ? " ($name)" : '';
  return 'Cancelled by: ' . $roleOut . $nameOut . $when;
}
function clean_multiline(?string $s): string {
  $s = (string)$s;
  $s = preg_replace("/[ \t]+/", " ", $s);
  $s = preg_replace("/\r\n|\r/", "\n", $s);
  $s = preg_replace("/\n{2,}/", "\n", $s);
  $lines = array_filter(array_map('trim', explode("\n", $s)), fn($v)=>$v!=='');
  $seen = []; $out = [];
  foreach ($lines as $line) { $key = mb_strtolower($line); if (!isset($seen[$key])) { $seen[$key] = true; $out[] = $line; } }
  return implode("\n", $out);
}
function hexrgb(string $hex): array {
  $h=ltrim($hex,'#');
  if(strlen($h)===3){$h="$h[0]$h[0]$h[1]$h[1]$h[2]$h[2]";}
  return [hexdec(substr($h,0,2)),hexdec(substr($h,2,2)),hexdec(substr($h,4,2))];
}

/* ---------- palette ---------- */
$PAL_BG='#F1EFEC';
$PAL_LINE='#D4C9BE';
$PAL_PRIMARY='#123458';
$PAL_TEXT='#030303';

/* ---------- POST fallback ---------- */
$in = [
  'id'=>isset($_POST['id'])?(int)$_POST['id']:0,
  'date'=>trim((string)($_POST['date']??'')),
  'client'=>trim((string)($_POST['client']??'')),
  'email'=>trim((string)($_POST['email']??'')),
  'cell'=>trim((string)($_POST['cell']??'')),
  'lawyer'=>trim((string)($_POST['lawyer']??'')),
  'time'=>trim((string)($_POST['time']??'')),
  'status'=>trim((string)($_POST['status']??'')),
  'outcome'=>trim((string)($_POST['outcome']??'')),
  'reason'=>trim((string)($_POST['reason']??'')),
  'created'=>trim((string)($_POST['created']??'')),
  'representation'=>trim((string)($_POST['representation']??'')),
  'concerns'=>trim((string)($_POST['concerns']??'')),
];

/* ---------- DB override by id ---------- */
$data = $in;
if ($in['id']>0) {
  $sql = "
    SELECT
      a.appointment_id, a.appointment_date, a.time_slot, a.status,
      a.representation, a.concerns, a.outcome, a.reason, a.created_at,
      a.cancelled_by_role, a.cancelled_by_id, a.cancelled_at,

      c.first_name, c.middle_initial, c.last_name,
      c.email AS client_email, c.cellphone_no AS client_cell,

      l.full_name AS lawyer_name,

      CASE
        WHEN a.cancelled_by_role = 'client' THEN
          CONCAT(c2.first_name, ' ', COALESCE(CONCAT(NULLIF(c2.middle_initial,''), '. '), ''), c2.last_name)
        WHEN a.cancelled_by_role IN ('lawyer','secretary') THEN emp2.full_name
        ELSE NULL
      END AS cancelled_by_name

    FROM appointments a
    LEFT JOIN clients c
      ON c.client_id = a.client_id
    LEFT JOIN employees l
      ON l.employee_id = COALESCE(a.attorney_id, a.preferred_lawyer_id, a.employee_id)
    LEFT JOIN clients c2
      ON a.cancelled_by_role = 'client' AND a.cancelled_by_id = c2.client_id
    LEFT JOIN employees emp2
      ON a.cancelled_by_role IN ('lawyer','secretary') AND a.cancelled_by_id = emp2.employee_id
    WHERE a.appointment_id = ?
    LIMIT 1
  ";
  if ($st = $conn->prepare($sql)) {
    $st->bind_param("i", $in['id']);
    if ($st->execute() && ($res = $st->get_result()) && ($row = $res->fetch_assoc())) {
      $data = [
        'id'               => (int)$row['appointment_id'],
        'date'             => (string)($row['appointment_date'] ?? ''),
        'time'             => (string)($row['time_slot'] ?? ''),
        'status'           => (string)($row['status'] ?? ''),
        'representation'   => clean_multiline($row['representation'] ?? ''),
        'concerns'         => clean_multiline($row['concerns'] ?? ''),
        'outcome'          => clean_multiline($row['outcome'] ?? ''),
        'reason'           => clean_multiline($row['reason'] ?? ''),
        'created'          => (string)($row['created_at'] ?? ''),
        'client'           => client_display_name($row),
        'email'            => (string)($row['client_email'] ?? ''),
        'cell'             => (string)($row['client_cell'] ?? ''),
        'lawyer'           => (string)($row['lawyer_name'] ?? ''),
        'cancelled_by_role'=> (string)($row['cancelled_by_role'] ?? ''),
        'cancelled_by_name'=> (string)($row['cancelled_by_name'] ?? ''),
        'cancelled_at'     => (string)($row['cancelled_at'] ?? ''),
      ] + $data;
    }
    $st->close();
  }
} else {
  foreach (['representation','concerns','outcome','reason'] as $k) {
    $data[$k] = clean_multiline($data[$k] ?? '');
  }
}

/* ---------- filename ---------- */
$fname = sprintf('Appointment-%s-%s.pdf', slug($data['client'] ?: 'Appointment'), $data['date'] ?: date('Y-m-d'));

/* ---------- PDF class ---------- */
class NettutsPDF extends FPDF {
  public array $palette;
  public array $colW = [120,70];
  public int $lh=7; public int $pad=2;

  function __construct($p,$u,$s,array $pal){ parent::__construct($p,$u,$s); $this->palette=$pal; }

  function Header(){
    [$bg,$line,$primary] = $this->palette;
    [$pr,$pg,$pb]=hexrgb($primary);
    // Top bar
    $this->SetFillColor($pr,$pg,$pb);
    $this->Rect(0,0,210,22,'F');
    // Title
    $this->SetXY(10,6);
    $this->SetTextColor(241,239,236);
    $this->SetFont('Arial','B',14);
    $this->Cell(0,8,enc('Banico Law Office - Appointment Summary'),0,1,'L');
    // (Removed the thin divider line here)
    $this->SetY(26); // compact spacing beneath header
  }

  function Footer(){
    [$lr,$lg,$lb]=hexrgb($this->palette[1]);
    $this->SetY(-15);
    $this->SetDrawColor($lr,$lg,$lb);
    $this->Line(10,$this->GetY(),200,$this->GetY());
    $this->Ln(2);
    $this->SetFont('Arial','',8);
    $this->SetTextColor(122,128,134);
    $this->Cell(0,5,enc('Generated by Admin · '.date('Y-m-d H:i')),0,0,'R');
  }

  // Clean, flat header card
  function heroCard(array $leftLines, string $dateISOorHuman) {
    [$bg,$line,$primary] = $this->palette;
    [$lr,$lg,$lb]=hexrgb($line);
    [$pr,$pg,$pb]=hexrgb($primary);

    $x=10; $y=$this->GetY()+2; $w=190;
    $padX=10; $padY=8;
    $leftW=120; $rightW=$w-2*$padX-$leftW;

    $ts = strtotime($dateISOorHuman);
    $dateLine = $ts ? date('M j, Y', $ts) : $dateISOorHuman;
    $dayLine  = $ts ? date('l', $ts) : '';

    $this->SetFont('Arial','',10);
    $lineH = 5;
    $leftNeeded = $padY*2 + 5 + (count($leftLines)? (7 + max(0,count($leftLines)-1)*$lineH) : 0);
    $rightNeeded= $padY*2 + 5 + 6 + ($dayLine!==''?5:0);
    $h = max(26, $leftNeeded, $rightNeeded);

    // Card border
    $this->SetDrawColor($lr,$lg,$lb);
    $this->SetLineWidth(0.2);
    $this->SetFillColor(255,255,255);
    $this->Rect($x, $y, $w, $h, 'DF');

    // Left block
    $this->SetXY($x+$padX, $y+$padY-2);
    $this->SetFont('Arial','B',8); $this->SetTextColor(84,90,97);
    $this->Cell($leftW, 4, enc('Client'), 0, 2, 'L');

    if (!empty($leftLines)) {
      $this->SetFont('Arial','B',11); $this->SetTextColor(3,3,3);
      $this->Cell($leftW, 6, enc($leftLines[0]), 0, 2, 'L');
      $this->SetFont('Arial','',10);
      for ($i=1;$i<count($leftLines);$i++){
        $this->Cell($leftW, $lineH, enc($leftLines[$i]), 0, 2, 'L');
      }
    }

    // Right block
    $rightX = $x + $w - $padX - $rightW;
    $this->SetXY($rightX, $y+$padY-2);
    $this->SetFont('Arial','B',8); $this->SetTextColor(84,90,97);
    $this->Cell($rightW, 4, enc('Date'), 0, 2, 'L');

    $this->SetFont('Arial','B',12); $this->SetTextColor($pr,$pg,$pb);
    $this->Cell($rightW, 6.5, enc($dateLine), 0, 2, 'L');

    if ($dayLine !== '') {
      $this->SetFont('Arial','',9); $this->SetTextColor(90,90,90);
      $this->Cell($rightW, 4.5, enc($dayLine), 0, 2, 'L');
    }

    $this->SetY($y+$h+6);
  }

  function tableHeader($c1,$c2){
    [$pr,$pg,$pb]=hexrgb($this->palette[2]);
    $this->SetFillColor($pr,$pg,$pb);
    $this->SetTextColor(241,239,236);
    $this->SetFont('Arial','B',10);
    $this->Cell(120,8,enc($c1),1,0,'L',true);
    $this->Cell(70,8,enc($c2),1,1,'C',true);
  }

  function NbLines($w,$txt){
    $cw=&$this->CurrentFont['cw']; if($w==0)$w=$this->w-$this->rMargin-$this->x;
    $wmax=($w-2*$this->cMargin)*1000/$this->FontSize; $s=str_replace("\r",'',$txt); $nb=strlen($s);
    if($nb>0 && $s[$nb-1]=="\n")$nb--; $sep=-1;$i=0;$j=0;$l=0;$nl=1;
    while($i<$nb){
      $c=$s[$i];
      if($c=="\n"){ $i++;$sep=-1;$j=$i;$l=0;$nl++;continue; }
      if($c==' ')$sep=$i;
      $l+=$cw[$c]??0;
      if($l>$wmax){ if($sep==-1){ if($i==$j)$i++; } else { $i=$sep+1; } $sep=-1;$j=$i;$l=0;$nl++; }
      else { $i++; }
    }
    return $nl;
  }

  function rowPair(string $left,string $right,bool $alt=false){
    [$zr,$zg,$zb]=hexrgb('#F7F5F2'); // zebra fill
    [$lr,$lg,$lb]=hexrgb($this->palette[1]);
    $this->SetFont('Arial','',10);
    $pad=2; $lh=7;
    $n1=$this->NbLines(120-2*$pad,$left); $n2=$this->NbLines(70-2*$pad,$right);
    $h=$lh*max($n1,$n2);

    $this->SetDrawColor($lr,$lg,$lb);
    $this->SetLineWidth(0.2);
    $this->SetFillColor($alt?$zr:255,$alt?$zg:255,$alt?$zb:255);
    $x=$this->GetX(); $y=$this->GetY();

    $this->Rect($x,$y,120,$h,'DF');
    $this->SetXY($x+$pad,$y+$pad-0.5); $this->SetTextColor(3,3,3);
    $this->MultiCell(120-2*$pad,$lh,$left,0,'L');

    $this->SetXY($x+120,$y);
    $this->Rect($x+120,$y,70,$h,'DF');
    $this->SetXY($x+120+$pad,$y+$pad-0.5);
    $this->MultiCell(70-2*$pad,$lh,$right,0,'L');

    $this->SetXY($x,$y+$h);
  }
}

/* ---------- build ---------- */
$pdf = new NettutsPDF('P','mm','A4', [$PAL_BG,$PAL_LINE,$PAL_PRIMARY,$PAL_TEXT]);
$pdf->SetMargins(10,26,10);
$pdf->AddPage();
$pdf->SetAutoPageBreak(true,18);

/* Header card */
$clientLines = array_values(array_filter([ t($data['client']), $data['email']?t($data['email']):null, $data['cell']?t($data['cell']):null ]));
$humanDate   = $data['date'] ?: date('Y-m-d');
$pdf->heroCard($clientLines, $humanDate);

/* Table */
$pdf->tableHeader('Item Description','Value');
$rows = [
  ['Appointment ID', (string)($data['id']??'')],
  ['Time Slot', (string)($data['time']??'')],
  ['Handling Lawyer', (string)($data['lawyer']??'')],
  ['Status', (string)($data['status']??'')],
];
if (($data['representation']??'')!=='') $rows[] = ['Representation', enc($data['representation'])];
if (($data['concerns']??'')!=='')       $rows[] = ['Concerns',       enc($data['concerns'])];

$st = strtolower((string)($data['status']??''));
if ($st==='completed' && (($data['outcome']??'')!=='')) { $rows[]=['Outcome', enc($data['outcome'])]; }
if ($st==='cancelled'){
  if (($data['reason']??'')!=='') { $rows[]=['Reason', enc($data['reason'])]; }
  $meta = build_cancel_meta($data['cancelled_by_role'] ?? '', $data['cancelled_by_name'] ?? '', $data['cancelled_at'] ?? '');
  $rows[] = ['Cancellation', enc($meta)];
}
if (($data['created']??'')!==''){
  $dt=strtotime($data['created']); $rows[]=['Record Created', enc($dt?date('M j, Y g:i a',$dt):$data['created'])];
}

/* Render rows */
$alt=false; foreach($rows as [$l,$r]){ $pdf->rowPair(enc($l), ($r===''?'-':$r), $alt); $alt=!$alt; }

/* Footer note */
$pdf->Ln(6);
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(80,80,80);
$pdf->MultiCell(0,5,enc("Thank you for booking with Banico Law Office. For questions about this appointment or to request changes, please contact us.\nIf you need immediate assistance, call our office or email: "));
[$pr,$pg,$pb]=hexrgb($PAL_PRIMARY);
$pdf->SetTextColor($pr,$pg,$pb);
$pdf->SetFont('Arial','U',9);
$pdf->Cell(0,5,enc('office@banicolaw.example'),0,1,'L');

$pdf->Output('D', $fname); exit;
