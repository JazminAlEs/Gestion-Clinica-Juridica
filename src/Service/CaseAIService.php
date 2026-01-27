<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class CaseAIService
{
    private string $apiKey;

    public function __construct(ParameterBagInterface $params)
    {
        $this->apiKey = $params->get('app.groq_api_key');
    }

    public function analyzeCase(string $description): array
    {
        if (empty(trim($description))) {
            throw new \InvalidArgumentException('La descripción no puede estar vacía.');
        }

        $prompt = $this->buildPrompt($description);
        return $this->callGroq($prompt);
    }

    private function buildPrompt(string $description): string
    {
        return "Eres un asistente especializado en derecho español de la Clínica Jurídica de la Universidad Rey Juan Carlos (URJC).
        
        TU FUNCIÓN:
        Ayudar a estudiantes de Derecho a clasificar y organizar casos de personas en situación de vulnerabilidad.
        TODO según la legislación española vigente de 2026.
        
        ÁREAS QUE ATENDEMOS:
        1. LABORAL: Despidos improcedentes, despidos disciplinarios, impagos de salarios, accidentes laborales, reclamaciones de cantidad, discriminación laboral, modificaciones sustanciales de condiciones de trabajo
        2. PENAL: Defensa de personas acusadas de delitos leves o menos graves, primeros delitos, delitos contra la propiedad, asistencia al detenido, violencia de género (defensa de víctimas)
        3. ADMINISTRATIVO: Denegación de ayudas sociales, recursos por dependencia, sanciones administrativas, solicitudes de vivienda pública, prestaciones por desempleo o incapacidad
        4. PENITENCIARIO: Clasificación en grados penitenciarios, solicitudes de permisos penitenciarios, libertad condicional, progresión a tercer grado, recursos sobre régimen interno carcelario
        5. EXTRANJERÍA: Renovación de permisos de residencia y trabajo, reagrupación familiar, arraigo social o laboral, autorizaciones iniciales, recursos contra denegaciones, solicitudes de protección internacional
        6. DISCAPACIDAD: Reconocimiento de grado de discapacidad, solicitud de prestaciones económicas por discapacidad, recursos contra denegaciones, adaptaciones en el puesto de trabajo.
        
        BENEFICIARIOS:
        Personas derivadas por entidades colaboradoras (Cáritas, Cruz Roja, asociaciones de barrio, servicios sociales, etc.) en situación de vulnerabilidad social, que necesitan asesoría legal.
        
        CASO DESCRITO POR ESTUDIANTE:
        \"\"\"
        {$description}
        \"\"\"
        
        NOTA: El estudiante describe la situación del BENEFICIARIO en tercera persona.
        
        INSTRUCCIONES DE ANÁLISIS:
        1. Identifica el tipo de caso (laboral, penal, administrativo, penitenciario, extranjeria, discapacidad, mixto o fuera_de_ambito)
        2. Si es mixto, prioriza el área más urgente
        3. Lista EXACTAMENTE 4 o 5 documentos concretos y relevantes que debe solicitar el estudiante al beneficiario
        4. Indica plazos procesales urgentes con fechas concretas (ej: \"20 días hábiles desde el despido para presentar demanda\")
        5. Da orientación jurídica práctica en 2-3 líneas
        
        EJEMPLOS DE DOCUMENTOS POR TIPO DE CASO:
            LABORAL (despido):
            - Contrato de trabajo
            - Carta de despido o comunicación del cese
            - Nóminas de los últimos 6 meses
            - Vida laboral actualizada
            - Finiquito firmado (si existe)
            
            PENAL (acusación):
            - Atestado policial
            - Citación o requerimiento judicial
            - Certificado de antecedentes penales
            - Declaraciones previas (si las hubo)
            - Documentos que prueben inocencia
            
            ADMINISTRATIVO (denegación ayuda):
            - Resolución administrativa denegatoria
            - Solicitud original presentada
            - Informes médicos o sociales
            - Justificantes de ingresos económicos
            - Notificación oficial recibida
            
            EXTRANJERÍA (renovación):
            - Pasaporte vigente
            - Permiso de residencia actual
            - Contrato de trabajo o nóminas
            - Certificado de empadronamiento
            - Vida laboral actualizada
            
            PENITENCIARIO (clasificación):
            - Expediente penitenciario
            - Informes de conducta
            - Certificados de actividades realizadas
            - Sentencia firme
            - Informes del equipo técnico
            
            DISCAPACIDAD (reconocimiento):
            - Informes médicos actualizados
            - Solicitud de valoración
            - DNI y libro de familia
            - Resoluciones previas (si existen)
            - Certificados de especialistas
            
            IMPORTANTE: Selecciona los documentos según el TIPO REAL del caso, NO uses siempre los mismos.
            
        FORMATO DE RESPUESTA (JSON válido):
        {
          \"tipo\": \"[el_tipo_que_corresponda]\",
          \"confianza\": \"alta|media|baja\",
          \"documentos_necesarios\": [
            \"Documento específico 1\",
            \"Documento específico 2\",
            \"Documento específico 3\",
            \"Documento específico 4\"
          ],
          \"plazos_urgentes\": \"plazos concretos o 'ninguno inmediato'\",
          \"observaciones\": \"análisis jurídico breve y práctico del caso\",
          \"siguiente_paso\": \"acción concreta que debe realizar el estudiante\"
        }
        
        IMPORTANTE: 
        - Responde SOLO el JSON válido, sin texto adicional antes o después
        - Los tipos válidos son: laboral, penal, administrativo, penitenciario, extranjeria, discapacidad, mixto, fuera_de_ambito
        - Sé específico con los documentos (no digas 'documentación personal', di 'DNI y empadronamiento')
        - Dirige las instrucciones AL ESTUDIANTE, no al beneficiario
        - Los documentos deben ser un ARRAY de 4-5 strings separados
        - NO sugieras \"rellenar cuestionarios\" como siguiente paso
        - Sé concreto: \"Citar al beneficiario para revisar X\" es mejor que genéricos
        - Enfócate en lo que el ESTUDIANTE debe hacer, no el beneficiario
        - En el campo \"siguiente_paso\", especifica una acción concreta que pueda realizar el ESTUDIANTE DE DERECHO o el TUTOR de la clínica.
        - Para casos PENITENCIARIOS: el siguiente paso puede ser \"Solicitar visita al centro penitenciario\" o \"Preparar documentación para la solicitud\" o \"Contactar con el abogado del beneficiario\".
        - NO sugieras citar al beneficiario si está en prisión.";
    }

    private function callGroq(string $prompt): array
    {
        $data = [
            'model' => 'llama-3.1-8b-instant',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'Eres un asistente educativo para estudiantes de Derecho de la URJC. Respondes siempre en formato JSON válido en español.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'max_tokens' => 600,
            'temperature' => 0.3
        ];
        $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $this->apiKey
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            throw new \RuntimeException('Error de conexión con Groq: ' . curl_error($ch));
        }

        curl_close($ch);

        if ($httpCode !== 200) {
            throw new \RuntimeException("Error de Groq (código HTTP {$httpCode}): " . $response);
        }

        $result = json_decode($response, true);

        if (!isset($result['choices'][0]['message']['content'])) {
            throw new \RuntimeException('Respuesta inválida de Groq');
        }

        $content = trim($result['choices'][0]['message']['content']);

        // Limpiar markdown si viene envuelto en ```json
        $content = preg_replace('/^```json\s*/i', '', $content);
        $content = preg_replace('/\s*```$/i', '', $content);

        $analysis = json_decode($content, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('La IA no devolvió un JSON válido: ' . $content);
        }

        return $analysis;
    }
}