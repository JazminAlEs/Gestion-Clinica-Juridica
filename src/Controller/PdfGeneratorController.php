<?php

namespace App\Controller;

use App\Entity\LegalCase;
use Doctrine\ORM\EntityManagerInterface;
use Dompdf\Dompdf;
use Dompdf\Options;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PdfGeneratorController extends AbstractController
{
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

        // Devolver el PDF como respuesta
        return new Response(
            $dompdf->output(),
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => sprintf('attachment; filename="%s"', $filename),
            ]
        );
    }
}