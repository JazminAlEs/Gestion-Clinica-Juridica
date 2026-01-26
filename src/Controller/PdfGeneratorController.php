<?php

namespace App\Controller;

use App\Entity\GeneratedReport;
use App\Entity\LegalCase;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PdfGeneratorController extends AbstractController
{
    private string $reportsDirectory;

    public function __construct(string $projectDir)
    {
        $this->reportsDirectory = $projectDir . 'var/reports';

        if (!is_dir($this->reportsDirectory)) {
            mkdir($this->reportsDirectory, 0755, true);
        }
    }

    #[Route('/admin/legal-case/{id}/generate-pdf', name: 'admin_legal_case_generate_pdf')]
    public function generatePdf(int $id, EntityManagerInterface $em): Response
    {
        $legalCase = $em->getRepository(LegalCase::class)->find($id);

        if (!$legalCase) {
            throw $this->createNotFoundException('Caso no encontrado');
        }

        // Configurar Dompdf
        $options = new Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new dompdf($options);

        // Renderizar plantilla HTML
        $html = $this->renderView('pdf/legal_case_report.html.twig', [
            'case' => $legalCase,
        ]);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // Generar nombre del archivo
        $filename = sprintf('informe_caso_%d_%s.pdf',
            $legalCase->getId(),
            date('Y-m-d')
        );

        $pdfOutput = $dompdf->output();

        $filepath = $this->reportsDirectory . '/' . $filename;
        file_put_contents($filepath, $pdfOutput);

        $report = new GeneratedReport();
        $report->setTitle(sprintf('Informe: %s', $legalCase->getTitle()));
        $report->setFilename($filename);
        $report->setReportType('legal_case');
        $report->setLegalCase($legalCase);
        $report->setFileSize(filesize($filepath));

        $user = $this->getUser();
        if ($user && method_exists($user, 'getUserIdentifier')) {
            $report->setCreatedBy($user->getUserIdentifier());
        }

        $em->persist($report);
        $em->flush();

        $this->addFlash('success', 'Informe generado y guardado correctamente');

        return new Response(
            $pdfOutput,
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]
        );
    }

    #[Route('/admin/reports/download/{id}', name: 'admin_report_download')]
    public function downloadReport(int $id, EntityManagerInterface $em): Response
    {
        $report = $em->getRepository(GeneratedReport::class)->find($id);

        if (!$report) {
            throw $this->createNotFoundException('Informe no encontrado');
        }

        $filepath = $this->reportsDirectory . '/' . $report->getFilename();

        if (!file_exists($filepath)) {
            throw $this->createNotFoundException('El archivo del informe no existe');
        }

        $pdfContent = file_get_contents($filepath);

        return new Response(
            $pdfContent,
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $report->getFilename()),
            ]
        );
    }
}