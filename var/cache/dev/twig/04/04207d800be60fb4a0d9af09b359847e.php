<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* vistasdocente/index.html.twig */
class __TwigTemplate_1e650711975fb00a20e5f361a0a85629 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'stylesheets' => [$this, 'block_stylesheets'],
            'javascripts' => [$this, 'block_javascripts'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistasdocente/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistasdocente/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "vistasdocente/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 2
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "DOCENTES
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 4
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_stylesheets(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "stylesheets"));

        // line 5
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
    <link rel=\"stylesheet\" href=\"";
        // line 6
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/Vistasdocente.css"), "html", null, true);
        yield "\">
    ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 8
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_javascripts(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "javascripts"));

        // line 9
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js\"> </script>
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js\"></script>
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js\"></script>

<script>
// Variable global para guardar el ID de la claseHorario actual
let claseHorarioId = null;
let claseHorarioIds = {};
let selectedCursoId = null;
// OBTENER FECHA ACTUAL
function obtenerFechaActual() {
    const hoy = new Date();
    const dia = String(hoy.getDate()).padStart(2, '0');
    const mes = String(hoy.getMonth() + 1).padStart(2, '0');
    const anio = String(hoy.getFullYear()).slice(-2); // Obtener solo los últimos dos dígitos del año
    return `\${dia}-\${mes}-\${anio}`;
}

// Función para descargar como Excel
function DescargarExcel() { // Obtener el contenido HTML de la tabla
    const tablaHTML = document.querySelector(\"#EstadisticasModal\");
    // Eliminar la fecha de la tabla antes de exportarla
    const fechaElement = document.querySelector('.Fechadehoy');
    const fechaOriginal = fechaElement.textContent;
    fechaElement.textContent = '';
    // Convertir la tabla HTML a un libro de Excel
    const wb = XLSX.utils.table_to_book(tablaHTML);
    fechaElement.textContent = fechaOriginal;
    const fechaActual = obtenerFechaActual();
    XLSX.writeFile(wb, `estadisticas_curso_\${fechaActual}.xlsx`);
}


// Función para descargar como PDF
function DescargarPdf() { // Crear un nuevo documento PDF con jsPDF en orientación horizontal (landscape)
    const {jsPDF} = window.jspdf;
    const doc = new jsPDF('landscape', 'mm', 'a4');
    // A4 horizontal
    // Obtener la fecha actual
    const fechaActual = obtenerFechaActual();
    const tabla = document.querySelector(\"#EstadisticasModal\");
    const margenIzquierdo = 10;
    const margenSuperior = 10;
    html2canvas(tabla, {scale: 1.2}).then((canvas) => {
    const imgData = canvas.toDataURL(\"image/png\");
    const imgWidth = doc
    .internal
    .pageSize
    .width - margenIzquierdo * 2;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    doc.addImage(imgData, \"PNG\", margenIzquierdo, margenSuperior, imgWidth, imgHeight);
    // Guardar el archivo PDF
    doc.save (`estadisticas_curso_\${fechaActual}.pdf`);
    });
}


    function showCursoCursada(cursoId) {
    // 🔹 Cerrar cualquier lista de asistencia abierta
    const listasAbiertas = document.querySelectorAll('#ListaNueva');
    listasAbiertas.forEach(lista => lista.style.display = 'none');

    // No cerramos los selects para no romper la vista
    // cerrarModalAsignatura();

    // Oculta solo contenedores de cursos anteriores si existen
    const tablesToHide = document.querySelectorAll('.curso-tabla, .contenedor_curso_cursada');
    tablesToHide.forEach(table => table.style.display = 'none');

    // Muestra el contenedor del curso específico
    const cursadaContenedor = document.getElementById(`contenedorCursoCursada_\${cursoId}`);
    if (cursadaContenedor) cursadaContenedor.style.display = 'block';

    // Oculta buscador general si existe
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';

    // Muestra botón de volver
    const backButton = document.getElementById('backButton');
    if (backButton) {
        backButton.style.display = 'inline-block';
        backButton.onclick = function () {
            hideCursoCursada(cursoId);
        };
    }
}





function hideCursoCursada(cursoId) {
    // Oculta el contenedor específico
    let cursadaContenedor = document.getElementById(`contenedorCursoCursada_\${cursoId}`);
    if (cursadaContenedor) {
        cursadaContenedor.style.display = 'none';
    }

    // Muestra tabla principal
    let cursoTable = document.getElementById('tablaTecnicaturas');
    if (cursoTable) {
        cursoTable.style.display = '';
    }

    // Restaura buscador
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // Oculta botón de volver
    let backButton = document.getElementById('backButton');
    if (backButton) {
        backButton.style.display = 'none';
    }
}


// FUNCIÓN PARA ABRIR EL MODAL DE ASISTENCIA SEGUN EL CURSO 
  async function showListaNueva(cursoId) {
        selectedCursoId = cursoId;  
        claseHorarioIds[cursoId] = null; 

        try {
            // 🔹 Cerrar cualquier contenedor de \"CursoCursada\" abierto
            const cursoCursadasAbiertas = document.querySelectorAll('.contenedor_curso_cursada');
            cursoCursadasAbiertas.forEach(c => c.style.display = 'none');

            // Mostrar info del curso y cargar horarios
            await mostrarInfoCurso(cursoId); 
            cargarHorariosPorCurso(cursoId);

            // Obtener alumnos
            const response = await fetch(`obtener-alumnos/\${cursoId}`);
            if (!response.ok) throw new Error('Error al obtener alumnos');
            const data = await response.json();

            actualizarDatosCurso(cursoId);

            // Limpiar la tabla de alumnos
            const tbody = document.querySelector('.curso-tabla tbody');
            if (!tbody) {
                console.error('No se encontró el tbody de la tabla de alumnos');
                return;
            }
            tbody.innerHTML = '';

            if (!data.data || data.data.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td colspan=\"6\" style=\"text-align: center; padding: 20px; color: #666;\">
                        No hay alumnos inscritos en este curso
                    </td>
                `;
                tbody.appendChild(row);
            } else {
                data.data.forEach(alumno => {
                    const cursadaId = alumno.cursada_id || alumno.id;

                    const cursadasCurso = cursosData?.[selectedCursoId]?.cursadas || [];
                    const cursada = cursadasCurso.find(c => c.id == cursadaId);

                    let asistencia = cursada?.asistencias?.[0]?.presentismo || 'No marcado';
                    let observacion = cursada?.asistencias?.[0]?.observacion || '';

                    const row = document.createElement('tr');
                    row.classList.add('fila-alumno');
                    row.dataset.id = cursadaId;

                    row.innerHTML = `
                        <td class=\"alumno-nombre\">\${alumno.nombre || \"\"}</td>
                        <td class=\"alumno-apellido\">\${alumno.apellido || \"\"}</td>
                        <td class=\"alumno-dni\">\${alumno.dni || alumno.dniPasaporte || \"\"}</td>
                        <td class=\"alumno-asistencia\">
                            <select class=\"select-asistencia\">
                                <option value=\"No marcado\" \${asistencia === 'No marcado' ? 'selected' : ''}>No marcado</option>
                                <option value=\"Presente\" \${asistencia === 'Presente' ? 'selected' : ''}>Presente</option>
                                <option value=\"Ausente\" \${asistencia === 'Ausente' ? 'selected' : ''}>Ausente</option>
                                <option value=\"Justificada\" \${asistencia === 'Justificada' ? 'selected' : ''}>Justificada</option>
                                <option value=\"Ausente justificado\" \${asistencia === 'Ausente justificado' ? 'selected' : ''}>Ausente justificado</option>
                            </select>
                        </td>
                        <td class=\"alumno-observacion\">
                            <input type=\"text\" class=\"input-observacion\" value=\"\${observacion}\" placeholder=\"Escribir...\" />
                        </td>
                        <td class=\"alumnoeditar\">
                            <button onclick=\"guardarAlumno(\${cursadaId})\" class=\"btn-guardar\">
                                Guardar
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }

            // Actualizar contador
            const totalPresentes = document.querySelector('.total-presentes');
            if (totalPresentes) {
                const totalAlumnos = data.data ? data.data.length : 0;
                totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
            }

            // Mostrar la tabla moderna de alumnos
            const listaNueva = document.getElementById('ListaNueva');
            if (listaNueva) listaNueva.style.display = 'block';

            // Actualizar asistencias si hay horario
            if (claseHorarioIds[cursoId]) {
                await actualizarTablaAsistencias();
            }

            await mostrarInfoCurso(cursoId);
            actualizarFechaAlMostrar();

            console.log('showListaNueva completado exitosamente para curso', cursoId);

        } catch (error) {
            console.error('Error al mostrar la lista nueva:', error);
            alert('Error al cargar la lista de alumnos: ' + error.message);
        }
    }



   function hideListaNueva() { 
        // Ocultar sección de ListaNueva
        const lista = document.getElementById('ListaNueva');
        if (lista) lista.style.display = 'none';

        // Mostrar los selects de filtrado nuevamente
        if (selectTecnicaturas) selectTecnicaturas.style.display = 'block';
        if (selectComisiones) selectComisiones.style.display = 'block';
        if (selectMaterias) selectMaterias.style.display = 'block';

        // Mostrar el contenedor de filtro (si lo usas)
        const contenedorFiltro = document.getElementById('contenedorFiltro');
        if (contenedorFiltro) contenedorFiltro.style.display = 'flex';

        // Ocultar el botón \"Volver\"
        const backButton = document.getElementById('backButton');
        if (backButton) backButton.style.display = 'none';
    }



// FUNCIÓN PARA ACTUALIZAR LOS DATOS DEL CURSO
function actualizarDatosCurso(cursoId) {
    // Buscar los datos del curso en cursosData
    const curso = cursosData[cursoId];
    
    if (!curso) {
        console.error('No se encontraron datos para el curso ID:', cursoId);
        return;
    }

    // Buscar específicamente dentro del contenedor ListaNueva
    const contenedorListaNueva = document.getElementById('ListaNueva');
    
    if (!contenedorListaNueva) {
        console.error('No se encontró el contenedor ListaNueva');
        return;
    }

    // Actualizar el nombre de la asignatura (primer span del primer h2)
    const asignaturaSpan = contenedorListaNueva.querySelector('h2.curso-subtitulo span');
    if (asignaturaSpan) {
        asignaturaSpan.textContent = curso.asignatura || 'Asignatura no disponible';
    }

    // Actualizar año y comisión (spans del h3)
    const comisionSubtitulo = contenedorListaNueva.querySelector('h3.curso-subtitulo');
    if (comisionSubtitulo) {
        const spans = comisionSubtitulo.querySelectorAll('span');
        if (spans.length >= 2) {
            spans[0].textContent = curso.anio || '--';
            spans[1].textContent = curso.comision || '--';
        }
    }

    console.log('Datos del curso actualizados:', {
        id: cursoId,
        asignatura: curso.asignatura,
        anio: curso.anio,
        comision: curso.comision,
        tecnicatura: curso.tecnicatura
    });
}
\t

// Función para actualizar el estado de asistencia
const cursosData = {
    ";
        // line 301
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 301, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
            // line 302
            yield "        ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 302), "html", null, true);
            yield " : {
            id: ";
            // line 303
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 303), "html", null, true);
            yield ",
            asignatura: \"";
            // line 304
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 304), "nombre", [], "any", false, false, false, 304), "js"), "html", null, true);
            yield "\",
            anio: \"";
            // line 305
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 305), "anio", [], "any", false, false, false, 305), "js"), "html", null, true);
            yield "\",
            comision: \"";
            // line 306
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 306), "comision", [], "any", false, false, false, 306), "js"), "html", null, true);
            yield "\",
            tecnicatura: \"";
            // line 307
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 307), "tecnicatura", [], "any", false, false, false, 307), "nombre", [], "any", false, false, false, 307), "js"), "html", null, true);
            yield "\",
            cursadas: [
                ";
            // line 309
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadas", [], "any", false, false, false, 309));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["cursada"]) {
                // line 310
                yield "                    {
                        id: ";
                // line 311
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "id", [], "any", false, false, false, 311), "html", null, true);
                yield ",
                        alumno: {
                            id: ";
                // line 313
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 313), "id", [], "any", false, false, false, 313), "html", null, true);
                yield ",
                            nombre: \"";
                // line 314
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 314), "nombre", [], "any", false, false, false, 314), "js"), "html", null, true);
                yield "\",
                            apellido: \"";
                // line 315
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 315), "apellido", [], "any", false, false, false, 315), "js"), "html", null, true);
                yield "\",
                            dni: \"";
                // line 316
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 316), "dniPasaporte", [], "any", false, false, false, 316), "js"), "html", null, true);
                yield "\"
                        },
                        asistencias: [
                            ";
                // line 319
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "getAsistencias", [], "any", false, false, false, 319));
                $context['loop'] = [
                  'parent' => $context['_parent'],
                  'index0' => 0,
                  'index'  => 1,
                  'first'  => true,
                ];
                if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                    $length = count($context['_seq']);
                    $context['loop']['revindex0'] = $length - 1;
                    $context['loop']['revindex'] = $length;
                    $context['loop']['length'] = $length;
                    $context['loop']['last'] = 1 === $length;
                }
                foreach ($context['_seq'] as $context["_key"] => $context["asistencia"]) {
                    // line 320
                    yield "                                {
                                    id: ";
                    // line 321
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asistencia"], "id", [], "any", false, false, false, 321), "html", null, true);
                    yield ",
                                    fecha: \"";
                    // line 322
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["asistencia"], "claseHorario", [], "any", false, false, false, 322), "fecha", [], "any", false, false, false, 322), "Y-m-d"), "html", null, true);
                    yield "\",
                                    presentismo: \"";
                    // line 323
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["asistencia"], "presentismo", [], "any", false, false, false, 323), "descripcion", [], "any", false, false, false, 323), "js"), "html", null, true);
                    yield "\",
                                    observacion: \"";
                    // line 324
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["asistencia"], "observacion", [], "any", false, false, false, 324), "js"), "html", null, true);
                    yield "\"
                                }
                                ";
                    // line 326
                    if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 326)) {
                        yield ",";
                    }
                    // line 327
                    yield "                            ";
                    ++$context['loop']['index0'];
                    ++$context['loop']['index'];
                    $context['loop']['first'] = false;
                    if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                        --$context['loop']['revindex0'];
                        --$context['loop']['revindex'];
                        $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['asistencia'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 328
                yield "                        ]
                    }
                    ";
                // line 330
                if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 330)) {
                    yield ",";
                }
                // line 331
                yield "                ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['cursada'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 332
            yield "            ]
        }
        ";
            // line 334
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 334)) {
                yield ",";
            }
            // line 335
            yield "    ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 336
        yield "};
\t
\t
    //tabla de porcentajes
\tfunction llenarTablaPorcentaje(cursoId) {
        const curso = cursosData[cursoId];
        if (! curso) {
            console.error('Curso no encontrado');
        return;
        }

        const tbody = document.querySelector('#EstadisticasModal tbody');
        tbody.innerHTML = ''; // Limpia la tabla
        const nombreCurso = curso.asignatura || 'Nombre no disponible';
        const tecnicatura = curso.tecnicatura || '---';
        const anio = curso.anio || '---';
        const comision = curso.comision || '---';

        document.querySelector('.nombre-tecnicatura').textContent = tecnicatura;
        document.querySelector('.anio-comision').textContent = `Año: \${anio}° Comisión: \${comision}`;
        document.querySelector('.nombre-asignatura').textContent = nombreCurso;

        const hoy = new Date();
        const dia = String(hoy.getDate()).padStart(2, '0');
        const mes = String(hoy.getMonth() + 1).padStart(2, '0');
        const anioFecha = hoy.getFullYear();
        const fechaActual = `Fecha: \${dia}/\${mes}/\${anioFecha}`;
        document.querySelector('.Fechadehoy').textContent = fechaActual;

        fetch (`estadisticas/\${cursoId}`)
            .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
            })
            .then(data => {
            if (!data || data.length === 0) 
                return;

            data.forEach(cursada => {
                const total = cursada.estadisticas.total;
                const presentes = cursada.estadisticas.presentes;
                const ausentes = cursada.estadisticas.ausentes;
                const mediaFaltas = cursada.estadisticas.media_faltas;
                const justificadas = cursada.estadisticas.justificadas;

                //Calcula porcentaje de Presente + Justificada, no rompan nada
                const porcentajePresenteJustificada = total > 0 
                    ? ((presentes + justificadas) / total * 100).toFixed(2) 
                    : 0;

                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>\${cursada.nombre}</td>
                    <td>\${cursada.apellido}</td>
                    <td>\${cursada.dni}</td>
                    <td>\${presentes}</td>
                    <td>\${ausentes}</td>
                    <td>\${mediaFaltas}</td>
                    <td>\${justificadas}</td>
                    <td>\${total}</td>
                    <td>\${cursada.estadisticas.porcentaje_presente}%</td>
                    <td>\${cursada.estadisticas.porcentaje_ausente}%</td>
                    <td>\${cursada.estadisticas.porcentaje_justificada}%</td>
                    <td>\${porcentajePresenteJustificada}%</td> 
                `;
                tbody.appendChild(fila);
            });

            })
            .catch(error => {
            console.error('Error al cargar estadísticas:', error);
            });
\t}

\tfunction abrirPorcentaje() {
        const modal = document.getElementById('modalporcentaje');
        const lista = document.getElementById('ListaNueva');
        if (modal) 
            modal.style.display = 'block';

        if (lista) 
            lista.style.display = 'none';

        if (selectedCursoId !== undefined) {
            llenarTablaPorcentaje(selectedCursoId);
        }
\t}

\tfunction cerrarPorcentaje() {
        const modal = document.getElementById('modalporcentaje');
        const lista = document.getElementById('ListaNueva');
        if (modal) 
            modal.style.display = 'none';

        if (lista) 
            lista.style.display = 'block';

\t}
</script>

\t";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 440
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 441
        yield "\t
    <!--TABLA PRINCIPAL Docente \tAsignatura \tComision \tTecnicatura \tAsistencias \tNotas -->

\t<div id=\"body-vistas\">
\t";
        // line 445
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_DOCENTE")) {
            // line 446
            yield "        <h1 id=\"vistas\">
            Panel del Docente — ";
            // line 447
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 447, $this->source); })()), "user", [], "any", false, false, false, 447), "persona", [], "any", false, false, false, 447), "apellido", [], "any", false, false, false, 447), "html", null, true);
            yield ", ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 447, $this->source); })()), "user", [], "any", false, false, false, 447), "persona", [], "any", false, false, false, 447), "nombre", [], "any", false, false, false, 447), "html", null, true);
            yield "
        </h1>
    ";
        } else {
            // line 450
            yield "        <h1 id=\"vistas\">Central Docente/s</h1>
    ";
        }
        // line 452
        yield "       
    <!-- Inicio tabla experimento -->
<!-- TABLA DE TECNICATURAS PARA ACCEDER A COMISIONES -->

    <button id=\"btnVolver\" style=\"display:none;\" onclick=\"volver()\">Volver</button>

    <div class=\"form-selector-tecnicaturas\">
        <div>
            <label for=\"tablaTecnicaturas\">Seleccionar Tecnicatura:</label>
            <select class=\"select-tecnicatura\" id=\"tablaTecnicaturas\">
                <option value=\"\">-- Selecciona una Tecnicatura --</option>
            </select>
        </div>
        
        <div>
            <label for=\"tablaAsignatura\">Seleccionar comision:</label>
            <select class=\"select-asignatura\" id=\"tablaAsignatura\" disabled>
                <option value=\"\">-- Selecciona una comision --</option>
            </select>
        </div>
        
        <div>
            <label for=\"tablaMateria\">Seleccionar Materia:</label>
            <select class=\"select-materia\" id=\"tablaMateria\" disabled>
                <option value=\"\">-- Selecciona una Materia --</option>
            </select>
        </div>

        <div>
            <label for=\"selectModulo\">Seleccionar Módulo:</label>
            <select class=\"select-modulo\" id=\"selectModulo\" disabled>
                <option value=\"\">-- Selecciona un Módulo --</option>
                <option value=\"asistencia\">Asistencia</option>
                <option value=\"notas\">Notas</option>
            </select>
        </div>
    </div>

<script>
    const esDocente = ";
        // line 491
        yield (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_DOCENTE")) ? ("true") : ("false"));
        yield ";
    const docenteIdActual = ";
        // line 492
        yield (((array_key_exists("docente_id", $context) &&  !(null === $context["docente_id"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["docente_id"], "html", null, true)) : ("null"));
        yield ";

    // Cursadas desde Twig
    const cursadas = [
        ";
        // line 496
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursada_docentes"]) || array_key_exists("cursada_docentes", $context) ? $context["cursada_docentes"] : (function () { throw new RuntimeError('Variable "cursada_docentes" does not exist.', 496, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["cd"]) {
            // line 497
            yield "            {
                cursoId: ";
            // line 498
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 498), "id", [], "any", false, false, false, 498), "html", null, true);
            yield ",
                docenteId: ";
            // line 499
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 499), "docente", [], "any", false, false, false, 499), "id", [], "any", false, false, false, 499), "html", null, true);
            yield ",
                docenteNombre: '";
            // line 500
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 500), "docente", [], "any", false, false, false, 500), "persona", [], "any", false, false, false, 500), "nombre", [], "any", false, false, false, 500), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 500), "docente", [], "any", false, false, false, 500), "persona", [], "any", false, false, false, 500), "apellido", [], "any", false, false, false, 500), "html", null, true);
            yield "',
                asignaturaNombre: '";
            // line 501
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 501), "asignatura", [], "any", false, false, false, 501), "nombre", [], "any", false, false, false, 501), "html", null, true);
            yield "',
                anio: '";
            // line 502
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 502), "asignatura", [], "any", false, false, false, 502), "anio", [], "any", false, false, false, 502), "html", null, true);
            yield "',
                comision: '";
            // line 503
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 503), "comision", [], "any", false, false, false, 503), "comision", [], "any", false, false, false, 503), "html", null, true);
            yield "',
                estado: ";
            // line 504
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 504), "comision", [], "any", false, false, false, 504), "estado", [], "any", false, false, false, 504), "html", null, true);
            yield ",
                turno: '";
            // line 505
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 505), "comision", [], "any", false, false, false, 505), "turno", [], "any", false, false, false, 505), "descripcion", [], "any", false, false, false, 505), "html", null, true);
            yield "',
                tecnicaturaId: ";
            // line 506
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 506), "asignatura", [], "any", false, false, false, 506), "tecnicatura", [], "any", false, false, false, 506), "id", [], "any", false, false, false, 506), "html", null, true);
            yield ",
                tecnicaturaNombre: '";
            // line 507
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 507), "asignatura", [], "any", false, false, false, 507), "tecnicatura", [], "any", false, false, false, 507), "nombre", [], "any", false, false, false, 507), "html", null, true);
            yield "',
                cupof: '";
            // line 508
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 508), "cupof", [], "any", false, false, false, 508), "html", null, true);
            yield "'
            }";
            // line 509
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 509)) {
                yield ",";
            }
            // line 510
            yield "        ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cd'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 511
        yield "    ];

    // Filtrar cursadas si es docente
    const cursadasFiltradas = cursadas.filter(cd => {
        if (!esDocente) return true;
        return parseInt(cd.revista.docenteId) === parseInt(docenteIdActual);
    });

    // Selects
    const selectTecnicaturas = document.getElementById('tablaTecnicaturas');
    const selectComisiones = document.getElementById('tablaAsignatura'); // ahora comisiones
    const selectMaterias = document.getElementById('tablaMateria');
    const selectModulo = document.getElementById('selectModulo');

   // 1. Función para limpiar y deshabilitar selects
    function resetSelect(select, placeholder = '-- Selecciona --') {
        select.innerHTML = `<option value=\"\">\${placeholder}</option>`;
        select.disabled = true;
    }

    // 2. Función para cargar Tecnica­turas
    function cargarTecnicaturas() {
        resetSelect(selectTecnicaturas, '-- Selecciona una Tecnicatura --');

        const tecnicaturasUnicas = new Map();
        cursadasFiltradas.forEach(cd => {
            if (!tecnicaturasUnicas.has(cd.tecnicaturaId)) {
                tecnicaturasUnicas.set(cd.tecnicaturaId, cd.tecnicaturaNombre);
            }
        });

        tecnicaturasUnicas.forEach((nombre, id) => {
            const opt = document.createElement('option');
            opt.value = id;
            opt.textContent = nombre;
            selectTecnicaturas.appendChild(opt);
        });

        selectTecnicaturas.disabled = false;
    }

    // 3. Función para cargar Comisiones según Tecnicatura
    function cargarComisiones(tecnicaturaId) {
        resetSelect(selectComisiones, '-- Selecciona una Comisión --');
        resetSelect(selectMaterias, '-- Selecciona una Materia --');
        resetSelect(selectModulo, '-- Selecciona un Módulo --');

        if (!tecnicaturaId) return;

        const comisionesUnicas = new Map();
        cursadasFiltradas
            .filter(cd => cd.tecnicaturaId == tecnicaturaId)
            .forEach(cd => {
                if (!comisionesUnicas.has(cd.comision)) comisionesUnicas.set(cd.comision, cd);
            });

        comisionesUnicas.forEach(cd => {
            const opt = document.createElement('option');
            opt.value = cd.comision;
            opt.textContent = `\${cd.comision} (Turno: \${cd.turno})`;
            selectComisiones.appendChild(opt);
        });

        selectComisiones.disabled = false;
    }

    // 4. Función para cargar Materias según Tecnicatura + Comisión
    function cargarMaterias(tecnicaturaId, comision) {
        resetSelect(selectMaterias, '-- Selecciona una Materia --');
        resetSelect(selectModulo, '-- Selecciona un Módulo --');

        if (!tecnicaturaId || !comision) return;

        const materiasUnicas = new Map();
        cursadasFiltradas
            .filter(cd => cd.tecnicaturaId == tecnicaturaId && cd.comision == comision)
            .forEach(cd => {
                if (!materiasUnicas.has(cd.asignaturaNombre)) materiasUnicas.set(cd.asignaturaNombre, cd);
            });

        materiasUnicas.forEach(cd => {
            const opt = document.createElement('option');
            opt.value = cd.cursoId;
            opt.textContent = cd.asignaturaNombre;
            selectMaterias.appendChild(opt);
        });

        selectMaterias.disabled = false;
    }

    function habilitarModulo(cursoId) {
        // Limpiar y volver a agregar opciones de módulo
        selectModulo.innerHTML = `
            <option value=\"\">-- Selecciona un Módulo --</option>
            <option value=\"asistencia\">Asistencia</option>
            <option value=\"notas\">Notas</option>
        `;
        selectModulo.disabled = !cursoId;
    }

    // 6. Función para ejecutar acción según módulo
    function ejecutarModulo(modulo, cursoId) {
        if (!modulo || !cursoId) return;
        if (modulo === 'asistencia') {
            showListaNueva(cursoId);
        } else if (modulo === 'notas') {
            showCursoCursada(cursoId);
        }
    }

    // EVENTOS
    selectTecnicaturas.addEventListener('change', e => {
        const tecnicaturaId = e.target.value;
        cargarComisiones(tecnicaturaId);
    });

    selectComisiones.addEventListener('change', e => {
        const comision = e.target.value;
        const tecnicaturaId = selectTecnicaturas.value;
        cargarMaterias(tecnicaturaId, comision);
    });

    selectMaterias.addEventListener('change', e => {
        const cursoId = e.target.value;
        habilitarModulo(cursoId);
    });

    selectModulo.addEventListener('change', e => {
        const modulo = e.target.value;
        const cursoId = selectMaterias.value;
        ejecutarModulo(modulo, cursoId);
    });
    // Generar tecnicaturas únicas
    function generarTecnicaturasUnicas() {
        console.log('Generando tecnicaturas con cursadas filtradas:', cursadasFiltradas);
        
        // Verificar si hay cursadas filtradas
        if (cursadasFiltradas.length === 0) {
            console.log('No hay cursadas filtradas para mostrar');
            const tbody = tablaTecnicaturas.querySelector('tbody');
            tbody.innerHTML = '<tr><td colspan=\"3\">No hay tecnicaturas disponibles</td></tr>';
            return;
        }
        
        const tecnicaturasUnicasMap = new Map();
        
        cursadasFiltradas.forEach(cd => {
            const claveUnica = `\${cd.tecnicaturaId}-\${cd.revista.docenteId}`;
            if (!tecnicaturasUnicasMap.has(claveUnica)) {
                tecnicaturasUnicasMap.set(claveUnica, {
                    tecnicaturaId: cd.tecnicaturaId,
                    tecnicaturaNombre: cd.tecnicaturaNombre,
                    docenteId: cd.revista.docenteId,
                    docenteNombre: cd.revista.docenteNombre
                });
            }
        });
        
        console.log('Tecnicaturas únicas:', Array.from(tecnicaturasUnicasMap.values()));
        
        const tbody = tablaTecnicaturas.querySelector('tbody');
        tbody.innerHTML = '';
        
        const tecnicaturasOrdenadas = Array.from(tecnicaturasUnicasMap.values())
            .sort((a, b) => {
                if (a.tecnicaturaNombre < b.tecnicaturaNombre) return -1;
                if (a.tecnicaturaNombre > b.tecnicaturaNombre) return 1;
                return a.docenteNombre.localeCompare(b.docenteNombre);
            });
        
        tecnicaturasOrdenadas.forEach(tec => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>\${tec.docenteNombre}</td>
                <td>\${tec.tecnicaturaNombre}</td>   
                <td>
                    <button onclick=\"seleccionarTecnicatura(\${tec.tecnicaturaId}, \${tec.docenteId})\" class=\"btn-primary\">
                        Ver Asignaturas
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }
    // INICIALIZACIÓN
    document.addEventListener('DOMContentLoaded', cargarTecnicaturas);


   function cerrarModalAsignatura() {
        // Ocultar todas las “tablas” y el buscador
        tablaTecnicaturas.style.display = 'none';
        selectComisiones.style.display = 'none'; // antes tablaAsignatura
        selectMaterias.style.display = 'none';
        contenedorFiltro.style.display = 'none';
        btnVolver.style.display = 'none';

        // Limpiar selects
        selectTecnicaturas.value = '';
        selectComisiones.innerHTML = '<option value=\"\">-- Selecciona una Comisión --</option>';
        selectMaterias.innerHTML = '<option value=\"\">-- Selecciona una Materia --</option>';
        selectModulo.value = '';
        selectModulo.disabled = true;

        // Limpiar filtro de búsqueda
        const inputFiltro = document.getElementById('filtroTecnicatura');
        if (inputFiltro) inputFiltro.value = '';
    }

    // Inicialización al cargar el DOM
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM cargado, iniciando generación de tecnicaturas');
        generarTecnicaturasUnicas();
    });

</script>

<button id=\"btnVolver\" style=\"display:none;\" onclick=\"volver()\">Volver</button>

<script>
const esDocente = ";
        // line 730
        yield (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_DOCENTE")) ? ("true") : ("false"));
        yield ";
const docenteIdActual = ";
        // line 731
        yield (((array_key_exists("docente_id", $context) &&  !(null === $context["docente_id"]))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["docente_id"], "html", null, true)) : ("null"));
        yield ";

// Array de cursadas desde Twig
const cursadas = [
    ";
        // line 735
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursada_docentes"]) || array_key_exists("cursada_docentes", $context) ? $context["cursada_docentes"] : (function () { throw new RuntimeError('Variable "cursada_docentes" does not exist.', 735, $this->source); })()));
        $context['loop'] = [
          'parent' => $context['_parent'],
          'index0' => 0,
          'index'  => 1,
          'first'  => true,
        ];
        if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
            $length = count($context['_seq']);
            $context['loop']['revindex0'] = $length - 1;
            $context['loop']['revindex'] = $length;
            $context['loop']['length'] = $length;
            $context['loop']['last'] = 1 === $length;
        }
        foreach ($context['_seq'] as $context["_key"] => $context["cd"]) {
            // line 736
            yield "        {
            cursoId: ";
            // line 737
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 737), "id", [], "any", false, false, false, 737), "html", null, true);
            yield ",
            docenteId: ";
            // line 738
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 738), "docente", [], "any", false, false, false, 738), "id", [], "any", false, false, false, 738), "html", null, true);
            yield ",
            docenteNombre: '";
            // line 739
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 739), "docente", [], "any", false, false, false, 739), "persona", [], "any", false, false, false, 739), "nombre", [], "any", false, false, false, 739), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "revista", [], "any", false, false, false, 739), "docente", [], "any", false, false, false, 739), "persona", [], "any", false, false, false, 739), "apellido", [], "any", false, false, false, 739), "html", null, true);
            yield "',
            asignaturaNombre: '";
            // line 740
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 740), "asignatura", [], "any", false, false, false, 740), "nombre", [], "any", false, false, false, 740), "html", null, true);
            yield "',
            anio: '";
            // line 741
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 741), "asignatura", [], "any", false, false, false, 741), "anio", [], "any", false, false, false, 741), "html", null, true);
            yield "',
            comision: '";
            // line 742
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 742), "comision", [], "any", false, false, false, 742), "comision", [], "any", false, false, false, 742), "html", null, true);
            yield "',
            estado: ";
            // line 743
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 743), "comision", [], "any", false, false, false, 743), "estado", [], "any", false, false, false, 743), "html", null, true);
            yield ",
            turno: '";
            // line 744
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 744), "comision", [], "any", false, false, false, 744), "turno", [], "any", false, false, false, 744), "descripcion", [], "any", false, false, false, 744), "html", null, true);
            yield "',
            tecnicaturaId: ";
            // line 745
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 745), "asignatura", [], "any", false, false, false, 745), "tecnicatura", [], "any", false, false, false, 745), "id", [], "any", false, false, false, 745), "html", null, true);
            yield ",
            tecnicaturaNombre: '";
            // line 746
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 746), "asignatura", [], "any", false, false, false, 746), "tecnicatura", [], "any", false, false, false, 746), "nombre", [], "any", false, false, false, 746), "html", null, true);
            yield "',
            cupof: '";
            // line 747
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cd"], "curso", [], "any", false, false, false, 747), "cupof", [], "any", false, false, false, 747), "html", null, true);
            yield "'
        }";
            // line 748
            if ( !CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "last", [], "any", false, false, false, 748)) {
                yield ",";
            }
            // line 749
            yield "        ";
            ++$context['loop']['index0'];
            ++$context['loop']['index'];
            $context['loop']['first'] = false;
            if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                --$context['loop']['revindex0'];
                --$context['loop']['revindex'];
                $context['loop']['last'] = 0 === $context['loop']['revindex0'];
            }
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['cd'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 750
        yield "    ];

// DEBUG
console.log('Es docente:', esDocente);
console.log('ID docente actual:', docenteIdActual);
console.log('Cursadas completas:', cursadas);

// Filtrar cursadas si es docente
const cursadasFiltradas = cursadas.filter(cd => {
    if (!esDocente) {
        return true; // Si no es docente, mostrar todas
    }
    // Convertir ambos a número para comparar correctamente
    const resultado = parseInt(cd.revista.docenteId) === parseInt(docenteIdActual);
    console.log(`Comparando: \${cd.revista.docenteId} === \${docenteIdActual} = \${resultado}`);
    return resultado;
});

console.log('Cursadas filtradas:', cursadasFiltradas);

let vistaActual = 'tablaTecnicaturas';
const tablaTecnicaturas = document.getElementById('tablaTecnicaturas');
const tablaAsignatura = document.getElementById('tablaAsignatura');
const tablaDocente = document.getElementById('tablaDocente');
const btnVolver = document.getElementById('btnVolver');
const contenedorFiltro = document.getElementById('contenedorFiltro');
btnVolver.addEventListener('click', () => volver());

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') volver();
});

