<?php
// generate_employee_pdf.php — centered avatar ONLY (no title/border) + crisp tables
declare(strict_types=1);

error_reporting(E_ALL);
ini_set('display_errors', '1');

session_start();
require_once __DIR__ . '/connection.php';
require_once __DIR__ . '/fpdf186/fpdf.php';
define('FPDF_FONTPATH', __DIR__ . '/fpdf186/font/');

if (!isset($_SESSION['employee_id'])) { http_response_code(403); exit('Not authorized'); }

/* ---------- helpers ---------- */
function p(string $k): string { return isset($_POST[$k]) ? trim((string)$_POST[$k]) : ''; }
function enc($s): string {
  if ($s === null || $s === '') return '-';
  $s = (string)$s;
  $x = @iconv('UTF-8','ISO-8859-1//TRANSLIT//IGNORE',$s);
  if ($x === false || $x === '') $x = utf8_decode($s);
  return preg_replace('/[^\x20-\x7E\xA0-\xFF]/', '', $x) ?: '-';
}
function slug(string $s): string { return preg_replace('/[^a-z0-9]+/i','-', trim($s)) ?: 'employee'; }

/** Avatar handling (data URI / URL / local) → [path|null, isTemp] */
function avatar_to_file(?string $src): array {
  $src = trim((string)$src);
  if ($src === '') return [null, false];

  if (strpos($src, 'data:image/') === 0) {
    if (!preg_match('#^data:(image/(png|jpe?g|gif|webp));base64,#i', $src, $m)) return [null, false];
    $ext  = strtolower($m[2]) === 'jpeg' ? 'jpg' : strtolower($m[2]);
    $bin  = base64_decode(substr($src, strpos($src, ',') + 1), true);
    if ($bin === false) return [null, false];
    $tmp  = sys_get_temp_dir().'/emp_avatar_'.uniqid('', true).'.'.$ext;
    if (file_put_contents($tmp, $bin) === false) return [null, false];
    return [$tmp, true];
  }

  if (preg_match('#^https?://#i', $src)) {
    $ctx = stream_context_create(['http'=>['timeout'=>6,'follow_location'=>1],'https'=>['timeout'=>6]]);
    $bin = @file_get_contents($src, false, $ctx);
    if ($bin === false) return [null, false];
    $ext = pathinfo(parse_url($src, PHP_URL_PATH) ?? '', PATHINFO_EXTENSION) ?: 'jpg';
    $tmp = sys_get_temp_dir().'/emp_avatar_'.uniqid('', true).'.'.$ext;
    if (file_put_contents($tmp, $bin) === false) return [null, false];
    return [$tmp, true];
  }

  if (file_exists($src)) return [$src, false];
  $alt = __DIR__ . '/' . ltrim($src, '/');
  return file_exists($alt) ? [$alt, false] : [null, false];
}

/* ---------- collect posted fields ---------- */
$emp = [
  'avatar'        => p('avatar'),

  'fullname'      => p('fullname') ?: p('name'),
  'address'       => p('address'),
  'dob'           => p('dob'),
  'pob'           => p('pob'),
  'gender'        => p('gender'),
  'civil'         => p('civil'),

  'hire'          => p('hire') ?: p('doh'),
  'position'      => p('position'),
  'expertise'     => p('expertise'),

  'emailPersonal' => p('emailPersonal'),
  'cellPersonal'  => p('cellPersonal') ?: p('cell'),
  'emailOffice'   => p('emailOffice') ?: p('email'),
  'officeNumber'  => p('officeNumber'),
  'mailing'       => p('mailing'),

  'tin'           => p('tin'),
  'sss'           => p('sss'),
  'philhealth'    => p('philhealth'),
  'ibp'           => p('ibp'),

  'college'       => p('college'),
  'collegeYear'   => p('collegeYear'),
  'lawschool'     => p('lawschool'),
  'lawYear'       => p('lawYear'),
  'barDate'       => p('barDate'),

  'ecName'        => p('ecName'),
  'ecRelation'    => p('ecRelation'),
  'ecNumber'      => p('ecNumber'),
];

