<?php
require('fpdf186/fpdf.php');
include "connection.php";
session_start();

if (!isset($_SESSION['employee_id'])) {
    header("Location: login.php");
    exit;
}

try {
    $sql = "SELECT client_id, first_name, middle_initial, last_name, street, barangay, city, region, zip_code, email, home_office_no, cellphone_no
            FROM clients
            ORDER BY last_name ASC";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception("SQL Error: " . $conn->error);
    $stmt->execute();
    $result = $stmt->get_result();

    $clients_data = [];
    while ($row = $result->fetch_assoc()) {
        $clients_data[] = $row;
    }

    $color_light_bg = [241, 239, 236]; 
    $color_beige = [212, 201, 190];     
    $color_blue = [18, 52, 88];        
    $color_black = [3, 3, 3];          
    $color_white = [255, 255, 255];    

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->SetMargins(8, 8, 8);
    $pdf->AddPage();

    $headerHeight = 45; 
    $headerWidth = $pdf->GetPageWidth(); 
    $splitPoint = $headerWidth * 0.55; 

    $pdf->SetFillColor($color_blue[0], $color_blue[1], $color_blue[2]);
    $pdf->Rect(0, 0, $splitPoint, $headerHeight, 'F'); 

    $pdf->SetFillColor($color_beige[0], $color_beige[1], $color_beige[2]);
    $pdf->Rect($splitPoint, 0, $headerWidth - $splitPoint, $headerHeight, 'F'); 

    $logoPath = 'logo.png'; 
    $pdf->Image($logoPath, 15, 10, 25, 25); 

    $pdf->SetXY(45, 10);
    $pdf->SetFont('Arial', '', 7);
    $pdf->SetTextColor($color_white[0], $color_white[1], $color_white[2]); 
    $pdf->Cell(0, 4, 'From the personal desk of', 0, 1, 'L');

    $pdf->SetX(45);
    $pdf->SetFont('Arial', 'B', 8);
    $pdf->Cell(0, 4, 'Head of Accounts', 0, 1, 'L');

    $pdf->SetX(45);
    $pdf->SetFont('Arial', '', 7);
    $pdf->Cell(0, 4, 'Tatalon Quezon City', 0, 1, 'L');
    $pdf->SetX(45);
    $pdf->Cell(0, 4, 'Shelby, MS 39201', 0, 1, 'L');

    $pdf->SetX(45);
    $pdf->Cell(0, 4, '111-111-1111', 0, 1, 'L');
    $pdf->SetX(45);
    $pdf->Cell(0, 4, 'banico@law.com', 0, 1, 'L');

    $pdf->SetXY($splitPoint + 15, 18); 
    $pdf->SetFont('Arial', 'B', 20);
    $pdf->SetTextColor($color_blue[0], $color_blue[1], $color_blue[2]); 
    $pdf->Cell(0, 10, 'Banico Law Firm', 0, 1, 'L');

    $pdf->SetY($headerHeight + 5);

    $pdf->SetX(8); 
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->SetTextColor($color_black[0], $color_black[1], $color_black[2]);
    $pdf->Cell(0, 8, 'Client List Report', 0, 1, 'L');
    $pdf->Ln(2); 

    $pdf->SetFont('Arial', 'B', 9);
    $pdf->SetFillColor($color_light_bg[0], $color_light_bg[1], $color_light_bg[2]);
    $pdf->SetTextColor($color_black[0], $color_black[1], $color_black[2]);

    $headers = ['Name', 'Address', 'Email', 'Home #', 'Cell #'];
    $widths = [40, 65, 40, 25, 25];

    $totalWidth = array_sum($widths);
    $startX = ($pdf->GetPageWidth() - $totalWidth) / 2;
    $pdf->SetX($startX);

    foreach ($headers as $i => $header) {
        $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', true);
    }
    $pdf->Ln();

    $pdf->SetFont('Arial', '', 6);
    $fill = false;
    foreach ($clients_data as $client) {
        if ($fill) {
            $pdf->SetFillColor($color_light_bg[0], $color_light_bg[1], $color_light_bg[2]);
        } else {
            $pdf->SetFillColor(255, 255, 255);
        }
        $pdf->SetTextColor($color_black[0], $color_black[1], $color_black[2]);

        $pdf->SetX($startX);

        $client_name = $client['first_name'] . ' ' .
                        (!empty($client['middle_initial']) ? $client['middle_initial'] . '. ' : '') .
                        $client['last_name'];

        $address_parts = array_filter([$client['street'], $client['barangay'], $client['city'], $client['region'], $client['zip_code']]);
        $address = implode(', ', $address_parts) ?: 'N/A';

        $row_data = [
            $client_name,
            $address,
            $client['email'] ?? 'N/A',
            $client['home_office_no'] ?? 'N/A',
            $client['cellphone_no'] ?? 'N/A'
        ];

        foreach ($row_data as $i => $text) {
            $pdf->Cell($widths[$i], 8, $text, 1, 0, 'L', true);
        }

        $pdf->Ln();
        $fill = !$fill;

        if ($pdf->GetY() + 10 > $pdf->GetPageHeight() - 15) {
            $pdf->AddPage();

            $pdf->SetFillColor($color_blue[0], $color_blue[1], $color_blue[2]);
            $pdf->Rect(0, 0, $splitPoint, $headerHeight, 'F'); // Dark blue

            $pdf->SetFillColor($color_beige[0], $color_beige[1], $color_beige[2]);
            $pdf->Rect($splitPoint, 0, $headerWidth - $splitPoint, $headerHeight, 'F'); // Beige

            $pdf->Image($logoPath, 15, 10, 25, 25);

            $pdf->SetXY(45, 10);
            $pdf->SetFont('Arial', '', 7);
            $pdf->SetTextColor($color_white[0], $color_white[1], $color_white[2]);
            $pdf->Cell(0, 4, 'From the personal desk of', 0, 1, 'L');

            $pdf->SetX(45);
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->Cell(0, 4, 'Esther R. Diaz, Head of Accounts', 0, 1, 'L');

            $pdf->SetX(45);
            $pdf->SetFont('Arial', '', 7);
            $pdf->Cell(0, 4, '1773 Devils Hill Road', 0, 1, 'L');
            $pdf->SetX(45);
            $pdf->Cell(0, 4, 'Jackson, MS 39201', 0, 1, 'L');

            $pdf->SetX(45);
            $pdf->Cell(0, 4, '601-891-2492', 0, 1, 'L');
            $pdf->SetX(45);
            $pdf->Cell(0, 4, 'EstherRDiaz@law.com', 0, 1, 'L');

            $pdf->SetXY($splitPoint + 15, 18);
            $pdf->SetFont('Arial', 'B', 20);
            $pdf->SetTextColor($color_blue[0], $color_blue[1], $color_blue[2]);
            $pdf->Cell(0, 10, 'B&W Law Associates', 0, 1, 'L');

            $pdf->SetY($headerHeight + 5); 


            $pdf->SetX(8); 
            $pdf->SetFont('Arial', 'B', 16);
            $pdf->SetTextColor($color_black[0], $color_black[1], $color_black[2]);
            $pdf->Cell(0, 8, 'Client List Report (Continued)', 0, 1, 'L');
            $pdf->Ln(2);

            $pdf->SetFont('Arial', 'B', 9);
            $pdf->SetFillColor($color_light_bg[0], $color_light_bg[1], $color_light_bg[2]);
            $pdf->SetTextColor($color_black[0], $color_black[1], $color_black[2]);
            $pdf->SetX($startX);

            foreach ($headers as $i => $header) {
                $pdf->Cell($widths[$i], 8, $header, 1, 0, 'C', true);
            }
            $pdf->Ln();
            $pdf->SetFont('Arial', '', 6);
        }
    }

    $pdf->Output('I', 'Client_List.pdf');
    exit;

} catch (Exception $e) {
    die("Error generating PDF: " . $e->getMessage());
} finally {
    if (isset($stmt)) $stmt->close();
    if (isset($conn)) $conn->close();
}
?>