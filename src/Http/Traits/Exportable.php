<?php

declare(strict_types=1);

namespace App\Http\Traits;

use Dompdf\Dompdf;
use Dompdf\Options;
use Exception;

/**
 * Trait Exportable
 * 
 * Proporciona funcionalidades de exportación CSV y PDF para controladores
 */
trait Exportable
{
    /**
     * Exporta datos a CSV
     *
     * @param array $data Datos a exportar
     * @param array $headers Headers del CSV
     * @param string $filename Nombre del archivo
     * @return void
     */
    protected function exportToCsv(array $data, array $headers = [], string $filename = 'export.csv'): void
    {
        $filename = $filename ?: 'export_' . date('Y-m-d_H-i-s') . '.csv';
        
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: no-cache, must-revalidate');
        header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
        
        $output = fopen('php://output', 'w');
        
        // Agregar BOM para UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Escribir headers si se proporcionan
        if (!empty($headers)) {
            fputcsv($output, $headers);
        }
        
        // Escribir datos
        foreach ($data as $row) {
            if (is_array($row)) {
                fputcsv($output, $row);
            } else {
                fputcsv($output, [$row]);
            }
        }
        
        fclose($output);
        exit;
    }

    /**
     * Exporta datos a PDF usando DOMPDF
     *
     * @param string $html HTML a convertir a PDF
     * @param string $filename Nombre del archivo
     * @param array $options Opciones de DOMPDF
     * @return void
     */
    protected function exportToPdf(string $html, string $filename = 'export.pdf', array $options = []): void
    {
        try {
            $filename = $filename ?: 'export_' . date('Y-m-d_H-i-s') . '.pdf';
            
            // Configurar opciones de DOMPDF
            $dompdfOptions = new Options();
            $dompdfOptions->set('defaultFont', 'Arial');
            $dompdfOptions->set('isHtml5ParserEnabled', true);
            $dompdfOptions->set('isPhpEnabled', true);
            $dompdfOptions->set('isRemoteEnabled', true);
            $dompdfOptions->set('defaultPaperSize', $options['paperSize'] ?? 'A4');
            $dompdfOptions->set('defaultPaperOrientation', $options['orientation'] ?? 'portrait');
            
            $dompdf = new Dompdf($dompdfOptions);
            $dompdf->loadHtml($html);
            $dompdf->setPaper($options['paperSize'] ?? 'A4', $options['orientation'] ?? 'portrait');
            $dompdf->render();
            
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Cache-Control: no-cache, must-revalidate');
            header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
            
            echo $dompdf->output();
            exit;
        } catch (Exception $e) {
            $this->jsonError('Error al generar PDF: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Genera HTML para PDF con datos tabulares
     *
     * @param array $data Datos a mostrar
     * @param array $headers Headers de la tabla
     * @param string $title Título del documento
     * @param array $options Opciones adicionales
     * @return string
     */
    protected function generatePdfHtml(array $data, array $headers = [], string $title = 'Reporte', array $options = []): string
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . htmlspecialchars($title) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { color: #333; text-align: center; margin-bottom: 30px; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
                .summary { margin-bottom: 20px; padding: 10px; background-color: #f8f9fa; border-left: 4px solid #007bff; }
            </style>
        </head>
        <body>
            <h1>' . htmlspecialchars($title) . '</h1>
            <div class="summary">
                <strong>Fecha de generación:</strong> ' . date('d/m/Y H:i:s') . '<br>
                <strong>Total de registros:</strong> ' . count($data) . '
            </div>';

                if (!empty($data)) {
                    $html .= '<table>
                        <thead>
                            <tr>';
                    
                    foreach ($headers as $header) {
                        $html .= '<th>' . htmlspecialchars($header) . '</th>';
                    }
                    
                    $html .= '</tr>
                        </thead>
                        <tbody>';
                    
                    foreach ($data as $row) {
                        $html .= '<tr>';
                        foreach ($row as $cell) {
                            $html .= '<td>' . htmlspecialchars($cell) . '</td>';
                        }
                        $html .= '</tr>';
                    }
                    
                    $html .= '</tbody>
                    </table>';
                } else {
                    $html .= '<p>No hay datos para mostrar.</p>';
                }

                $html .= '
            <div class="footer">
                Generado el ' . date('d/m/Y H:i:s') . ' por ' . ($options['generatedBy'] ?? 'Sistema') . '
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Genera HTML para PDF con datos de auditoría
     *
     * @param array $auditLogs Logs de auditoría
     * @param string $title Título del documento
     * @return string
     */
    protected function generateAuditPdfHtml(array $auditLogs, string $title = 'Reporte de Auditoría'): string
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>' . htmlspecialchars($title) . '</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h1 { color: #333; text-align: center; margin-bottom: 30px; }
                .audit-entry { margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
                .audit-header { background-color: #f8f9fa; padding: 10px; margin-bottom: 10px; border-radius: 3px; }
                .audit-details { margin-left: 20px; }
                .audit-data { background-color: #f9f9f9; padding: 10px; margin: 5px 0; border-radius: 3px; font-family: monospace; font-size: 12px; }
                .footer { margin-top: 30px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <h1>' . htmlspecialchars($title) . '</h1>';

                foreach ($auditLogs as $log) {
                    $html .= '<div class="audit-entry">
                        <div class="audit-header">
                            <strong>ID:</strong> ' . $log['id'] . ' | 
                            <strong>Usuario:</strong> ' . htmlspecialchars($log['usuario'] ?? 'Sistema') . ' | 
                            <strong>Acción:</strong> ' . htmlspecialchars($log['accion']) . ' | 
                            <strong>Fecha:</strong> ' . $log['created_at'] . '
                        </div>
                        <div class="audit-details">
                            <p><strong>Tabla:</strong> ' . htmlspecialchars($log['tabla']) . '</p>
                            <p><strong>Registro ID:</strong> ' . $log['registro_id'] . '</p>
                            <p><strong>IP:</strong> ' . htmlspecialchars($log['ip_address']) . '</p>
                            <p><strong>User Agent:</strong> ' . htmlspecialchars($log['user_agent']) . '</p>';
                    
                    if (!empty($log['datos_anteriores'])) {
                        $html .= '<p><strong>Datos Anteriores:</strong></p>
                            <div class="audit-data">' . htmlspecialchars(json_encode($log['datos_anteriores'], JSON_PRETTY_PRINT)) . '</div>';
                    }
                    
                    if (!empty($log['datos_nuevos'])) {
                        $html .= '<p><strong>Datos Nuevos:</strong></p>
                            <div class="audit-data">' . htmlspecialchars(json_encode($log['datos_nuevos'], JSON_PRETTY_PRINT)) . '</div>';
                    }
                    
                    $html .= '</div>
                    </div>';
                }

                $html .= '
            <div class="footer">
                Generado el ' . date('d/m/Y H:i:s') . ' por Sistema de Auditoría
            </div>
        </body>
        </html>';

        return $html;
    }
}