$prettyHire = '-';
if ($emp['hire'] !== '') {
  $ts = strtotime($emp['hire']);
  if ($ts !== false) $prettyHire = date('F j, Y', $ts);
}

/* ---------- PDF class ---------- */
class PDF extends FPDF {
  public $navy     = [18,52,88];
  public $rowFill  = [248,248,248];
  public $headFill = [232,236,240];

  public $X0 = 18;
  public $W  = 174;

  public $lineH    = 6;
  public $labelMin = 55;
  public $labelMax = 90;

  function Header(){
    $x = $this->X0; $w = $this->W; $h = 18;
    $this->SetFillColor($this->navy[0], $this->navy[1], $this->navy[2]);
    $this->Rect($x, 14, $w, $h, 'F');
    $this->SetTextColor(255,255,255);
    $this->SetFont('Arial','B',18);
    $this->SetXY($x+10, 14+4.6);
    $this->Cell(0, 8, enc('Employee Profile'), 0, 1, 'L');
    $this->Ln(10);
  }

  function Footer(){
    $this->SetY(-18);
    $this->SetDrawColor(210,210,210);
    $this->Line($this->X0, $this->GetY(), $this->X0+$this->W, $this->GetY());
    $this->SetTextColor(100,100,100);
    $this->SetFont('Arial','I',9);
    $this->Cell(0, 8, enc('Generated '.date('Y-m-d H:i')), 0, 0, 'L');
    $this->Cell(0, 8, enc('© '.date('Y').' Banico Law Office'), 0, 0, 'R');
  }

  function NbLines($w, $txt){
    $cw = $this->CurrentFont['cw'];
    if($w==0) $w = $this->w - $this->rMargin - $this->x;
    $wmax = ($w - 2*$this->cMargin) * 1000 / $this->FontSize;
    $s = str_replace("\r", '', (string)$txt);
    $nb = strlen($s);
    if ($nb>0 && $s[$nb-1] == "\n") $nb--;
    $sep = -1; $i=0; $j=0; $l=0; $nl=1;
    while($i<$nb){
      $c=$s[$i];
      if($c=="\n"){ $i++; $sep=-1; $j=$i; $l=0; $nl++; continue; }
      if($c==' ') $sep=$i;
      $l += $cw[$c] ?? 0;
      if($l > $wmax){
        if($sep==-1){ if($i==$j) $i++; }
        else { $i=$sep+1; }
        $sep=-1; $j=$i; $l=0; $nl++;
      } else { $i++; }
    }
    return $nl;
  }

  function Need($h){
    if ($this->GetY()+$h > ($this->h - 22)) $this->AddPage();
  }

  /** HERO AVATAR: no title, no border — just a centered image with spacing */
  function HeroAvatar(?string $avatarPath, int $avatarSize = 60, int $vPad = 6){
    if (!$avatarPath) { $this->Ln(4); return; }
    $h = $avatarSize + 2*$vPad;
    $this->Need($h);

    $x = $this->X0; $w = $this->W; $y = $this->GetY();
    $imgW = $avatarSize; $imgH = $avatarSize;
    $cx   = $x + ($w - $imgW) / 2;
    $cy   = $y + $vPad;

    $this->Image($avatarPath, $cx, $cy, $imgW, $imgH);
    $this->SetY($y + $h);
  }

