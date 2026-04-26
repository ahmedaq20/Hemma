<?php

namespace App\Services\Imports;

use RuntimeException;
use SimpleXMLElement;
use ZipArchive;

class XlsxReader
{
    /**
     * @return array{headers: array<int, string>, rows: array<int, array<int, string|null>>}
     */
    public function read(string $path, int $maxRows = 5000): array
    {
        $zip = new ZipArchive();

        if ($zip->open($path) !== true) {
            throw new RuntimeException('تعذر فتح ملف Excel.');
        }

        $sharedStrings = $this->sharedStrings($zip);
        $sheetPath = $this->firstSheetPath($zip);
        $sheetXml = $zip->getFromName($sheetPath);
        $zip->close();

        if ($sheetXml === false) {
            throw new RuntimeException('تعذر قراءة الورقة الأولى من ملف Excel.');
        }

        $xml = simplexml_load_string($sheetXml);
        if (! $xml instanceof SimpleXMLElement) {
            throw new RuntimeException('صيغة ملف Excel غير صالحة.');
        }

        $rows = [];
        $highestColumn = 0;

        foreach ($xml->sheetData->row as $rowNode) {
            $row = [];

            foreach ($rowNode->c as $cell) {
                $ref = (string) $cell['r'];
                $index = $this->columnIndex($ref);
                $highestColumn = max($highestColumn, $index);
                $row[$index] = $this->cellValue($cell, $sharedStrings);
            }

            if ($row !== []) {
                for ($i = 0; $i <= $highestColumn; $i++) {
                    $row[$i] = $row[$i] ?? null;
                }

                ksort($row);
                $rows[] = array_values($row);
            }

            if (count($rows) >= $maxRows + 1) {
                break;
            }
        }

        $headers = array_map(
            fn ($value) => trim((string) $value),
            array_shift($rows) ?? []
        );

        $rows = array_values(array_filter($rows, fn (array $row) => collect($row)->filter(fn ($value) => filled($value))->isNotEmpty()));

        return [
            'headers' => $headers,
            'rows' => $rows,
        ];
    }

    /**
     * @return array<int, string>
     */
    private function sharedStrings(ZipArchive $zip): array
    {
        $xml = $zip->getFromName('xl/sharedStrings.xml');
        if ($xml === false) {
            return [];
        }

        $strings = simplexml_load_string($xml);
        if (! $strings instanceof SimpleXMLElement) {
            return [];
        }

        $values = [];
        foreach ($strings->si as $string) {
            if (isset($string->t)) {
                $values[] = (string) $string->t;

                continue;
            }

            $text = '';
            foreach ($string->r as $run) {
                $text .= (string) $run->t;
            }
            $values[] = $text;
        }

        return $values;
    }

    private function firstSheetPath(ZipArchive $zip): string
    {
        $workbook = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbook === false || $rels === false) {
            return 'xl/worksheets/sheet1.xml';
        }

        $workbookXml = simplexml_load_string($workbook);
        $relsXml = simplexml_load_string($rels);

        if (! $workbookXml instanceof SimpleXMLElement || ! $relsXml instanceof SimpleXMLElement) {
            return 'xl/worksheets/sheet1.xml';
        }

        $workbookXml->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/officeDocument/2006/relationships');
        $sheet = $workbookXml->sheets->sheet[0] ?? null;
        $relationshipId = $sheet ? (string) $sheet->attributes('r', true)['id'] : null;

        if (! $relationshipId) {
            return 'xl/worksheets/sheet1.xml';
        }

        foreach ($relsXml->Relationship as $relationship) {
            if ((string) $relationship['Id'] === $relationshipId) {
                $target = (string) $relationship['Target'];

                return str_starts_with($target, 'worksheets/')
                    ? 'xl/'.$target
                    : 'xl/worksheets/sheet1.xml';
            }
        }

        return 'xl/worksheets/sheet1.xml';
    }

    private function cellValue(SimpleXMLElement $cell, array $sharedStrings): ?string
    {
        $type = (string) $cell['t'];

        if ($type === 's') {
            $index = (int) $cell->v;

            return $sharedStrings[$index] ?? null;
        }

        if ($type === 'inlineStr') {
            return trim((string) ($cell->is->t ?? ''));
        }

        $value = isset($cell->v) ? (string) $cell->v : null;

        return $value === '' ? null : $value;
    }

    private function columnIndex(string $cellReference): int
    {
        preg_match('/^([A-Z]+)/i', $cellReference, $matches);
        $letters = strtoupper($matches[1] ?? 'A');
        $index = 0;

        foreach (str_split($letters) as $letter) {
            $index = ($index * 26) + (ord($letter) - 64);
        }

        return $index - 1;
    }
}
