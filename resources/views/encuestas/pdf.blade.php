<!DOCTYPE html>
<html lang="es">
<head>
    <title>Encuesta de Satisfacción - {{ $encuesta->maestro->nombre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            margin: 2cm;
            padding: 0;
        }
        h1, h2, h3 {
            color: #2d3748;
            margin-top: 0;
            margin-bottom: 15px;
        }
        h1 {
            font-size: 24px;
            text-align: center;
        }
        h2 {
            font-size: 18px;
            margin-top: 25px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        .question-section {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid #eee;
        }
        .question-section:last-of-type {
            border-bottom: none;
            margin-bottom: 0;
        }
        .question-label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        .answer {
            margin-left: 0;
            margin-top: 5px;
            padding: 10px;
            background-color: #fcfcfc;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        p {
            margin: 0 0 10px 0;
        }
        /* Para controlar los saltos de página de manera más uniforme */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Encuesta de Satisfacción del Curso</h1>
    </div>

    <div class="question-section">
        <h2>Información del Alumno y Maestro</h2>
        <p><span class="question-label">Nombre del Alumno:</span> {{ $encuesta->user->name }}</p>
        <p><span class="question-label">Maestro:</span> {{ $encuesta->maestro->nombre }}</p>
        <p><span class="question-label">Nivel de español:</span> {{ $encuesta->nivel_espanol }}</p>
    </div>

    <div class="question-section">
        <h2>Respuestas de la Encuesta</h2>
        <p><span class="question-label">2. ¿Cómo se llama tu profesor/a?:</span> {{ $encuesta->maestro->nombre }}</p>
    </div>

    <div class="question-section">
        <p><span class="question-label">3. ¿Las clases fueron dinámicas y comunicativas?:</span> {{ $encuesta->clases_dinamicas_calificacion }}</p>
    </div>

    <div class="question-section">
        <p><span class="question-label">4. Claridad y preparación del profesor:</span> {{ $encuesta->claridad_profesor_calificacion }}</p>
    </div>

    <div class="question-section">
        <p><span class="question-label">5. Servicios, aulas y equipamiento:</span> {{ $encuesta->servicios_calificacion }}</p>
    </div>

    <div class="question-section">
        <p><span class="question-label">6. Atención administrativa:</span> {{ $encuesta->atencion_administrativa_calificacion }}</p>
    </div>
    
    <div class="question-section">
        <p><span class="question-label">7. Actividades culturales/sociales:</span> {{ $encuesta->actividades_calificacion }}</p>
    </div>
    
    <div class="page-break"></div>

    <div class="question-section">
        <p><span class="question-label">8. ¿Qué te gustó más del curso?:</span></p>
        <div class="answer">{{ $encuesta->gusto_mas }}</div>
    </div>
    
    <div class="question-section">
        <p><span class="question-label">9. ¿Qué mejorarías?:</span></p>
        <div class="answer">{{ $encuesta->mejorarias }}</div>
    </div>
    
    <div class="question-section">
        <p><span class="question-label">10. ¿Recomendarías nuestra escuela? ¿Por qué?:</span></p>
        <div class="answer">{{ $encuesta->recomendarias }}</div>
    </div>
</body>
</html>