function mostrarTabla(tabla) {
    // Ocultar todas las “tablas”
    tablaTecnicaturas.style.display = 'none';
    tablaAsignatura.style.display = 'none';
    tablaDocente.style.display = 'none';
    contenedorFiltro.style.display = 'none'; // Ocultar buscador por defecto

    // Mostrar la tabla seleccionada
    tabla.style.display = 'table';
    vistaActual = tabla.id;

    // Mostrar buscador solo para la tabla de tecnicaturas
    if (tabla === tablaTecnicaturas) {
        contenedorFiltro.style.display = 'flex';
    }

    btnVolver.style.display = (tabla === tablaTecnicaturas) ? 'none' : 'inline-block';
}



// Seleccionar tecnicatura
function seleccionarTecnicatura(tecnicaturaId, docenteId) {
    console.log('Seleccionando tecnicatura:', tecnicaturaId, 'docente:', docenteId);
    
    const asignaturasDocente = cursadasFiltradas.filter(cd => 
        cd.tecnicaturaId === tecnicaturaId && cd.revista.docenteId === docenteId
    );

    console.log('Asignaturas del docente:', asignaturasDocente);

    const asignaturasUnicasMap = new Map();
    asignaturasDocente.forEach(cd => {
        if (!asignaturasUnicasMap.has(cd.asignaturaNombre)) {
            asignaturasUnicasMap.set(cd.asignaturaNombre, cd);
        }
    });
    
    const asignaturasUnicas = Array.from(asignaturasUnicasMap.values());
    const tbody = tablaAsignatura.querySelector('tbody');
    tbody.innerHTML = '';
    
    asignaturasUnicas.forEach(cd => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>\${cd.anio}</td>
            <td>\${cd.asignaturaNombre}</td>
            <td>\${cd.comision}</td>
            <td>\${cd.estado == 1 ? 'Activo' : 'Inactivo'}</td>
            <td>\${cd.turno}</td>
            <td>\${cd.cupof}</td>
            <td><button onclick=\"showListaNueva(\${cd.cursoId})\" class=\"btn-primary\">Asistencia</button></td>
            <td><button onclick=\"showCursoCursada(\${cd.cursoId})\" class=\"btn-primary\">Notas</button></td>
        `;
        tbody.appendChild(tr);
    });
    
    mostrarTabla(tablaAsignatura);
}

// Seleccionar asignatura (tabla docente)
function seleccionarAsignatura(cursoId, docenteId) {
    const docentes = cursadasFiltradas.filter(cd => 
        cd.cursoId === cursoId && cd.revista.docenteId === docenteId
    );
    
    const tbody = tablaDocente.querySelector('tbody');
    tbody.innerHTML = '';
    
    docentes.forEach(cd => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            \${!esDocente ? `<td>\${cd.revista.docenteNombre}</td>` : ''}
            <td>\${cd.asignaturaNombre}</td>
            <td>\${cd.cupof}</td>
            <td>\${cd.comision}</td>
            <td>\${cd.tecnicaturaNombre}</td>
            <td><button onclick=\"showListaNueva(\${cd.cursoId})\" class=\"btn-primary\">Asistencia</button></td>
            <td><button onclick=\"showCursoCursada(\${cd.cursoId})\" class=\"btn-primary\">Notas</button></td>
        `;
        tbody.appendChild(tr);
    });
    
    mostrarTabla(tablaDocente);
}

// Función Volver
function volver() {
    if (vistaActual === 'tablaDocente') {
        mostrarTabla(tablaAsignatura);
    } else if (vistaActual === 'tablaAsignatura') {
        mostrarTabla(tablaTecnicaturas);
    }
}
function cerrarModalAsignatura() {
    // Ocultar todas las “tablas” y el buscador
    tablaTecnicaturas.style.display = 'none';
    tablaAsignatura.style.display = 'none';
    tablaDocente.style.display = 'none';
    contenedorFiltro.style.display = 'none';
    btnVolver.style.display = 'none';

    // Limpiar filtro
    document.getElementById('filtroTecnicatura').value = '';
}
// Inicialización
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM cargado, iniciando generación de tecnicaturas');
    generarTecnicaturasUnicas();
});

function normalizarTexto(texto) {
    return texto
        .normalize('NFD')           // Separar caracteres y diacríticos
        .replace(/[\\u0300-\\u036f]/g, '') // Eliminar acentos
        .toLowerCase();
}

const inputFiltro = document.getElementById('filtroTecnicatura');

inputFiltro.addEventListener('input', () => {
    const filtro = normalizarTexto(inputFiltro.value);

    const filas = tablaTecnicaturas.querySelectorAll('tbody tr');
    filas.forEach(fila => {
        const docente = normalizarTexto(fila.children[0].textContent);
        const tecnicatura = normalizarTexto(fila.children[1].textContent);

        if (docente.includes(filtro) || tecnicatura.includes(filtro)) {
            fila.style.display = '';
        } else {
            fila.style.display = 'none';
        }
    });
});

</script>


\t<!-- FIN DE TABLA PRINCIPAL DOCENTES, TECNICATURAS Y COMISION -->



<!--///////////////////////NOTAS///////////////////////////////////// -->



";
        // line 929
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 929, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
            // line 930
            yield "<div id=\"contenedorCursoCursada_";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 930), "html", null, true);
            yield "\" class=\"contenedor_curso_cursada\" style=\"display: none;\">

    <h3 class=\"titulo-curso\">
        ";
            // line 933
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "asignatura", [], "any", false, false, false, 933), "nombre", [], "any", false, false, false, 933), "html", null, true);
            yield " — Comisión: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 933), "comision", [], "any", false, false, false, 933), "html", null, true);
            yield " — Ciclo Lectivo: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 933), "ciclolectivo", [], "any", false, false, false, 933), "html", null, true);
            yield "
    </h3>

    <!-- NAV DE PESTAÑAS -->
    <div class=\"tabs\">
        <!-- Botón regresar a la izquierda -->
        <button class=\"button-regresar\" id=\"backButton\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>

        <!-- Contenedor central con las pestañas -->
        <div class=\"tabs-center\">
            <button class=\"tab-btn\" onclick=\"showTab(event, 'evaluaciones_";
            // line 943
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 943), "html", null, true);
            yield "')\">
                Instancias de evaluación
            </button>
            <button class=\"tab-btn active\" onclick=\"showTab(event, 'notas_";
            // line 946
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 946), "html", null, true);
            yield "')\">
                Notas
            </button>
            <button class=\"tab-btn\" onclick=\"showTab(event, 'detalles_";
            // line 949
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 949), "html", null, true);
            yield "')\">
                Detalle de la cursada
            </button>
        </div>
    </div>


    <!-- CONTENIDO DE LAS PESTAÑAS -->
    <div class=\"tab-content\">

        <!-- PESTAÑA: INSTANCIAS DE EVALUACIÓN -->
        <div id=\"evaluaciones_";
            // line 960
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 960), "html", null, true);
            yield "\" class=\"tab-pane\">
            <div class=\"acciones-filtros\">
                
            <button class=\"btn-nueva-evaluacion\" onclick=\"openModalNuevaEvaluacionA(";
            // line 963
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 963), "html", null, true);
            yield ")\">
                Nueva instancia de evaluación
            </button>

            <div class=\"filtros\">
                <label>Tipo:</label>
                <select onchange=\"filtrarEvaluaciones(this)\">
                    <option value=\"\">Todos los tipos</option>
                    <option value=\"parcial\">Parcial</option>
                    <option value=\"trabajo_practico\">Trabajo práctico</option>
                    <option value=\"recuperatorio\">Recuperatorio</option>
                </select>
            </div>
        </div>



         <table class=\"tabla-estilo\" id=\"tablaEvaluaciones_";
            // line 980
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 980), "html", null, true);
            yield "\">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Cuatrimestre</th>
                        <th>Recuperatorio de</th>
                        <th>Descripción</th> ";
            // line 988
            yield "                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    ";
            // line 992
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(((CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", true, true, false, 992)) ? (Twig\Extension\CoreExtension::default(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 992), [])) : ([])));
            $context['_iterated'] = false;
            foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                // line 993
                yield "                        <tr id=\"evaluacion-row-";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 993), "html", null, true);
                yield "\">
                            <td title=\"";
                // line 994
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "descripcion", [], "any", false, false, false, 994)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "descripcion", [], "any", false, false, false, 994), "html", null, true)) : ("Sin descripción"));
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "tipo", [], "any", false, false, false, 994), "html", null, true);
                yield "</td>
                            <td>";
                // line 995
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 995)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 995), "d/m/Y H:i"), "html", null, true)) : ("Sin fecha"));
                yield "</td>
                            <td>";
                // line 996
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "cuatrimestre", [], "any", false, false, false, 996)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "cuatrimestre", [], "any", false, false, false, 996), "html", null, true)) : ("-"));
                yield "</td>
                            <td>
                                ";
                // line 998
                if (CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "recuperatorio", [], "any", false, false, false, 998)) {
                    // line 999
                    yield "                                    ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "recuperatorio", [], "any", false, false, false, 999), "tipo", [], "any", false, false, false, 999), "html", null, true);
                    yield " - 
                                    ";
                    // line 1000
                    yield ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "recuperatorio", [], "any", false, false, false, 1000), "fecha", [], "any", false, false, false, 1000)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "recuperatorio", [], "any", false, false, false, 1000), "fecha", [], "any", false, false, false, 1000), "d/m/Y"), "html", null, true)) : ("Sin fecha"));
                    yield "
                                ";
                } else {
                    // line 1002
                    yield "                                    -
                                ";
                }
                // line 1004
                yield "                            </td>
                            <td>";
                // line 1005
                yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "descripcion", [], "any", false, false, false, 1005)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "descripcion", [], "any", false, false, false, 1005), "html", null, true)) : ("-"));
                yield "</td> ";
                // line 1006
                yield "                            <td>
                                <!-- Editar -->
                                <button onclick=\"openEditarEvaluacion(";
                // line 1008
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 1008), "html", null, true);
                yield ")\" 
                                        title=\"Editar\" 
                                        style=\"background:none;border:none;cursor:pointer;\">🖉
                                </button>

                                <!-- Eliminar -->
                                <button 
                                    style=\"background:none;border:none;cursor:pointer;color:red;\" 
                                    title=\"Eliminar\"
                                    onclick=\"eliminarEvaluacionAJAX(";
                // line 1017
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 1017), "html", null, true);
                yield ", '";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken(("delete" . CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 1017))), "html", null, true);
                yield "')\"
                                >
                                    🗑
                                </button>
                            </td>
                        </tr>
                    ";
                $context['_iterated'] = true;
            }
            // line 1023
            if (!$context['_iterated']) {
                // line 1024
                yield "                        <tr>
                            <td colspan=\"6\">No hay evaluaciones cargadas</td>
                        </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent'], $context['_iterated']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 1028
            yield "                </tbody>
            </table>
        </div>

        <!-- PESTAÑA: NOTAS -->
        <div id=\"notas_";
            // line 1033
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1033), "html", null, true);
            yield "\" class=\"tab-pane active\">
            <div class=\"acciones-filtros\">
                 <button class=\"button-regresar\" id=\"backButton\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>
                    <div class=\"filtros\">
                        <label for=\"filtroAlumno\" style=\"margin-right: 8px;\">Buscar alumno:</label>
                        <input type=\"text\" id=\"filtroAlumno\" placeholder=\"Nombre o Apellido\" onkeyup=\"filtrarAlumnos(this)\">                        
                    </div>
            </div>

                <table class=\"tabla-estilo\" id=\"tablaNotas_";
            // line 1042
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1042), "html", null, true);
            yield "\">
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            ";
            // line 1046
            if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1046)) > 0)) {
                // line 1047
                yield "                                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1047));
                foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                    // line 1048
                    yield "                                    <th>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "tipo", [], "any", false, false, false, 1048), "html", null, true);
                    yield "<br>";
                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 1048)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 1048), "d/m/Y"), "html", null, true)) : ("Sin fecha"));
                    yield "</th>
                                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 1050
                yield "                            ";
            } else {
                // line 1051
                yield "                                <th>Sin evaluaciones</th>
                            ";
            }
            // line 1053
            yield "                            <th>Estado</th> 
                        </tr>
                    </thead>
                    <tbody>
                        ";
            // line 1057
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadas", [], "any", false, false, false, 1057));
            foreach ($context['_seq'] as $context["_key"] => $context["cursada"]) {
                // line 1058
                yield "                        <tr>
                            <td> ";
                // line 1059
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1059), "persona", [], "any", false, false, false, 1059), "apellido", [], "any", false, false, false, 1059), "html", null, true);
                yield ", ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1059), "persona", [], "any", false, false, false, 1059), "nombre", [], "any", false, false, false, 1059), "html", null, true);
                yield "</td>

                            ";
                // line 1061
                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1061)) > 0)) {
                    // line 1062
                    yield "                                ";
                    $context['_parent'] = $context;
                    $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "evaluacions", [], "any", false, false, false, 1062));
                    foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                        // line 1063
                        yield "                                    ";
                        $context["notaEncontrada"] = null;
                        // line 1064
                        yield "                                    ";
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "notas", [], "any", false, false, false, 1064));
                        foreach ($context['_seq'] as $context["_key"] => $context["nota"]) {
                            // line 1065
                            yield "                                        ";
                            if ((CoreExtension::getAttribute($this->env, $this->source, $context["nota"], "evaluacion", [], "any", false, false, false, 1065) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["nota"], "evaluacion", [], "any", false, false, false, 1065), "id", [], "any", false, false, false, 1065) == CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 1065)))) {
                                // line 1066
                                yield "                                            ";
                                $context["notaEncontrada"] = CoreExtension::getAttribute($this->env, $this->source, $context["nota"], "calificacion", [], "any", false, false, false, 1066);
                                // line 1067
                                yield "                                        ";
                            }
                            // line 1068
                            yield "                                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['nota'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 1069
                        yield "
                                    ";
                        // line 1070
                        $context["claseNota"] = "nota-vacia";
                        // line 1071
                        yield "                                    ";
                        if ( !(null === (isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1071, $this->source); })()))) {
                            // line 1072
                            yield "                                        ";
                            if (((isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1072, $this->source); })()) == "A")) {
                                // line 1073
                                yield "                                            ";
                                $context["claseNota"] = "nota-ausente";
                                // line 1074
                                yield "                                        ";
                            } elseif (CoreExtension::inFilter((isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1074, $this->source); })()), ["1", "2", "3"])) {
                                // line 1075
                                yield "                                            ";
                                $context["claseNota"] = "nota-baja";
                                // line 1076
                                yield "                                        ";
                            } elseif (CoreExtension::inFilter((isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1076, $this->source); })()), ["4", "5", "6"])) {
                                // line 1077
                                yield "                                            ";
                                $context["claseNota"] = "nota-media";
                                // line 1078
                                yield "                                        ";
                            } elseif (CoreExtension::inFilter((isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1078, $this->source); })()), ["7", "8", "9", "10"])) {
                                // line 1079
                                yield "                                            ";
                                $context["claseNota"] = "nota-aprobada";
                                // line 1080
                                yield "                                        ";
                            }
                            // line 1081
                            yield "                                    ";
                        }
                        // line 1082
                        yield "
                                    <td class=\"";
                        // line 1083
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["claseNota"]) || array_key_exists("claseNota", $context) ? $context["claseNota"] : (function () { throw new RuntimeError('Variable "claseNota" does not exist.', 1083, $this->source); })()), "html", null, true);
                        yield "\">
                                        <input type=\"text\" maxlength=\"2\"
                                            value=\"";
                        // line 1085
                        yield (( !(null === (isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1085, $this->source); })()))) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["notaEncontrada"]) || array_key_exists("notaEncontrada", $context) ? $context["notaEncontrada"] : (function () { throw new RuntimeError('Variable "notaEncontrada" does not exist.', 1085, $this->source); })()), "html", null, true)) : ("-"));
                        yield "\"
                                            data-cursada-id=\"";
                        // line 1086
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "id", [], "any", false, false, false, 1086), "html", null, true);
                        yield "\"
                                            data-evaluacion-id=\"";
                        // line 1087
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 1087), "html", null, true);
                        yield "\"
                                            class=\"input-nota\"
                                            style=\"width: 50px; text-align: center;\"
                                            oninput=\"validarNota(this)\">
                                        <span class=\"save-status\" style=\"display:none; font-size: 0.8em; color: green;\">✓</span>
                                    </td>
                                ";
                    }
                    $_parent = $context['_parent'];
                    unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                    $context = array_intersect_key($context, $_parent) + $_parent;
                    // line 1094
                    yield "                            ";
                } else {
                    // line 1095
                    yield "                                <td>-</td>
                            ";
                }
                // line 1097
                yield "
                            ";
                // line 1099
                yield "                        <td>
                                <select class=\"estado-cursada ";
                // line 1100
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(("estado-cursada-" . Twig\Extension\CoreExtension::replace(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1100), ["_" => "-"])), "html", null, true);
                yield "\" 
                                        data-cursada-id=\"";
                // line 1101
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "id", [], "any", false, false, false, 1101), "html", null, true);
                yield "\" 
                                        onchange=\"guardarEstadoCursada(this)\">
                                    <option value=\"cursando\" ";
                // line 1103
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1103) == "cursando")) ? ("selected") : (""));
                yield ">Cursando</option>
                                    <option value=\"aprobado-final\" ";
                // line 1104
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1104) == "aprobado-final")) ? ("selected") : (""));
                yield ">Aprobado - Final</option>
                                    <option value=\"aprobado-promocion\" ";
                // line 1105
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1105) == "aprobado-promocion")) ? ("selected") : (""));
                yield ">Aprobado - Promoción</option>
                                    <option value=\"desaprobado\" ";
                // line 1106
                yield (((CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "estado", [], "any", false, false, false, 1106) == "desaprobado")) ? ("selected") : (""));
                yield ">Desaprobado</option>
                                </select>
                                <span class=\"save-status\" style=\"display:none; font-size: 0.8em; color: green;\">✓</span>
                            </td>

                        </tr>
                        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['cursada'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 1113
            yield "                    </tbody>
                </table>
        </div>


       <!-- PESTAÑA: DETALLES DE LA CURSADA -->
        <div id=\"detalles_";
            // line 1119
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1119), "html", null, true);
            yield "\" class=\"tab-pane\">

            <!-- MENÚ DE FILTROS -->
            <div class=\"acciones-filtros\">
                <div class=\"filtros\">
                        <label for=\"filtroAlumno\" style=\"margin-right: 8px;\">Buscar alumno:</label>
                        <input type=\"text\" id=\"filtroAlumno\" placeholder=\"Nombre o Apellido\" onkeyup=\"filtrarAlumnos(this)\">                        
                </div>
            </div>

            <!-- TABLA DE ALUMNOS -->
            <table class=\"tabla-estilo\" id=\"tablaAlumnos_";
            // line 1130
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "id", [], "any", false, false, false, 1130), "html", null, true);
            yield "\">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Condición</th>
                        <th>Modalidad</th>
                        <th>Promedio</th>
                        <th>Presentismo</th>
                        <th>Sugerido</th>
                    </tr>
                </thead>
                <tbody>
                    ";
            // line 1144
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "cursadas", [], "any", false, false, false, 1144));
            foreach ($context['_seq'] as $context["_key"] => $context["cursada"]) {
                // line 1145
                yield "                    <tr>
                        <td>";
                // line 1146
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1146), "nombre", [], "any", false, false, false, 1146), "html", null, true);
                yield "</td>
                        <td>";
                // line 1147
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1147), "apellido", [], "any", false, false, false, 1147), "html", null, true);
                yield "</td>
                        <td>";
                // line 1148
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "alumno", [], "any", false, false, false, 1148), "dnipasaporte", [], "any", false, false, false, 1148), "html", null, true);
                yield "</td>
                        <td>";
                // line 1149
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "condicion", [], "any", false, false, false, 1149), "html", null, true);
                yield "</td>
                        <td>";
                // line 1150
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "modalidad", [], "any", false, false, false, 1150), "html", null, true);
                yield "</td>
                        <td>";
                // line 1151
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "getPromedio", [], "method", false, false, false, 1151), "html", null, true);
                yield "</td>
                        ";
                // line 1152
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["cursada"], "asistencias", [], "any", false, false, false, 1152));
                foreach ($context['_seq'] as $context["_key"] => $context["asistencia"]) {
                    // line 1153
                    yield "                            <td>";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["asistencia"], "presentismo", [], "any", false, false, false, 1153), "descripcion", [], "any", false, false, false, 1153), "html", null, true);
                    yield "</td>
                        ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['asistencia'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 1155
                yield "
                        <td></td>
                    </tr>
                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['cursada'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 1159
            yield "                </tbody>
            </table>
        </div>
    </div>
</div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 1165
        yield "

<!--FILTROS-->
<script>
function filtrarAlumnos(input) {
    const filter = input.value.toLowerCase();
    const table = input.closest('.tab-pane').querySelector('table'); // tabla dentro del mismo contenedor
    const trs = table.tBodies[0].getElementsByTagName('tr');

    for (let i = 0; i < trs.length; i++) {
        const td = trs[i].getElementsByTagName('td')[0]; // columna \"Alumno\"
        trs[i].style.display = td && td.textContent.toLowerCase().includes(filter) ? '' : 'none';
    }
}



function filtrarEvaluaciones(select) {
    const filtroTipo = select.value.toLowerCase();
    // Buscar la tabla dentro del mismo contenedor de la pestaña
    const tabla = select.closest('.tab-pane').querySelector('table');
    if (!tabla) return;

    const trs = tabla.tBodies[0].getElementsByTagName('tr');

    for (let i = 0; i < trs.length; i++) {
        const td = trs[i].getElementsByTagName('td')[0]; // columna \"Tipo\"
        if (!td) continue;

        const texto = td.textContent || td.innerText;
        trs[i].style.display = filtroTipo && !texto.toLowerCase().includes(filtroTipo) ? 'none' : '';
    }
}



</script>


<script>
function showTab(evt, tabId) {
    let container = evt.target.closest('.contenedor_curso_cursada');
    let tabs = container.querySelectorAll('.tab-pane');
    let buttons = container.querySelectorAll('.tab-btn');

    tabs.forEach(tab => tab.classList.remove('active'));
    buttons.forEach(btn => btn.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');
    evt.target.classList.add('active');
}

</script>

<!--SCRIPT PARA EL ESTADO-->
<script>
   function guardarEstadoCursada(select) {
    const cursadaId = select.dataset.cursadaId;
    const nuevoEstado = select.value;
    const statusSpan = select.nextElementSibling;

    // Actualizar color de la celda
    select.classList.remove('estado-cursada-cursando', 'estado-cursada-aprobado-final', 'estado-cursada-aprobado-promocion', 'estado-cursada-desaprobado');
    select.classList.add(`estado-cursada-\${nuevoEstado.replace('_','-')}`);

    // Mostrar mensaje guardando
    statusSpan.style.display = 'inline';
    statusSpan.textContent = 'Guardando...';

    fetch('";
        // line 1234
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("actualizar_estado_cursada");
        yield "', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '";
        // line 1239
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("editar_estado_cursada"), "html", null, true);
        yield "'
        },
        body: JSON.stringify({
            cursadaId: cursadaId,
            estado: nuevoEstado
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusSpan.textContent = 'Guardado ✓';
            setTimeout(() => statusSpan.style.display = 'none', 2000);
        } else {
            statusSpan.textContent = 'Error';
        }
    })
    .catch(() => {
        statusSpan.textContent = 'Error de red';
    });
}


</script>

<!--FIN SCRIPT PARA EL ESTADO-->


<!--SCRIPTS PARA NOTAS-->  

<script>
function validarNota(input) {
    let val = input.value.toUpperCase();

    if (val === 'A' || val === '-') {
        input.value = val === '-' ? '' : val;
    } else {
        let num = parseInt(val);
        if (!isNaN(num) && num >= 1 && num <= 10) {
            input.value = num;
        } else {
            input.value = '';
        }
    }

    // Cambiar color dinámicamente según la nota
    const td = input.closest('td');
    td.classList.remove('nota-vacia','nota-ausente','nota-baja','nota-media','nota-aprobada');

    if (input.value === '') td.classList.add('nota-vacia');
    else if (input.value === 'A') td.classList.add('nota-ausente');
    else if (parseInt(input.value) < 4) td.classList.add('nota-baja');
    else if (parseInt(input.value) < 6) td.classList.add('nota-media');
    else td.classList.add('nota-aprobada');

    // Habilitar botón guardar
    const row = input.closest('tr');
    const btnGuardar = row.querySelector('.guardar-btn');
    if (btnGuardar) btnGuardar.disabled = false;
}

</script>


<!--SCRIPT PARA EDITAR NOTAS-->
<script>

const urlEditarNota = '";
        // line 1305
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("nota_editar");
        yield "'; // \"/local/public/index.php/editar\"

document.querySelectorAll('.input-nota').forEach(input => {
    input.addEventListener('change', function() {
        const cursadaId = this.dataset.cursadaId;
        const evaluacionId = this.dataset.evaluacionId;
        const nuevaNota = this.value;

        const statusSpan = this.nextElementSibling;
        statusSpan.style.display = 'inline';
        statusSpan.textContent = 'Guardando...';

        fetch(urlEditarNota, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '";
        // line 1322
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->env->getRuntime('Symfony\Component\Form\FormRenderer')->renderCsrfToken("editar_nota"), "html", null, true);
        yield "'
            },
            body: JSON.stringify({
                cursadaId: cursadaId,
                evaluacionId: evaluacionId,
                calificacion: nuevaNota
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                statusSpan.textContent = 'Guardado ✓';
                setTimeout(() => statusSpan.style.display = 'none', 2000);
            } else {
                statusSpan.textContent = 'Error al guardar';
            }
        })
        .catch(() => {
            statusSpan.textContent = 'Error de red';
        });
    });
});
</script>



<!-- FIN SCRIPTS PARA NOTAS--> 


