<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Viñetas de paquete (50.8 × 25.4 mm). Única fuente del formato: trackings/labels_pdf.
 */
class LabelPdf
{
    public static function item(int $packageId, ?string $qrCode, ?string $cliente, ?string $vendedor): array
    {
        $qr = !empty($qrCode) ? $qrCode : str_pad(Base62Converter::encode($packageId), 6, '0', STR_PAD_LEFT);

        return [
            'id'       => $packageId,
            'cliente'  => $cliente  ?: '—',
            'vendedor' => $vendedor ?: '—',
            'qr_code'  => $qr,
            'qr_svg'   => self::qrDataUri($qr),
        ];
    }

    /**
     * Parte el texto en líneas de máximo $max letras y $maxLineas líneas (escapado, unido con <br>).
     * Si el contenido no cabe a lo ancho o a lo alto, mPDF achica toda la tabla y con ella el QR.
     */
    public static function lineas(string $texto, int $max, int $maxLineas): string
    {
        $lineas = [];
        $actual = '';
        foreach (preg_split('/\s+/u', trim($texto), -1, PREG_SPLIT_NO_EMPTY) as $palabra) {
            foreach (mb_str_split($palabra, $max) as $trozo) {
                if ($actual === '') {
                    $actual = $trozo;
                } elseif (mb_strlen($actual) + 1 + mb_strlen($trozo) <= $max) {
                    $actual .= ' ' . $trozo;
                } else {
                    $lineas[] = $actual;
                    $actual = $trozo;
                }
            }
        }
        if ($actual !== '') $lineas[] = $actual;

        if (count($lineas) > $maxLineas) {
            $lineas = array_slice($lineas, 0, $maxLineas);
            $lineas[$maxLineas - 1] = mb_substr($lineas[$maxLineas - 1], 0, $max - 1) . '…';
        }

        return implode('<br>', array_map(fn ($l) => esc($l), $lineas));
    }

    /**
     * Cada viñeta lleva su QR incrustado: con muchas, el HTML supera pcre.backtrack_limit (1 MB)
     * y mPDF falla. Se escriben los estilos una vez y luego cada viñeta (marcada con <!--LBL-->) por separado.
     */
    private static function escribirPorPartes(\Mpdf\Mpdf $mpdf, string $html): void
    {
        $iniStyle = strpos($html, '<style>');
        $finStyle = strpos($html, '</style>');
        if ($iniStyle !== false && $finStyle !== false) {
            $css = substr($html, $iniStyle + 7, $finStyle - $iniStyle - 7);
            $mpdf->WriteHTML($css, \Mpdf\HTMLParserMode::HEADER_CSS);
        }

        $partes = explode('<!--LBL-->', $html);
        array_shift($partes); // cabecera del documento: ya se usó su CSS

        foreach ($partes as $i => $parte) {
            if ($i === array_key_last($partes)) {
                $parte = str_replace(['</body>', '</html>'], '', $parte);
            }
            $mpdf->WriteHTML($parte, \Mpdf\HTMLParserMode::HTML_BODY);
        }
    }

    public static function response(ResponseInterface $response, array $paquetes, $titleId, string $filename): ResponseInterface
    {
        $html = view('trackings/labels_pdf', [
            'tracking' => (object) ['id' => $titleId],
            'paquetes' => $paquetes,
        ]);

        if (ob_get_length()) ob_clean();

        $mpdf = new \Mpdf\Mpdf([
            'mode'          => 'utf-8',
            'format'        => [50.8, 25.4],
            'tempDir'       => WRITEPATH . 'temp',
            'margin_left'   => 2,
            'margin_right'  => 2,
            'margin_top'    => 1.5,
            'margin_bottom' => 1.5,
        ]);
        self::escribirPorPartes($mpdf, $html);

        // En celular el PDF se descarga y el visor abre el archivo ya existente si el nombre se repite;
        // un nombre por generación obliga a abrir siempre la versión nueva.
        $filename = preg_replace('/\.pdf$/i', '', $filename) . '_' . date('Ymd-His') . '.pdf';

        return $response
            ->setStatusCode(200)
            ->setContentType('application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->setHeader('Pragma', 'no-cache')
            ->setHeader('Expires', '0')
            ->setBody($mpdf->Output($filename, 'S'));
    }

    private static function qrDataUri(string $code): string
    {
        $svg = self::qrSvg($code);
        return $svg === '' ? '' : 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /** QR en SVG; mismo dibujo en viñetas PDF y en pantalla (ruta /qr/{código}). */
    public static function qrSvg(string $code): string
    {
        try {
            // TCPDF elige la máscara del QR con rand(); sembrar con el código hace que el mismo
            // paquete siempre dé la misma figura. Se restaura la aleatoriedad justo después.
            mt_srand(crc32($code));
            $data = (new \TCPDF2DBarcode($code, 'QRCODE,H'))->getBarcodeArray();
            mt_srand();
            if (empty($data['bcode'])) return '';

            $rows = $data['num_rows'];
            $cols = $data['num_cols'];
            $cell = round(80 / max($rows, $cols), 4);
            $w    = round($cols * $cell, 2);
            $h    = round($rows * $cell, 2);

            $rects = '';
            foreach ($data['bcode'] as $r => $row) {
                foreach ($row as $c => $v) {
                    if ($v) {
                        $rects .= '<rect x="' . round($c * $cell, 2) . '" y="' . round($r * $cell, 2)
                            . '" width="' . $cell . '" height="' . $cell . '"/>';
                    }
                }
            }

            return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $w . '" height="' . $h . '"'
                 . ' viewBox="0 0 ' . $w . ' ' . $h . '">'
                 . '<rect width="100%" height="100%" fill="white"/>'
                 . '<g fill="black">' . $rects . '</g></svg>';
        } catch (\Throwable $e) {
            return '';
        }
    }
}
