<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Template Import');

// 1. HEADER KOLOM
$headers = ['Nama Mahasiswa', 'NPM', 'Email', 'Kelompok', 'Batch'];
$sheet->fromArray($headers, NULL, 'A1');

// 2. STYLING HEADER (Warna Biru FMIPA + Font Putih)
$styleHeader = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['rgb' => '007BFF']
    ],
    'borders' => [
        'allBorders' => ['borderStyle' => Border::BORDER_THIN]
    ],
];
$sheet->getStyle('A1:E1')->applyFromArray($styleHeader);

// 3. CONTOH DATA (Biar Panitia gak bingung)
$exampleData = [
    ['Angel Lie Rahardian', '2404112601', 'zulfa@uniga.ac.id', '1', '1'],
    ['Yuda Hanifan Sabil', '2404112602', 'yuda@uniga.ac.id', '2', '2']
];
$sheet->fromArray($exampleData, NULL, 'A2');

// 4. AUTO SIZE KOLOM
foreach (range('A', 'E') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// 5. PROSES DOWNLOAD
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Template_Import_Mahasiswa_SITA.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;