<!--SCRIPTS PARA EVALUACIONES -->
<script>
function eliminarEvaluacionAJAX(evaluacionId, token) {
    if (!confirm(\"¿Deseas eliminar esta evaluación?\")) return;

    // Generar la URL con path()
    const url = \"";
        // line 1357
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("eliminar_evaluacion", ["id" => "EVAL_ID"]);
        yield "\".replace('EVAL_ID', evaluacionId);

    fetch(url, {
        method: \"POST\",
        headers: {
            \"X-Requested-With\": \"XMLHttpRequest\",
            \"Content-Type\": \"application/x-www-form-urlencoded\"
        },
        body: \"_token=\" + encodeURIComponent(token)
    })
    .then(resp => resp.json())
    .then(data => {
        // Mostrar mensaje
        alert(data.mensaje);

        // Si se eliminó correctamente, borrar la fila de la tabla
        if (data.success) {
            const row = document.getElementById(\"evaluacion-row-\" + evaluacionId);
            if (row) row.remove();
        }
    })
    .catch(err => console.error(\"Error al eliminar evaluación:\", err));
}

</script>




<!-- Modal editar evaluación aislado -->
<div id=\"modalEditarEvaluacion\" class=\"modal-eval\" style=\"display:none;\">
    <div class=\"modal-eval-content\">
        <span class=\"modal-eval-close\" onclick=\"cerrarModalEditar()\">&times;</span>
        <div id=\"modalEditarBody\"></div>
    </div>
</div>


<!-- Modal nueva evaluación aislado -->
<div id=\"modalNuevaEvaluacionA\" class=\"modal-eval\" style=\"display:none;\">
    <div class=\"modal-content-eval\">
        <span class=\"close-eval\" onclick=\"cerrarModalNuevaEvaluacionA()\">&times;</span>
        <div id=\"modalBodyEvaluacionA\"></div>
    </div>
</div>

<script>
function cerrarModalNuevaEvaluacionA() {
    document.getElementById('modalNuevaEvaluacionA').style.display = 'none';
}

function openModalNuevaEvaluacionA(cursoId) {
    const url = \"";
        // line 1409
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("evaluacion_nueva", ["cursoId" => "CURSO_ID"]);
        yield "\".replace('CURSO_ID', cursoId);

    fetch(url)
        .then(response => response.text())
        .then(html => {
            const modalBody = document.getElementById('modalBodyEvaluacionA');
            modalBody.innerHTML = html;
            document.getElementById('modalNuevaEvaluacionA').style.display = 'block';

            const form = modalBody.querySelector('#formNuevaEvaluacion');
            if (!form) return;

            // Ocultar campo Curso
            const cursoField = form.querySelector('[name=\"evaluacion[curso]\"]');
            if (cursoField) cursoField.closest('div').style.display = 'none';

            // === Toggle recuperatorio ===
            const tipoRadios = form.querySelectorAll('input[name=\"evaluacion[tipo]\"]');
            const wrapperRecuperatorio = form.querySelector('#wrapper_recuperatorio');
            const recuperatorioSelect = form.querySelector('[name=\"evaluacion[recuperatorio]\"]');

            function toggleRecuperatorio() {
    const selected = form.querySelector('input[name=\"evaluacion[tipo]\"]:checked');
    const select = wrapperRecuperatorio.querySelector('select');
    if (selected && selected.value === 'recuperatorio') {
        wrapperRecuperatorio.style.display = 'block';
        if (select) select.removeAttribute('disabled');
    } else {
        wrapperRecuperatorio.style.display = 'none';
        if (select) {
            select.setAttribute('disabled', 'disabled');
            select.selectedIndex = 0;
        }
    }
}
            // Inicializar estado
            toggleRecuperatorio();
            tipoRadios.forEach(radio => radio.addEventListener('change', toggleRecuperatorio));

            // === Enviar form por AJAX ===
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const data = new FormData(form);

                fetch(form.action, {
                    method: form.method,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: data
                })
                .then(resp => resp.json())
                .then(result => {
                    if (result.status === 'success') {
                        alert(result.message);
                        cerrarModalNuevaEvaluacionA();
                        location.reload();
                    } else {
                        alert(result.errors ? result.errors.join(\"\\n\") : 'Error al guardar.');
                    }
                })
                .catch(err => console.error('Error al enviar el formulario:', err));
            });
        })
        .catch(error => {
            console.error('Error al cargar el formulario:', error);
            alert('No se pudo cargar el formulario de evaluación.');
        });

        
}

</script>

<script>
function openEditarEvaluacion(evaluacionId) {
    const url = \"";
        // line 1483
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_evaluacion", ["id" => "EVAL_ID"]);
        yield "\".replace('EVAL_ID', evaluacionId);

    fetch(url, { headers: { \"X-Requested-With\": \"XMLHttpRequest\" } })
        .then(response => response.text())
        .then(html => {
            const modalBody = document.getElementById('modalEditarBody');
            modalBody.innerHTML = html;
            document.getElementById('modalEditarEvaluacion').style.display = 'block';

            const form = document.getElementById('form-editar-evaluacion');
            if (!form) return;

            // === Toggle recuperatorio ===
            const wrapperRecuperatorio = document.getElementById('wrapper_recuperatorio_editar');
            const selectRecuperatorio = wrapperRecuperatorio ? wrapperRecuperatorio.querySelector('select') : null;
            const tipoRadios = form.querySelectorAll('input[name=\"evaluacion[tipo]\"]');

            function toggleRecuperatorio() {
                const selected = form.querySelector('input[name=\"evaluacion[tipo]\"]:checked');
                if (selected && selected.value === 'recuperatorio') {
                    if (wrapperRecuperatorio) wrapperRecuperatorio.style.display = 'block';
                    if (selectRecuperatorio) selectRecuperatorio.removeAttribute('disabled');
                } else {
                    if (wrapperRecuperatorio) wrapperRecuperatorio.style.display = 'none';
                    if (selectRecuperatorio) {
                        selectRecuperatorio.setAttribute('disabled', 'disabled');
                        selectRecuperatorio.selectedIndex = 0;
                    }
                }
            }

            toggleRecuperatorio();
            tipoRadios.forEach(radio => radio.addEventListener('change', toggleRecuperatorio));

            // === Enviar formulario por AJAX ===
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);

                fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: { \"X-Requested-With\": \"XMLHttpRequest\" }
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        alert(result.mensaje);
                        cerrarModalEditar();
                        location.reload();
                    } else {
                        // Mostrar errores correctamente
                        if (Array.isArray(result.errors)) {
                            alert(result.errors.join(\"\\n\"));
                        } else if (typeof result.errors === 'string') {
                            alert(result.errors);
                        } else {
                            alert('Error al guardar la evaluación.');
                        }
                    }
                })
                .catch(err => console.error(\"Error:\", err));
            });
        })
        .catch(err => console.error(\"Error al cargar el formulario:\", err));
}

function cerrarModalEditar() {
    document.getElementById('modalEditarEvaluacion').style.display = 'none';
}

// Cerrar modal clickeando fuera
window.onclick = function(event) {
    const modal = document.getElementById('modalEditarEvaluacion');
    if (event.target === modal) {
        cerrarModalEditar();
    }
}
</script>




<!--FIN SCRIPTS PARA EVALUACIONES -->


<script>
\tdocument.addEventListener('DOMContentLoaded', function () { // Generar la fecha actual
\t\tconst today = new Date();
\t\tconst day = String(today.getDate()).padStart(2, '0');
\t\tconst month = String(today.getMonth() + 1).padStart(2, '0');
\t\tconst year = today.getFullYear();
\t\tconst formattedToday = `\${day}-\${month}-\${year}`;
\t\t// Esta es la fecha formateada
\t\t// Comparar la fecha y actualizar la tabla
\t\tconst fechaActual = formattedToday; // Usa formattedToday aquí
\t\t\tdocument.querySelectorAll('tbody').forEach(tbody => {
\t\t\ttbody.querySelectorAll('tr').forEach(row => {
\t\tconst fechaAsistencia = row.querySelector('.fecha-asistencia');
\t\t\tif (fechaAsistencia) {
\t\t\tconst asistenciaFecha = fechaAsistencia.textContent.trim();
\t\t\t// Verificar si las fechas coinciden
\t\t\tif (asistenciaFecha !== fechaActual) {
\t\t\trow.style.display = 'none'; // Oculta las filas que no coinciden con la fecha actual
\t\t\t} else
\t\t\t{
\t\t\t\trow.style.display = ''; // Muestra las filas que coinciden con la fecha actual
\t\t\t}
\t\t\t}
\t\t});
\t});
});


</script>

\t<!-- CAMPO DE LA NUEVA LISTA //////////////////////////////////// -->
<div class=\"curso-container\" id=\"ListaNueva\" style=\"display: none;\">
\t
\t<!-- Div modalidad oculto por defecto -->
\t<!-- Overlay + Modal -->
<div id=\"overlayModalidad\" style=\"display: none;\">
    <div class=\"ModalidadAsistencia\" id=\"modalidadPanel\">
        <!-- Botón de cierre -->
        <span class=\"cerrar\" onclick=\"cerrarModalidad()\">&times;</span>

        <div class=\"titulo-modalidad\">Modalidad de la clase:</div>
\t\t\t<div class=\"contenedor-radios\">
\t\t\t\t<label class=\"radio-opcion\">
\t\t\t\t\t<input type=\"radio\" name=\"modalidad\" value=\"presencial\" checked>
\t\t\t\t\tPresencial
\t\t\t\t</label>
\t\t\t\t<label class=\"radio-opcion\">
\t\t\t\t\t<input type=\"radio\" name=\"modalidad\" value=\"remoto\">
\t\t\t\t\tRemoto
\t\t\t\t</label>
        \t</div>

        <!-- Tipo de clase -->
        <div class=\"titulo-modalidad\">Tipo de clase:</div>
        <div class=\"contenedor-radios\">
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"tipoClase\" value=\"normal\" checked>
                Normal
            </label>
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"tipoClase\" value=\"especial\">
                Especial
            </label>
        </div>

        <!-- Contenedor dinámico -->
        <div id=\"camposTipoClase\" style=\"margin-top: 10px;\">
            <!-- Normal -->
            <div id=\"camposNormal\">
                <div class=\"campo-dato\">
                    <strong>Día:</strong> <span id=\"dia\">-</span>
                </div>
                <div class=\"campo-dato\">
                    <strong>Horario:</strong>
                    <details>
                        <summary id=\"horarioResumen\">-</summary>
                        <div id=\"horarioDetalle\" style=\"margin-left: 15px; margin-top: 5px;\">
                            <!-- Los horarios del curso se insertan aquí -->
                        </div>
                    </details>
                </div>
            </div>

            <!-- Especial: fecha y hora combinadas -->
\t\t\t<div id=\"camposEspecial\" style=\"display: none;\">
                <div style=\"margin-bottom: 10px;\">
                    <strong style=\"color: #000;\">Hora inicio:</strong>
                    <input type=\"time\" id=\"hora_inicio_custom\" class=\"form-control\" style=\"margin: 5px 0;\">
                </div>
                <div style=\"margin-bottom: 10px;\">
                    <strong style=\"color: #000;\">Hora fin:</strong>
                    <input type=\"time\" id=\"hora_fin_custom\" class=\"form-control\" style=\"margin: 5px 0;\">
                </div>
            </div>
        </div>

        <!-- Observaciones -->
\t\t<div class=\"campo-observaciones\">
\t\t\t<label for=\"observacion-Modalidad\" style=\"color: #000;\">Observaciones:</label>
\t\t\t<input type=\"text\" placeholder=\"observacion...\" id=\"observacion-Modalidad\" class=\"observacion-inputModalidad\"/>
\t\t</div>

        <!-- Botón guardar -->
        <div class=\"alumnoeditar\">
            <button id=\"guardarModalidadBtn\">Guardar</button>
        </div>
    </div>
</div>

\t<!-- Título del curso -->
\t<!-- <h1 class=\"curso-titulo\">Nombre del Curso</h1> -->
\t<div class=\"curso-info\">
\t\t<h2 class=\"curso-subtitulo\">Asignatura:
\t\t\t<span>Asignatura Nombre</span>
\t\t</h2>
\t\t<h3 class=\"curso-subtitulo\">Año:
\t\t\t<span>--</span>
\t\t\t| Comisión:
\t\t\t<span>--</span>
\t\t</h3>
\t\t<div class=\"contenedor-fecha\">
\t\t\t<span class=\"fecha-actual\">Fecha: 12/05/2025</span>
\t\t</div>
\t</div>
\t<div class=\"asistencia-modulo-container\" style=\"position: relative;\">
    <button class=\"modulo-btn\" id=\"anterior\">&lt;</button>
    <span class=\"modulo-titulo\">---</span>
    <button class=\"modulo-btn\" id=\"siguiente\">&gt;</button>

    <!-- Icono de opciones en la esquina -->
    <div class=\"modulo-opciones\">
        <span class=\"tres-puntos\" onclick=\"mostrarModal()\">⋮</span>
    </div>
    <!-- Botón para abrir modal -->
    <div class=\"modulo-opciones\">
        <span class=\"tres-puntos\" onclick=\"mostrarModal()\">⋮</span>
    </div>

    <!-- Modal -->
    <div id=\"trespuntosModal\">
        <div class=\"modal-contenido\">
            <h2>Editar la Modalidad:</h2>
            <div class=\"contenedor-radios\">
                <label class=\"radio-opcion\">
                    <input type=\"radio\" name=\"modalidad\" value=\"presencial\"> Presencial
                </label>
                <label class=\"radio-opcion\">
                    <input type=\"radio\" name=\"modalidad\" value=\"virtual\"> Virtual
                </label>
            </div>
            <button onclick=\"guardarSeleccionTrespuntos()\">Guardar</button>
            <button onclick=\"borrarClaseHorario()\">Eliminar</button>
            <button onclick=\"cerrarModal()\">Cerrar</button>
        </div>
    </div>
</div>

<!-- El boton 3 puntos tiene que abrir un modal que permita editar la modalidad, virtual o presencial -->

<!-- Modal de tres puntos-->
<div id=\"miModal\" class=\"modal\">
    <div class=\"modal-contenido\">
        <span class=\"cerrar\" onclick=\"cerrarModal()\">&times;</span>
        <h2>Modalidad</h2>
        <div class=\"contenedor-radios\">
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"modalidad\" value=\"presencial\"> Presencial
            </label>
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"modalidad\" value=\"virtual\"> Virtual
            </label>
        </div>
        <button onclick=\"guardarSeleccion()\">Guardar</button>
    </div>
</div>
    

\t<!-- Contenedor de botón y fecha alineados -->
\t<div class=\"fecha-actual-wrapper\">
\t\t<button class=\"btn-pasar-lista\" onclick=\"abrirPorcentaje()\">
\t\t\tVer asistencias
\t\t</button>
        <!-- HTML DE MODALIDAD -->
        <button class =\"btn-pasar-lista\" id=\"toggleModalidadBtn\" >
            Configurar clase
        </button>

\t</div>
\t<!-- Buscar -->
\t<div class=\"buscador-alumno\">
\t\t<label for=\"dni-buscar\">Buscar alumno:</label>
\t\t<div class=\"input-group\">
\t\t\t<input type=\"text\" id=\"nombre-buscar\" class=\"form-control\" placeholder=\"Por Nombre...\" aria-label=\"Buscar por Nombre\">
\t\t\t<input type=\"text\" id=\"apellido-buscar\" class=\"form-control\" placeholder=\"Por Apellido...\" aria-label=\"Buscar por Apellido\">
\t\t\t<input type=\"text\" id=\"dni-buscar\" class=\"form-control\" placeholder=\"Por DNI...\" aria-label=\"Buscar por DNI\">
\t\t</div>
\t</div>


\t<!-- Contenedor de la tabla de alumnos -->
<div class=\"tabla-alumnos-wrapper\">
    <table class=\"curso-tabla\">
        <thead>
            <tr>
                <th class=\"col-nombre\">Nombre</th>
                <th class=\"col-apellido\">Apellido</th>
                <th class=\"col-dni\">DNI</th>
                <th class=\"col-asistencia\">Asistencia</th>
                <th class=\"col-observaciones\">Observaciones</th>
                <th class=\"col-editar\">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Las filas se insertarán dinámicamente vía JavaScript -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan=\"6\" class=\"total-presentes\">Total alumnos: 0 | Presentes: 0</td>
            </tr>
        </tfoot>
    </table>
</div>

\t<button class=\"btn-pasar-lista\" onclick=\"hideListaNueva()\">
\t\tVolver
\t</button>
</div>

</div>
<!-- CAMPO DE LA NUEVA LISTA //////////////////////////////////// -->


<!-- Scripts para manejar la nueva lista y demas cosas internas -->
 <script>

// Cuando se selecciona asistencia o se escribe observación, se marcan como \"editados\"
document.addEventListener(\"change\", (e) => {
    if (e.target.classList.contains(\"select-asistencia\") || e.target.classList.contains(\"input-observacion\")) {
        const row = e.target.closest(\".fila-alumno\");
        row.classList.add(\"editado\"); // solo visual
    }
});

// Guardar individual (ejecutado al presionar el botón de la fila)
    async function guardarAlumno(cursadaId) {
        try {
            console.log('Iniciando guardado para cursada ID:', cursadaId);
            
            // Buscar la fila del alumno
            const row = document.querySelector(`.fila-alumno[data-id=\"\${cursadaId}\"]`);
            if (!row) {
                throw new Error(`No se encontró la fila del alumno con ID: \${cursadaId}`);
            }

            // Obtener los elementos de la fila
            const selectAsistencia = row.querySelector(\".select-asistencia\");
            const inputObservacion = row.querySelector(\".input-observacion\");
            
            if (!selectAsistencia) {
                throw new Error(\"No se encontró el select de asistencia en la fila\");
            }

            // Obtener valores
            const asistencia = selectAsistencia.value;
            const observacion = inputObservacion ? inputObservacion.value.trim() : '';

            console.log('Valores obtenidos:', { asistencia, observacion });

            // Verificar que existe claseHorarioId para el curso actual
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                throw new Error(\"No hay clase creada para este curso. Debe crear una clase primero.\");
            }

            // Mapa de presentismos
            const presentismoMap = {
                'Presente': 1,
                'Ausente': 2,
                'Media falta': 3,
                'Justificada': 4,
                'Ausente justificado': 5,
            };

            // Convertir el valor del select a ID
            const presentismo_id = presentismoMap[asistencia];
            if (!presentismo_id) {
                throw new Error(`Valor de asistencia no válido: \${asistencia}`);
            }

            // Preparar datos para enviar
            const payload = [{
                cursada_id: parseInt(cursadaId),
                claseHorario_id: parseInt(claseHorarioIdActual),
                presentismo_id: presentismo_id,
                observacion: observacion || null
            }];

            console.log('Payload a enviar:', payload);

            // Enviar petición
            const response = await fetch('guardar-asistencias', {
                method: \"POST\",
                headers: { 
                    \"Content-Type\": \"application/json\",
                    \"Accept\": \"application/json\",
                    \"X-Requested-With\": \"XMLHttpRequest\"
                },
                body: JSON.stringify(payload)
            });

            console.log('Status de respuesta:', response.status);

            // Verificar que la respuesta sea válida
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Error de servidor:', errorText);
                throw new Error(`Error del servidor (\${response.status}): \${errorText}`);
            }

            const result = await response.json();
            console.log('Resultado del servidor:', result);

            // Verificar el resultado
            if (!result || result.status !== \"ok\") {
                const errorMessage = result?.errors ? result.errors.join(\", \") : \"Error desconocido del servidor\";
                throw new Error(errorMessage);
            }

            console.log(`✅ Asistencia guardada exitosamente para cursada \${cursadaId}`);
            
            row.classList.remove(\"editado\");
            
            actualizarEstilosSelect(selectAsistencia, asistencia);
            
            // Actualizar contador de presentes
            actualizarContadorPresentes();
            
            // Mostrar confirmación visual
            mostrarConfirmacion(\"Asistencia guardada correctamente\");

        } catch (error) {
            console.error(\"❌ Error al guardar asistencia:\", error);
            alert(\"Error al guardar asistencia: \" + error.message);
        }
    }
    function actualizarEstilosSelect(selectElement, asistencia) {
        // Remover clases anteriores
        selectElement.classList.remove('presente', 'ausente', 'media-falta', 'justificada', 'ausente-justificado', 'no-marcado');
        
        // Agregar clase específica según el estado
        switch(asistencia.toLowerCase()) {
            case 'presente':
                selectElement.classList.add('presente');
                break;
            case 'ausente':
                selectElement.classList.add('ausente');
                break;
            case 'media falta':
                selectElement.classList.add('media-falta');
                break;
            case 'justificada':
                selectElement.classList.add('justificada');
                break;
            case 'ausente justificado':
                selectElement.classList.add('ausente-justificado');
                break;
            default:
                selectElement.classList.add('no-marcado');
        }
    }

    function actualizarEstadoVisualEnFila(row, asistencia) {
        const tdAsistencia = row.querySelector('.alumno-asistencia');
        if (tdAsistencia) {
            // Remover clases anteriores
            const span = tdAsistencia.querySelector('.estado-asistencia') || 
                        tdAsistencia.querySelector('span') || 
                        document.createElement('span');
            
            span.className = 'estado-asistencia';
            span.textContent = asistencia;
            
            // Agregar clase específica según el estado
            switch(asistencia.toLowerCase()) {
                case 'presente':
                    span.classList.add('presente');
                    break;
                case 'ausente':
                    span.classList.add('ausente');
                    break;
                case 'media falta':
                    span.classList.add('media-falta');
                    break;
                case 'justificada':
                    span.classList.add('justificada');
                    break;
                case 'ausente justificado':
                    span.classList.add('ausente-justificado');
                    break;
                default:
                    span.classList.add('no-marcado');
            }
            
            // Asegurarse de que el span esté en el td
            if (!tdAsistencia.contains(span)) {
                tdAsistencia.innerHTML = '';
                tdAsistencia.appendChild(span);
            }
        }
    }

// Función auxiliar para mostrar confirmación
    function mostrarConfirmacion(mensaje) {
        // Crear o usar elemento de confirmación existente
        let confirmacion = document.getElementById('confirmacion-guardado');
        if (!confirmacion) {
            confirmacion = document.createElement('div');
            confirmacion.id = 'confirmacion-guardado';
            confirmacion.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #4CAF50;
                color: white;
                padding: 12px 20px;
                border-radius: 5px;
                z-index: 1000;
                font-weight: bold;
                box-shadow: 0 2px 5px rgba(0,0,0,0.3);
                transition: opacity 0.3s ease;
            `;
            document.body.appendChild(confirmacion);
        }
        
        confirmacion.textContent = mensaje;
        confirmacion.style.opacity = '1';
        confirmacion.style.display = 'block';
        
        // Ocultar después de 3 segundos
        setTimeout(() => {
            confirmacion.style.opacity = '0';
            setTimeout(() => {
                confirmacion.style.display = 'none';
            }, 300);
        }, 3000);
    }

    async function crearClasesAutomatica() {
        if (!selectedCursoId) {
            console.error('Error: No hay curso seleccionado');
            alert('Error: No hay curso seleccionado');
            return;
        }
        
        try {
            const response = await fetch(`/crear-clases-automatica/\${selectedCursoId}`, {
                method: \"POST\",
                headers: {
                    \"Content-Type\": \"application/json\",
                    \"Accept\": \"application/json\"
                }
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.errors ? errorData.errors.join(\", \") : \"Error en la petición\");
            }

            const data = await response.json();
            console.log(\"✅ Respuesta del servidor:\", data);

            return data;
        } catch (error) {
            console.error(\"Error al crear clases automáticas:\", error.message);
            return { status: \"error\", error: error.message };
        }
    }

    //función para combinar hora con fecha actual Argentina
    function combinarHoraConFechaActual(horaString) {
        if (!horaString) return null;
        
        // Obtener fecha actual en Argentina
        const ahora = new Date();
        const fechaArg = new Date(ahora.toLocaleString(\"en-US\", {timeZone: \"America/Argentina/Buenos_Aires\"}));
        
        // Extraer año, mes, día
        const year = fechaArg.getFullYear();
        const month = String(fechaArg.getMonth() + 1).padStart(2, '0');
        const day = String(fechaArg.getDate()).padStart(2, '0');
        
        // Combinar con la hora seleccionada (agrega los segundos), no tengo idea si funciona
        const fechaHoraCompleta = `\${year}-\${month}-\${day} \${horaString}:00`;
        
        return fechaHoraCompleta;
    }

    function mostrarModal() {
    document.getElementById('trespuntosModal').style.display = 'block';
    }

    function cerrarModal() {
        document.getElementById('trespuntosModal').style.display = 'none';
    }

    async function showTablaAlumnos(cursoId) {
        try {
            const response = await fetch(`obtener-alumnos/\${cursoId}`);
            if (!response.ok) throw new Error('Error al obtener alumnos');
            const data = await response.json();

            const totalPresentes = document.querySelector('.total-presentes');
            const totalAlumnos = data.data ? data.data.length : 0;
            if (totalPresentes) {
                totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
            }

            const tbody = document.querySelector('#ListaNueva tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            if (data.data && data.data.length) {
                data.data.forEach(alumno => {
                    const row = document.createElement('tr');
                    row.classList.add('fila-alumno');
                    row.dataset.id = alumno.id || '';

                    row.innerHTML = `
                        <td class=\"alumno-nombre\">\${alumno.nombre || \"\"}</td>
                        <td class=\"alumno-apellido\">\${alumno.apellido || \"\"}</td>
                        <td class=\"alumno-dni\">\${alumno.dni || alumno.dniPasaporte || \"\"}</td>
                        <td class=\"alumno-asistencia\">
                            <select class=\"select-asistencia\">
                                <option value=\"No marcado\" selected>No marcado</option>
                                <option value=\"Presente\">Presente</option>
                                <option value=\"Ausente\">Ausente</option>
                                <option value=\"Media falta\">Media falta</option>
                                <option value=\"Justificada\">Justificada</option>
                                <option value=\"Ausente justificado\">Ausente justificado</option>
                            </select>
                        </td>
                        <td class=\"alumno-observacion\">
                            <input type=\"text\" class=\"input-observacion\" placeholder=\"Escribir...\" />
                        </td>
                        <td class=\"alumno-opciones\">
                            <button onclick=\"guardarAlumno(\${alumno.id})\" class=\"btn-guardar\">Guardar</button>
                        </td>
                    `;

                    tbody.appendChild(row);
                });
            } else {
                // Mensaje si no hay alumnos
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td colspan=\"6\" style=\"text-align:center; padding:20px; color:#666;\">
                        No hay alumnos inscritos en este curso
                    </td>
                `;
                tbody.appendChild(row);
            }

            // Mostrar la tabla
            const listaNueva = document.getElementById('ListaNueva');
            if (listaNueva) listaNueva.style.display = 'block';

            // Si hay claseHorarioId, actualizar con asistencias reales
            if (claseHorarioIds[cursoId]) {
                console.log('Actualizando tabla con claseHorarioId:', claseHorarioIds[cursoId]);
                await actualizarTablaAsistencias();
            }

            await mostrarInfoCurso(cursoId);

            // Actualizar vista de clases si existen
            if (clases.length) {
                indiceDeHorarios = clases.length - 1;
                actualizarVista();
            }

        } catch (error) {
            console.error('Error al mostrar la tabla de alumnos:', error);
            alert('Error al cargar la lista de alumnos: ' + error.message);
        }
    }


    // Función auxiliar para limpiar los datos de asistencia 
    function limpiarDatosAsistencia() {
        const filas = document.querySelectorAll('#ListaNueva tbody .fila-alumno');
        
        filas.forEach(fila => {
            
            const tdAsistencia = fila.querySelector('.alumno-asistencia');
            if (tdAsistencia) {
                tdAsistencia.innerHTML = '<span class=\"estado-asistencia no-marcado\">No marcado</span>';
            }
            
            const tdObservacion = fila.querySelector('.alumno-observacion');
            if (tdObservacion) {
                tdObservacion.textContent = '--';
            }
            
            const tdOpciones = fila.querySelector('.alumno-opciones');
            if (tdOpciones) {
                tdOpciones.innerHTML = ''; // Sin botón editar
            }
        });

        // Actualizar contador a 0 presentes
        const totalPresentes = document.querySelector('.total-presentes');
        const totalAlumnos = filas.length;
        if (totalPresentes) {
            totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
        }

        console.log('Datos de asistencia limpiados, manteniendo información básica de alumnos');
    }

    function borrarClaseHorario() {
        const claseHorarioId = claseHorarioIds[selectedCursoId];

        // Si no hay clase seleccionada
        if (!claseHorarioId) {
            alert(\"No se ha seleccionado ninguna clase para borrar\");
            showTablaAlumnos(selectedCursoId); 
            return;
        }

        // Confirmación de borrado
        if (!confirm(\"¿Estás seguro de que quieres borrar esta clase y todas sus asistencias?\")) {
            return; // Si el usuario cancela, no pasa nadita
        }

        fetch(`clasehorario/\${claseHorarioId}/borrar`, {
            method: \"DELETE\",
            headers: { \"Content-Type\": \"application/json\" }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Clase y asistencias eliminadas correctamente\");

                const indice = clases.findIndex(c => c.id === claseHorarioId);
                if (indice !== -1) {
                    clases.splice(indice, 1);
                }

                delete claseHorarioIds[selectedCursoId];

                cerrarModal();
                actualizarVista(); 

                if (clases.length === 0) {
                    showTablaAlumnos(selectedCursoId); 
                } else {
                    actualizarTablaAsistencias(); 
                }
                // 🔄 Volver a cargar los horarios del curso
                cargarHorariosPorCurso(selectedCursoId);
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }

    function guardarSeleccionTrespuntos() {
        const radios = document.getElementsByName(\"modalidad\");
        let modalidadValor = null;

        for (const radio of radios) {
            if (radio.checked) {
                modalidadValor = radio.value;
                break;
            }
        }

        if (!modalidadValor) {
            alert(\"Selecciona una modalidad\");
            return;
        }

        const modalidadMap = { \"presencial\": 1, \"virtual\": 2 };
        const modalidadId = modalidadMap[modalidadValor];

        if (!claseHorarioIds[selectedCursoId]) {
            alert(\"No se ha seleccionado ninguna clase para actualizar\");
            return;
        }

        const claseHorarioId = claseHorarioIds[selectedCursoId];

        fetch(`clasehorario/\${claseHorarioId}/editar-modalidad`, {
            method: \"POST\",
            headers: { \"Content-Type\": \"application/json\" },
            body: JSON.stringify({ modalidad_id: modalidadId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Modalidad actualizada correctamente\");

                // ⚡ Actualizar la modalidad en el array local
                const clase = clases[indiceDeHorarios];
                if (clase && clase.id === claseHorarioId) {
                    clase.modalidad = modalidadId;
                }

                cerrarModal(); 
                actualizarVista(); 
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }
    
    //cierra el modal apretando fuera del mismo
    document.getElementById(\"trespuntosModal\").addEventListener(\"click\", function(e) {
        if (e.target === this) { 
            cerrarModal();
        }
    });

    function actualizarModalidad(claseHorarioId, modalidadId) {
        fetch(`clasehorario/\${claseHorarioId}/editar-modalidad`, {
            method: \"POST\",
            headers: { \"Content-Type\": \"application/json\" },
            body: JSON.stringify({ modalidad_id: modalidadId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Modalidad actualizada correctamente\");
                actualizarVista(); 
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }

</script>


\t<!-- TABLA DE PORCENTAJE /////// -->
\t<div id=\"modalporcentaje\" style=\"display: none;\">
\t<table id=\"EstadisticasModal\" class=\"tablillacursada\" border=\"1\">
\t<thead>
\t<tr>
\t\t<th colspan=\"6\" class=\"nombre-tecnicatura\">Tecnicatura en Informática - Cursadas de Curso -</th>
\t\t<th colspan=\"3\" class=\"anio-comision\">Año: 2° Comision: A</th>
\t\t<th colspan=\"3\" class=\"Fechadehoy\"></th>
\t</tr>
\t<tr>
\t\t<th colspan=\"2\" class=\"asignatura\" style=\"padding: 4px;\">
\t\t\t<span>Asignatura:</span>
\t\t\t<p id=\"fechatablilla\" style=\"margin: 0;\">Abril 2025</p>
\t\t</th>
\t\t<th colspan=\"5\" class=\"nombre-asignatura\">Programación II - Ciclo Lectivo 2025</th>
\t\t<!-- Porcentaje de asistencia -->
\t\t<th colspan=\"3\" class=\"titulo-porcentaje\">Porcentaje de asistencia</th>
\t\t<!-- Celda separada para los íconos -->
\t\t<th colspan=\"2\" class=\"acciones-iconos\">
\t\t\t<div style=\"display: flex; flex-direction: column; align-items: center; gap: 4px;\">
\t\t\t\t<span class=\"descargar-planilla\" style=\"font-size: 12px; color: #333;\">Descargar planilla</span>
\t\t\t\t<div style=\"display: flex; justify-content: center; align-items: center; gap: 8px;\">
\t\t\t\t\t<button onclick=\"DescargarExcel()\" title=\"Descargar Excel\" style=\"background: none; border: none; cursor: pointer;\">
\t\t\t\t\t\t<img src=\"";
        // line 2348
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/icono-excel.png"), "html", null, true);
        yield "\" alt=\"Excel\" width=\"20\" height=\"20\" class=\"icono-descarga\"></button>
\t\t\t\t\t\t<button onclick=\"DescargarPdf()\" title=\"Descargar PDF\" style=\"background: none; border: none; cursor: pointer;\">
\t\t\t\t\t\t\t<img src=\"";
        // line 2350
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/icono-pdf.png"), "html", null, true);
        yield "\" alt=\"PDF\" width=\"20\" height=\"20\" class=\"icono-descarga\"></button>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</th>
\t\t\t</tr>
\t\t\t<tr>
\t\t\t\t<th>Nombre</th>
\t\t\t\t<th>Apellido</th>
\t\t\t\t<th>Dni</th>
\t\t\t\t<th>Presente</th>
\t\t\t\t<th>Ausente</th>
\t\t\t\t<th>Media falta</th>
\t\t\t\t<th>Justificada</th>
\t\t\t\t<th>Total Asistencias</th>
\t\t\t\t<th>Presente</th>
\t\t\t\t<th>Ausente</th>
\t\t\t\t<th>justificada</th>
                <th>Presentismo</th> <!--  columna de presente + justificada -->
\t\t\t</tr>
\t\t</thead>
\t\t<tbody></tbody>
\t</table>
\t<!-- Controles de abajo -->
\t<div class=\"contenedor-acciones\">
\t\t<div class=\"accion-izquierda\">
\t\t\t<button class=\"botondeporcentaje\" onclick=\"cerrarPorcentaje()\">Regresar a la lista</button>
\t\t\t<button id=\"linkListaPorDia\" class=\"botondeporcentaje\">Lista por día</button>
\t\t</div>
\t</div>
\t</div>

\t";
        // line 2382
        yield "\t<script>
\t    let clases = [];
        let indiceDeHorarios = 0;

        async function mostrarInfoCurso(cursoId) {
            try {
                const response = await fetch(`clases-del-dia/\${cursoId}`);
                const data = await response.json();

                if (data.error) {
                    console.error(data.message);
                    return;
                }

                clases = data;
                indiceDeHorarios = 0;
                actualizarVista();
                actualizarFechaAlMostrar();
            } catch (error) {
                console.error(\"Error al obtener clases:\", error);
            }
        }

        function actualizarVista() {
            const titulo = document.querySelector(\".modulo-titulo\");
            
            if (!clases.length) {
                titulo.textContent = \"No hay clases hoy\";
                return;
            }

            // Asegurarse de que indiceDeHorarios esté dentro del rango
            if (indiceDeHorarios >= clases.length) {
                indiceDeHorarios = clases.length - 1;
            }
            if (indiceDeHorarios < 0) {
                indiceDeHorarios = 0;
            }

            const clase = clases[indiceDeHorarios];

            if (!clase) {
                titulo.textContent = \"Clase no encontrada\";
                return;
            }

            const fecha = clase.fecha;
            const modalidadesMap = {
                1: \"Presencial\",
                2: \"Virtual\",
                3: \"Híbrida\"
            };

            claseHorarioIds[selectedCursoId] = clase.id;

            let modalidadTexto = clase.modalidad ? modalidadesMap[clase.modalidad] : \"-\";
            const inicio = clase.hora_inicio ?? \"-\";
            const fin = clase.hora_fin ?? \"-\";

            let tipoClase = \"Sin modalidad\";
            if (clase.modalidad) {
                const tipo = Number(clase.tipo);
                tipoClase = tipo === 0 ? \"Normal\" : \"Especial\";
            }

            let diaSemana = \"-\";
            let fechaFormateada = fecha;
            if (fecha) {
                const [anio, mes, dia] = fecha.split(\"-\");
                const d = new Date(anio, mes - 1, dia);
                const dias = [\"Domingo\", \"Lunes\", \"Martes\", \"Miércoles\", \"Jueves\", \"Viernes\", \"Sábado\"];
                diaSemana = dias[d.getDay()];
                fechaFormateada = `\${dia}/\${mes}/\${anio}`;
            }

            titulo.innerHTML = `
                Clase: <strong>\${tipoClase}</strong> |
                Modalidad: <strong>\${modalidadTexto}</strong><br>
                Horario: <strong>\${inicio} - \${fin}</strong> |
                Día: <strong>\${diaSemana}</strong> |
                Curso: <strong>\${selectedCursoId}</strong> |
                [<strong>\${indiceDeHorarios + 1}/\${clases.length}</strong>]
            `;

            actualizarTablaAsistencias();
        }



        // Botón anterior
        document.getElementById(\"anterior\").addEventListener(\"click\", () => {
            if (!clases.length) return;
            indiceDeHorarios = (indiceDeHorarios - 1 + clases.length) % clases.length;
            actualizarVista();
        });

        // Botón siguiente
        document.getElementById(\"siguiente\").addEventListener(\"click\", () => {
            if (!clases.length) return;
            indiceDeHorarios = (indiceDeHorarios + 1) % clases.length;
            actualizarVista();
        });
    
        document.getElementById('linkListaPorDia').addEventListener('click', () => {
            window.location.href = \"";
        // line 2486
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_lista", ["curso_id" => "__CURSO_ID__"]);
        yield "\".replace('__CURSO_ID__', selectedCursoId);
        });


\t    // Conectar el botón con la función
        document.getElementById('toggleModalidadBtn').addEventListener('click', abrirModalidad);

        function abrirModalidad() {
            document.getElementById('overlayModalidad').style.display = 'flex';
        }

        function cerrarModalidad() {
            document.getElementById('overlayModalidad').style.display = 'none';
        }

        // Cerrar clickeando fuera del modal
        window.addEventListener('click', function(e) {
            const overlay = document.getElementById('overlayModalidad');
            if (e.target === overlay) {
                cerrarModalidad();
            }
        });

        // Cerrar con tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarModalidad();
            }
        });

        // Escucha cambios en Tipo de clase
        document.querySelectorAll('input[name=\"tipoClase\"]').forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === \"normal\") {
                    document.getElementById(\"camposNormal\").style.display = \"block\";
                    document.getElementById(\"camposEspecial\").style.display = \"none\";
                } else {
                    document.getElementById(\"camposNormal\").style.display = \"none\";
                    document.getElementById(\"camposEspecial\").style.display = \"block\";
                }
            });
        });

    


        // Función para mostrar errores al usuario
        function mostrarErrores(errores) {
            // Eliminar mensajes de error anteriores
            const erroresAnteriores = document.querySelectorAll('.error-validation');
            erroresAnteriores.forEach(error => error.remove());

            if (errores.length > 0) {
                // Crear contenedor de errores
                const contenedorErrores = document.createElement('div');
                contenedorErrores.className = 'error-validation alert alert-danger';
                contenedorErrores.style.marginBottom = '15px';

                const listaErrores = document.createElement('ul');
                listaErrores.style.margin = '0';
                listaErrores.style.paddingLeft = '20px';

                errores.forEach(error => {
                    const itemError = document.createElement('li');
                    itemError.textContent = error;
                    listaErrores.appendChild(itemError);
                });

                contenedorErrores.appendChild(listaErrores);

                // Insertar al inicio del modal (ajusta el selector según tu HTML)
                const modal = document.querySelector('.modal-body') || document.querySelector('#modalContent');
                if (modal) {
                    modal.insertBefore(contenedorErrores, modal.firstChild);
                }

                return false;
            }
            return true;
        }

        function obtenerDatosClaseHorario(selectedCursoId) {
            let datosCompletos = false; // Inicialmente falso

            // Modalidad
            const modalidadSeleccionada = document.querySelector('input[name=\"modalidad\"]:checked');
            const modalidad = modalidadSeleccionada ? modalidadSeleccionada.value : null;
            const modalidad_id = modalidad === \"presencial\" ? 1 : (modalidad === \"remoto\" ? 2 : null);

            // Tipo de clase
            const tipoClaseSeleccionado = document.querySelector('input[name=\"tipoClase\"]:checked');
            const tipoClase = tipoClaseSeleccionado ? tipoClaseSeleccionado.value : null;
            const tipo = tipoClase === \"normal\" ? 0 : (tipoClase === \"especial\" ? 1 : null);

            // Función para fecha actual en Argentina
            function fechaArgentina(fecha = null) {
                const date = fecha ? new Date(fecha) : new Date();
                const fechaArg = new Date(date.toLocaleString(\"en-US\", { timeZone: \"America/Argentina/Buenos_Aires\" }));
                const year = fechaArg.getFullYear();
                const month = String(fechaArg.getMonth() + 1).padStart(2, '0');
                const day = String(fechaArg.getDate()).padStart(2, '0');
                const hours = String(fechaArg.getHours()).padStart(2, '0');
                const minutes = String(fechaArg.getMinutes()).padStart(2, '0');
                const seconds = String(fechaArg.getSeconds()).padStart(2, '0');
                return `\${year}-\${month}-\${day} \${hours}:\${minutes}:\${seconds}`;
            }

            const fecha = fechaArgentina();

            // Inicializamos los campos de horario
            let horario_id = null;
            let horario_inicio = null;
            let horario_fin = null;

            if (tipoClase === \"normal\") {
                // Para clases normales, consideramos datos completos automáticamente
                datosCompletos = true;
            } else if (tipoClase === \"especial\") {
                // Tomamos los valores de los inputs y los limpiamos
                const horaInicio = document.getElementById(\"hora_inicio_custom\")?.value.trim();
                const horaFin = document.getElementById(\"hora_fin_custom\")?.value.trim();

                // Combinamos con la fecha actual si es necesario
                if (horaInicio) horario_inicio = combinarHoraConFechaActual(horaInicio);
                if (horaFin) horario_fin = combinarHoraConFechaActual(horaFin);

                // Verificamos si ambos están completos
                if (horario_inicio && horario_fin) datosCompletos = true;
            }

            // Observación
            const observacionInput = document.getElementById(\"observacion-Modalidad\");
            const observacion = observacionInput ? observacionInput.value.trim() : null;

            // Creamos el objeto data final que se enviará al backend
            const data = {
                curso: selectedCursoId,
                modalidad: modalidad_id,
                fecha: fecha,
                tipo: tipo,
                observacion: observacion,
                hora_inicio_custom: horario_inicio,  
            hora_fin_custom: horario_fin       
            };

            // Solo agregamos horarios si son de clase especial
            if (horario_inicio) data.horario_inicio = horario_inicio;
            if (horario_fin) data.horario_fin = horario_fin;
            if (horario_id !== null) data.horario = horario_id;

            return { data, datosCompletos }; // Retornamos ambos
        }




        // Función para limpiar errores cuando el usuario hace cambios
        function limpiarErrores() {
            const erroresAnteriores = document.querySelectorAll('.error-validation');
            erroresAnteriores.forEach(error => error.remove());
        }

        // Guarda la modalidad
        document.getElementById(\"guardarModalidadBtn\").addEventListener(\"click\", async function () {
            limpiarErrores();

            const tipoClase = document.querySelector('input[name=\"tipoClase\"]:checked')?.value;
            const cursoAEnviar = selectedCursoId; 

            if (!cursoAEnviar) {
                alert(\"No hay curso seleccionado\");
                return;
            }

            if (!tipoClase) {
                alert(\"Debe seleccionar un tipo de clase\");
                return;
            }

            // VALIDACIÓN FRONTEND
            if (tipoClase === \"normal\" && !tieneHorarios) {
                alert(\"❌ ERROR: No se puede crear clase normal porque el curso no tiene horarios cargados\");
                return;
            }

            const btnGuardar = document.getElementById(\"guardarModalidadBtn\");
            const textoOriginal = btnGuardar.textContent;
            btnGuardar.disabled = true;
            btnGuardar.textContent = \"Guardando...\";

            try {
                let data;

                if (tipoClase === \"normal\") {
                    // CLASE NORMAL: El servidor valida los horarios
                    console.log(`Creando clase normal para curso \${cursoAEnviar}`);
                    
                    const res = await fetch(`crear-clases-automatica/\${cursoAEnviar}`, {
                        method: \"POST\",
                        headers: {
                            \"Content-Type\": \"application/json\",
                            \"Accept\": \"application/json\",
                            \"X-Requested-With\": \"XMLHttpRequest\"
                        }
                    });

                    const responseData = await res.json();
                    console.log('Respuesta del servidor:', responseData);

                    // MANEJO ESPECÍFICO DE ERRORES DE VALIDACIÓN
                    if (!res.ok || responseData.status === 'error') {
                        const errors = responseData.errors || ['Error desconocido'];
                        const codigoError = responseData.codigo_error || 'DESCONOCIDO';
                        
                        console.error(`Error \${codigoError}:`, errors);
                        
                        switch (codigoError) {
                            case 'SIN_HORARIOS':
                                alert(\"❌ El servidor confirmó que este curso no tiene horarios configurados.\\n\" +
                                    \"No se puede crear una clase normal.\\n\\n\" +
                                    \"💡 Opciones:\\n\" +
                                    \"- Configure horarios para el curso\\n\" +
                                    \"- Cree una clase especial con horarios personalizados\");
                                
                                // Actualizar estado local
                                tieneHorarios = false;
                                mostrarMensajeNoHorarios();
                                break;
                                
                            case 'HORARIOS_INCOMPLETOS':
                            case 'HORARIOS_INVALIDOS':
                                alert(\"❌ Los horarios del curso tienen problemas:\\n\" + errors.join('\\n') + 
                                    \"\\n\\n💡 Por favor, revise y corrija los horarios del curso.\");
                                break;
                                
                            case 'CURSO_NO_ENCONTRADO':
                                alert(\"❌ El curso no fue encontrado. Por favor, actualice la página.\");
                                break;
                                
                            case 'SIN_ALUMNOS':
                                alert(\"❌ No hay alumnos inscriptos en este curso.\\n\" +
                                    \"Debe tener al menos un alumno para crear clases.\");
                                break;
                                
                            case 'SIN_MODALIDADES':
                                alert(\"❌ No hay modalidades disponibles en el sistema.\\n\" +
                                    \"Contacte al administrador.\");
                                break;
                                
                            default:
                                alert(\"❌ Error del servidor:\\n\" + errors.join('\\n'));
                        }
                        
                        mostrarErrores(errors);
                        return;
                    }

                    // ✅ Clase normal creada correctamente
                    data = responseData;
                    const resumen = data.resumen || {};
                    alert(responseData.message || \"✅ Clase normal creada exitosamente\");

                } else {
                    // CLASE ESPECIAL
                    const { data: payload, datosCompletos } = obtenerDatosClaseHorario(cursoAEnviar);

                    if (!datosCompletos) {
                        mostrarErrores(['Debe completar todos los campos requeridos para la clase especial.']);
                        alert('❌ Por favor completar todos los campos obligatorios');
                        return;
                    }

                    // Validaciones adicionales para clase especial
                    const erroresValidacion = validarDatosClaseEspecial(payload);
                    if (erroresValidacion.length > 0) {
                        mostrarErrores(erroresValidacion);
                        alert('❌ Errores de validación:\\n• ' + erroresValidacion.join('\\n• '));
                        return;
                    }

                    const payloadLimpio = Object.fromEntries(
                        Object.entries(payload).filter(([key, value]) => 
                            value !== null && value !== undefined && value !== ''
                        )
                    );

                    console.log('Enviando clase especial:', payloadLimpio);

                    const res = await fetch('clasehorario', {
                        method: \"POST\",
                        headers: { 
                            \"Content-Type\": \"application/json\",
                            \"Accept\": \"application/json\",
                            \"X-Requested-With\": \"XMLHttpRequest\"
                        },
                        body: JSON.stringify(payloadLimpio),
                    });

                    data = await res.json();
                    console.log('Respuesta clase especial:', data);

                    if (data.status === 'ok') {
                        alert(`✅ \${data.message || 'Clase especial guardada exitosamente'}`);
                    } else {
                        mostrarErrores(data.errors || ['Error desconocido del servidor']);
                        alert('❌ ' + (data.errors || ['Error desconocido']).join('\\n'));
                        return; // No cerrar modal si hay errores
                    }
                }

                // Cerrar modal y recargar
                console.log('Clase creada exitosamente, cerrando modal...');
                cerrarModalidad();
                await mostrarInfoCurso(cursoAEnviar);

            } catch (err) {
                console.error(\"Error completo:\", err);
                const mensajeError = err.message || 'Error de conexión. Intente nuevamente.';
                mostrarErrores([mensajeError]);
                alert(`❌ Error de conexión:\\n\${mensajeError}\\n\\n🔄 Por favor, verifique su conexión e intente nuevamente.`);
            } finally {
                btnGuardar.disabled = false;
                btnGuardar.textContent = textoOriginal;
            }
        });

        //  auxiliar: Validar datos de clase especial
        function validarDatosClaseEspecial(payload) {
            const errores = [];

            // Validaciones obligatorias
            if (!payload.horario_inicio) {
                errores.push('La hora de inicio es obligatoria');
            }

            if (!payload.horario_fin) {
                errores.push('La hora de fin es obligatoria');
            }

            if (!payload.fecha) {
                errores.push('La fecha es obligatoria');
            }

            // Validación de orden de horas usando Date
            if (payload.horario_inicio && payload.horario_fin) {
                const fechaInicio = new Date(payload.horario_inicio);
                const fechaFin = new Date(payload.horario_fin);

                if (fechaInicio >= fechaFin) {
                    console.log(\"hora inicio:\", payload.horario_inicio);
                    console.log(\"hora fin:\", payload.horario_fin);
                    errores.push('La hora de inicio debe ser anterior a la hora de fin');
                }
            }

            // Validar que la fecha no sea en el pasado (solo fecha)
            if (payload.fecha) {
                const fechaClase = new Date(payload.fecha);
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0); // Solo comparar fecha

                if (fechaClase < hoy) {
                    errores.push('No se pueden crear clases en fechas pasadas');
                }
            }

            return errores;
        }

        //  Convertir hora a minutos
        function convertirHoraAMinutos(hora) {
            if (!hora || typeof hora !== 'string') return 0;
            const [horas, minutos] = hora.split(':').map(Number);
            return (horas || 0) * 60 + (minutos || 0);
        }

        // listeners para limpiar errores cuando el usuario hace cambios
        document.addEventListener('change', function(e) {
            if (e.target.matches('input[name=\"modalidad\"], input[name=\"tipoClase\"], #moduloSelect, #hora_inicio_custom, #hora_fin_custom')) {
                limpiarErrores();
            }
        });

    ///Fin de los metodos para guardar el claseHorario y poner asistencia a todos //

    let tieneHorarios = false;

        // Función para cargar los horarios de un curso y mostrar en modal
        function cargarHorariosPorCurso(cursoId) {
            const diaSpan = document.getElementById('dia');
            const resumen = document.getElementById('horarioResumen');
            const detalle = document.getElementById('horarioDetalle');

            detalle.innerHTML = '';
            tieneHorarios = false; // reset

            fetch(`horarios/\${cursoId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        diaSpan.textContent = '-';
                        resumen.textContent = '-';
                        detalle.innerHTML = '<div>No hay horarios</div>';
                        tieneHorarios = false;
                        return;
                    }

                    const diasSemana = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
                    const hoy = diasSemana[new Date().getDay()];
                    diaSpan.textContent = hoy;

                    // Filtrar horarios para hoy
                    const horariosHoy = data.filter(h => h.dia === hoy);

                    if (horariosHoy.length > 0) {
                        tieneHorarios = true; // ✅ Solo si hay horarios hoy
                        resumen.textContent = `\${horariosHoy.length} módulo(s)`;
                        horariosHoy.forEach((h, index) => {
                            const div = document.createElement('div');
                            div.textContent = `Módulo \${index + 1}: \${h.horario_inicio} - \${h.horario_fin}`;
                            detalle.appendChild(div);
                        });
                    } else {
                        tieneHorarios = false; // ❌ No hay horarios hoy
                        resumen.textContent = '-';
                        detalle.innerHTML = '<div>No hay horarios para hoy</div>';
                    }
                })
                .catch(err => {
                    console.error('Error al cargar horarios:', err);
                    diaSpan.textContent = '-';
                    resumen.textContent = '-';
                    detalle.innerHTML = '<div>Error al cargar horarios</div>';
                    tieneHorarios = false;
                });
        }

        function noHaceNada(){ //funcion para no hacer nada
            console.log(\"No hace nada\");
        }

\t</script>

\t";
        // line 2930
        yield "\t<script>
\t
    let asistenciasMarcadas = {};

    function marcarEstadoLabel(estado) {
        const spanEstado = document.querySelector('.estado-text');
        if (spanEstado) {
            spanEstado.textContent = estado;
            spanEstado.className = 'estado-text estado-' + estado.toLowerCase().replace(/\\s/g, '-');
        }
    }

        // Función para actualizar el estado del alumno
        function actualizarEstado(estado, guardar = true) {
            const spanEstado = document.querySelector('.estado-text');
            spanEstado.textContent = estado;
            spanEstado.className = 'estado-text estado-' + estado.toLowerCase().replace(' ', '-');
            
            const cursadaActual = cursosData[selectedCursoId].cursadas[indiceActual];
            const alumnoId = cursadaActual.alumno.id;
            let observacion = document.getElementById('observacion-input').value || '';
            
            // Mapear estados 
            const estadoAPresentismoId = {
            'Presente': 1,
            'Ausente': 2, 
            'Media falta': 3,
            'Justificada': 4,
            'Ausente justificado': 5  
            };
            
            // Guardar en el objeto temporal con el presentismo_id correcto
            asistenciasMarcadas[alumnoId] = {
                cursada_id: cursadaActual.id,
                presentismo_id: estadoAPresentismoId[estado],
                observacion: observacion
            };
            
            if (guardar) {
                guardarAsistencias();
                const confirmacion = document.getElementById('confirmacion');
                confirmacion.style.visibility = 'visible';
                confirmacion.textContent = '✅ Datos guardados correctamente';
                setTimeout(() => {
                    confirmacion.style.visibility = 'hidden';
                }, 2000);
            }
            
            actualizarContadorPresentes();
        }

        // Función para guardar las asistencias marcadas
        function obtenerFechaLocal() {
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0');
            const dd = String(hoy.getDate()).padStart(2, '0');
            return `\${yyyy}-\${mm}-\${dd}`;
        }

        function actualizarAlumnos(){  
            actualizarTablaAsistencias();
        }

        async function actualizarTablaAsistencias() {
        try {
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                console.log('No hay claseHorarioId para el curso actual:', selectedCursoId);
                return;
            }

            // URL construida dinámicamente en JS
            const rutaActualizarLista = `actualizar-lista-alumnos/\${selectedCursoId}/\${claseHorarioIdActual}`;

            const response = await fetch(rutaActualizarLista);
            const result = await response.json();

            if (!response.ok || result.status === 'error') {
                console.warn(result.errors ? result.errors.join(\", \") : \"Error al obtener asistencias\");
                return;
            }

            // Actualizar cursosData si existe
            if (cursosData && cursosData[selectedCursoId]) {
                cursosData[selectedCursoId].cursadas = result.data.map(cursada => ({
                    id: cursada.id,
                    alumno: {
                        id: cursada.id,
                        nombre: cursada.nombre,
                        apellido: cursada.apellido,
                        dni: cursada.dni
                    },
                    asistencias: [{
                        presentismo: cursada.presentismo || 'No marcado',
                        observacion: cursada.observacion || ''
                    }]
                }));
            }

            const tbody = document.querySelector('.curso-tabla tbody');
            if (!tbody) {
                console.error('No se encontró el tbody de la tabla');
                return;
            }

            // Preservar la posición de scroll
            const tablaWrapper = document.querySelector('.tabla-alumnos-wrapper');
            const scrollTop = tablaWrapper ? tablaWrapper.scrollTop : 0;

            tbody.innerHTML = '';

            result.data.forEach(cursada => {
                const presentismo = cursada.presentismo || 'No marcado';
                const observacion = cursada.observacion || '';

                const row = document.createElement('tr');
                row.classList.add('fila-alumno');
                row.dataset.id = cursada.id;

                row.innerHTML = `
                    <td class=\"alumno-nombre\">\${cursada.nombre}</td>
                    <td class=\"alumno-apellido\">\${cursada.apellido}</td>
                    <td class=\"alumno-dni\">\${cursada.dni}</td>
                    <td class=\"alumno-asistencia\">
                        <select class=\"select-asistencia\">
                            <option value=\"No marcado\" \${presentismo === 'No marcado' ? 'selected' : ''}>No marcado</option>
                            <option value=\"Presente\" \${presentismo === 'Presente' ? 'selected' : ''}>Presente</option>
                            <option value=\"Ausente\" \${presentismo === 'Ausente' ? 'selected' : ''}>Ausente</option>
                            <option value=\"Media falta\" \${presentismo === 'Media falta' ? 'selected' : ''}>Media falta</option>
                            <option value=\"Justificada\" \${presentismo === 'Justificada' ? 'selected' : ''}>Justificada</option>
                            <option value=\"Ausente justificado\" \${presentismo === 'Ausente justificado' ? 'selected' : ''}>Ausente justificado</option>
                        </select>
                    </td>
                    <td class=\"alumno-observacion\">
                        <input type=\"text\" class=\"input-observacion\" value=\"\${observacion}\" placeholder=\"Escribir...\" />
                    </td>
                    <td class=\"alumnoeditar\">
                        <button onclick=\"guardarAlumno(\${cursada.id})\" class=\"btn-guardar\">
                            Guardar
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });

            // Restaurar la posición de scroll
            if (tablaWrapper) {
                tablaWrapper.scrollTop = scrollTop;
            }

            actualizarContadorPresentes();
            console.log('✅ Tabla actualizada correctamente para curso', selectedCursoId);

        } catch (error) {
            console.error('❌ Error al actualizar tabla:', error);
            
            // Mostrar error al usuario si es necesario
            const tbody = document.querySelector('.curso-tabla tbody');
            if (tbody && tbody.children.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan=\"6\" style=\"text-align: center; color: #e74c3c; padding: 20px;\">
                            Error al cargar los datos de asistencia. 
                            <button onclick=\"actualizarTablaAsistencias()\" style=\"margin-left: 10px;\">
                                Reintentar
                            </button>
                        </td>
                    </tr>
                `;
            }
        }
    }

       async function guardarAsistenciasTabla() {
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                alert(\"⚠️ Error: No se ha creado la clase del día para este curso. Asigne un horario antes.\");
                return;
            }

            const presentismoMap = {
                'Presente': 1,
                'Ausente': 2,
                'Media falta': 3,
                'Justificada': 4,
                'Ausente justificado': 5,
                'No marcado': 6
            };

            const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
            if (!filas.length) {
                alert(\"⚠️ No hay alumnos en la tabla.\");
                return;
            }

            const datosAEnviar = [];

            filas.forEach(row => {
                const cursadaId = row.dataset.id;
                const selectAsistencia = row.querySelector('.select-asistencia');
                const inputObservacion = row.querySelector('.input-observacion');

                if (!cursadaId || !selectAsistencia) return;

                let estadoActual = selectAsistencia.value;
                let observacion = inputObservacion ? inputObservacion.value : null;

                // Override observacion si es \"Ausente justificado\"
                if (estadoActual === 'Ausente justificado') observacion = 'No debe concurrir';

                datosAEnviar.push({
                    cursada_id: cursadaId,
                    claseHorario_id: claseHorarioIdActual,
                    presentismo_id: presentismoMap[estadoActual] || presentismoMap['No marcado'],
                    observacion: observacion
                });
            });

            if (!datosAEnviar.length) {
                alert(\"⚠️ No se encontraron datos para guardar.\");
                return;
            }

            console.log('Datos a enviar:', datosAEnviar);

            try {
                const response = await fetch('/guardar-asistencias', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(datosAEnviar)
                });

                if (!response.ok) {
                    const text = await response.text();
                    throw new Error(`Error \${response.status}: \${text}`);
                }

                const result = await response.json();
                console.log('✅ Respuesta del servidor:', result);
                alert(\"✅ Asistencias guardadas correctamente\");

                // Actualizar tabla y contadores
                actualizarTablaAsistencias();

            } catch (error) {
                console.error(\"❌ Error al guardar asistencias:\", error);
                alert(\"❌ Error al guardar: \" + error.message);
            }
        }




\t// Función 2.0 para el contador de presentes
       // Función corregida para el contador de presentes
function actualizarContadorPresentes() {
    const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
    let presentes = 0;
    let total = filas.length;
    
    filas.forEach(fila => {
        // Buscar el select de asistencia en lugar del span
        const selectAsistencia = fila.querySelector('.select-asistencia');
        if (selectAsistencia) {
            const estado = selectAsistencia.value.toLowerCase();
            // Contar como presente: \"presente\", \"media falta\" y \"justificada\"
            if (estado === 'presente' || estado === 'media falta' || estado === 'justificada') {
                presentes++;
            }
        }
    });
    
    const totalPresentes = document.querySelector('.total-presentes');
    if (totalPresentes) {
        totalPresentes.textContent = `Total alumnos: \${total} | Presentes: \${presentes}`;
    }
    
    console.log(`Contador actualizado: \${presentes}/\${total} presentes`);
}

// También necesitas agregar el listener para que se actualice automáticamente
// cuando cambien los selects
document.addEventListener('change', function(event) {
    if (event.target.classList.contains('select-asistencia')) {
        // Pequeña pausa para asegurar que el DOM se actualice
        setTimeout(() => {
            actualizarContadorPresentes();
        }, 50);
    }
});

// Función alternativa si quieres ser más específico sobre qué contar como \"presente\"
function actualizarContadorPresentesEspecifico() {
    const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
    let presentes = 0;
    let mediasFaltas = 0;
    let justificadas = 0;
    let ausentes = 0;
    let ausentesJustificados = 0;
    let noMarcados = 0;
    let total = filas.length;
    
    filas.forEach(fila => {
        const selectAsistencia = fila.querySelector('.select-asistencia');
        if (selectAsistencia) {
            const estado = selectAsistencia.value.toLowerCase();
            switch(estado) {
                case 'presente':
                    presentes++;
                    break;
                case 'media falta':
                    mediasFaltas++;
                    break;
                case 'justificada':
                    justificadas++;
                    break;
                case 'ausente':
                    ausentes++;
                    break;
                case 'ausente justificado':
                    ausentesJustificados++;
                    break;
                default:
                    noMarcados++;
            }
        }
    });
    
    // Contar presentes efectivos (presente + media falta + justificada)
    const presentesEfectivos = presentes + mediasFaltas + justificadas;
    
    const totalPresentes = document.querySelector('.total-presentes');
    if (totalPresentes) {
        // Puedes elegir qué mostrar:
        // Opción 1: Solo presentes efectivos
        totalPresentes.textContent = `Total alumnos: \${total} | Presentes: \${presentesEfectivos}`;
        
        // Opción 2: Desglose completo (descomenta si prefieres esto)
        // totalPresentes.textContent = `Total: \${total} | Presentes: \${presentes} | M.Faltas: \${mediasFaltas} | Justif.: \${justificadas} | Ausentes: \${ausentes}`;
    }
    
    console.log('Desglose de asistencias:', {
        total,
        presentes,
        mediasFaltas,
        justificadas,
        ausentes,
        ausentesJustificados,
        noMarcados,
        presentesEfectivos
    });
}
    // Función para obtener la fecha actual en Argentina
    function obtenerFechaArgentina() {
        const ahora = new Date();
        
        // Convertir a zona horaria de Argentina
        const fechaArgentina = new Date(ahora.toLocaleString(\"en-US\", {
            timeZone: \"America/Argentina/Buenos_Aires\"
        }));
        
        const dia = String(fechaArgentina.getDate()).padStart(2, '0');
        const mes = String(fechaArgentina.getMonth() + 1).padStart(2, '0');
        const anio = fechaArgentina.getFullYear();
        
        return `\${dia}/\${mes}/\${anio}`;
    }


    // Función para actualizar todos los elementos con clase 'fecha-actual'
    function actualizarTodasLasFechas() {
        const fechaFormateada = `Fecha: \${obtenerFechaArgentina()}`;
        
        // Buscar todos los elementos con clase 'fecha-actual'
        const elementosFecha = document.querySelectorAll('.fecha-actual');
        
        elementosFecha.forEach(elemento => {
            elemento.textContent = fechaFormateada;
        });
        
        console.log(`Fecha actualizada en \${elementosFecha.length} elementos: \${fechaFormateada}`);
    }
    document.addEventListener('DOMContentLoaded', () => {
        actualizarTodasLasFechas();
        
        // También actualizar cada vez que se muestre un modal o sección
        // para asegurar que siempre esté actualizada
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && 
                    mutation.attributeName === 'style') {
                    const target = mutation.target;
                    if (target.style.display === 'block' || 
                        target.style.display === '' || 
                        target.style.display === 'flex') {
                        // Pequeño delay para asegurar que el DOM esté renderizado
                        setTimeout(actualizarTodasLasFechas, 100);
                    }
                }
            });
        });
        
        // Observar cambios en elementos que pueden contener fechas
        const contenedores = document.querySelectorAll('#ListaNueva, .curso-container');
        contenedores.forEach(contenedor => {
            observer.observe(contenedor, {
                attributes: true,
                attributeFilter: ['style']
            });
        });
    });

    // Función específica para actualizar fecha al mostrar modales/secciones
    function actualizarFechaAlMostrar() {
        setTimeout(actualizarTodasLasFechas, 50);
    }
      
        
        document.addEventListener('DOMContentLoaded', () => { // Selecciona los campos de búsqueda
            const dniBuscar = document.getElementById('dni-buscar');
            const nombreBuscar = document.getElementById('nombre-buscar');
            const apellidoBuscar = document.getElementById('apellido-buscar');
            // Agrega eventos de entrada (input) a cada campo
            dniBuscar.addEventListener('input', filtrarAlumnos);
            nombreBuscar.addEventListener('input', filtrarAlumnos);
            apellidoBuscar.addEventListener('input', filtrarAlumnos);
            function filtrarAlumnos() { // Obtén los valores de los campos de búsqueda
                const dniValor = dniBuscar.value.toLowerCase();
                const nombreValor = nombreBuscar.value.toLowerCase();
                const apellidoValor = apellidoBuscar.value.toLowerCase();
                // Selecciona todas las filas de la tabla de alumnos
                const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
                // Itera sobre cada fila y verifica si coincide con los criterios de búsqueda
                filas.forEach(fila => {
                    const dni = fila
                        .querySelector('.alumno-dni')
                        .textContent
                        .toLowerCase();
                    const nombre = fila
                        .querySelector('.alumno-nombre')
                        .textContent
                        .toLowerCase();
                    const apellido = fila
                        .querySelector('.alumno-apellido')
                        .textContent
                        .toLowerCase();
                    // Verifica si la fila coincide con los valores de búsqueda
                    if ((dni.includes(dniValor) || dniValor === '') && (nombre.includes(nombreValor) || nombreValor === '') && (apellido.includes(apellidoValor) || apellidoValor === '')) {
                        fila.style.display = ''; // Muestra la fila si coincide
                    } else {
                        fila.style.display = 'none'; // Oculta la fila si no coincide
                    }
                });
            }
        });



    //llamado para guardar la claseHorario
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('toggleModalidadBtn');
        const panel = document.getElementById('modalidadPanel');
        const guardarBtn = document.getElementById('guardarModalidadBtn');

        function obtenerFechaActualFormatoISO() {
            const hoy = new Date();
            const anio = hoy.getFullYear();
            const mes = String(hoy.getMonth() + 1).padStart(2, '0');
            const dia = String(hoy.getDate()).padStart(2, '0');
            return `\${anio}-\${mes}-\${dia}`;
        }

\t\t//  SEGUNDO LISTENER - para actualizar tabla después de modalidad
\t\tif (guardarBtn && panel && btn) {
\t\t\tguardarBtn.addEventListener('click', async() => {
\t\t\t\t// Esperar un poco para que el primer listener termine
\t\t\t\tsetTimeout(async () => {
\t\t\t\t\tconst seleccionado = document.querySelector('input[name=\"modalidad\"]:checked');
\t\t\t\t\tconst modalidad = seleccionado ? seleccionado.value : null;
\t\t\t\t\tconst observacion = document.getElementById('observacion-Modalidad').value.trim();
\t\t\t\t\tconst fecha = obtenerFechaActualFormatoISO();


\t\t\t\t\tconsole.log('Modalidad:', modalidad);
\t\t\t\t\tconsole.log('Observación:', observacion);
\t\t\t\t\tconsole.log('Fecha:', fecha);
\t\t\t\t\tconsole.log('Curso ID:', selectedCursoId);

\t\t\t\t\t// Cierra el panel
\t\t\t\t\tpanel.classList.remove('abierto');

\t\t\t\t\t//  USAR EL ID YA GUARDADO, MUCHO MUY IMPORTANTE
\t\t\t\t\tconsole.log('=== DEBUGGING CLASE HORARIO ID ===');
\t\t\t\t\tconsole.log('window.selectedClaseHorarioId:', window.selectedClaseHorarioId);
\t\t\t\t\tconsole.log('claseHorarioId global:', claseHorarioId);

\t\t\t\t\tconst claseHorarioIdFinal = window.selectedClaseHorarioId || claseHorarioId;
\t\t\t\t\tconsole.log('claseHorarioId final usado:', claseHorarioIdFinal);
\t\t\t\t\tif (claseHorarioIdFinal) {
\t\t\t\t\t\tawait actualizarTablaPorClase(selectedCursoId, claseHorarioIdFinal);
\t\t\t\t\t\tmostrarInformacionHorario(claseHorarioIdFinal);
\t\t\t\t\t\t
\t\t\t\t\t}
\t\t\t\t}, 500); // Esperar 500ms para que termine el primer listener
\t\t\t});
\t\t}
\t});

        async function actualizarTablaPorClase(cursoId, claseHorarioId) {
            try {
                const url = `actualizar-lista-alumnos/\${cursoId}/\${claseHorarioId}`;
                const response = await fetch(url);
                const result = await response.json();

                const tbody = document.querySelector('.tabla-alumnos-wrapper tbody');
                tbody.innerHTML = ''; // Limpiamos filas actuales

                let totalPresentes = 0;

                result.data.forEach(alumno => {
                    const tr = document.createElement('tr');
                    tr.classList.add('fila-alumno');

                    // Nombre y apellido
                    const tdNombre = document.createElement('td');
                    tdNombre.textContent = alumno.nombre;
                    tdNombre.classList.add('alumno-nombre');

                    const tdApellido = document.createElement('td');
                    tdApellido.textContent = alumno.apellido;
                    tdApellido.classList.add('alumno-apellido');

                    // DNI
                    const tdDni = document.createElement('td');
                    tdDni.textContent = alumno.dni;
                    tdDni.classList.add('alumno-dni');

                    // Asistencia
                    const tdAsistencia = document.createElement('td');
                    tdAsistencia.classList.add('alumno-asistencia');
                    const spanAsistencia = document.createElement('span');
                    spanAsistencia.classList.add('estado-asistencia');

                    const presentismo = alumno.presentismo ? alumno.presentismo.toLowerCase() : '';

                    if (presentismo === 'presente') {
                        spanAsistencia.classList.add('presente');
                        spanAsistencia.textContent = 'Presente'; 
                        totalPresentes++;
                    } else if (presentismo === 'ausente') {
                        spanAsistencia.classList.add('ausente');
                        spanAsistencia.textContent = 'Ausente'; 
                    } else if (presentismo === 'media falta') {
                        spanAsistencia.classList.add('media-falta');
                        spanAsistencia.textContent = 'Media falta';
                    } else if (presentismo === 'justificada') {
                        spanAsistencia.classList.add('justificada');
                        spanAsistencia.textContent = 'Justificada';
                    } else {
                        spanAsistencia.classList.add('no-marcado');
                        spanAsistencia.textContent = 'No marcado';
                    }


                    // Solo mostrar span dentro del td
                    tdAsistencia.appendChild(spanAsistencia);

                    // Observación
                    const tdObservacion = document.createElement('td');
                    tdObservacion.textContent = ''; 
                    tdObservacion.classList.add('alumno-observacion');

                    // Botón editar solo si tiene asistencia marcada
                    const tdOpciones = document.createElement('td');
                    tdOpciones.classList.add('alumno-editar');
                    if (presentismo === 'presente' || presentismo === 'ausente' || presentismo === 'media falta' || presentismo === 'justificada') {
                    
                    // este estilo lo puse asi porque no lo toma el css, no tengo idea del motivo
                        tdOpciones.innerHTML = `
                            <button style=\"background-color: #4666c7; color: white; border: 1px solid #2a4365; border-radius: 4px; padding: 6px 12px; font-size: 14px; cursor: pointer; transition: all 0.3s ease; text-align: center; display: inline-block;\"
                                    onmouseover=\"this.style.backgroundColor='#1e3549'; this.style.borderColor='#1e3549';\"
                                    onmouseout=\"this.style.backgroundColor='#4666c7'; this.style.borderColor='#2a4365';\">
                                Editar
                            </button>`;
                    }

                    tr.append(tdNombre, tdApellido, tdDni, tdAsistencia, tdObservacion, tdOpciones);
                    tbody.appendChild(tr);
                });

                document.querySelector('.total-presentes').textContent = `Total presentes: \${totalPresentes}`;

            } catch (error) {
                console.error('Error actualizando tabla por claseHorarioId:', error);
            }
        }

        async function mostrarInformacionHorario(claseHorarioId) {
            try {
                const response = await fetch(`clasehorarioById/\${claseHorarioId}`);
                const result = await response.json();

                if (!response.ok || result.status === 'error') {
                    console.warn(result.errors ? result.errors.join(\", \") : \"Error al traer datos\");
                    return;
                }

                // Toma horas: primero top-level, si no hay usa las del objeto 'horario'
                const horaInicio = (result.hora_inicio ?? result?.horario?.horario_inicio) ?? \"--\";
                const horaFin    = (result.hora_fin    ?? result?.horario?.horario_fin)    ?? \"--\";

                // Tipo (false = Normal, true = Especial)
                const tipo = (result.tipo === false || result.tipo === 0) ? \"Normal\" : \"Especial\";

                // Calcular el día
                let dia = \"--\";
                if (tipo === \"Normal\") {
                    dia = result?.horario?.dia ?? \"--\";
                } else {
                    // Sacar día de la semana desde la fecha
                    if (result.fecha) {
                        const fechaObj = new Date(result.fecha);
                        dia = fechaObj.toLocaleDateString(\"es-ES\", { weekday: \"long\" });
                        // Capitalizar la primera letra (por si lo devuelve en minúscula)
                        dia = dia.charAt(0).toUpperCase() + dia.slice(1);
                    }
                }
                // Log para depurar
                const fecha = result.fecha ?? \"--\";
                const modalidad = result.modalidad ?? \"--\";
                const obs = result.observacion ?? \"--\";
                console.log(`📅 Fecha: \${fecha} | 🕒 \${horaInicio}-\${horaFin} | Día: \${dia} | Tipo: \${tipo} | Modalidad: \${modalidad} | Obs: \${obs}`);

            } catch (e) {
                console.error(\"Error al obtener claseHorario:\", e);
            }
        }


        function obtenerFechaLocal() {
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0'); // Mes empieza en 0
            const dd = String(hoy.getDate()).padStart(2, '0');
            return `\${yyyy}-\${mm}-\${dd}`;
        }
\t
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const cursoId = urlParams.get('curso_id');
            if (cursoId) {
                showListaNueva(cursoId);
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const btnGuardar = document.getElementById('enviar');
            if (btnGuardar) {
                btnGuardar.addEventListener('click', () => {
                    guardarAsistencias(); // Llama a tu función de JS
                });
            }
        });

    </script>

    
\t";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "vistasdocente/index.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  3694 => 2930,  3248 => 2486,  3142 => 2382,  3108 => 2350,  3103 => 2348,  2235 => 1483,  2158 => 1409,  2103 => 1357,  2065 => 1322,  2045 => 1305,  1976 => 1239,  1968 => 1234,  1897 => 1165,  1886 => 1159,  1877 => 1155,  1868 => 1153,  1864 => 1152,  1860 => 1151,  1856 => 1150,  1852 => 1149,  1848 => 1148,  1844 => 1147,  1840 => 1146,  1837 => 1145,  1833 => 1144,  1816 => 1130,  1802 => 1119,  1794 => 1113,  1781 => 1106,  1777 => 1105,  1773 => 1104,  1769 => 1103,  1764 => 1101,  1760 => 1100,  1757 => 1099,  1754 => 1097,  1750 => 1095,  1747 => 1094,  1734 => 1087,  1730 => 1086,  1726 => 1085,  1721 => 1083,  1718 => 1082,  1715 => 1081,  1712 => 1080,  1709 => 1079,  1706 => 1078,  1703 => 1077,  1700 => 1076,  1697 => 1075,  1694 => 1074,  1691 => 1073,  1688 => 1072,  1685 => 1071,  1683 => 1070,  1680 => 1069,  1674 => 1068,  1671 => 1067,  1668 => 1066,  1665 => 1065,  1660 => 1064,  1657 => 1063,  1652 => 1062,  1650 => 1061,  1643 => 1059,  1640 => 1058,  1636 => 1057,  1630 => 1053,  1626 => 1051,  1623 => 1050,  1612 => 1048,  1607 => 1047,  1605 => 1046,  1598 => 1042,  1586 => 1033,  1579 => 1028,  1570 => 1024,  1568 => 1023,  1555 => 1017,  1543 => 1008,  1539 => 1006,  1536 => 1005,  1533 => 1004,  1529 => 1002,  1524 => 1000,  1519 => 999,  1517 => 998,  1512 => 996,  1508 => 995,  1502 => 994,  1497 => 993,  1492 => 992,  1486 => 988,  1476 => 980,  1456 => 963,  1450 => 960,  1436 => 949,  1430 => 946,  1424 => 943,  1407 => 933,  1400 => 930,  1396 => 929,  1215 => 750,  1201 => 749,  1197 => 748,  1193 => 747,  1189 => 746,  1185 => 745,  1181 => 744,  1177 => 743,  1173 => 742,  1169 => 741,  1165 => 740,  1159 => 739,  1155 => 738,  1151 => 737,  1148 => 736,  1131 => 735,  1124 => 731,  1120 => 730,  899 => 511,  885 => 510,  881 => 509,  877 => 508,  873 => 507,  869 => 506,  865 => 505,  861 => 504,  857 => 503,  853 => 502,  849 => 501,  843 => 500,  839 => 499,  835 => 498,  832 => 497,  815 => 496,  808 => 492,  804 => 491,  763 => 452,  759 => 450,  751 => 447,  748 => 446,  746 => 445,  740 => 441,  727 => 440,  614 => 336,  600 => 335,  596 => 334,  592 => 332,  578 => 331,  574 => 330,  570 => 328,  556 => 327,  552 => 326,  547 => 324,  543 => 323,  539 => 322,  535 => 321,  532 => 320,  515 => 319,  509 => 316,  505 => 315,  501 => 314,  497 => 313,  492 => 311,  489 => 310,  472 => 309,  467 => 307,  463 => 306,  459 => 305,  455 => 304,  451 => 303,  446 => 302,  429 => 301,  133 => 9,  120 => 8,  107 => 6,  103 => 5,  90 => 4,  66 => 2,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}
{% block title %}DOCENTES
{% endblock %}
{% block stylesheets %}
{{ parent() }}
    <link rel=\"stylesheet\" href=\"{{ asset('css/Vistasdocente.css') }}\">
    {% endblock %}
{% block javascripts %}
    {{ parent() }}
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.1/xlsx.full.min.js\"> </script>
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js\"></script>
    <script src=\"https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js\"></script>

<script>
// Variable global para guardar el ID de la claseHorario actual
let claseHorarioId = null;
let claseHorarioIds = {};
let selectedCursoId = null;
// OBTENER FECHA ACTUAL
function obtenerFechaActual() {
    const hoy = new Date();
    const dia = String(hoy.getDate()).padStart(2, '0');
    const mes = String(hoy.getMonth() + 1).padStart(2, '0');
    const anio = String(hoy.getFullYear()).slice(-2); // Obtener solo los últimos dos dígitos del año
    return `\${dia}-\${mes}-\${anio}`;
}

// Función para descargar como Excel
function DescargarExcel() { // Obtener el contenido HTML de la tabla
    const tablaHTML = document.querySelector(\"#EstadisticasModal\");
    // Eliminar la fecha de la tabla antes de exportarla
    const fechaElement = document.querySelector('.Fechadehoy');
    const fechaOriginal = fechaElement.textContent;
    fechaElement.textContent = '';
    // Convertir la tabla HTML a un libro de Excel
    const wb = XLSX.utils.table_to_book(tablaHTML);
    fechaElement.textContent = fechaOriginal;
    const fechaActual = obtenerFechaActual();
    XLSX.writeFile(wb, `estadisticas_curso_\${fechaActual}.xlsx`);
}


// Función para descargar como PDF
function DescargarPdf() { // Crear un nuevo documento PDF con jsPDF en orientación horizontal (landscape)
    const {jsPDF} = window.jspdf;
    const doc = new jsPDF('landscape', 'mm', 'a4');
    // A4 horizontal
    // Obtener la fecha actual
    const fechaActual = obtenerFechaActual();
    const tabla = document.querySelector(\"#EstadisticasModal\");
    const margenIzquierdo = 10;
    const margenSuperior = 10;
    html2canvas(tabla, {scale: 1.2}).then((canvas) => {
    const imgData = canvas.toDataURL(\"image/png\");
    const imgWidth = doc
    .internal
    .pageSize
    .width - margenIzquierdo * 2;
    const imgHeight = (canvas.height * imgWidth) / canvas.width;
    doc.addImage(imgData, \"PNG\", margenIzquierdo, margenSuperior, imgWidth, imgHeight);
    // Guardar el archivo PDF
    doc.save (`estadisticas_curso_\${fechaActual}.pdf`);
    });
}


    function showCursoCursada(cursoId) {
    // 🔹 Cerrar cualquier lista de asistencia abierta
    const listasAbiertas = document.querySelectorAll('#ListaNueva');
    listasAbiertas.forEach(lista => lista.style.display = 'none');

    // No cerramos los selects para no romper la vista
    // cerrarModalAsignatura();

    // Oculta solo contenedores de cursos anteriores si existen
    const tablesToHide = document.querySelectorAll('.curso-tabla, .contenedor_curso_cursada');
    tablesToHide.forEach(table => table.style.display = 'none');

    // Muestra el contenedor del curso específico
    const cursadaContenedor = document.getElementById(`contenedorCursoCursada_\${cursoId}`);
    if (cursadaContenedor) cursadaContenedor.style.display = 'block';

    // Oculta buscador general si existe
    const search = document.getElementById('searchs');
    if (search) search.style.display = 'none';

    // Muestra botón de volver
    const backButton = document.getElementById('backButton');
    if (backButton) {
        backButton.style.display = 'inline-block';
        backButton.onclick = function () {
            hideCursoCursada(cursoId);
        };
    }
}





function hideCursoCursada(cursoId) {
    // Oculta el contenedor específico
    let cursadaContenedor = document.getElementById(`contenedorCursoCursada_\${cursoId}`);
    if (cursadaContenedor) {
        cursadaContenedor.style.display = 'none';
    }

    // Muestra tabla principal
    let cursoTable = document.getElementById('tablaTecnicaturas');
    if (cursoTable) {
        cursoTable.style.display = '';
    }

    // Restaura buscador
    let search = document.getElementById('searchs');
    if (search) {
        search.style.display = '';
    }

    // Oculta botón de volver
    let backButton = document.getElementById('backButton');
    if (backButton) {
        backButton.style.display = 'none';
    }
}


// FUNCIÓN PARA ABRIR EL MODAL DE ASISTENCIA SEGUN EL CURSO 
  async function showListaNueva(cursoId) {
        selectedCursoId = cursoId;  
        claseHorarioIds[cursoId] = null; 

        try {
            // 🔹 Cerrar cualquier contenedor de \"CursoCursada\" abierto
            const cursoCursadasAbiertas = document.querySelectorAll('.contenedor_curso_cursada');
            cursoCursadasAbiertas.forEach(c => c.style.display = 'none');

            // Mostrar info del curso y cargar horarios
            await mostrarInfoCurso(cursoId); 
            cargarHorariosPorCurso(cursoId);

            // Obtener alumnos
            const response = await fetch(`obtener-alumnos/\${cursoId}`);
            if (!response.ok) throw new Error('Error al obtener alumnos');
            const data = await response.json();

            actualizarDatosCurso(cursoId);

            // Limpiar la tabla de alumnos
            const tbody = document.querySelector('.curso-tabla tbody');
            if (!tbody) {
                console.error('No se encontró el tbody de la tabla de alumnos');
                return;
            }
            tbody.innerHTML = '';

            if (!data.data || data.data.length === 0) {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td colspan=\"6\" style=\"text-align: center; padding: 20px; color: #666;\">
                        No hay alumnos inscritos en este curso
                    </td>
                `;
                tbody.appendChild(row);
            } else {
                data.data.forEach(alumno => {
                    const cursadaId = alumno.cursada_id || alumno.id;

                    const cursadasCurso = cursosData?.[selectedCursoId]?.cursadas || [];
                    const cursada = cursadasCurso.find(c => c.id == cursadaId);

                    let asistencia = cursada?.asistencias?.[0]?.presentismo || 'No marcado';
                    let observacion = cursada?.asistencias?.[0]?.observacion || '';

                    const row = document.createElement('tr');
                    row.classList.add('fila-alumno');
                    row.dataset.id = cursadaId;

                    row.innerHTML = `
                        <td class=\"alumno-nombre\">\${alumno.nombre || \"\"}</td>
                        <td class=\"alumno-apellido\">\${alumno.apellido || \"\"}</td>
                        <td class=\"alumno-dni\">\${alumno.dni || alumno.dniPasaporte || \"\"}</td>
                        <td class=\"alumno-asistencia\">
                            <select class=\"select-asistencia\">
                                <option value=\"No marcado\" \${asistencia === 'No marcado' ? 'selected' : ''}>No marcado</option>
                                <option value=\"Presente\" \${asistencia === 'Presente' ? 'selected' : ''}>Presente</option>
                                <option value=\"Ausente\" \${asistencia === 'Ausente' ? 'selected' : ''}>Ausente</option>
                                <option value=\"Justificada\" \${asistencia === 'Justificada' ? 'selected' : ''}>Justificada</option>
                                <option value=\"Ausente justificado\" \${asistencia === 'Ausente justificado' ? 'selected' : ''}>Ausente justificado</option>
                            </select>
                        </td>
                        <td class=\"alumno-observacion\">
                            <input type=\"text\" class=\"input-observacion\" value=\"\${observacion}\" placeholder=\"Escribir...\" />
                        </td>
                        <td class=\"alumnoeditar\">
                            <button onclick=\"guardarAlumno(\${cursadaId})\" class=\"btn-guardar\">
                                Guardar
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            }

            // Actualizar contador
            const totalPresentes = document.querySelector('.total-presentes');
            if (totalPresentes) {
                const totalAlumnos = data.data ? data.data.length : 0;
                totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
            }

            // Mostrar la tabla moderna de alumnos
            const listaNueva = document.getElementById('ListaNueva');
            if (listaNueva) listaNueva.style.display = 'block';

            // Actualizar asistencias si hay horario
            if (claseHorarioIds[cursoId]) {
                await actualizarTablaAsistencias();
            }

            await mostrarInfoCurso(cursoId);
            actualizarFechaAlMostrar();

            console.log('showListaNueva completado exitosamente para curso', cursoId);

        } catch (error) {
            console.error('Error al mostrar la lista nueva:', error);
            alert('Error al cargar la lista de alumnos: ' + error.message);
        }
    }



   function hideListaNueva() { 
        // Ocultar sección de ListaNueva
        const lista = document.getElementById('ListaNueva');
        if (lista) lista.style.display = 'none';

        // Mostrar los selects de filtrado nuevamente
        if (selectTecnicaturas) selectTecnicaturas.style.display = 'block';
        if (selectComisiones) selectComisiones.style.display = 'block';
        if (selectMaterias) selectMaterias.style.display = 'block';

        // Mostrar el contenedor de filtro (si lo usas)
        const contenedorFiltro = document.getElementById('contenedorFiltro');
        if (contenedorFiltro) contenedorFiltro.style.display = 'flex';

        // Ocultar el botón \"Volver\"
        const backButton = document.getElementById('backButton');
        if (backButton) backButton.style.display = 'none';
    }



// FUNCIÓN PARA ACTUALIZAR LOS DATOS DEL CURSO
function actualizarDatosCurso(cursoId) {
    // Buscar los datos del curso en cursosData
    const curso = cursosData[cursoId];
    
    if (!curso) {
        console.error('No se encontraron datos para el curso ID:', cursoId);
        return;
    }

    // Buscar específicamente dentro del contenedor ListaNueva
    const contenedorListaNueva = document.getElementById('ListaNueva');
    
    if (!contenedorListaNueva) {
        console.error('No se encontró el contenedor ListaNueva');
        return;
    }

    // Actualizar el nombre de la asignatura (primer span del primer h2)
    const asignaturaSpan = contenedorListaNueva.querySelector('h2.curso-subtitulo span');
    if (asignaturaSpan) {
        asignaturaSpan.textContent = curso.asignatura || 'Asignatura no disponible';
    }

    // Actualizar año y comisión (spans del h3)
    const comisionSubtitulo = contenedorListaNueva.querySelector('h3.curso-subtitulo');
    if (comisionSubtitulo) {
        const spans = comisionSubtitulo.querySelectorAll('span');
        if (spans.length >= 2) {
            spans[0].textContent = curso.anio || '--';
            spans[1].textContent = curso.comision || '--';
        }
    }

    console.log('Datos del curso actualizados:', {
        id: cursoId,
        asignatura: curso.asignatura,
        anio: curso.anio,
        comision: curso.comision,
        tecnicatura: curso.tecnicatura
    });
}
\t

// Función para actualizar el estado de asistencia
const cursosData = {
    {% for curso in cursos %}
        {{ curso.id }} : {
            id: {{ curso.id }},
            asignatura: \"{{ curso.asignatura.nombre|e('js') }}\",
            anio: \"{{ curso.comision.anio|e('js') }}\",
            comision: \"{{ curso.comision.comision|e('js') }}\",
            tecnicatura: \"{{ curso.comision.tecnicatura.nombre|e('js') }}\",
            cursadas: [
                {% for cursada in curso.cursadas %}
                    {
                        id: {{ cursada.id }},
                        alumno: {
                            id: {{ cursada.alumno.id }},
                            nombre: \"{{ cursada.alumno.nombre|e('js') }}\",
                            apellido: \"{{ cursada.alumno.apellido|e('js') }}\",
                            dni: \"{{ cursada.alumno.dniPasaporte|e('js') }}\"
                        },
                        asistencias: [
                            {% for asistencia in cursada.getAsistencias %}
                                {
                                    id: {{ asistencia.id }},
                                    fecha: \"{{ asistencia.claseHorario.fecha|date('Y-m-d') }}\",
                                    presentismo: \"{{ asistencia.presentismo.descripcion|e('js') }}\",
                                    observacion: \"{{ asistencia.observacion|e('js') }}\"
                                }
                                {% if not loop.last %},{% endif %}
                            {% endfor %}
                        ]
                    }
                    {% if not loop.last %},{% endif %}
                {% endfor %}
            ]
        }
        {% if not loop.last %},{% endif %}
    {% endfor %}
};
\t
\t
    //tabla de porcentajes
\tfunction llenarTablaPorcentaje(cursoId) {
        const curso = cursosData[cursoId];
        if (! curso) {
            console.error('Curso no encontrado');
        return;
        }

        const tbody = document.querySelector('#EstadisticasModal tbody');
        tbody.innerHTML = ''; // Limpia la tabla
        const nombreCurso = curso.asignatura || 'Nombre no disponible';
        const tecnicatura = curso.tecnicatura || '---';
        const anio = curso.anio || '---';
        const comision = curso.comision || '---';

        document.querySelector('.nombre-tecnicatura').textContent = tecnicatura;
        document.querySelector('.anio-comision').textContent = `Año: \${anio}° Comisión: \${comision}`;
        document.querySelector('.nombre-asignatura').textContent = nombreCurso;

        const hoy = new Date();
        const dia = String(hoy.getDate()).padStart(2, '0');
        const mes = String(hoy.getMonth() + 1).padStart(2, '0');
        const anioFecha = hoy.getFullYear();
        const fechaActual = `Fecha: \${dia}/\${mes}/\${anioFecha}`;
        document.querySelector('.Fechadehoy').textContent = fechaActual;

        fetch (`estadisticas/\${cursoId}`)
            .then(response => {
            if (!response.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            return response.json();
            })
            .then(data => {
            if (!data || data.length === 0) 
                return;

            data.forEach(cursada => {
                const total = cursada.estadisticas.total;
                const presentes = cursada.estadisticas.presentes;
                const ausentes = cursada.estadisticas.ausentes;
                const mediaFaltas = cursada.estadisticas.media_faltas;
                const justificadas = cursada.estadisticas.justificadas;

                //Calcula porcentaje de Presente + Justificada, no rompan nada
                const porcentajePresenteJustificada = total > 0 
                    ? ((presentes + justificadas) / total * 100).toFixed(2) 
                    : 0;

                const fila = document.createElement('tr');
                fila.innerHTML = `
                    <td>\${cursada.nombre}</td>
                    <td>\${cursada.apellido}</td>
                    <td>\${cursada.dni}</td>
                    <td>\${presentes}</td>
                    <td>\${ausentes}</td>
                    <td>\${mediaFaltas}</td>
                    <td>\${justificadas}</td>
                    <td>\${total}</td>
                    <td>\${cursada.estadisticas.porcentaje_presente}%</td>
                    <td>\${cursada.estadisticas.porcentaje_ausente}%</td>
                    <td>\${cursada.estadisticas.porcentaje_justificada}%</td>
                    <td>\${porcentajePresenteJustificada}%</td> 
                `;
                tbody.appendChild(fila);
            });

            })
            .catch(error => {
            console.error('Error al cargar estadísticas:', error);
            });
\t}

\tfunction abrirPorcentaje() {
        const modal = document.getElementById('modalporcentaje');
        const lista = document.getElementById('ListaNueva');
        if (modal) 
            modal.style.display = 'block';

        if (lista) 
            lista.style.display = 'none';

        if (selectedCursoId !== undefined) {
            llenarTablaPorcentaje(selectedCursoId);
        }
\t}

\tfunction cerrarPorcentaje() {
        const modal = document.getElementById('modalporcentaje');
        const lista = document.getElementById('ListaNueva');
        if (modal) 
            modal.style.display = 'none';

        if (lista) 
            lista.style.display = 'block';

\t}
</script>

\t{% endblock %}

\t{% block body %}
\t
    <!--TABLA PRINCIPAL Docente \tAsignatura \tComision \tTecnicatura \tAsistencias \tNotas -->

\t<div id=\"body-vistas\">
\t{% if is_granted('ROLE_DOCENTE') %}
        <h1 id=\"vistas\">
            Panel del Docente — {{ app.user.persona.apellido }}, {{ app.user.persona.nombre }}
        </h1>
    {% else %}
        <h1 id=\"vistas\">Central Docente/s</h1>
    {% endif %}
       
    <!-- Inicio tabla experimento -->
<!-- TABLA DE TECNICATURAS PARA ACCEDER A COMISIONES -->

    <button id=\"btnVolver\" style=\"display:none;\" onclick=\"volver()\">Volver</button>

    <div class=\"form-selector-tecnicaturas\">
        <div>
            <label for=\"tablaTecnicaturas\">Seleccionar Tecnicatura:</label>
            <select class=\"select-tecnicatura\" id=\"tablaTecnicaturas\">
                <option value=\"\">-- Selecciona una Tecnicatura --</option>
            </select>
        </div>
        
        <div>
            <label for=\"tablaAsignatura\">Seleccionar comision:</label>
            <select class=\"select-asignatura\" id=\"tablaAsignatura\" disabled>
                <option value=\"\">-- Selecciona una comision --</option>
            </select>
        </div>
        
        <div>
            <label for=\"tablaMateria\">Seleccionar Materia:</label>
            <select class=\"select-materia\" id=\"tablaMateria\" disabled>
                <option value=\"\">-- Selecciona una Materia --</option>
            </select>
        </div>

        <div>
            <label for=\"selectModulo\">Seleccionar Módulo:</label>
            <select class=\"select-modulo\" id=\"selectModulo\" disabled>
                <option value=\"\">-- Selecciona un Módulo --</option>
                <option value=\"asistencia\">Asistencia</option>
                <option value=\"notas\">Notas</option>
            </select>
        </div>
    </div>

<script>
    const esDocente = {{ is_granted('ROLE_DOCENTE') ? 'true' : 'false' }};
    const docenteIdActual = {{ docente_id ?? 'null' }};

    // Cursadas desde Twig
    const cursadas = [
        {% for cd in cursada_docentes %}
            {
                cursoId: {{ cd.curso.id }},
                docenteId: {{ cd.revista.docente.id }},
                docenteNombre: '{{ cd.revista.docente.persona.nombre }} {{ cd.revista.docente.persona.apellido }}',
                asignaturaNombre: '{{ cd.curso.asignatura.nombre }}',
                anio: '{{ cd.curso.asignatura.anio }}',
                comision: '{{ cd.curso.comision.comision }}',
                estado: {{ cd.curso.comision.estado }},
                turno: '{{ cd.curso.comision.turno.descripcion }}',
                tecnicaturaId: {{ cd.curso.asignatura.tecnicatura.id }},
                tecnicaturaNombre: '{{ cd.curso.asignatura.tecnicatura.nombre }}',
                cupof: '{{ cd.curso.cupof }}'
            }{% if not loop.last %},{% endif %}
        {% endfor %}
    ];

    // Filtrar cursadas si es docente
    const cursadasFiltradas = cursadas.filter(cd => {
        if (!esDocente) return true;
        return parseInt(cd.revista.docenteId) === parseInt(docenteIdActual);
    });

    // Selects
    const selectTecnicaturas = document.getElementById('tablaTecnicaturas');
    const selectComisiones = document.getElementById('tablaAsignatura'); // ahora comisiones
    const selectMaterias = document.getElementById('tablaMateria');
    const selectModulo = document.getElementById('selectModulo');

   // 1. Función para limpiar y deshabilitar selects
    function resetSelect(select, placeholder = '-- Selecciona --') {
        select.innerHTML = `<option value=\"\">\${placeholder}</option>`;
        select.disabled = true;
    }

    // 2. Función para cargar Tecnica­turas
    function cargarTecnicaturas() {
        resetSelect(selectTecnicaturas, '-- Selecciona una Tecnicatura --');

        const tecnicaturasUnicas = new Map();
        cursadasFiltradas.forEach(cd => {
            if (!tecnicaturasUnicas.has(cd.tecnicaturaId)) {
                tecnicaturasUnicas.set(cd.tecnicaturaId, cd.tecnicaturaNombre);
            }
        });

        tecnicaturasUnicas.forEach((nombre, id) => {
            const opt = document.createElement('option');
            opt.value = id;
            opt.textContent = nombre;
            selectTecnicaturas.appendChild(opt);
        });

        selectTecnicaturas.disabled = false;
    }

    // 3. Función para cargar Comisiones según Tecnicatura
    function cargarComisiones(tecnicaturaId) {
        resetSelect(selectComisiones, '-- Selecciona una Comisión --');
        resetSelect(selectMaterias, '-- Selecciona una Materia --');
        resetSelect(selectModulo, '-- Selecciona un Módulo --');

        if (!tecnicaturaId) return;

        const comisionesUnicas = new Map();
        cursadasFiltradas
            .filter(cd => cd.tecnicaturaId == tecnicaturaId)
            .forEach(cd => {
                if (!comisionesUnicas.has(cd.comision)) comisionesUnicas.set(cd.comision, cd);
            });

        comisionesUnicas.forEach(cd => {
            const opt = document.createElement('option');
            opt.value = cd.comision;
            opt.textContent = `\${cd.comision} (Turno: \${cd.turno})`;
            selectComisiones.appendChild(opt);
        });

        selectComisiones.disabled = false;
    }

    // 4. Función para cargar Materias según Tecnicatura + Comisión
    function cargarMaterias(tecnicaturaId, comision) {
        resetSelect(selectMaterias, '-- Selecciona una Materia --');
        resetSelect(selectModulo, '-- Selecciona un Módulo --');

        if (!tecnicaturaId || !comision) return;

        const materiasUnicas = new Map();
        cursadasFiltradas
            .filter(cd => cd.tecnicaturaId == tecnicaturaId && cd.comision == comision)
            .forEach(cd => {
                if (!materiasUnicas.has(cd.asignaturaNombre)) materiasUnicas.set(cd.asignaturaNombre, cd);
            });

        materiasUnicas.forEach(cd => {
            const opt = document.createElement('option');
            opt.value = cd.cursoId;
            opt.textContent = cd.asignaturaNombre;
            selectMaterias.appendChild(opt);
        });

        selectMaterias.disabled = false;
    }

    function habilitarModulo(cursoId) {
        // Limpiar y volver a agregar opciones de módulo
        selectModulo.innerHTML = `
            <option value=\"\">-- Selecciona un Módulo --</option>
            <option value=\"asistencia\">Asistencia</option>
            <option value=\"notas\">Notas</option>
        `;
        selectModulo.disabled = !cursoId;
    }

    // 6. Función para ejecutar acción según módulo
    function ejecutarModulo(modulo, cursoId) {
        if (!modulo || !cursoId) return;
        if (modulo === 'asistencia') {
            showListaNueva(cursoId);
        } else if (modulo === 'notas') {
            showCursoCursada(cursoId);
        }
    }

    // EVENTOS
    selectTecnicaturas.addEventListener('change', e => {
        const tecnicaturaId = e.target.value;
        cargarComisiones(tecnicaturaId);
    });

    selectComisiones.addEventListener('change', e => {
        const comision = e.target.value;
        const tecnicaturaId = selectTecnicaturas.value;
        cargarMaterias(tecnicaturaId, comision);
    });

    selectMaterias.addEventListener('change', e => {
        const cursoId = e.target.value;
        habilitarModulo(cursoId);
    });

    selectModulo.addEventListener('change', e => {
        const modulo = e.target.value;
        const cursoId = selectMaterias.value;
        ejecutarModulo(modulo, cursoId);
    });
    // Generar tecnicaturas únicas
    function generarTecnicaturasUnicas() {
        console.log('Generando tecnicaturas con cursadas filtradas:', cursadasFiltradas);
        
        // Verificar si hay cursadas filtradas
        if (cursadasFiltradas.length === 0) {
            console.log('No hay cursadas filtradas para mostrar');
            const tbody = tablaTecnicaturas.querySelector('tbody');
            tbody.innerHTML = '<tr><td colspan=\"3\">No hay tecnicaturas disponibles</td></tr>';
            return;
        }
        
        const tecnicaturasUnicasMap = new Map();
        
        cursadasFiltradas.forEach(cd => {
            const claveUnica = `\${cd.tecnicaturaId}-\${cd.revista.docenteId}`;
            if (!tecnicaturasUnicasMap.has(claveUnica)) {
                tecnicaturasUnicasMap.set(claveUnica, {
                    tecnicaturaId: cd.tecnicaturaId,
                    tecnicaturaNombre: cd.tecnicaturaNombre,
                    docenteId: cd.revista.docenteId,
                    docenteNombre: cd.revista.docenteNombre
                });
            }
        });
        
        console.log('Tecnicaturas únicas:', Array.from(tecnicaturasUnicasMap.values()));
        
        const tbody = tablaTecnicaturas.querySelector('tbody');
        tbody.innerHTML = '';
        
        const tecnicaturasOrdenadas = Array.from(tecnicaturasUnicasMap.values())
            .sort((a, b) => {
                if (a.tecnicaturaNombre < b.tecnicaturaNombre) return -1;
                if (a.tecnicaturaNombre > b.tecnicaturaNombre) return 1;
                return a.docenteNombre.localeCompare(b.docenteNombre);
            });
        
        tecnicaturasOrdenadas.forEach(tec => {
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td>\${tec.docenteNombre}</td>
                <td>\${tec.tecnicaturaNombre}</td>   
                <td>
                    <button onclick=\"seleccionarTecnicatura(\${tec.tecnicaturaId}, \${tec.docenteId})\" class=\"btn-primary\">
                        Ver Asignaturas
                    </button>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }
    // INICIALIZACIÓN
    document.addEventListener('DOMContentLoaded', cargarTecnicaturas);


   function cerrarModalAsignatura() {
        // Ocultar todas las “tablas” y el buscador
        tablaTecnicaturas.style.display = 'none';
        selectComisiones.style.display = 'none'; // antes tablaAsignatura
        selectMaterias.style.display = 'none';
        contenedorFiltro.style.display = 'none';
        btnVolver.style.display = 'none';

        // Limpiar selects
        selectTecnicaturas.value = '';
        selectComisiones.innerHTML = '<option value=\"\">-- Selecciona una Comisión --</option>';
        selectMaterias.innerHTML = '<option value=\"\">-- Selecciona una Materia --</option>';
        selectModulo.value = '';
        selectModulo.disabled = true;

        // Limpiar filtro de búsqueda
        const inputFiltro = document.getElementById('filtroTecnicatura');
        if (inputFiltro) inputFiltro.value = '';
    }

    // Inicialización al cargar el DOM
    document.addEventListener('DOMContentLoaded', () => {
        console.log('DOM cargado, iniciando generación de tecnicaturas');
        generarTecnicaturasUnicas();
    });

</script>

<button id=\"btnVolver\" style=\"display:none;\" onclick=\"volver()\">Volver</button>

<script>
const esDocente = {{ is_granted('ROLE_DOCENTE') ? 'true' : 'false' }};
const docenteIdActual = {{ docente_id ?? 'null' }};

// Array de cursadas desde Twig
const cursadas = [
    {% for cd in cursada_docentes %}
        {
            cursoId: {{ cd.curso.id }},
            docenteId: {{ cd.revista.docente.id }},
            docenteNombre: '{{ cd.revista.docente.persona.nombre }} {{ cd.revista.docente.persona.apellido }}',
            asignaturaNombre: '{{ cd.curso.asignatura.nombre }}',
            anio: '{{ cd.curso.asignatura.anio }}',
            comision: '{{ cd.curso.comision.comision }}',
            estado: {{ cd.curso.comision.estado }},
            turno: '{{ cd.curso.comision.turno.descripcion }}',
            tecnicaturaId: {{ cd.curso.asignatura.tecnicatura.id }},
            tecnicaturaNombre: '{{ cd.curso.asignatura.tecnicatura.nombre }}',
            cupof: '{{ cd.curso.cupof }}'
        }{% if not loop.last %},{% endif %}
        {% endfor %}
    ];

// DEBUG
console.log('Es docente:', esDocente);
console.log('ID docente actual:', docenteIdActual);
console.log('Cursadas completas:', cursadas);

// Filtrar cursadas si es docente
const cursadasFiltradas = cursadas.filter(cd => {
    if (!esDocente) {
        return true; // Si no es docente, mostrar todas
    }
    // Convertir ambos a número para comparar correctamente
    const resultado = parseInt(cd.revista.docenteId) === parseInt(docenteIdActual);
    console.log(`Comparando: \${cd.revista.docenteId} === \${docenteIdActual} = \${resultado}`);
    return resultado;
});

console.log('Cursadas filtradas:', cursadasFiltradas);

let vistaActual = 'tablaTecnicaturas';
const tablaTecnicaturas = document.getElementById('tablaTecnicaturas');
const tablaAsignatura = document.getElementById('tablaAsignatura');
const tablaDocente = document.getElementById('tablaDocente');
const btnVolver = document.getElementById('btnVolver');
const contenedorFiltro = document.getElementById('contenedorFiltro');
btnVolver.addEventListener('click', () => volver());

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') volver();
});

function mostrarTabla(tabla) {
    // Ocultar todas las “tablas”
    tablaTecnicaturas.style.display = 'none';
    tablaAsignatura.style.display = 'none';
    tablaDocente.style.display = 'none';
    contenedorFiltro.style.display = 'none'; // Ocultar buscador por defecto

    // Mostrar la tabla seleccionada
    tabla.style.display = 'table';
    vistaActual = tabla.id;

    // Mostrar buscador solo para la tabla de tecnicaturas
    if (tabla === tablaTecnicaturas) {
        contenedorFiltro.style.display = 'flex';
    }

    btnVolver.style.display = (tabla === tablaTecnicaturas) ? 'none' : 'inline-block';
}



// Seleccionar tecnicatura
function seleccionarTecnicatura(tecnicaturaId, docenteId) {
    console.log('Seleccionando tecnicatura:', tecnicaturaId, 'docente:', docenteId);
    
    const asignaturasDocente = cursadasFiltradas.filter(cd => 
        cd.tecnicaturaId === tecnicaturaId && cd.revista.docenteId === docenteId
    );

    console.log('Asignaturas del docente:', asignaturasDocente);

    const asignaturasUnicasMap = new Map();
    asignaturasDocente.forEach(cd => {
        if (!asignaturasUnicasMap.has(cd.asignaturaNombre)) {
            asignaturasUnicasMap.set(cd.asignaturaNombre, cd);
        }
    });
    
    const asignaturasUnicas = Array.from(asignaturasUnicasMap.values());
    const tbody = tablaAsignatura.querySelector('tbody');
    tbody.innerHTML = '';
    
    asignaturasUnicas.forEach(cd => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>\${cd.anio}</td>
            <td>\${cd.asignaturaNombre}</td>
            <td>\${cd.comision}</td>
            <td>\${cd.estado == 1 ? 'Activo' : 'Inactivo'}</td>
            <td>\${cd.turno}</td>
            <td>\${cd.cupof}</td>
            <td><button onclick=\"showListaNueva(\${cd.cursoId})\" class=\"btn-primary\">Asistencia</button></td>
            <td><button onclick=\"showCursoCursada(\${cd.cursoId})\" class=\"btn-primary\">Notas</button></td>
        `;
        tbody.appendChild(tr);
    });
    
    mostrarTabla(tablaAsignatura);
}

// Seleccionar asignatura (tabla docente)
function seleccionarAsignatura(cursoId, docenteId) {
    const docentes = cursadasFiltradas.filter(cd => 
        cd.cursoId === cursoId && cd.revista.docenteId === docenteId
    );
    
    const tbody = tablaDocente.querySelector('tbody');
    tbody.innerHTML = '';
    
    docentes.forEach(cd => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            \${!esDocente ? `<td>\${cd.revista.docenteNombre}</td>` : ''}
            <td>\${cd.asignaturaNombre}</td>
            <td>\${cd.cupof}</td>
            <td>\${cd.comision}</td>
            <td>\${cd.tecnicaturaNombre}</td>
            <td><button onclick=\"showListaNueva(\${cd.cursoId})\" class=\"btn-primary\">Asistencia</button></td>
            <td><button onclick=\"showCursoCursada(\${cd.cursoId})\" class=\"btn-primary\">Notas</button></td>
        `;
        tbody.appendChild(tr);
    });
    
    mostrarTabla(tablaDocente);
}

// Función Volver
function volver() {
    if (vistaActual === 'tablaDocente') {
        mostrarTabla(tablaAsignatura);
    } else if (vistaActual === 'tablaAsignatura') {
        mostrarTabla(tablaTecnicaturas);
    }
}
function cerrarModalAsignatura() {
    // Ocultar todas las “tablas” y el buscador
    tablaTecnicaturas.style.display = 'none';
    tablaAsignatura.style.display = 'none';
    tablaDocente.style.display = 'none';
    contenedorFiltro.style.display = 'none';
    btnVolver.style.display = 'none';

    // Limpiar filtro
    document.getElementById('filtroTecnicatura').value = '';
}
// Inicialización
document.addEventListener('DOMContentLoaded', () => {
    console.log('DOM cargado, iniciando generación de tecnicaturas');
    generarTecnicaturasUnicas();
});

function normalizarTexto(texto) {
    return texto
        .normalize('NFD')           // Separar caracteres y diacríticos
        .replace(/[\\u0300-\\u036f]/g, '') // Eliminar acentos
        .toLowerCase();
}

const inputFiltro = document.getElementById('filtroTecnicatura');

inputFiltro.addEventListener('input', () => {
    const filtro = normalizarTexto(inputFiltro.value);

    const filas = tablaTecnicaturas.querySelectorAll('tbody tr');
    filas.forEach(fila => {
        const docente = normalizarTexto(fila.children[0].textContent);
        const tecnicatura = normalizarTexto(fila.children[1].textContent);

        if (docente.includes(filtro) || tecnicatura.includes(filtro)) {
            fila.style.display = '';
        } else {
            fila.style.display = 'none';
        }
    });
});

</script>


\t<!-- FIN DE TABLA PRINCIPAL DOCENTES, TECNICATURAS Y COMISION -->



<!--///////////////////////NOTAS///////////////////////////////////// -->



{% for curso in cursos %}
<div id=\"contenedorCursoCursada_{{ curso.id }}\" class=\"contenedor_curso_cursada\" style=\"display: none;\">

    <h3 class=\"titulo-curso\">
        {{ curso.asignatura.nombre }} — Comisión: {{ curso.comision.comision }} — Ciclo Lectivo: {{ curso.comision.ciclolectivo }}
    </h3>

    <!-- NAV DE PESTAÑAS -->
    <div class=\"tabs\">
        <!-- Botón regresar a la izquierda -->
        <button class=\"button-regresar\" id=\"backButton\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>

        <!-- Contenedor central con las pestañas -->
        <div class=\"tabs-center\">
            <button class=\"tab-btn\" onclick=\"showTab(event, 'evaluaciones_{{ curso.id }}')\">
                Instancias de evaluación
            </button>
            <button class=\"tab-btn active\" onclick=\"showTab(event, 'notas_{{ curso.id }}')\">
                Notas
            </button>
            <button class=\"tab-btn\" onclick=\"showTab(event, 'detalles_{{ curso.id }}')\">
                Detalle de la cursada
            </button>
        </div>
    </div>


    <!-- CONTENIDO DE LAS PESTAÑAS -->
    <div class=\"tab-content\">

        <!-- PESTAÑA: INSTANCIAS DE EVALUACIÓN -->
        <div id=\"evaluaciones_{{ curso.id }}\" class=\"tab-pane\">
            <div class=\"acciones-filtros\">
                
            <button class=\"btn-nueva-evaluacion\" onclick=\"openModalNuevaEvaluacionA({{ curso.id }})\">
                Nueva instancia de evaluación
            </button>

            <div class=\"filtros\">
                <label>Tipo:</label>
                <select onchange=\"filtrarEvaluaciones(this)\">
                    <option value=\"\">Todos los tipos</option>
                    <option value=\"parcial\">Parcial</option>
                    <option value=\"trabajo_practico\">Trabajo práctico</option>
                    <option value=\"recuperatorio\">Recuperatorio</option>
                </select>
            </div>
        </div>



         <table class=\"tabla-estilo\" id=\"tablaEvaluaciones_{{ curso.id }}\">
                <thead>
                    <tr>
                        <th>Tipo</th>
                        <th>Fecha</th>
                        <th>Cuatrimestre</th>
                        <th>Recuperatorio de</th>
                        <th>Descripción</th> {# Nueva columna #}
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {% for evaluacion in curso.evaluacions|default([]) %}
                        <tr id=\"evaluacion-row-{{ evaluacion.id }}\">
                            <td title=\"{{ evaluacion.descripcion ?: 'Sin descripción' }}\">{{ evaluacion.tipo }}</td>
                            <td>{{ evaluacion.fecha ? evaluacion.fecha|date('d/m/Y H:i') : 'Sin fecha' }}</td>
                            <td>{{ evaluacion.cuatrimestre ?: '-' }}</td>
                            <td>
                                {% if evaluacion.recuperatorio %}
                                    {{ evaluacion.recuperatorio.tipo }} - 
                                    {{ evaluacion.recuperatorio.fecha ? evaluacion.recuperatorio.fecha|date('d/m/Y') : 'Sin fecha' }}
                                {% else %}
                                    -
                                {% endif %}
                            </td>
                            <td>{{ evaluacion.descripcion ?: '-' }}</td> {# Nueva columna descripción #}
                            <td>
                                <!-- Editar -->
                                <button onclick=\"openEditarEvaluacion({{ evaluacion.id }})\" 
                                        title=\"Editar\" 
                                        style=\"background:none;border:none;cursor:pointer;\">🖉
                                </button>

                                <!-- Eliminar -->
                                <button 
                                    style=\"background:none;border:none;cursor:pointer;color:red;\" 
                                    title=\"Eliminar\"
                                    onclick=\"eliminarEvaluacionAJAX({{ evaluacion.id }}, '{{ csrf_token('delete' ~ evaluacion.id) }}')\"
                                >
                                    🗑
                                </button>
                            </td>
                        </tr>
                    {% else %}
                        <tr>
                            <td colspan=\"6\">No hay evaluaciones cargadas</td>
                        </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>

        <!-- PESTAÑA: NOTAS -->
        <div id=\"notas_{{ curso.id }}\" class=\"tab-pane active\">
            <div class=\"acciones-filtros\">
                 <button class=\"button-regresar\" id=\"backButton\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>
                    <div class=\"filtros\">
                        <label for=\"filtroAlumno\" style=\"margin-right: 8px;\">Buscar alumno:</label>
                        <input type=\"text\" id=\"filtroAlumno\" placeholder=\"Nombre o Apellido\" onkeyup=\"filtrarAlumnos(this)\">                        
                    </div>
            </div>

                <table class=\"tabla-estilo\" id=\"tablaNotas_{{ curso.id }}\">
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            {% if curso.evaluacions|length > 0 %}
                                {% for evaluacion in curso.evaluacions %}
                                    <th>{{ evaluacion.tipo }}<br>{{ evaluacion.fecha ? evaluacion.fecha|date('d/m/Y') : 'Sin fecha' }}</th>
                                {% endfor %}
                            {% else %}
                                <th>Sin evaluaciones</th>
                            {% endif %}
                            <th>Estado</th> 
                        </tr>
                    </thead>
                    <tbody>
                        {% for cursada in curso.cursadas %}
                        <tr>
                            <td> {{ cursada.alumno.persona.apellido }}, {{ cursada.alumno.persona.nombre }}</td>

                            {% if curso.evaluacions|length > 0 %}
                                {% for evaluacion in curso.evaluacions %}
                                    {% set notaEncontrada = null %}
                                    {% for nota in cursada.notas %}
                                        {% if nota.evaluacion and nota.evaluacion.id == evaluacion.id %}
                                            {% set notaEncontrada = nota.calificacion %}
                                        {% endif %}
                                    {% endfor %}

                                    {% set claseNota = 'nota-vacia' %}
                                    {% if notaEncontrada is not null %}
                                        {% if notaEncontrada == 'A' %}
                                            {% set claseNota = 'nota-ausente' %}
                                        {% elseif notaEncontrada in ['1','2','3'] %}
                                            {% set claseNota = 'nota-baja' %}
                                        {% elseif notaEncontrada in ['4','5','6'] %}
                                            {% set claseNota = 'nota-media' %}
                                        {% elseif notaEncontrada in ['7','8','9','10'] %}
                                            {% set claseNota = 'nota-aprobada' %}
                                        {% endif %}
                                    {% endif %}

                                    <td class=\"{{ claseNota }}\">
                                        <input type=\"text\" maxlength=\"2\"
                                            value=\"{{ notaEncontrada is not null ? notaEncontrada : '-' }}\"
                                            data-cursada-id=\"{{ cursada.id }}\"
                                            data-evaluacion-id=\"{{ evaluacion.id }}\"
                                            class=\"input-nota\"
                                            style=\"width: 50px; text-align: center;\"
                                            oninput=\"validarNota(this)\">
                                        <span class=\"save-status\" style=\"display:none; font-size: 0.8em; color: green;\">✓</span>
                                    </td>
                                {% endfor %}
                            {% else %}
                                <td>-</td>
                            {% endif %}

                            {# Columna nueva para el estado de la cursada #}
                        <td>
                                <select class=\"estado-cursada {{ 'estado-cursada-' ~ cursada.estado|replace({'_':'-'}) }}\" 
                                        data-cursada-id=\"{{ cursada.id }}\" 
                                        onchange=\"guardarEstadoCursada(this)\">
                                    <option value=\"cursando\" {{ cursada.estado == 'cursando' ? 'selected' : '' }}>Cursando</option>
                                    <option value=\"aprobado-final\" {{ cursada.estado == 'aprobado-final' ? 'selected' : '' }}>Aprobado - Final</option>
                                    <option value=\"aprobado-promocion\" {{ cursada.estado == 'aprobado-promocion' ? 'selected' : '' }}>Aprobado - Promoción</option>
                                    <option value=\"desaprobado\" {{ cursada.estado == 'desaprobado' ? 'selected' : '' }}>Desaprobado</option>
                                </select>
                                <span class=\"save-status\" style=\"display:none; font-size: 0.8em; color: green;\">✓</span>
                            </td>

                        </tr>
                        {% endfor %}
                    </tbody>
                </table>
        </div>


       <!-- PESTAÑA: DETALLES DE LA CURSADA -->
        <div id=\"detalles_{{ curso.id }}\" class=\"tab-pane\">

            <!-- MENÚ DE FILTROS -->
            <div class=\"acciones-filtros\">
                <div class=\"filtros\">
                        <label for=\"filtroAlumno\" style=\"margin-right: 8px;\">Buscar alumno:</label>
                        <input type=\"text\" id=\"filtroAlumno\" placeholder=\"Nombre o Apellido\" onkeyup=\"filtrarAlumnos(this)\">                        
                </div>
            </div>

            <!-- TABLA DE ALUMNOS -->
            <table class=\"tabla-estilo\" id=\"tablaAlumnos_{{ curso.id }}\">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>DNI</th>
                        <th>Condición</th>
                        <th>Modalidad</th>
                        <th>Promedio</th>
                        <th>Presentismo</th>
                        <th>Sugerido</th>
                    </tr>
                </thead>
                <tbody>
                    {% for cursada in curso.cursadas %}
                    <tr>
                        <td>{{ cursada.alumno.nombre }}</td>
                        <td>{{ cursada.alumno.apellido }}</td>
                        <td>{{ cursada.alumno.dnipasaporte }}</td>
                        <td>{{ cursada.condicion }}</td>
                        <td>{{ cursada.modalidad }}</td>
                        <td>{{ cursada.getPromedio() }}</td>
                        {% for asistencia in cursada.asistencias %}
                            <td>{{ asistencia.presentismo.descripcion }}</td>
                        {% endfor %}

                        <td></td>
                    </tr>
                    {% endfor %}
                </tbody>
            </table>
        </div>
    </div>
</div>
{% endfor %}


<!--FILTROS-->
<script>
function filtrarAlumnos(input) {
    const filter = input.value.toLowerCase();
    const table = input.closest('.tab-pane').querySelector('table'); // tabla dentro del mismo contenedor
    const trs = table.tBodies[0].getElementsByTagName('tr');

    for (let i = 0; i < trs.length; i++) {
        const td = trs[i].getElementsByTagName('td')[0]; // columna \"Alumno\"
        trs[i].style.display = td && td.textContent.toLowerCase().includes(filter) ? '' : 'none';
    }
}



function filtrarEvaluaciones(select) {
    const filtroTipo = select.value.toLowerCase();
    // Buscar la tabla dentro del mismo contenedor de la pestaña
    const tabla = select.closest('.tab-pane').querySelector('table');
    if (!tabla) return;

    const trs = tabla.tBodies[0].getElementsByTagName('tr');

    for (let i = 0; i < trs.length; i++) {
        const td = trs[i].getElementsByTagName('td')[0]; // columna \"Tipo\"
        if (!td) continue;

        const texto = td.textContent || td.innerText;
        trs[i].style.display = filtroTipo && !texto.toLowerCase().includes(filtroTipo) ? 'none' : '';
    }
}



</script>


<script>
function showTab(evt, tabId) {
    let container = evt.target.closest('.contenedor_curso_cursada');
    let tabs = container.querySelectorAll('.tab-pane');
    let buttons = container.querySelectorAll('.tab-btn');

    tabs.forEach(tab => tab.classList.remove('active'));
    buttons.forEach(btn => btn.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');
    evt.target.classList.add('active');
}

</script>

<!--SCRIPT PARA EL ESTADO-->
<script>
   function guardarEstadoCursada(select) {
    const cursadaId = select.dataset.cursadaId;
    const nuevoEstado = select.value;
    const statusSpan = select.nextElementSibling;

    // Actualizar color de la celda
    select.classList.remove('estado-cursada-cursando', 'estado-cursada-aprobado-final', 'estado-cursada-aprobado-promocion', 'estado-cursada-desaprobado');
    select.classList.add(`estado-cursada-\${nuevoEstado.replace('_','-')}`);

    // Mostrar mensaje guardando
    statusSpan.style.display = 'inline';
    statusSpan.textContent = 'Guardando...';

    fetch('{{ path(\"actualizar_estado_cursada\") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': '{{ csrf_token(\"editar_estado_cursada\") }}'
        },
        body: JSON.stringify({
            cursadaId: cursadaId,
            estado: nuevoEstado
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            statusSpan.textContent = 'Guardado ✓';
            setTimeout(() => statusSpan.style.display = 'none', 2000);
        } else {
            statusSpan.textContent = 'Error';
        }
    })
    .catch(() => {
        statusSpan.textContent = 'Error de red';
    });
}


</script>

<!--FIN SCRIPT PARA EL ESTADO-->


<!--SCRIPTS PARA NOTAS-->  

<script>
function validarNota(input) {
    let val = input.value.toUpperCase();

    if (val === 'A' || val === '-') {
        input.value = val === '-' ? '' : val;
    } else {
        let num = parseInt(val);
        if (!isNaN(num) && num >= 1 && num <= 10) {
            input.value = num;
        } else {
            input.value = '';
        }
    }

    // Cambiar color dinámicamente según la nota
    const td = input.closest('td');
    td.classList.remove('nota-vacia','nota-ausente','nota-baja','nota-media','nota-aprobada');

    if (input.value === '') td.classList.add('nota-vacia');
    else if (input.value === 'A') td.classList.add('nota-ausente');
    else if (parseInt(input.value) < 4) td.classList.add('nota-baja');
    else if (parseInt(input.value) < 6) td.classList.add('nota-media');
    else td.classList.add('nota-aprobada');

    // Habilitar botón guardar
    const row = input.closest('tr');
    const btnGuardar = row.querySelector('.guardar-btn');
    if (btnGuardar) btnGuardar.disabled = false;
}

</script>


<!--SCRIPT PARA EDITAR NOTAS-->
<script>

const urlEditarNota = '{{ path(\"nota_editar\") }}'; // \"/local/public/index.php/editar\"

document.querySelectorAll('.input-nota').forEach(input => {
    input.addEventListener('change', function() {
        const cursadaId = this.dataset.cursadaId;
        const evaluacionId = this.dataset.evaluacionId;
        const nuevaNota = this.value;

        const statusSpan = this.nextElementSibling;
        statusSpan.style.display = 'inline';
        statusSpan.textContent = 'Guardando...';

        fetch(urlEditarNota, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token(\"editar_nota\") }}'
            },
            body: JSON.stringify({
                cursadaId: cursadaId,
                evaluacionId: evaluacionId,
                calificacion: nuevaNota
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                statusSpan.textContent = 'Guardado ✓';
                setTimeout(() => statusSpan.style.display = 'none', 2000);
            } else {
                statusSpan.textContent = 'Error al guardar';
            }
        })
        .catch(() => {
            statusSpan.textContent = 'Error de red';
        });
    });
});
</script>



<!-- FIN SCRIPTS PARA NOTAS--> 


<!--SCRIPTS PARA EVALUACIONES -->
<script>
function eliminarEvaluacionAJAX(evaluacionId, token) {
    if (!confirm(\"¿Deseas eliminar esta evaluación?\")) return;

    // Generar la URL con path()
    const url = \"{{ path('eliminar_evaluacion', {'id': 'EVAL_ID'}) }}\".replace('EVAL_ID', evaluacionId);

    fetch(url, {
        method: \"POST\",
        headers: {
            \"X-Requested-With\": \"XMLHttpRequest\",
            \"Content-Type\": \"application/x-www-form-urlencoded\"
        },
        body: \"_token=\" + encodeURIComponent(token)
    })
    .then(resp => resp.json())
    .then(data => {
        // Mostrar mensaje
        alert(data.mensaje);

        // Si se eliminó correctamente, borrar la fila de la tabla
        if (data.success) {
            const row = document.getElementById(\"evaluacion-row-\" + evaluacionId);
            if (row) row.remove();
        }
    })
    .catch(err => console.error(\"Error al eliminar evaluación:\", err));
}

</script>




<!-- Modal editar evaluación aislado -->
<div id=\"modalEditarEvaluacion\" class=\"modal-eval\" style=\"display:none;\">
    <div class=\"modal-eval-content\">
        <span class=\"modal-eval-close\" onclick=\"cerrarModalEditar()\">&times;</span>
        <div id=\"modalEditarBody\"></div>
    </div>
</div>


<!-- Modal nueva evaluación aislado -->
<div id=\"modalNuevaEvaluacionA\" class=\"modal-eval\" style=\"display:none;\">
    <div class=\"modal-content-eval\">
        <span class=\"close-eval\" onclick=\"cerrarModalNuevaEvaluacionA()\">&times;</span>
        <div id=\"modalBodyEvaluacionA\"></div>
    </div>
</div>

<script>
function cerrarModalNuevaEvaluacionA() {
    document.getElementById('modalNuevaEvaluacionA').style.display = 'none';
}

function openModalNuevaEvaluacionA(cursoId) {
    const url = \"{{ path('evaluacion_nueva', {'cursoId': 'CURSO_ID'}) }}\".replace('CURSO_ID', cursoId);

    fetch(url)
        .then(response => response.text())
        .then(html => {
            const modalBody = document.getElementById('modalBodyEvaluacionA');
            modalBody.innerHTML = html;
            document.getElementById('modalNuevaEvaluacionA').style.display = 'block';

            const form = modalBody.querySelector('#formNuevaEvaluacion');
            if (!form) return;

            // Ocultar campo Curso
            const cursoField = form.querySelector('[name=\"evaluacion[curso]\"]');
            if (cursoField) cursoField.closest('div').style.display = 'none';

            // === Toggle recuperatorio ===
            const tipoRadios = form.querySelectorAll('input[name=\"evaluacion[tipo]\"]');
            const wrapperRecuperatorio = form.querySelector('#wrapper_recuperatorio');
            const recuperatorioSelect = form.querySelector('[name=\"evaluacion[recuperatorio]\"]');

            function toggleRecuperatorio() {
    const selected = form.querySelector('input[name=\"evaluacion[tipo]\"]:checked');
    const select = wrapperRecuperatorio.querySelector('select');
    if (selected && selected.value === 'recuperatorio') {
        wrapperRecuperatorio.style.display = 'block';
        if (select) select.removeAttribute('disabled');
    } else {
        wrapperRecuperatorio.style.display = 'none';
        if (select) {
            select.setAttribute('disabled', 'disabled');
            select.selectedIndex = 0;
        }
    }
}
            // Inicializar estado
            toggleRecuperatorio();
            tipoRadios.forEach(radio => radio.addEventListener('change', toggleRecuperatorio));

            // === Enviar form por AJAX ===
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                const data = new FormData(form);

                fetch(form.action, {
                    method: form.method,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: data
                })
                .then(resp => resp.json())
                .then(result => {
                    if (result.status === 'success') {
                        alert(result.message);
                        cerrarModalNuevaEvaluacionA();
                        location.reload();
                    } else {
                        alert(result.errors ? result.errors.join(\"\\n\") : 'Error al guardar.');
                    }
                })
                .catch(err => console.error('Error al enviar el formulario:', err));
            });
        })
        .catch(error => {
            console.error('Error al cargar el formulario:', error);
            alert('No se pudo cargar el formulario de evaluación.');
        });

        
}

</script>

<script>
function openEditarEvaluacion(evaluacionId) {
    const url = \"{{ path('editar_evaluacion', {'id': 'EVAL_ID'}) }}\".replace('EVAL_ID', evaluacionId);

    fetch(url, { headers: { \"X-Requested-With\": \"XMLHttpRequest\" } })
        .then(response => response.text())
        .then(html => {
            const modalBody = document.getElementById('modalEditarBody');
            modalBody.innerHTML = html;
            document.getElementById('modalEditarEvaluacion').style.display = 'block';

            const form = document.getElementById('form-editar-evaluacion');
            if (!form) return;

            // === Toggle recuperatorio ===
            const wrapperRecuperatorio = document.getElementById('wrapper_recuperatorio_editar');
            const selectRecuperatorio = wrapperRecuperatorio ? wrapperRecuperatorio.querySelector('select') : null;
            const tipoRadios = form.querySelectorAll('input[name=\"evaluacion[tipo]\"]');

            function toggleRecuperatorio() {
                const selected = form.querySelector('input[name=\"evaluacion[tipo]\"]:checked');
                if (selected && selected.value === 'recuperatorio') {
                    if (wrapperRecuperatorio) wrapperRecuperatorio.style.display = 'block';
                    if (selectRecuperatorio) selectRecuperatorio.removeAttribute('disabled');
                } else {
                    if (wrapperRecuperatorio) wrapperRecuperatorio.style.display = 'none';
                    if (selectRecuperatorio) {
                        selectRecuperatorio.setAttribute('disabled', 'disabled');
                        selectRecuperatorio.selectedIndex = 0;
                    }
                }
            }

            toggleRecuperatorio();
            tipoRadios.forEach(radio => radio.addEventListener('change', toggleRecuperatorio));

            // === Enviar formulario por AJAX ===
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(form);

                fetch(form.action, {
                    method: form.method,
                    body: formData,
                    headers: { \"X-Requested-With\": \"XMLHttpRequest\" }
                })
                .then(r => r.json())
                .then(result => {
                    if (result.success) {
                        alert(result.mensaje);
                        cerrarModalEditar();
                        location.reload();
                    } else {
                        // Mostrar errores correctamente
                        if (Array.isArray(result.errors)) {
                            alert(result.errors.join(\"\\n\"));
                        } else if (typeof result.errors === 'string') {
                            alert(result.errors);
                        } else {
                            alert('Error al guardar la evaluación.');
                        }
                    }
                })
                .catch(err => console.error(\"Error:\", err));
            });
        })
        .catch(err => console.error(\"Error al cargar el formulario:\", err));
}

function cerrarModalEditar() {
    document.getElementById('modalEditarEvaluacion').style.display = 'none';
}

// Cerrar modal clickeando fuera
window.onclick = function(event) {
    const modal = document.getElementById('modalEditarEvaluacion');
    if (event.target === modal) {
        cerrarModalEditar();
    }
}
</script>




<!--FIN SCRIPTS PARA EVALUACIONES -->


<script>
\tdocument.addEventListener('DOMContentLoaded', function () { // Generar la fecha actual
\t\tconst today = new Date();
\t\tconst day = String(today.getDate()).padStart(2, '0');
\t\tconst month = String(today.getMonth() + 1).padStart(2, '0');
\t\tconst year = today.getFullYear();
\t\tconst formattedToday = `\${day}-\${month}-\${year}`;
\t\t// Esta es la fecha formateada
\t\t// Comparar la fecha y actualizar la tabla
\t\tconst fechaActual = formattedToday; // Usa formattedToday aquí
\t\t\tdocument.querySelectorAll('tbody').forEach(tbody => {
\t\t\ttbody.querySelectorAll('tr').forEach(row => {
\t\tconst fechaAsistencia = row.querySelector('.fecha-asistencia');
\t\t\tif (fechaAsistencia) {
\t\t\tconst asistenciaFecha = fechaAsistencia.textContent.trim();
\t\t\t// Verificar si las fechas coinciden
\t\t\tif (asistenciaFecha !== fechaActual) {
\t\t\trow.style.display = 'none'; // Oculta las filas que no coinciden con la fecha actual
\t\t\t} else
\t\t\t{
\t\t\t\trow.style.display = ''; // Muestra las filas que coinciden con la fecha actual
\t\t\t}
\t\t\t}
\t\t});
\t});
});


</script>

\t<!-- CAMPO DE LA NUEVA LISTA //////////////////////////////////// -->
<div class=\"curso-container\" id=\"ListaNueva\" style=\"display: none;\">
\t
\t<!-- Div modalidad oculto por defecto -->
\t<!-- Overlay + Modal -->
<div id=\"overlayModalidad\" style=\"display: none;\">
    <div class=\"ModalidadAsistencia\" id=\"modalidadPanel\">
        <!-- Botón de cierre -->
        <span class=\"cerrar\" onclick=\"cerrarModalidad()\">&times;</span>

        <div class=\"titulo-modalidad\">Modalidad de la clase:</div>
\t\t\t<div class=\"contenedor-radios\">
\t\t\t\t<label class=\"radio-opcion\">
\t\t\t\t\t<input type=\"radio\" name=\"modalidad\" value=\"presencial\" checked>
\t\t\t\t\tPresencial
\t\t\t\t</label>
\t\t\t\t<label class=\"radio-opcion\">
\t\t\t\t\t<input type=\"radio\" name=\"modalidad\" value=\"remoto\">
\t\t\t\t\tRemoto
\t\t\t\t</label>
        \t</div>

        <!-- Tipo de clase -->
        <div class=\"titulo-modalidad\">Tipo de clase:</div>
        <div class=\"contenedor-radios\">
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"tipoClase\" value=\"normal\" checked>
                Normal
            </label>
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"tipoClase\" value=\"especial\">
                Especial
            </label>
        </div>

        <!-- Contenedor dinámico -->
        <div id=\"camposTipoClase\" style=\"margin-top: 10px;\">
            <!-- Normal -->
            <div id=\"camposNormal\">
                <div class=\"campo-dato\">
                    <strong>Día:</strong> <span id=\"dia\">-</span>
                </div>
                <div class=\"campo-dato\">
                    <strong>Horario:</strong>
                    <details>
                        <summary id=\"horarioResumen\">-</summary>
                        <div id=\"horarioDetalle\" style=\"margin-left: 15px; margin-top: 5px;\">
                            <!-- Los horarios del curso se insertan aquí -->
                        </div>
                    </details>
                </div>
            </div>

            <!-- Especial: fecha y hora combinadas -->
\t\t\t<div id=\"camposEspecial\" style=\"display: none;\">
                <div style=\"margin-bottom: 10px;\">
                    <strong style=\"color: #000;\">Hora inicio:</strong>
                    <input type=\"time\" id=\"hora_inicio_custom\" class=\"form-control\" style=\"margin: 5px 0;\">
                </div>
                <div style=\"margin-bottom: 10px;\">
                    <strong style=\"color: #000;\">Hora fin:</strong>
                    <input type=\"time\" id=\"hora_fin_custom\" class=\"form-control\" style=\"margin: 5px 0;\">
                </div>
            </div>
        </div>

        <!-- Observaciones -->
\t\t<div class=\"campo-observaciones\">
\t\t\t<label for=\"observacion-Modalidad\" style=\"color: #000;\">Observaciones:</label>
\t\t\t<input type=\"text\" placeholder=\"observacion...\" id=\"observacion-Modalidad\" class=\"observacion-inputModalidad\"/>
\t\t</div>

        <!-- Botón guardar -->
        <div class=\"alumnoeditar\">
            <button id=\"guardarModalidadBtn\">Guardar</button>
        </div>
    </div>
</div>

\t<!-- Título del curso -->
\t<!-- <h1 class=\"curso-titulo\">Nombre del Curso</h1> -->
\t<div class=\"curso-info\">
\t\t<h2 class=\"curso-subtitulo\">Asignatura:
\t\t\t<span>Asignatura Nombre</span>
\t\t</h2>
\t\t<h3 class=\"curso-subtitulo\">Año:
\t\t\t<span>--</span>
\t\t\t| Comisión:
\t\t\t<span>--</span>
\t\t</h3>
\t\t<div class=\"contenedor-fecha\">
\t\t\t<span class=\"fecha-actual\">Fecha: 12/05/2025</span>
\t\t</div>
\t</div>
\t<div class=\"asistencia-modulo-container\" style=\"position: relative;\">
    <button class=\"modulo-btn\" id=\"anterior\">&lt;</button>
    <span class=\"modulo-titulo\">---</span>
    <button class=\"modulo-btn\" id=\"siguiente\">&gt;</button>

    <!-- Icono de opciones en la esquina -->
    <div class=\"modulo-opciones\">
        <span class=\"tres-puntos\" onclick=\"mostrarModal()\">⋮</span>
    </div>
    <!-- Botón para abrir modal -->
    <div class=\"modulo-opciones\">
        <span class=\"tres-puntos\" onclick=\"mostrarModal()\">⋮</span>
    </div>

    <!-- Modal -->
    <div id=\"trespuntosModal\">
        <div class=\"modal-contenido\">
            <h2>Editar la Modalidad:</h2>
            <div class=\"contenedor-radios\">
                <label class=\"radio-opcion\">
                    <input type=\"radio\" name=\"modalidad\" value=\"presencial\"> Presencial
                </label>
                <label class=\"radio-opcion\">
                    <input type=\"radio\" name=\"modalidad\" value=\"virtual\"> Virtual
                </label>
            </div>
            <button onclick=\"guardarSeleccionTrespuntos()\">Guardar</button>
            <button onclick=\"borrarClaseHorario()\">Eliminar</button>
            <button onclick=\"cerrarModal()\">Cerrar</button>
        </div>
    </div>
</div>

<!-- El boton 3 puntos tiene que abrir un modal que permita editar la modalidad, virtual o presencial -->

<!-- Modal de tres puntos-->
<div id=\"miModal\" class=\"modal\">
    <div class=\"modal-contenido\">
        <span class=\"cerrar\" onclick=\"cerrarModal()\">&times;</span>
        <h2>Modalidad</h2>
        <div class=\"contenedor-radios\">
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"modalidad\" value=\"presencial\"> Presencial
            </label>
            <label class=\"radio-opcion\">
                <input type=\"radio\" name=\"modalidad\" value=\"virtual\"> Virtual
            </label>
        </div>
        <button onclick=\"guardarSeleccion()\">Guardar</button>
    </div>
</div>
    

\t<!-- Contenedor de botón y fecha alineados -->
\t<div class=\"fecha-actual-wrapper\">
\t\t<button class=\"btn-pasar-lista\" onclick=\"abrirPorcentaje()\">
\t\t\tVer asistencias
\t\t</button>
        <!-- HTML DE MODALIDAD -->
        <button class =\"btn-pasar-lista\" id=\"toggleModalidadBtn\" >
            Configurar clase
        </button>

\t</div>
\t<!-- Buscar -->
\t<div class=\"buscador-alumno\">
\t\t<label for=\"dni-buscar\">Buscar alumno:</label>
\t\t<div class=\"input-group\">
\t\t\t<input type=\"text\" id=\"nombre-buscar\" class=\"form-control\" placeholder=\"Por Nombre...\" aria-label=\"Buscar por Nombre\">
\t\t\t<input type=\"text\" id=\"apellido-buscar\" class=\"form-control\" placeholder=\"Por Apellido...\" aria-label=\"Buscar por Apellido\">
\t\t\t<input type=\"text\" id=\"dni-buscar\" class=\"form-control\" placeholder=\"Por DNI...\" aria-label=\"Buscar por DNI\">
\t\t</div>
\t</div>


\t<!-- Contenedor de la tabla de alumnos -->
<div class=\"tabla-alumnos-wrapper\">
    <table class=\"curso-tabla\">
        <thead>
            <tr>
                <th class=\"col-nombre\">Nombre</th>
                <th class=\"col-apellido\">Apellido</th>
                <th class=\"col-dni\">DNI</th>
                <th class=\"col-asistencia\">Asistencia</th>
                <th class=\"col-observaciones\">Observaciones</th>
                <th class=\"col-editar\">Opciones</th>
            </tr>
        </thead>
        <tbody>
            <!-- Las filas se insertarán dinámicamente vía JavaScript -->
        </tbody>
        <tfoot>
            <tr>
                <td colspan=\"6\" class=\"total-presentes\">Total alumnos: 0 | Presentes: 0</td>
            </tr>
        </tfoot>
    </table>
</div>

\t<button class=\"btn-pasar-lista\" onclick=\"hideListaNueva()\">
\t\tVolver
\t</button>
</div>

</div>
<!-- CAMPO DE LA NUEVA LISTA //////////////////////////////////// -->


<!-- Scripts para manejar la nueva lista y demas cosas internas -->
 <script>

// Cuando se selecciona asistencia o se escribe observación, se marcan como \"editados\"
document.addEventListener(\"change\", (e) => {
    if (e.target.classList.contains(\"select-asistencia\") || e.target.classList.contains(\"input-observacion\")) {
        const row = e.target.closest(\".fila-alumno\");
        row.classList.add(\"editado\"); // solo visual
    }
});

// Guardar individual (ejecutado al presionar el botón de la fila)
    async function guardarAlumno(cursadaId) {
        try {
            console.log('Iniciando guardado para cursada ID:', cursadaId);
            
            // Buscar la fila del alumno
            const row = document.querySelector(`.fila-alumno[data-id=\"\${cursadaId}\"]`);
            if (!row) {
                throw new Error(`No se encontró la fila del alumno con ID: \${cursadaId}`);
            }

            // Obtener los elementos de la fila
            const selectAsistencia = row.querySelector(\".select-asistencia\");
            const inputObservacion = row.querySelector(\".input-observacion\");
            
            if (!selectAsistencia) {
                throw new Error(\"No se encontró el select de asistencia en la fila\");
            }

            // Obtener valores
            const asistencia = selectAsistencia.value;
            const observacion = inputObservacion ? inputObservacion.value.trim() : '';

            console.log('Valores obtenidos:', { asistencia, observacion });

            // Verificar que existe claseHorarioId para el curso actual
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                throw new Error(\"No hay clase creada para este curso. Debe crear una clase primero.\");
            }

            // Mapa de presentismos
            const presentismoMap = {
                'Presente': 1,
                'Ausente': 2,
                'Media falta': 3,
                'Justificada': 4,
                'Ausente justificado': 5,
            };

            // Convertir el valor del select a ID
            const presentismo_id = presentismoMap[asistencia];
            if (!presentismo_id) {
                throw new Error(`Valor de asistencia no válido: \${asistencia}`);
            }

            // Preparar datos para enviar
            const payload = [{
                cursada_id: parseInt(cursadaId),
                claseHorario_id: parseInt(claseHorarioIdActual),
                presentismo_id: presentismo_id,
                observacion: observacion || null
            }];

            console.log('Payload a enviar:', payload);

            // Enviar petición
            const response = await fetch('guardar-asistencias', {
                method: \"POST\",
                headers: { 
                    \"Content-Type\": \"application/json\",
                    \"Accept\": \"application/json\",
                    \"X-Requested-With\": \"XMLHttpRequest\"
                },
                body: JSON.stringify(payload)
            });

            console.log('Status de respuesta:', response.status);

            // Verificar que la respuesta sea válida
            if (!response.ok) {
                const errorText = await response.text();
                console.error('Error de servidor:', errorText);
                throw new Error(`Error del servidor (\${response.status}): \${errorText}`);
            }

            const result = await response.json();
            console.log('Resultado del servidor:', result);

            // Verificar el resultado
            if (!result || result.status !== \"ok\") {
                const errorMessage = result?.errors ? result.errors.join(\", \") : \"Error desconocido del servidor\";
                throw new Error(errorMessage);
            }

            console.log(`✅ Asistencia guardada exitosamente para cursada \${cursadaId}`);
            
            row.classList.remove(\"editado\");
            
            actualizarEstilosSelect(selectAsistencia, asistencia);
            
            // Actualizar contador de presentes
            actualizarContadorPresentes();
            
            // Mostrar confirmación visual
            mostrarConfirmacion(\"Asistencia guardada correctamente\");

        } catch (error) {
            console.error(\"❌ Error al guardar asistencia:\", error);
            alert(\"Error al guardar asistencia: \" + error.message);
        }
    }
    function actualizarEstilosSelect(selectElement, asistencia) {
        // Remover clases anteriores
        selectElement.classList.remove('presente', 'ausente', 'media-falta', 'justificada', 'ausente-justificado', 'no-marcado');
        
        // Agregar clase específica según el estado
        switch(asistencia.toLowerCase()) {
            case 'presente':
                selectElement.classList.add('presente');
                break;
            case 'ausente':
                selectElement.classList.add('ausente');
                break;
            case 'media falta':
                selectElement.classList.add('media-falta');
                break;
            case 'justificada':
                selectElement.classList.add('justificada');
                break;
            case 'ausente justificado':
                selectElement.classList.add('ausente-justificado');
                break;
            default:
                selectElement.classList.add('no-marcado');
        }
    }

    function actualizarEstadoVisualEnFila(row, asistencia) {
        const tdAsistencia = row.querySelector('.alumno-asistencia');
        if (tdAsistencia) {
            // Remover clases anteriores
            const span = tdAsistencia.querySelector('.estado-asistencia') || 
                        tdAsistencia.querySelector('span') || 
                        document.createElement('span');
            
            span.className = 'estado-asistencia';
            span.textContent = asistencia;
            
            // Agregar clase específica según el estado
            switch(asistencia.toLowerCase()) {
                case 'presente':
                    span.classList.add('presente');
                    break;
                case 'ausente':
                    span.classList.add('ausente');
                    break;
                case 'media falta':
                    span.classList.add('media-falta');
                    break;
                case 'justificada':
                    span.classList.add('justificada');
                    break;
                case 'ausente justificado':
                    span.classList.add('ausente-justificado');
                    break;
                default:
                    span.classList.add('no-marcado');
            }
            
            // Asegurarse de que el span esté en el td
            if (!tdAsistencia.contains(span)) {
                tdAsistencia.innerHTML = '';
                tdAsistencia.appendChild(span);
            }
        }
    }

// Función auxiliar para mostrar confirmación
    function mostrarConfirmacion(mensaje) {
        // Crear o usar elemento de confirmación existente
        let confirmacion = document.getElementById('confirmacion-guardado');
        if (!confirmacion) {
            confirmacion = document.createElement('div');
            confirmacion.id = 'confirmacion-guardado';
            confirmacion.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: #4CAF50;
                color: white;
                padding: 12px 20px;
                border-radius: 5px;
                z-index: 1000;
                font-weight: bold;
                box-shadow: 0 2px 5px rgba(0,0,0,0.3);
                transition: opacity 0.3s ease;
            `;
            document.body.appendChild(confirmacion);
        }
        
        confirmacion.textContent = mensaje;
        confirmacion.style.opacity = '1';
        confirmacion.style.display = 'block';
        
        // Ocultar después de 3 segundos
        setTimeout(() => {
            confirmacion.style.opacity = '0';
            setTimeout(() => {
                confirmacion.style.display = 'none';
            }, 300);
        }, 3000);
    }

    async function crearClasesAutomatica() {
        if (!selectedCursoId) {
            console.error('Error: No hay curso seleccionado');
            alert('Error: No hay curso seleccionado');
            return;
        }
        
        try {
            const response = await fetch(`/crear-clases-automatica/\${selectedCursoId}`, {
                method: \"POST\",
                headers: {
                    \"Content-Type\": \"application/json\",
                    \"Accept\": \"application/json\"
                }
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.errors ? errorData.errors.join(\", \") : \"Error en la petición\");
            }

            const data = await response.json();
            console.log(\"✅ Respuesta del servidor:\", data);

            return data;
        } catch (error) {
            console.error(\"Error al crear clases automáticas:\", error.message);
            return { status: \"error\", error: error.message };
        }
    }

    //función para combinar hora con fecha actual Argentina
    function combinarHoraConFechaActual(horaString) {
        if (!horaString) return null;
        
        // Obtener fecha actual en Argentina
        const ahora = new Date();
        const fechaArg = new Date(ahora.toLocaleString(\"en-US\", {timeZone: \"America/Argentina/Buenos_Aires\"}));
        
        // Extraer año, mes, día
        const year = fechaArg.getFullYear();
        const month = String(fechaArg.getMonth() + 1).padStart(2, '0');
        const day = String(fechaArg.getDate()).padStart(2, '0');
        
        // Combinar con la hora seleccionada (agrega los segundos), no tengo idea si funciona
        const fechaHoraCompleta = `\${year}-\${month}-\${day} \${horaString}:00`;
        
        return fechaHoraCompleta;
    }

    function mostrarModal() {
    document.getElementById('trespuntosModal').style.display = 'block';
    }

    function cerrarModal() {
        document.getElementById('trespuntosModal').style.display = 'none';
    }

    async function showTablaAlumnos(cursoId) {
        try {
            const response = await fetch(`obtener-alumnos/\${cursoId}`);
            if (!response.ok) throw new Error('Error al obtener alumnos');
            const data = await response.json();

            const totalPresentes = document.querySelector('.total-presentes');
            const totalAlumnos = data.data ? data.data.length : 0;
            if (totalPresentes) {
                totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
            }

            const tbody = document.querySelector('#ListaNueva tbody');
            if (!tbody) return;

            tbody.innerHTML = '';

            if (data.data && data.data.length) {
                data.data.forEach(alumno => {
                    const row = document.createElement('tr');
                    row.classList.add('fila-alumno');
                    row.dataset.id = alumno.id || '';

                    row.innerHTML = `
                        <td class=\"alumno-nombre\">\${alumno.nombre || \"\"}</td>
                        <td class=\"alumno-apellido\">\${alumno.apellido || \"\"}</td>
                        <td class=\"alumno-dni\">\${alumno.dni || alumno.dniPasaporte || \"\"}</td>
                        <td class=\"alumno-asistencia\">
                            <select class=\"select-asistencia\">
                                <option value=\"No marcado\" selected>No marcado</option>
                                <option value=\"Presente\">Presente</option>
                                <option value=\"Ausente\">Ausente</option>
                                <option value=\"Media falta\">Media falta</option>
                                <option value=\"Justificada\">Justificada</option>
                                <option value=\"Ausente justificado\">Ausente justificado</option>
                            </select>
                        </td>
                        <td class=\"alumno-observacion\">
                            <input type=\"text\" class=\"input-observacion\" placeholder=\"Escribir...\" />
                        </td>
                        <td class=\"alumno-opciones\">
                            <button onclick=\"guardarAlumno(\${alumno.id})\" class=\"btn-guardar\">Guardar</button>
                        </td>
                    `;

                    tbody.appendChild(row);
                });
            } else {
                // Mensaje si no hay alumnos
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td colspan=\"6\" style=\"text-align:center; padding:20px; color:#666;\">
                        No hay alumnos inscritos en este curso
                    </td>
                `;
                tbody.appendChild(row);
            }

            // Mostrar la tabla
            const listaNueva = document.getElementById('ListaNueva');
            if (listaNueva) listaNueva.style.display = 'block';

            // Si hay claseHorarioId, actualizar con asistencias reales
            if (claseHorarioIds[cursoId]) {
                console.log('Actualizando tabla con claseHorarioId:', claseHorarioIds[cursoId]);
                await actualizarTablaAsistencias();
            }

            await mostrarInfoCurso(cursoId);

            // Actualizar vista de clases si existen
            if (clases.length) {
                indiceDeHorarios = clases.length - 1;
                actualizarVista();
            }

        } catch (error) {
            console.error('Error al mostrar la tabla de alumnos:', error);
            alert('Error al cargar la lista de alumnos: ' + error.message);
        }
    }


    // Función auxiliar para limpiar los datos de asistencia 
    function limpiarDatosAsistencia() {
        const filas = document.querySelectorAll('#ListaNueva tbody .fila-alumno');
        
        filas.forEach(fila => {
            
            const tdAsistencia = fila.querySelector('.alumno-asistencia');
            if (tdAsistencia) {
                tdAsistencia.innerHTML = '<span class=\"estado-asistencia no-marcado\">No marcado</span>';
            }
            
            const tdObservacion = fila.querySelector('.alumno-observacion');
            if (tdObservacion) {
                tdObservacion.textContent = '--';
            }
            
            const tdOpciones = fila.querySelector('.alumno-opciones');
            if (tdOpciones) {
                tdOpciones.innerHTML = ''; // Sin botón editar
            }
        });

        // Actualizar contador a 0 presentes
        const totalPresentes = document.querySelector('.total-presentes');
        const totalAlumnos = filas.length;
        if (totalPresentes) {
            totalPresentes.textContent = `Total alumnos: \${totalAlumnos} | Presentes: 0`;
        }

        console.log('Datos de asistencia limpiados, manteniendo información básica de alumnos');
    }

    function borrarClaseHorario() {
        const claseHorarioId = claseHorarioIds[selectedCursoId];

        // Si no hay clase seleccionada
        if (!claseHorarioId) {
            alert(\"No se ha seleccionado ninguna clase para borrar\");
            showTablaAlumnos(selectedCursoId); 
            return;
        }

        // Confirmación de borrado
        if (!confirm(\"¿Estás seguro de que quieres borrar esta clase y todas sus asistencias?\")) {
            return; // Si el usuario cancela, no pasa nadita
        }

        fetch(`clasehorario/\${claseHorarioId}/borrar`, {
            method: \"DELETE\",
            headers: { \"Content-Type\": \"application/json\" }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Clase y asistencias eliminadas correctamente\");

                const indice = clases.findIndex(c => c.id === claseHorarioId);
                if (indice !== -1) {
                    clases.splice(indice, 1);
                }

                delete claseHorarioIds[selectedCursoId];

                cerrarModal();
                actualizarVista(); 

                if (clases.length === 0) {
                    showTablaAlumnos(selectedCursoId); 
                } else {
                    actualizarTablaAsistencias(); 
                }
                // 🔄 Volver a cargar los horarios del curso
                cargarHorariosPorCurso(selectedCursoId);
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }

    function guardarSeleccionTrespuntos() {
        const radios = document.getElementsByName(\"modalidad\");
        let modalidadValor = null;

        for (const radio of radios) {
            if (radio.checked) {
                modalidadValor = radio.value;
                break;
            }
        }

        if (!modalidadValor) {
            alert(\"Selecciona una modalidad\");
            return;
        }

        const modalidadMap = { \"presencial\": 1, \"virtual\": 2 };
        const modalidadId = modalidadMap[modalidadValor];

        if (!claseHorarioIds[selectedCursoId]) {
            alert(\"No se ha seleccionado ninguna clase para actualizar\");
            return;
        }

        const claseHorarioId = claseHorarioIds[selectedCursoId];

        fetch(`clasehorario/\${claseHorarioId}/editar-modalidad`, {
            method: \"POST\",
            headers: { \"Content-Type\": \"application/json\" },
            body: JSON.stringify({ modalidad_id: modalidadId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Modalidad actualizada correctamente\");

                // ⚡ Actualizar la modalidad en el array local
                const clase = clases[indiceDeHorarios];
                if (clase && clase.id === claseHorarioId) {
                    clase.modalidad = modalidadId;
                }

                cerrarModal(); 
                actualizarVista(); 
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }
    
    //cierra el modal apretando fuera del mismo
    document.getElementById(\"trespuntosModal\").addEventListener(\"click\", function(e) {
        if (e.target === this) { 
            cerrarModal();
        }
    });

    function actualizarModalidad(claseHorarioId, modalidadId) {
        fetch(`clasehorario/\${claseHorarioId}/editar-modalidad`, {
            method: \"POST\",
            headers: { \"Content-Type\": \"application/json\" },
            body: JSON.stringify({ modalidad_id: modalidadId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(\"Modalidad actualizada correctamente\");
                actualizarVista(); 
            } else {
                alert(\"Error: \" + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(\"Error al conectarse con el servidor\");
        });
    }

</script>


\t<!-- TABLA DE PORCENTAJE /////// -->
\t<div id=\"modalporcentaje\" style=\"display: none;\">
\t<table id=\"EstadisticasModal\" class=\"tablillacursada\" border=\"1\">
\t<thead>
\t<tr>
\t\t<th colspan=\"6\" class=\"nombre-tecnicatura\">Tecnicatura en Informática - Cursadas de Curso -</th>
\t\t<th colspan=\"3\" class=\"anio-comision\">Año: 2° Comision: A</th>
\t\t<th colspan=\"3\" class=\"Fechadehoy\"></th>
\t</tr>
\t<tr>
\t\t<th colspan=\"2\" class=\"asignatura\" style=\"padding: 4px;\">
\t\t\t<span>Asignatura:</span>
\t\t\t<p id=\"fechatablilla\" style=\"margin: 0;\">Abril 2025</p>
\t\t</th>
\t\t<th colspan=\"5\" class=\"nombre-asignatura\">Programación II - Ciclo Lectivo 2025</th>
\t\t<!-- Porcentaje de asistencia -->
\t\t<th colspan=\"3\" class=\"titulo-porcentaje\">Porcentaje de asistencia</th>
\t\t<!-- Celda separada para los íconos -->
\t\t<th colspan=\"2\" class=\"acciones-iconos\">
\t\t\t<div style=\"display: flex; flex-direction: column; align-items: center; gap: 4px;\">
\t\t\t\t<span class=\"descargar-planilla\" style=\"font-size: 12px; color: #333;\">Descargar planilla</span>
\t\t\t\t<div style=\"display: flex; justify-content: center; align-items: center; gap: 8px;\">
\t\t\t\t\t<button onclick=\"DescargarExcel()\" title=\"Descargar Excel\" style=\"background: none; border: none; cursor: pointer;\">
\t\t\t\t\t\t<img src=\"{{ asset('img/icono-excel.png') }}\" alt=\"Excel\" width=\"20\" height=\"20\" class=\"icono-descarga\"></button>
\t\t\t\t\t\t<button onclick=\"DescargarPdf()\" title=\"Descargar PDF\" style=\"background: none; border: none; cursor: pointer;\">
\t\t\t\t\t\t\t<img src=\"{{ asset('img/icono-pdf.png') }}\" alt=\"PDF\" width=\"20\" height=\"20\" class=\"icono-descarga\"></button>
\t\t\t\t\t\t</div>
\t\t\t\t\t</div>
\t\t\t\t</th>
\t\t\t</tr>
\t\t\t<tr>
\t\t\t\t<th>Nombre</th>
\t\t\t\t<th>Apellido</th>
\t\t\t\t<th>Dni</th>
\t\t\t\t<th>Presente</th>
\t\t\t\t<th>Ausente</th>
\t\t\t\t<th>Media falta</th>
\t\t\t\t<th>Justificada</th>
\t\t\t\t<th>Total Asistencias</th>
\t\t\t\t<th>Presente</th>
\t\t\t\t<th>Ausente</th>
\t\t\t\t<th>justificada</th>
                <th>Presentismo</th> <!--  columna de presente + justificada -->
\t\t\t</tr>
\t\t</thead>
\t\t<tbody></tbody>
\t</table>
\t<!-- Controles de abajo -->
\t<div class=\"contenedor-acciones\">
\t\t<div class=\"accion-izquierda\">
\t\t\t<button class=\"botondeporcentaje\" onclick=\"cerrarPorcentaje()\">Regresar a la lista</button>
\t\t\t<button id=\"linkListaPorDia\" class=\"botondeporcentaje\">Lista por día</button>
\t\t</div>
\t</div>
\t</div>

\t{# script asistencias #}
\t<script>
\t    let clases = [];
        let indiceDeHorarios = 0;

        async function mostrarInfoCurso(cursoId) {
            try {
                const response = await fetch(`clases-del-dia/\${cursoId}`);
                const data = await response.json();

                if (data.error) {
                    console.error(data.message);
                    return;
                }

                clases = data;
                indiceDeHorarios = 0;
                actualizarVista();
                actualizarFechaAlMostrar();
            } catch (error) {
                console.error(\"Error al obtener clases:\", error);
            }
        }

        function actualizarVista() {
            const titulo = document.querySelector(\".modulo-titulo\");
            
            if (!clases.length) {
                titulo.textContent = \"No hay clases hoy\";
                return;
            }

            // Asegurarse de que indiceDeHorarios esté dentro del rango
            if (indiceDeHorarios >= clases.length) {
                indiceDeHorarios = clases.length - 1;
            }
            if (indiceDeHorarios < 0) {
                indiceDeHorarios = 0;
            }

            const clase = clases[indiceDeHorarios];

            if (!clase) {
                titulo.textContent = \"Clase no encontrada\";
                return;
            }

            const fecha = clase.fecha;
            const modalidadesMap = {
                1: \"Presencial\",
                2: \"Virtual\",
                3: \"Híbrida\"
            };

            claseHorarioIds[selectedCursoId] = clase.id;

            let modalidadTexto = clase.modalidad ? modalidadesMap[clase.modalidad] : \"-\";
            const inicio = clase.hora_inicio ?? \"-\";
            const fin = clase.hora_fin ?? \"-\";

            let tipoClase = \"Sin modalidad\";
            if (clase.modalidad) {
                const tipo = Number(clase.tipo);
                tipoClase = tipo === 0 ? \"Normal\" : \"Especial\";
            }

            let diaSemana = \"-\";
            let fechaFormateada = fecha;
            if (fecha) {
                const [anio, mes, dia] = fecha.split(\"-\");
                const d = new Date(anio, mes - 1, dia);
                const dias = [\"Domingo\", \"Lunes\", \"Martes\", \"Miércoles\", \"Jueves\", \"Viernes\", \"Sábado\"];
                diaSemana = dias[d.getDay()];
                fechaFormateada = `\${dia}/\${mes}/\${anio}`;
            }

            titulo.innerHTML = `
                Clase: <strong>\${tipoClase}</strong> |
                Modalidad: <strong>\${modalidadTexto}</strong><br>
                Horario: <strong>\${inicio} - \${fin}</strong> |
                Día: <strong>\${diaSemana}</strong> |
                Curso: <strong>\${selectedCursoId}</strong> |
                [<strong>\${indiceDeHorarios + 1}/\${clases.length}</strong>]
            `;

            actualizarTablaAsistencias();
        }



        // Botón anterior
        document.getElementById(\"anterior\").addEventListener(\"click\", () => {
            if (!clases.length) return;
            indiceDeHorarios = (indiceDeHorarios - 1 + clases.length) % clases.length;
            actualizarVista();
        });

        // Botón siguiente
        document.getElementById(\"siguiente\").addEventListener(\"click\", () => {
            if (!clases.length) return;
            indiceDeHorarios = (indiceDeHorarios + 1) % clases.length;
            actualizarVista();
        });
    
        document.getElementById('linkListaPorDia').addEventListener('click', () => {
            window.location.href = \"{{ path('app_lista', {'curso_id': '__CURSO_ID__'}) }}\".replace('__CURSO_ID__', selectedCursoId);
        });


\t    // Conectar el botón con la función
        document.getElementById('toggleModalidadBtn').addEventListener('click', abrirModalidad);

        function abrirModalidad() {
            document.getElementById('overlayModalidad').style.display = 'flex';
        }

        function cerrarModalidad() {
            document.getElementById('overlayModalidad').style.display = 'none';
        }

        // Cerrar clickeando fuera del modal
        window.addEventListener('click', function(e) {
            const overlay = document.getElementById('overlayModalidad');
            if (e.target === overlay) {
                cerrarModalidad();
            }
        });

        // Cerrar con tecla Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                cerrarModalidad();
            }
        });

        // Escucha cambios en Tipo de clase
        document.querySelectorAll('input[name=\"tipoClase\"]').forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === \"normal\") {
                    document.getElementById(\"camposNormal\").style.display = \"block\";
                    document.getElementById(\"camposEspecial\").style.display = \"none\";
                } else {
                    document.getElementById(\"camposNormal\").style.display = \"none\";
                    document.getElementById(\"camposEspecial\").style.display = \"block\";
                }
            });
        });

    


        // Función para mostrar errores al usuario
        function mostrarErrores(errores) {
            // Eliminar mensajes de error anteriores
            const erroresAnteriores = document.querySelectorAll('.error-validation');
            erroresAnteriores.forEach(error => error.remove());

            if (errores.length > 0) {
                // Crear contenedor de errores
                const contenedorErrores = document.createElement('div');
                contenedorErrores.className = 'error-validation alert alert-danger';
                contenedorErrores.style.marginBottom = '15px';

                const listaErrores = document.createElement('ul');
                listaErrores.style.margin = '0';
                listaErrores.style.paddingLeft = '20px';

                errores.forEach(error => {
                    const itemError = document.createElement('li');
                    itemError.textContent = error;
                    listaErrores.appendChild(itemError);
                });

                contenedorErrores.appendChild(listaErrores);

                // Insertar al inicio del modal (ajusta el selector según tu HTML)
                const modal = document.querySelector('.modal-body') || document.querySelector('#modalContent');
                if (modal) {
                    modal.insertBefore(contenedorErrores, modal.firstChild);
                }

                return false;
            }
            return true;
        }

        function obtenerDatosClaseHorario(selectedCursoId) {
            let datosCompletos = false; // Inicialmente falso

            // Modalidad
            const modalidadSeleccionada = document.querySelector('input[name=\"modalidad\"]:checked');
            const modalidad = modalidadSeleccionada ? modalidadSeleccionada.value : null;
            const modalidad_id = modalidad === \"presencial\" ? 1 : (modalidad === \"remoto\" ? 2 : null);

            // Tipo de clase
            const tipoClaseSeleccionado = document.querySelector('input[name=\"tipoClase\"]:checked');
            const tipoClase = tipoClaseSeleccionado ? tipoClaseSeleccionado.value : null;
            const tipo = tipoClase === \"normal\" ? 0 : (tipoClase === \"especial\" ? 1 : null);

            // Función para fecha actual en Argentina
            function fechaArgentina(fecha = null) {
                const date = fecha ? new Date(fecha) : new Date();
                const fechaArg = new Date(date.toLocaleString(\"en-US\", { timeZone: \"America/Argentina/Buenos_Aires\" }));
                const year = fechaArg.getFullYear();
                const month = String(fechaArg.getMonth() + 1).padStart(2, '0');
                const day = String(fechaArg.getDate()).padStart(2, '0');
                const hours = String(fechaArg.getHours()).padStart(2, '0');
                const minutes = String(fechaArg.getMinutes()).padStart(2, '0');
                const seconds = String(fechaArg.getSeconds()).padStart(2, '0');
                return `\${year}-\${month}-\${day} \${hours}:\${minutes}:\${seconds}`;
            }

            const fecha = fechaArgentina();

            // Inicializamos los campos de horario
            let horario_id = null;
            let horario_inicio = null;
            let horario_fin = null;

            if (tipoClase === \"normal\") {
                // Para clases normales, consideramos datos completos automáticamente
                datosCompletos = true;
            } else if (tipoClase === \"especial\") {
                // Tomamos los valores de los inputs y los limpiamos
                const horaInicio = document.getElementById(\"hora_inicio_custom\")?.value.trim();
                const horaFin = document.getElementById(\"hora_fin_custom\")?.value.trim();

                // Combinamos con la fecha actual si es necesario
                if (horaInicio) horario_inicio = combinarHoraConFechaActual(horaInicio);
                if (horaFin) horario_fin = combinarHoraConFechaActual(horaFin);

                // Verificamos si ambos están completos
                if (horario_inicio && horario_fin) datosCompletos = true;
            }

            // Observación
            const observacionInput = document.getElementById(\"observacion-Modalidad\");
            const observacion = observacionInput ? observacionInput.value.trim() : null;

            // Creamos el objeto data final que se enviará al backend
            const data = {
                curso: selectedCursoId,
                modalidad: modalidad_id,
                fecha: fecha,
                tipo: tipo,
                observacion: observacion,
                hora_inicio_custom: horario_inicio,  
            hora_fin_custom: horario_fin       
            };

            // Solo agregamos horarios si son de clase especial
            if (horario_inicio) data.horario_inicio = horario_inicio;
            if (horario_fin) data.horario_fin = horario_fin;
            if (horario_id !== null) data.horario = horario_id;

            return { data, datosCompletos }; // Retornamos ambos
        }




        // Función para limpiar errores cuando el usuario hace cambios
        function limpiarErrores() {
            const erroresAnteriores = document.querySelectorAll('.error-validation');
            erroresAnteriores.forEach(error => error.remove());
        }

        // Guarda la modalidad
        document.getElementById(\"guardarModalidadBtn\").addEventListener(\"click\", async function () {
            limpiarErrores();

            const tipoClase = document.querySelector('input[name=\"tipoClase\"]:checked')?.value;
            const cursoAEnviar = selectedCursoId; 

            if (!cursoAEnviar) {
                alert(\"No hay curso seleccionado\");
                return;
            }

            if (!tipoClase) {
                alert(\"Debe seleccionar un tipo de clase\");
                return;
            }

            // VALIDACIÓN FRONTEND
            if (tipoClase === \"normal\" && !tieneHorarios) {
                alert(\"❌ ERROR: No se puede crear clase normal porque el curso no tiene horarios cargados\");
                return;
            }

            const btnGuardar = document.getElementById(\"guardarModalidadBtn\");
            const textoOriginal = btnGuardar.textContent;
            btnGuardar.disabled = true;
            btnGuardar.textContent = \"Guardando...\";

            try {
                let data;

                if (tipoClase === \"normal\") {
                    // CLASE NORMAL: El servidor valida los horarios
                    console.log(`Creando clase normal para curso \${cursoAEnviar}`);
                    
                    const res = await fetch(`crear-clases-automatica/\${cursoAEnviar}`, {
                        method: \"POST\",
                        headers: {
                            \"Content-Type\": \"application/json\",
                            \"Accept\": \"application/json\",
                            \"X-Requested-With\": \"XMLHttpRequest\"
                        }
                    });

                    const responseData = await res.json();
                    console.log('Respuesta del servidor:', responseData);

                    // MANEJO ESPECÍFICO DE ERRORES DE VALIDACIÓN
                    if (!res.ok || responseData.status === 'error') {
                        const errors = responseData.errors || ['Error desconocido'];
                        const codigoError = responseData.codigo_error || 'DESCONOCIDO';
                        
                        console.error(`Error \${codigoError}:`, errors);
                        
                        switch (codigoError) {
                            case 'SIN_HORARIOS':
                                alert(\"❌ El servidor confirmó que este curso no tiene horarios configurados.\\n\" +
                                    \"No se puede crear una clase normal.\\n\\n\" +
                                    \"💡 Opciones:\\n\" +
                                    \"- Configure horarios para el curso\\n\" +
                                    \"- Cree una clase especial con horarios personalizados\");
                                
                                // Actualizar estado local
                                tieneHorarios = false;
                                mostrarMensajeNoHorarios();
                                break;
                                
                            case 'HORARIOS_INCOMPLETOS':
                            case 'HORARIOS_INVALIDOS':
                                alert(\"❌ Los horarios del curso tienen problemas:\\n\" + errors.join('\\n') + 
                                    \"\\n\\n💡 Por favor, revise y corrija los horarios del curso.\");
                                break;
                                
                            case 'CURSO_NO_ENCONTRADO':
                                alert(\"❌ El curso no fue encontrado. Por favor, actualice la página.\");
                                break;
                                
                            case 'SIN_ALUMNOS':
                                alert(\"❌ No hay alumnos inscriptos en este curso.\\n\" +
                                    \"Debe tener al menos un alumno para crear clases.\");
                                break;
                                
                            case 'SIN_MODALIDADES':
                                alert(\"❌ No hay modalidades disponibles en el sistema.\\n\" +
                                    \"Contacte al administrador.\");
                                break;
                                
                            default:
                                alert(\"❌ Error del servidor:\\n\" + errors.join('\\n'));
                        }
                        
                        mostrarErrores(errors);
                        return;
                    }

                    // ✅ Clase normal creada correctamente
                    data = responseData;
                    const resumen = data.resumen || {};
                    alert(responseData.message || \"✅ Clase normal creada exitosamente\");

                } else {
                    // CLASE ESPECIAL
                    const { data: payload, datosCompletos } = obtenerDatosClaseHorario(cursoAEnviar);

                    if (!datosCompletos) {
                        mostrarErrores(['Debe completar todos los campos requeridos para la clase especial.']);
                        alert('❌ Por favor completar todos los campos obligatorios');
                        return;
                    }

                    // Validaciones adicionales para clase especial
                    const erroresValidacion = validarDatosClaseEspecial(payload);
                    if (erroresValidacion.length > 0) {
                        mostrarErrores(erroresValidacion);
                        alert('❌ Errores de validación:\\n• ' + erroresValidacion.join('\\n• '));
                        return;
                    }

                    const payloadLimpio = Object.fromEntries(
                        Object.entries(payload).filter(([key, value]) => 
                            value !== null && value !== undefined && value !== ''
                        )
                    );

                    console.log('Enviando clase especial:', payloadLimpio);

                    const res = await fetch('clasehorario', {
                        method: \"POST\",
                        headers: { 
                            \"Content-Type\": \"application/json\",
                            \"Accept\": \"application/json\",
                            \"X-Requested-With\": \"XMLHttpRequest\"
                        },
                        body: JSON.stringify(payloadLimpio),
                    });

                    data = await res.json();
                    console.log('Respuesta clase especial:', data);

                    if (data.status === 'ok') {
                        alert(`✅ \${data.message || 'Clase especial guardada exitosamente'}`);
                    } else {
                        mostrarErrores(data.errors || ['Error desconocido del servidor']);
                        alert('❌ ' + (data.errors || ['Error desconocido']).join('\\n'));
                        return; // No cerrar modal si hay errores
                    }
                }

                // Cerrar modal y recargar
                console.log('Clase creada exitosamente, cerrando modal...');
                cerrarModalidad();
                await mostrarInfoCurso(cursoAEnviar);

            } catch (err) {
                console.error(\"Error completo:\", err);
                const mensajeError = err.message || 'Error de conexión. Intente nuevamente.';
                mostrarErrores([mensajeError]);
                alert(`❌ Error de conexión:\\n\${mensajeError}\\n\\n🔄 Por favor, verifique su conexión e intente nuevamente.`);
            } finally {
                btnGuardar.disabled = false;
                btnGuardar.textContent = textoOriginal;
            }
        });

        //  auxiliar: Validar datos de clase especial
        function validarDatosClaseEspecial(payload) {
            const errores = [];

            // Validaciones obligatorias
            if (!payload.horario_inicio) {
                errores.push('La hora de inicio es obligatoria');
            }

            if (!payload.horario_fin) {
                errores.push('La hora de fin es obligatoria');
            }

            if (!payload.fecha) {
                errores.push('La fecha es obligatoria');
            }

            // Validación de orden de horas usando Date
            if (payload.horario_inicio && payload.horario_fin) {
                const fechaInicio = new Date(payload.horario_inicio);
                const fechaFin = new Date(payload.horario_fin);

                if (fechaInicio >= fechaFin) {
                    console.log(\"hora inicio:\", payload.horario_inicio);
                    console.log(\"hora fin:\", payload.horario_fin);
                    errores.push('La hora de inicio debe ser anterior a la hora de fin');
                }
            }

            // Validar que la fecha no sea en el pasado (solo fecha)
            if (payload.fecha) {
                const fechaClase = new Date(payload.fecha);
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0); // Solo comparar fecha

                if (fechaClase < hoy) {
                    errores.push('No se pueden crear clases en fechas pasadas');
                }
            }

            return errores;
        }

        //  Convertir hora a minutos
        function convertirHoraAMinutos(hora) {
            if (!hora || typeof hora !== 'string') return 0;
            const [horas, minutos] = hora.split(':').map(Number);
            return (horas || 0) * 60 + (minutos || 0);
        }

        // listeners para limpiar errores cuando el usuario hace cambios
        document.addEventListener('change', function(e) {
            if (e.target.matches('input[name=\"modalidad\"], input[name=\"tipoClase\"], #moduloSelect, #hora_inicio_custom, #hora_fin_custom')) {
                limpiarErrores();
            }
        });

    ///Fin de los metodos para guardar el claseHorario y poner asistencia a todos //

    let tieneHorarios = false;

        // Función para cargar los horarios de un curso y mostrar en modal
        function cargarHorariosPorCurso(cursoId) {
            const diaSpan = document.getElementById('dia');
            const resumen = document.getElementById('horarioResumen');
            const detalle = document.getElementById('horarioDetalle');

            detalle.innerHTML = '';
            tieneHorarios = false; // reset

            fetch(`horarios/\${cursoId}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.json())
                .then(data => {
                    if (!data || data.length === 0) {
                        diaSpan.textContent = '-';
                        resumen.textContent = '-';
                        detalle.innerHTML = '<div>No hay horarios</div>';
                        tieneHorarios = false;
                        return;
                    }

                    const diasSemana = ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'];
                    const hoy = diasSemana[new Date().getDay()];
                    diaSpan.textContent = hoy;

                    // Filtrar horarios para hoy
                    const horariosHoy = data.filter(h => h.dia === hoy);

                    if (horariosHoy.length > 0) {
                        tieneHorarios = true; // ✅ Solo si hay horarios hoy
                        resumen.textContent = `\${horariosHoy.length} módulo(s)`;
                        horariosHoy.forEach((h, index) => {
                            const div = document.createElement('div');
                            div.textContent = `Módulo \${index + 1}: \${h.horario_inicio} - \${h.horario_fin}`;
                            detalle.appendChild(div);
                        });
                    } else {
                        tieneHorarios = false; // ❌ No hay horarios hoy
                        resumen.textContent = '-';
                        detalle.innerHTML = '<div>No hay horarios para hoy</div>';
                    }
                })
                .catch(err => {
                    console.error('Error al cargar horarios:', err);
                    diaSpan.textContent = '-';
                    resumen.textContent = '-';
                    detalle.innerHTML = '<div>Error al cargar horarios</div>';
                    tieneHorarios = false;
                });
        }

        function noHaceNada(){ //funcion para no hacer nada
            console.log(\"No hace nada\");
        }

\t</script>

\t{# script asistencias #}
\t<script>
\t
    let asistenciasMarcadas = {};

    function marcarEstadoLabel(estado) {
        const spanEstado = document.querySelector('.estado-text');
        if (spanEstado) {
            spanEstado.textContent = estado;
            spanEstado.className = 'estado-text estado-' + estado.toLowerCase().replace(/\\s/g, '-');
        }
    }

        // Función para actualizar el estado del alumno
        function actualizarEstado(estado, guardar = true) {
            const spanEstado = document.querySelector('.estado-text');
            spanEstado.textContent = estado;
            spanEstado.className = 'estado-text estado-' + estado.toLowerCase().replace(' ', '-');
            
            const cursadaActual = cursosData[selectedCursoId].cursadas[indiceActual];
            const alumnoId = cursadaActual.alumno.id;
            let observacion = document.getElementById('observacion-input').value || '';
            
            // Mapear estados 
            const estadoAPresentismoId = {
            'Presente': 1,
            'Ausente': 2, 
            'Media falta': 3,
            'Justificada': 4,
            'Ausente justificado': 5  
            };
            
            // Guardar en el objeto temporal con el presentismo_id correcto
            asistenciasMarcadas[alumnoId] = {
                cursada_id: cursadaActual.id,
                presentismo_id: estadoAPresentismoId[estado],
                observacion: observacion
            };
            
            if (guardar) {
                guardarAsistencias();
                const confirmacion = document.getElementById('confirmacion');
                confirmacion.style.visibility = 'visible';
                confirmacion.textContent = '✅ Datos guardados correctamente';
                setTimeout(() => {
                    confirmacion.style.visibility = 'hidden';
                }, 2000);
            }
            
            actualizarContadorPresentes();
        }

        // Función para guardar las asistencias marcadas
        function obtenerFechaLocal() {
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0');
            const dd = String(hoy.getDate()).padStart(2, '0');
            return `\${yyyy}-\${mm}-\${dd}`;
        }

        function actualizarAlumnos(){  
            actualizarTablaAsistencias();
        }

        async function actualizarTablaAsistencias() {
        try {
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                console.log('No hay claseHorarioId para el curso actual:', selectedCursoId);
                return;
            }

            // URL construida dinámicamente en JS
            const rutaActualizarLista = `actualizar-lista-alumnos/\${selectedCursoId}/\${claseHorarioIdActual}`;

            const response = await fetch(rutaActualizarLista);
            const result = await response.json();

            if (!response.ok || result.status === 'error') {
                console.warn(result.errors ? result.errors.join(\", \") : \"Error al obtener asistencias\");
                return;
            }

            // Actualizar cursosData si existe
            if (cursosData && cursosData[selectedCursoId]) {
                cursosData[selectedCursoId].cursadas = result.data.map(cursada => ({
                    id: cursada.id,
                    alumno: {
                        id: cursada.id,
                        nombre: cursada.nombre,
                        apellido: cursada.apellido,
                        dni: cursada.dni
                    },
                    asistencias: [{
                        presentismo: cursada.presentismo || 'No marcado',
                        observacion: cursada.observacion || ''
                    }]
                }));
            }

            const tbody = document.querySelector('.curso-tabla tbody');
            if (!tbody) {
                console.error('No se encontró el tbody de la tabla');
                return;
            }

            // Preservar la posición de scroll
            const tablaWrapper = document.querySelector('.tabla-alumnos-wrapper');
            const scrollTop = tablaWrapper ? tablaWrapper.scrollTop : 0;

            tbody.innerHTML = '';

            result.data.forEach(cursada => {
                const presentismo = cursada.presentismo || 'No marcado';
                const observacion = cursada.observacion || '';

                const row = document.createElement('tr');
                row.classList.add('fila-alumno');
                row.dataset.id = cursada.id;

                row.innerHTML = `
                    <td class=\"alumno-nombre\">\${cursada.nombre}</td>
                    <td class=\"alumno-apellido\">\${cursada.apellido}</td>
                    <td class=\"alumno-dni\">\${cursada.dni}</td>
                    <td class=\"alumno-asistencia\">
                        <select class=\"select-asistencia\">
                            <option value=\"No marcado\" \${presentismo === 'No marcado' ? 'selected' : ''}>No marcado</option>
                            <option value=\"Presente\" \${presentismo === 'Presente' ? 'selected' : ''}>Presente</option>
                            <option value=\"Ausente\" \${presentismo === 'Ausente' ? 'selected' : ''}>Ausente</option>
                            <option value=\"Media falta\" \${presentismo === 'Media falta' ? 'selected' : ''}>Media falta</option>
                            <option value=\"Justificada\" \${presentismo === 'Justificada' ? 'selected' : ''}>Justificada</option>
                            <option value=\"Ausente justificado\" \${presentismo === 'Ausente justificado' ? 'selected' : ''}>Ausente justificado</option>
                        </select>
                    </td>
                    <td class=\"alumno-observacion\">
                        <input type=\"text\" class=\"input-observacion\" value=\"\${observacion}\" placeholder=\"Escribir...\" />
                    </td>
                    <td class=\"alumnoeditar\">
                        <button onclick=\"guardarAlumno(\${cursada.id})\" class=\"btn-guardar\">
                            Guardar
                        </button>
                    </td>
                `;
                tbody.appendChild(row);
            });

            // Restaurar la posición de scroll
            if (tablaWrapper) {
                tablaWrapper.scrollTop = scrollTop;
            }

            actualizarContadorPresentes();
            console.log('✅ Tabla actualizada correctamente para curso', selectedCursoId);

        } catch (error) {
            console.error('❌ Error al actualizar tabla:', error);
            
            // Mostrar error al usuario si es necesario
            const tbody = document.querySelector('.curso-tabla tbody');
            if (tbody && tbody.children.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan=\"6\" style=\"text-align: center; color: #e74c3c; padding: 20px;\">
                            Error al cargar los datos de asistencia. 
                            <button onclick=\"actualizarTablaAsistencias()\" style=\"margin-left: 10px;\">
                                Reintentar
                            </button>
                        </td>
                    </tr>
                `;
            }
        }
    }

       async function guardarAsistenciasTabla() {
            const claseHorarioIdActual = claseHorarioIds[selectedCursoId];
            if (!claseHorarioIdActual) {
                alert(\"⚠️ Error: No se ha creado la clase del día para este curso. Asigne un horario antes.\");
                return;
            }

            const presentismoMap = {
                'Presente': 1,
                'Ausente': 2,
                'Media falta': 3,
                'Justificada': 4,
                'Ausente justificado': 5,
                'No marcado': 6
            };

            const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
            if (!filas.length) {
                alert(\"⚠️ No hay alumnos en la tabla.\");
                return;
            }

            const datosAEnviar = [];

            filas.forEach(row => {
                const cursadaId = row.dataset.id;
                const selectAsistencia = row.querySelector('.select-asistencia');
                const inputObservacion = row.querySelector('.input-observacion');

                if (!cursadaId || !selectAsistencia) return;

                let estadoActual = selectAsistencia.value;
                let observacion = inputObservacion ? inputObservacion.value : null;

                // Override observacion si es \"Ausente justificado\"
                if (estadoActual === 'Ausente justificado') observacion = 'No debe concurrir';

                datosAEnviar.push({
                    cursada_id: cursadaId,
                    claseHorario_id: claseHorarioIdActual,
                    presentismo_id: presentismoMap[estadoActual] || presentismoMap['No marcado'],
                    observacion: observacion
                });
            });

            if (!datosAEnviar.length) {
                alert(\"⚠️ No se encontraron datos para guardar.\");
                return;
            }

            console.log('Datos a enviar:', datosAEnviar);

            try {
                const response = await fetch('/guardar-asistencias', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify(datosAEnviar)
                });

                if (!response.ok) {
                    const text = await response.text();
                    throw new Error(`Error \${response.status}: \${text}`);
                }

                const result = await response.json();
                console.log('✅ Respuesta del servidor:', result);
                alert(\"✅ Asistencias guardadas correctamente\");

                // Actualizar tabla y contadores
                actualizarTablaAsistencias();

            } catch (error) {
                console.error(\"❌ Error al guardar asistencias:\", error);
                alert(\"❌ Error al guardar: \" + error.message);
            }
        }




\t// Función 2.0 para el contador de presentes
       // Función corregida para el contador de presentes
function actualizarContadorPresentes() {
    const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
    let presentes = 0;
    let total = filas.length;
    
    filas.forEach(fila => {
        // Buscar el select de asistencia en lugar del span
        const selectAsistencia = fila.querySelector('.select-asistencia');
        if (selectAsistencia) {
            const estado = selectAsistencia.value.toLowerCase();
            // Contar como presente: \"presente\", \"media falta\" y \"justificada\"
            if (estado === 'presente' || estado === 'media falta' || estado === 'justificada') {
                presentes++;
            }
        }
    });
    
    const totalPresentes = document.querySelector('.total-presentes');
    if (totalPresentes) {
        totalPresentes.textContent = `Total alumnos: \${total} | Presentes: \${presentes}`;
    }
    
    console.log(`Contador actualizado: \${presentes}/\${total} presentes`);
}

// También necesitas agregar el listener para que se actualice automáticamente
// cuando cambien los selects
document.addEventListener('change', function(event) {
    if (event.target.classList.contains('select-asistencia')) {
        // Pequeña pausa para asegurar que el DOM se actualice
        setTimeout(() => {
            actualizarContadorPresentes();
        }, 50);
    }
});

// Función alternativa si quieres ser más específico sobre qué contar como \"presente\"
function actualizarContadorPresentesEspecifico() {
    const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
    let presentes = 0;
    let mediasFaltas = 0;
    let justificadas = 0;
    let ausentes = 0;
    let ausentesJustificados = 0;
    let noMarcados = 0;
    let total = filas.length;
    
    filas.forEach(fila => {
        const selectAsistencia = fila.querySelector('.select-asistencia');
        if (selectAsistencia) {
            const estado = selectAsistencia.value.toLowerCase();
            switch(estado) {
                case 'presente':
                    presentes++;
                    break;
                case 'media falta':
                    mediasFaltas++;
                    break;
                case 'justificada':
                    justificadas++;
                    break;
                case 'ausente':
                    ausentes++;
                    break;
                case 'ausente justificado':
                    ausentesJustificados++;
                    break;
                default:
                    noMarcados++;
            }
        }
    });
    
    // Contar presentes efectivos (presente + media falta + justificada)
    const presentesEfectivos = presentes + mediasFaltas + justificadas;
    
    const totalPresentes = document.querySelector('.total-presentes');
    if (totalPresentes) {
        // Puedes elegir qué mostrar:
        // Opción 1: Solo presentes efectivos
        totalPresentes.textContent = `Total alumnos: \${total} | Presentes: \${presentesEfectivos}`;
        
        // Opción 2: Desglose completo (descomenta si prefieres esto)
        // totalPresentes.textContent = `Total: \${total} | Presentes: \${presentes} | M.Faltas: \${mediasFaltas} | Justif.: \${justificadas} | Ausentes: \${ausentes}`;
    }
    
    console.log('Desglose de asistencias:', {
        total,
        presentes,
        mediasFaltas,
        justificadas,
        ausentes,
        ausentesJustificados,
        noMarcados,
        presentesEfectivos
    });
}
    // Función para obtener la fecha actual en Argentina
    function obtenerFechaArgentina() {
        const ahora = new Date();
        
        // Convertir a zona horaria de Argentina
        const fechaArgentina = new Date(ahora.toLocaleString(\"en-US\", {
            timeZone: \"America/Argentina/Buenos_Aires\"
        }));
        
        const dia = String(fechaArgentina.getDate()).padStart(2, '0');
        const mes = String(fechaArgentina.getMonth() + 1).padStart(2, '0');
        const anio = fechaArgentina.getFullYear();
        
        return `\${dia}/\${mes}/\${anio}`;
    }


    // Función para actualizar todos los elementos con clase 'fecha-actual'
    function actualizarTodasLasFechas() {
        const fechaFormateada = `Fecha: \${obtenerFechaArgentina()}`;
        
        // Buscar todos los elementos con clase 'fecha-actual'
        const elementosFecha = document.querySelectorAll('.fecha-actual');
        
        elementosFecha.forEach(elemento => {
            elemento.textContent = fechaFormateada;
        });
        
        console.log(`Fecha actualizada en \${elementosFecha.length} elementos: \${fechaFormateada}`);
    }
    document.addEventListener('DOMContentLoaded', () => {
        actualizarTodasLasFechas();
        
        // También actualizar cada vez que se muestre un modal o sección
        // para asegurar que siempre esté actualizada
        const observer = new MutationObserver((mutations) => {
            mutations.forEach((mutation) => {
                if (mutation.type === 'attributes' && 
                    mutation.attributeName === 'style') {
                    const target = mutation.target;
                    if (target.style.display === 'block' || 
                        target.style.display === '' || 
                        target.style.display === 'flex') {
                        // Pequeño delay para asegurar que el DOM esté renderizado
                        setTimeout(actualizarTodasLasFechas, 100);
                    }
                }
            });
        });
        
        // Observar cambios en elementos que pueden contener fechas
        const contenedores = document.querySelectorAll('#ListaNueva, .curso-container');
        contenedores.forEach(contenedor => {
            observer.observe(contenedor, {
                attributes: true,
                attributeFilter: ['style']
            });
        });
    });

    // Función específica para actualizar fecha al mostrar modales/secciones
    function actualizarFechaAlMostrar() {
        setTimeout(actualizarTodasLasFechas, 50);
    }
      
        
        document.addEventListener('DOMContentLoaded', () => { // Selecciona los campos de búsqueda
            const dniBuscar = document.getElementById('dni-buscar');
            const nombreBuscar = document.getElementById('nombre-buscar');
            const apellidoBuscar = document.getElementById('apellido-buscar');
            // Agrega eventos de entrada (input) a cada campo
            dniBuscar.addEventListener('input', filtrarAlumnos);
            nombreBuscar.addEventListener('input', filtrarAlumnos);
            apellidoBuscar.addEventListener('input', filtrarAlumnos);
            function filtrarAlumnos() { // Obtén los valores de los campos de búsqueda
                const dniValor = dniBuscar.value.toLowerCase();
                const nombreValor = nombreBuscar.value.toLowerCase();
                const apellidoValor = apellidoBuscar.value.toLowerCase();
                // Selecciona todas las filas de la tabla de alumnos
                const filas = document.querySelectorAll('.curso-tabla tbody .fila-alumno');
                // Itera sobre cada fila y verifica si coincide con los criterios de búsqueda
                filas.forEach(fila => {
                    const dni = fila
                        .querySelector('.alumno-dni')
                        .textContent
                        .toLowerCase();
                    const nombre = fila
                        .querySelector('.alumno-nombre')
                        .textContent
                        .toLowerCase();
                    const apellido = fila
                        .querySelector('.alumno-apellido')
                        .textContent
                        .toLowerCase();
                    // Verifica si la fila coincide con los valores de búsqueda
                    if ((dni.includes(dniValor) || dniValor === '') && (nombre.includes(nombreValor) || nombreValor === '') && (apellido.includes(apellidoValor) || apellidoValor === '')) {
                        fila.style.display = ''; // Muestra la fila si coincide
                    } else {
                        fila.style.display = 'none'; // Oculta la fila si no coincide
                    }
                });
            }
        });



    //llamado para guardar la claseHorario
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('toggleModalidadBtn');
        const panel = document.getElementById('modalidadPanel');
        const guardarBtn = document.getElementById('guardarModalidadBtn');

        function obtenerFechaActualFormatoISO() {
            const hoy = new Date();
            const anio = hoy.getFullYear();
            const mes = String(hoy.getMonth() + 1).padStart(2, '0');
            const dia = String(hoy.getDate()).padStart(2, '0');
            return `\${anio}-\${mes}-\${dia}`;
        }

\t\t//  SEGUNDO LISTENER - para actualizar tabla después de modalidad
\t\tif (guardarBtn && panel && btn) {
\t\t\tguardarBtn.addEventListener('click', async() => {
\t\t\t\t// Esperar un poco para que el primer listener termine
\t\t\t\tsetTimeout(async () => {
\t\t\t\t\tconst seleccionado = document.querySelector('input[name=\"modalidad\"]:checked');
\t\t\t\t\tconst modalidad = seleccionado ? seleccionado.value : null;
\t\t\t\t\tconst observacion = document.getElementById('observacion-Modalidad').value.trim();
\t\t\t\t\tconst fecha = obtenerFechaActualFormatoISO();


\t\t\t\t\tconsole.log('Modalidad:', modalidad);
\t\t\t\t\tconsole.log('Observación:', observacion);
\t\t\t\t\tconsole.log('Fecha:', fecha);
\t\t\t\t\tconsole.log('Curso ID:', selectedCursoId);

\t\t\t\t\t// Cierra el panel
\t\t\t\t\tpanel.classList.remove('abierto');

\t\t\t\t\t//  USAR EL ID YA GUARDADO, MUCHO MUY IMPORTANTE
\t\t\t\t\tconsole.log('=== DEBUGGING CLASE HORARIO ID ===');
\t\t\t\t\tconsole.log('window.selectedClaseHorarioId:', window.selectedClaseHorarioId);
\t\t\t\t\tconsole.log('claseHorarioId global:', claseHorarioId);

\t\t\t\t\tconst claseHorarioIdFinal = window.selectedClaseHorarioId || claseHorarioId;
\t\t\t\t\tconsole.log('claseHorarioId final usado:', claseHorarioIdFinal);
\t\t\t\t\tif (claseHorarioIdFinal) {
\t\t\t\t\t\tawait actualizarTablaPorClase(selectedCursoId, claseHorarioIdFinal);
\t\t\t\t\t\tmostrarInformacionHorario(claseHorarioIdFinal);
\t\t\t\t\t\t
\t\t\t\t\t}
\t\t\t\t}, 500); // Esperar 500ms para que termine el primer listener
\t\t\t});
\t\t}
\t});

        async function actualizarTablaPorClase(cursoId, claseHorarioId) {
            try {
                const url = `actualizar-lista-alumnos/\${cursoId}/\${claseHorarioId}`;
                const response = await fetch(url);
                const result = await response.json();

                const tbody = document.querySelector('.tabla-alumnos-wrapper tbody');
                tbody.innerHTML = ''; // Limpiamos filas actuales

                let totalPresentes = 0;

                result.data.forEach(alumno => {
                    const tr = document.createElement('tr');
                    tr.classList.add('fila-alumno');

                    // Nombre y apellido
                    const tdNombre = document.createElement('td');
                    tdNombre.textContent = alumno.nombre;
                    tdNombre.classList.add('alumno-nombre');

                    const tdApellido = document.createElement('td');
                    tdApellido.textContent = alumno.apellido;
                    tdApellido.classList.add('alumno-apellido');

                    // DNI
                    const tdDni = document.createElement('td');
                    tdDni.textContent = alumno.dni;
                    tdDni.classList.add('alumno-dni');

                    // Asistencia
                    const tdAsistencia = document.createElement('td');
                    tdAsistencia.classList.add('alumno-asistencia');
                    const spanAsistencia = document.createElement('span');
                    spanAsistencia.classList.add('estado-asistencia');

                    const presentismo = alumno.presentismo ? alumno.presentismo.toLowerCase() : '';

                    if (presentismo === 'presente') {
                        spanAsistencia.classList.add('presente');
                        spanAsistencia.textContent = 'Presente'; 
                        totalPresentes++;
                    } else if (presentismo === 'ausente') {
                        spanAsistencia.classList.add('ausente');
                        spanAsistencia.textContent = 'Ausente'; 
                    } else if (presentismo === 'media falta') {
                        spanAsistencia.classList.add('media-falta');
                        spanAsistencia.textContent = 'Media falta';
                    } else if (presentismo === 'justificada') {
                        spanAsistencia.classList.add('justificada');
                        spanAsistencia.textContent = 'Justificada';
                    } else {
                        spanAsistencia.classList.add('no-marcado');
                        spanAsistencia.textContent = 'No marcado';
                    }


                    // Solo mostrar span dentro del td
                    tdAsistencia.appendChild(spanAsistencia);

                    // Observación
                    const tdObservacion = document.createElement('td');
                    tdObservacion.textContent = ''; 
                    tdObservacion.classList.add('alumno-observacion');

                    // Botón editar solo si tiene asistencia marcada
                    const tdOpciones = document.createElement('td');
                    tdOpciones.classList.add('alumno-editar');
                    if (presentismo === 'presente' || presentismo === 'ausente' || presentismo === 'media falta' || presentismo === 'justificada') {
                    
                    // este estilo lo puse asi porque no lo toma el css, no tengo idea del motivo
                        tdOpciones.innerHTML = `
                            <button style=\"background-color: #4666c7; color: white; border: 1px solid #2a4365; border-radius: 4px; padding: 6px 12px; font-size: 14px; cursor: pointer; transition: all 0.3s ease; text-align: center; display: inline-block;\"
                                    onmouseover=\"this.style.backgroundColor='#1e3549'; this.style.borderColor='#1e3549';\"
                                    onmouseout=\"this.style.backgroundColor='#4666c7'; this.style.borderColor='#2a4365';\">
                                Editar
                            </button>`;
                    }

                    tr.append(tdNombre, tdApellido, tdDni, tdAsistencia, tdObservacion, tdOpciones);
                    tbody.appendChild(tr);
                });

                document.querySelector('.total-presentes').textContent = `Total presentes: \${totalPresentes}`;

            } catch (error) {
                console.error('Error actualizando tabla por claseHorarioId:', error);
            }
        }

        async function mostrarInformacionHorario(claseHorarioId) {
            try {
                const response = await fetch(`clasehorarioById/\${claseHorarioId}`);
                const result = await response.json();

                if (!response.ok || result.status === 'error') {
                    console.warn(result.errors ? result.errors.join(\", \") : \"Error al traer datos\");
                    return;
                }

                // Toma horas: primero top-level, si no hay usa las del objeto 'horario'
                const horaInicio = (result.hora_inicio ?? result?.horario?.horario_inicio) ?? \"--\";
                const horaFin    = (result.hora_fin    ?? result?.horario?.horario_fin)    ?? \"--\";

                // Tipo (false = Normal, true = Especial)
                const tipo = (result.tipo === false || result.tipo === 0) ? \"Normal\" : \"Especial\";

                // Calcular el día
                let dia = \"--\";
                if (tipo === \"Normal\") {
                    dia = result?.horario?.dia ?? \"--\";
                } else {
                    // Sacar día de la semana desde la fecha
                    if (result.fecha) {
                        const fechaObj = new Date(result.fecha);
                        dia = fechaObj.toLocaleDateString(\"es-ES\", { weekday: \"long\" });
                        // Capitalizar la primera letra (por si lo devuelve en minúscula)
                        dia = dia.charAt(0).toUpperCase() + dia.slice(1);
                    }
                }
                // Log para depurar
                const fecha = result.fecha ?? \"--\";
                const modalidad = result.modalidad ?? \"--\";
                const obs = result.observacion ?? \"--\";
                console.log(`📅 Fecha: \${fecha} | 🕒 \${horaInicio}-\${horaFin} | Día: \${dia} | Tipo: \${tipo} | Modalidad: \${modalidad} | Obs: \${obs}`);

            } catch (e) {
                console.error(\"Error al obtener claseHorario:\", e);
            }
        }


        function obtenerFechaLocal() {
            const hoy = new Date();
            const yyyy = hoy.getFullYear();
            const mm = String(hoy.getMonth() + 1).padStart(2, '0'); // Mes empieza en 0
            const dd = String(hoy.getDate()).padStart(2, '0');
            return `\${yyyy}-\${mm}-\${dd}`;
        }
\t
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const cursoId = urlParams.get('curso_id');
            if (cursoId) {
                showListaNueva(cursoId);
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            const btnGuardar = document.getElementById('enviar');
            if (btnGuardar) {
                btnGuardar.addEventListener('click', () => {
                    guardarAsistencias(); // Llama a tu función de JS
                });
            }
        });

    </script>

    
\t{% endblock %}", "vistasdocente/index.html.twig", "C:\\xampp\\htdocs\\local\\templates\\vistasdocente\\index.html.twig");
    }
}
