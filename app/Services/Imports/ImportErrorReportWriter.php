<?php

namespace App\Services\Imports;

use Illuminate\Support\Facades\Storage;
use SimpleXMLElement;
use ZipArchive;

class ImportErrorReportWriter
{
    /**
     * @param array<int, array<string, mixed>> $rows
     */
    public function write(array $rows, string $fileName): ?string
    {
        if ($rows === []) {
            return null;
        }

        $relativePath = 'imports/people/errors/'.$fileName;
        $absolutePath = Storage::disk('local')->path($relativePath);

        if (! is_dir(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($absolutePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return null;
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->relationships());
        $zip->addFromString('xl/workbook.xml', $this->workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRelationships());
        $zip->addFromString('xl/worksheets/sheet1.xml', $this->sheet($rows));
        $zip->close();

        return $relativePath;
    }

    private function contentTypes(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>
</Types>
XML;
    }

    private function relationships(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>
XML;
    }

    private function workbook(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>
    <sheet name="أخطاء الاستيراد" sheetId="1" r:id="rId1"/>
  </sheets>
</workbook>
XML;
    }

    private function workbookRelationships(): string
    {
        return <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>
</Relationships>
XML;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    private function sheet(array $rows): string
    {
        $sheetRows = [
            ['رقم السطر', 'رقم الهوية', 'الحالة', 'المشكلة'],
        ];

        foreach ($rows as $row) {
            $sheetRows[] = [
                $row['row_number'] ?? '',
                $row['id_number'] ?? '',
                $row['status'] ?? '',
                $row['message'] ?? '',
            ];
        }

        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData/></worksheet>');
        $sheetData = $xml->sheetData;

        foreach ($sheetRows as $rowIndex => $rowValues) {
            $rowNode = $sheetData->addChild('row');
            $rowNode->addAttribute('r', (string) ($rowIndex + 1));

            foreach ($rowValues as $columnIndex => $value) {
                $cell = $rowNode->addChild('c');
                $cell->addAttribute('r', $this->cellReference($columnIndex, $rowIndex + 1));
                $cell->addAttribute('t', 'inlineStr');
                $inlineString = $cell->addChild('is');
                $text = $inlineString->addChild('t', htmlspecialchars((string) $value, ENT_XML1 | ENT_COMPAT, 'UTF-8'));
                $text->addAttribute('xml:space', 'preserve', 'http://www.w3.org/XML/1998/namespace');
            }
        }

        return $xml->asXML() ?: '';
    }

    private function cellReference(int $columnIndex, int $rowNumber): string
    {
        $letters = '';
        $column = $columnIndex + 1;

        while ($column > 0) {
            $mod = ($column - 1) % 26;
            $letters = chr(65 + $mod).$letters;
            $column = intdiv($column - $mod, 26);
        }

        return $letters.$rowNumber;
    }
}