  function TableSection($title, array $rows){
    if (!$rows) return;
    $this->SetFillColor($this->headFill[0],$this->headFill[1],$this->headFill[2]);
    $this->SetDrawColor(120,130,140);
    $this->SetLineWidth(0.2);
    $this->SetFont('Arial','B',11);
    $this->Cell($this->W, 8, enc($title), 1, 1, 'L', true);

    $this->SetFont('Arial','B',10);
    $max = 0;
    foreach($rows as $r){ $tw = $this->GetStringWidth(enc($r[0])); if ($tw > $max) $max = $tw; }
    $labelW = min(max($this->labelMin, $max + 8), $this->labelMax);
    $valW   = $this->W - $labelW;

    $fill = false;
    foreach($rows as $r){
      $label = enc($r[0]); $value = enc($r[1]);

      $this->SetFont('Arial','B',10);
      $n1 = $this->NbLines($labelW-6, $label);
      $this->SetFont('Arial','',11);
      $n2 = $this->NbLines($valW-6, $value);
      $n  = max($n1, $n2);
      $h  = max(8, $n * $this->lineH + 2.5);

      $this->Need($h);

      $x = $this->X0; $y = $this->GetY();
      if ($fill){ $this->SetFillColor($this->rowFill[0],$this->rowFill[1],$this->rowFill[2]); $this->Rect($x, $y, $this->W, $h, 'F'); }
      $this->SetDrawColor(180,180,180);
      $this->Rect($x, $y, $labelW, $h);
      $this->Rect($x+$labelW, $y, $valW, $h);

      $this->SetXY($x+3, $y+($h - $n1*$this->lineH)/2);
      $this->SetFont('Arial','B',10);
      $this->MultiCell($labelW-6, $this->lineH, $label, 0, 'L');

      $this->SetXY($x+$labelW+3, $y+($h - $n2*$this->lineH)/2);
      $this->SetFont('Arial','',11);
      $this->MultiCell($valW-6, $this->lineH, $value, 0, 'L');

      $this->SetY($y+$h);
      $fill = !$fill;
    }
    $this->Ln(2);
  }
}

/* ---------- Build PDF ---------- */
$pdf = new PDF('P','mm','A4');
$pdf->AliasNbPages();
$pdf->SetMargins(18,15,18);
$pdf->AddPage();

/* Avatar file if any */
$tmpFiles = [];
[$avatarPath, $isTemp] = avatar_to_file($emp['avatar']);
if ($avatarPath && $isTemp) $tmpFiles[] = $avatarPath;

/* JUST THE PICTURE (centered). No table, no "Employee" label. */
$pdf->HeroAvatar($avatarPath, 60, 6);

/* Bordered, aligned sections */
$pdf->TableSection('Personal Information', [
  ['Full name',              $emp['fullname']],
  ['Address',                $emp['address']],
  ['Date of Birth',          $emp['dob']],
  ['Place of Birth',         $emp['pob']],
  ['Gender',                 $emp['gender']],
  ['Civil Status',           $emp['civil']],
]);

$pdf->TableSection('Employee Information', [
  ['Date of Hire',           $prettyHire],
  ['Position',               $emp['position']],
  ['Area of Expertise',      $emp['expertise']],
]);

$pdf->TableSection('Contact Information', [
  ['Personal Email',         $emp['emailPersonal']],
  ['Personal Mobile',        $emp['cellPersonal']],
  ['Office Email',           $emp['emailOffice']],
  ['Office Number',          $emp['officeNumber']],
  ['Mailing Address',        $emp['mailing']],
]);

$pdf->TableSection('Other Information', [
  ['TIN Number',             $emp['tin']],
  ['SSS Number',             $emp['sss']],
  ['PhilHealth Number',      $emp['philhealth']],
  ['IBP Number',             $emp['ibp']],
]);

$pdf->TableSection('Education Credentials', [
  ['College / University',    $emp['college']],
  ['Year Graduated (College)',$emp['collegeYear']],
  ['Law School',              $emp['lawschool']],
  ['Year Graduated (Law)',    $emp['lawYear']],
  ['Bar Admission Date',      $emp['barDate']],
]);

$pdf->TableSection('Emergency Contact', [
  ['Name',                    $emp['ecName']],
  ['Relationship',            $emp['ecRelation']],
  ['Emergency Contact Number',$emp['ecNumber']],
]);

/* Output */
$base = 'employee_'.slug($emp['fullname']);
$pdf->Output('D', $base . '.pdf');

/* cleanup */
foreach ($tmpFiles as $f) { @unlink($f); }
exit;
