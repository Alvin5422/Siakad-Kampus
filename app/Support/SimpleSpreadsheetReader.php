<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use SimpleXMLElement;

class SimpleSpreadsheetReader
{
    public static function read(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());

        return match ($extension) {
            'csv', 'txt' => self::readCsv($file->getRealPath()),
            'xlsx' => self::readXlsx($file->getRealPath()),
            default => throw new RuntimeException('Format file tidak didukung. Gunakan CSV atau XLSX.'),
        };
    }

    private static function readCsv(string $path): array
    {
        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        $headers = null;
        $rows = [];

        while (($row = fgetcsv($handle)) !== false) {
            if ($headers === null) {
                $headers = self::normalizeHeaders($row);
                continue;
            }

            if (self::isEmptyRow($row)) {
                continue;
            }

            $rows[] = self::combineRow($headers, $row);
        }

        fclose($handle);

        return $rows;
    }

    private static function readXlsx(string $path): array
    {
        $entries = self::readZipEntries($path);

        if (! isset($entries['xl/worksheets/sheet1.xml'])) {
            throw new RuntimeException('Worksheet utama pada file XLSX tidak ditemukan.');
        }

        $sharedStrings = [];

        if (isset($entries['xl/sharedStrings.xml'])) {
            $sharedXml = simplexml_load_string($entries['xl/sharedStrings.xml']);

            if ($sharedXml instanceof SimpleXMLElement) {
                foreach ($sharedXml->si as $stringItem) {
                    $value = '';

                    if (isset($stringItem->t)) {
                        $value = (string) $stringItem->t;
                    } else {
                        foreach ($stringItem->r as $run) {
                            $value .= (string) $run->t;
                        }
                    }

                    $sharedStrings[] = $value;
                }
            }
        }

        $worksheetXml = simplexml_load_string($entries['xl/worksheets/sheet1.xml']);

        if (! $worksheetXml instanceof SimpleXMLElement) {
            throw new RuntimeException('Worksheet XLSX tidak dapat diproses.');
        }

        $worksheetXml->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        $rows = [];
        $headers = null;

        foreach ($worksheetXml->xpath('//main:sheetData/main:row') as $row) {
            $cells = [];

            foreach ($row->c as $cell) {
                $columnIndex = self::columnIndexFromReference((string) $cell['r']);
                $value = self::xlsxCellValue($cell, $sharedStrings);
                $cells[$columnIndex] = $value;
            }

            if ($cells === []) {
                continue;
            }

            ksort($cells);
            $orderedRow = array_values($cells);

            if ($headers === null) {
                $headers = self::normalizeHeaders($orderedRow);
                continue;
            }

            if (self::isEmptyRow($orderedRow)) {
                continue;
            }

            $rows[] = self::combineRow($headers, $orderedRow);
        }

        return $rows;
    }

    private static function normalizeHeaders(array $headers): array
    {
        return array_map(function ($header) {
            $header = strtolower(trim((string) $header));
            $header = preg_replace('/\s+/', '_', $header);

            return $header;
        }, $headers);
    }

    private static function combineRow(array $headers, array $row): array
    {
        $data = [];

        foreach ($headers as $index => $header) {
            $data[$header] = isset($row[$index]) ? trim((string) $row[$index]) : null;
        }

        return $data;
    }

    private static function isEmptyRow(array $row): bool
    {
        foreach ($row as $value) {
            if (trim((string) $value) !== '') {
                return false;
            }
        }

        return true;
    }

    private static function xlsxCellValue(SimpleXMLElement $cell, array $sharedStrings): string
    {
        $type = (string) $cell['t'];
        $value = (string) $cell->v;

        return match ($type) {
            's' => $sharedStrings[(int) $value] ?? '',
            'inlineStr' => (string) $cell->is->t,
            default => $value,
        };
    }

    private static function columnIndexFromReference(string $reference): int
    {
        $column = preg_replace('/\d+/', '', $reference);
        $index = 0;

        foreach (str_split($column) as $char) {
            $index = ($index * 26) + (ord($char) - 64);
        }

        return max($index - 1, 0);
    }

    private static function readZipEntries(string $path): array
    {
        $contents = file_get_contents($path);

        if ($contents === false) {
            throw new RuntimeException('File XLSX tidak dapat dibaca.');
        }

        $entries = [];
        $length = strlen($contents);
        $offset = 0;

        while ($offset < $length) {
            $signature = unpack('V', substr($contents, $offset, 4))[1] ?? null;

            if ($signature !== 0x04034b50) {
                break;
            }

            $header = unpack(
                'vversion/vflags/vcompression/vmodTime/vmodDate/Vcrc/Vcompressed/Vuncompressed/vnameLength/vextraLength',
                substr($contents, $offset + 4, 26)
            );

            $nameStart = $offset + 30;
            $name = substr($contents, $nameStart, $header['nameLength']);
            $extraStart = $nameStart + $header['nameLength'];
            $dataStart = $extraStart + $header['extraLength'];
            $data = substr($contents, $dataStart, $header['compressed']);

            $entries[$name] = match ($header['compression']) {
                0 => $data,
                8 => gzinflate($data),
                default => throw new RuntimeException('Compression method XLSX tidak didukung.'),
            };

            $offset = $dataStart + $header['compressed'];
        }

        return $entries;
    }
}
