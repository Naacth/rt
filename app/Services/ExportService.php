<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use ZipArchive;

class ExportService
{
    public function downloadCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);
            foreach ($rows as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Generate a genuine OOXML .xlsx spreadsheet using ZipArchive without external dependencies.
     */
    public function downloadXlsx(string $filename, string $sheetTitle, array $headers, array $rows): Response
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tempFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        $safeSheet = htmlspecialchars(mb_substr($sheetTitle, 0, 31), ENT_XML1);

        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
</Types>');

        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>');

        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
  <Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>
</Relationships>');

        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="'.$safeSheet.'" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>');

        $zip->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="2">
    <font><sz val="11"/><name val="Calibri"/></font>
    <font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="3">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF198754"/></patternFill></fill>
  </fills>
  <borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="2">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>
  </cellXfs>
</styleSheet>');

        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'."\n";
        $sheetXml .= '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';

        $allRows = array_merge([$headers], $rows);
        foreach ($allRows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $sheetXml .= '<row r="'.$rowNum.'">';
            foreach (array_values($row) as $cIdx => $val) {
                $colRef = $this->colLetter($cIdx).$rowNum;
                $styleAttr = $rIdx === 0 ? ' s="1"' : '';
                if ($rIdx > 0 && (is_int($val) || is_float($val))) {
                    $sheetXml .= '<c r="'.$colRef.'"'.$styleAttr.'><v>'.$val.'</v></c>';
                } else {
                    $escaped = htmlspecialchars((string) $val, ENT_XML1);
                    $sheetXml .= '<c r="'.$colRef.'" t="inlineStr"'.$styleAttr.'><is><t>'.$escaped.'</t></is></c>';
                }
            }
            $sheetXml .= '</row>';
        }

        $sheetXml .= '</sheetData></worksheet>';
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);
        $zip->close();

        $content = file_get_contents($tempFile);
        @unlink($tempFile);

        return response($content, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * Generate a clean, valid PDF 1.4 tabular report in pure PHP (no external package required).
     */
    public function downloadPdf(
        string $filename,
        string $title,
        string $subtitle,
        array $headers,
        array $rows,
        array $summaryLines = []
    ): Response {
        $pdfBytes = $this->buildSimplePdf($title, $subtitle, $headers, $rows, $summaryLines);

        return response($pdfBytes, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    protected function colLetter(int $index): string
    {
        $letter = '';
        while ($index >= 0) {
            $letter = chr(($index % 26) + 65).$letter;
            $index = intdiv($index, 26) - 1;
        }

        return $letter;
    }

    protected function buildSimplePdf(
        string $title,
        string $subtitle,
        array $headers,
        array $rows,
        array $summaryLines
    ): string {
        $pages = [];
        $currentLines = [];

        $addLine = function (string $text, bool $bold = false, int $size = 9) use (&$currentLines, &$pages) {
            if (count($currentLines) >= 48) {
                $pages[] = $currentLines;
                $currentLines = [];
            }
            $currentLines[] = ['text' => $text, 'bold' => $bold, 'size' => $size];
        };

        $addLine($title, true, 14);
        $addLine($subtitle, false, 9);
        $addLine(str_repeat('-', 95), false, 8);

        foreach ($summaryLines as $line) {
            $addLine($line, true, 9);
        }

        if ($summaryLines !== []) {
            $addLine(str_repeat('-', 95), false, 8);
        }

        $colCount = max(1, count($headers));
        $colWidth = max(10, intdiv(92, $colCount));
        $formatRow = function (array $cells) use ($colWidth): string {
            $parts = [];
            foreach ($cells as $cell) {
                $str = preg_replace('/[^\x20-\x7E]/', ' ', (string) $cell);
                $parts[] = str_pad(mb_substr($str, 0, $colWidth - 1), $colWidth);
            }

            return implode(' ', $parts);
        };

        $addLine($formatRow($headers), true, 8);
        $addLine(str_repeat('=', 95), false, 8);

        foreach ($rows as $row) {
            $addLine($formatRow($row), false, 8);
        }

        if ($currentLines !== []) {
            $pages[] = $currentLines;
        }

        $objects = [];
        $pageObjectIds = [];
        $fontRegularId = 3;
        $fontBoldId = 4;
        $nextId = 5;

        foreach ($pages as $pageLines) {
            $stream = "BT\n";
            $y = 800;
            foreach ($pageLines as $item) {
                $fontRef = $item['bold'] ? '/F2' : '/F1';
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $item['text']);
                $stream .= sprintf("%s %d Tf 1 0 0 1 36 %d Tm (%s) Tj\n", $fontRef, $item['size'], $y, $escaped);
                $y -= ($item['size'] + 5);
            }
            $stream .= "ET";

            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjectIds[] = $pageId;

            $objects[$contentId] = "<< /Length ".strlen($stream)." >>\nstream\n".$stream."\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontRegularId} 0 R /F2 {$fontBoldId} 0 R >> >> /Contents {$contentId} 0 R >>";
        }

        $kids = implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjectIds));
        $objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[2] = "<< /Type /Pages /Kids [ {$kids} ] /Count ".count($pageObjectIds).' >>';
        $objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>';
        $objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Courier-Bold >>';
        ksort($objects);

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($objects) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= "trailer\n<< /Size ".(count($objects) + 1)." /Root 1 0 R >>\nstartxref\n{$xrefPos}\n%%EOF";

        return $pdf;
    }
}

