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

/* vistasestudiante/index.html.twig */
class __TwigTemplate_dbea1a97d4a65861ee86912633810921 extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistasestudiante/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistasestudiante/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "vistasestudiante/index.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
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

        yield "Estudiante";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "    ";
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "
    \t<link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/situacion_academica.css"), "html", null, true);
        yield "\">

    ";
        // line 10
        yield "    <script>
        function imprimirTable(tableId) {
            var table = document.getElementById(tableId);
            if (!table) {
                console.error('No se encontró la tabla con el ID:', tableId);
                return;
            }

            // Clona la tabla para evitar modificar la original
            var tableClone = table.cloneNode(true);

            // Elimina la primera fila de la tabla clonada
            var firstRow = tableClone.querySelector('thead tr');
            if (firstRow) {
                firstRow.remove();
            }

            var ventanaImpresion = window.open('', '_blank');

            var estilo = `
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12px; }
                    .tabla_home, .tabla_comision, .tabla_cursada, .tabla_curso, .tabla_curso_cursada, .tabla_cursada_docente {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 0 auto;
                        background-color: #fff;
                    }
                    
                    .tabla_home th, .tabla_home td, .tabla_comision th, .tabla_comision td, .tabla_cursada th, .tabla_cursada td, .tabla_curso th, .tabla_curso td, .tabla_curso_cursada th, .tabla_curso_cursada td, .tabla_cursada_docente th, .tabla_cursada_docente td {
                        color: black;
                        padding: 8px;
                        text-align: left;
                        border: 1px solid black; /* Ensure border lines are visible in print */
                    }
                    
                    .tabla_home th, .tabla_comision th, .tabla_cursada th, .tabla_curso th, .tabla_curso_cursada th, .tabla_cursada_docente th {
                        background-color: #fff; /* Remove background color for print */
                        color: black; /* Ensure header text is visible */
                        font-weight: bold;
                        text-align: center;
                    }
                    
                    .tabla_home tr:nth-child(even), .tabla_comision tr:nth-child(even), .tabla_cursada tr:nth-child(even), .tabla_curso tr:nth-child(even), .tabla_curso_cursada tr:nth-child(even), .tabla_cursada_docente tr:nth-child(even) {
                        background-color: #fff; /* Remove background color for print */
                    }
                    
                    .tabla_home tr:hover, .tabla_comision tr:hover, .tabla_cursada tr:hover, .tabla_curso tr:hover, .tabla_curso_cursada tr:hover, .tabla_cursada_docente tr:hover {
                        background-color: #fff; /* Remove hover effect for print */
                    }
                    
                    .tabla_home td a, .tabla_comision td a, .tabla_cursada td a, .tabla_curso td a, .tabla_curso_cursada td a, .tabla_cursada_docente td a {
                        color: black; /* Ensure link text is visible in print */
                        text-decoration: none;
                    }
                    
                    h1 { text-align: center; }
                    .align-right { text-align: right; }
                    .align-left { text-align: left; }
                    .detalle-container { display: flex; justify-content: space-between; }
                    .total-container { display: flex; justify-content: space-between; }
                    .total-label { font-weight: bold; font-size: 14px; }
                    .total-value { font-weight: bold; font-size: 14px; }
                    
                </style>
            `;

            var html = `
                <html>
                    <head>
                        <title>Certificado de Inscripción</title>
                        \${estilo}
                    </head>
                    <body>
                        <h1><strong>Estudiante:</strong> \${alumno.persona.apellido} \${alumno.persona.nombre} DNI:\${alumno.persona.dniPasaporte}</h1>
                        <h1><strong>TECNICATURA SUPERIOR EN </strong> \${carreraNombre}</h1>
                        <h1>Situacion académica al día \${new Date().toLocaleString()}</h1>
                        
                        \${tableClone.outerHTML}
                        <p>La presente certificación deberá contar con sello y firma de las autoridades de la institución para tener validez.</p>
                    </body>
                </html>
            `;

            ventanaImpresion.document.open();
            ventanaImpresion.document.write(html);
            ventanaImpresion.document.close();

            ventanaImpresion.onload = function () {
                ventanaImpresion.print();
                ventanaImpresion.close();
            };
        }
    </script>

    ";
        // line 106
        yield "    <script>
        function openCursosModal() {


            const url = \"";
        // line 110
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("cursos_disponibles", ["Id" => "__id__", "tecnicaturaId" => "__tecnicaturaId__"]), "html", null, true);
        yield "\"
                        .replace('__id__', alumnoId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBodyCursos').innerHTML = html;
                    document.getElementById('ModalCursos').style.display = 'block';
                })
                .catch(error => console.error('Error al cargar los cursos disponibles:', error));
        }

        function closeCursosModal() {
            document.getElementById('ModalCursos').style.display = 'none';
            document.getElementById('modalBodyCursos').innerHTML = '';
        }


        function inscribirCurso(tecnicaturaId, comisionId, cursoId, alId) {
            // Verificar si los IDs están correctos
            if (!tecnicaturaId || !comisionId) {
                console.error(\"IDs inválidos. Tecnicatura ID o Comisión ID está faltando.\");
                return;
            }
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 135
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_MiCursada", ["tecnicatura_id" => "__tecnicaturaId__", "comision_id" => "__comisionId__"]), "html", null, true);
        yield "\"
                .replace('__tecnicaturaId__', encodeURIComponent(tecnicaturaId))
                .replace('__comisionId__', encodeURIComponent(comisionId));
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-2').innerHTML = html;
                    document.getElementById('Modal2').style.display = 'block';

                    // Asignar valores y manipular campos

                    const condicionInput = document.getElementById('cursada_condicion');                   
                    const alumnoInput = document.getElementById('cursada_alumno');
                    const modalidadInput = document.getElementById('cursada_modalidad');
                    const cursoInput = document.getElementById('cursada_curso');                  
                    const notaInput = document.getElementById('cursada_nota_id');


                    const labelAlu = document.querySelector('label[for=\"cursada_alumno\"]');
                    if (labelAlu) {
                        labelAlu.style.display = 'none';
                    }

                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        alumnoInput.value = alId;
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }    
                    
                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de nota se generan las notas vacias
                    const labelNota = document.querySelector('label[for=\"cursada_nota_id\"]');
                    if (labelNota) {
                        labelNota.style.display = 'none';
                    }

                    if (notaInput) {  //aqui evaluo la nota id de la posicion donde estoy y guardo en el input no lo necesita al crear cursada(nota empty) 
                        /*notaInput.value = '';  nada, ya que quiero guardar nota sin calificaciones se edita y agregan notas mas adelante*/
                        notaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        notaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }                 
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal2() {
            document.getElementById('Modal2').style.display = 'none';
            document.getElementById('modalBody-2').innerHTML = '';
        }
    </script>

";
        // line 198
        yield "    
<script>
    function showSituacionAcademica(carreraId) {
        // Ocultar el menú principal de gestión
        const menuEstudiante = document.getElementById('menuEstudiante');
        if (menuEstudiante) menuEstudiante.style.display = 'none';

        // Ocultar todas las tablas de situación académica
        const tablasSituacion = document.querySelectorAll('.tabla-situacion-academica');
        tablasSituacion.forEach(tabla => tabla.style.display = 'none');

        // Mostrar la tabla de la carrera seleccionada
        const tablaActual = document.getElementById(`tabla-situacion-\${carreraId}`);
        if (tablaActual) tablaActual.style.display = 'block';

        // Extraer filas de la tabla y generar botones de ciclos
        const filas = tablaActual.querySelectorAll('tbody tr');
        const ciclos = new Set();
        filas.forEach(fila => {
            const ciclo = fila.dataset.ciclo;
            if (ciclo) ciclos.add(ciclo);
        });

        // Mostrar botones únicos por ciclo
        const contenedorCiclos = document.getElementById(`contenedor-botones-ciclos-\${carreraId}`);
        contenedorCiclos.innerHTML = '';
        ciclos.forEach(ciclo => {
            const btn = document.createElement('button');
            btn.textContent = `Ciclo Lectivo: \${ciclo}`;
            btn.onclick = () => filtrarPorCiclo(carreraId, ciclo);
            contenedorCiclos.appendChild(btn);
        });
    }

    // Función auxiliar para filtrar por ciclo
    function filtrarPorCiclo(carreraId, ciclo) {
        const tabla = document.getElementById(`tabla-situacion-\${carreraId}`);
        const filas = tabla.querySelectorAll('tbody tr');
        filas.forEach(fila => {
            fila.style.display = (fila.dataset.ciclo === ciclo) ? '' : 'none';
        });
    }

    function volverAlMenu(carreraId) {
    // Oculta la tabla de situación académica actual
    const tablaActual = document.getElementById(`tabla-situacion-\${carreraId}`);
    if (tablaActual) tablaActual.style.display = 'none';

    // Muestra nuevamente el menú principal
    const menuEstudiante = document.getElementById('menuEstudiante');
    if (menuEstudiante) menuEstudiante.style.display = 'block';
}
</script>



    ";
        // line 255
        yield "    <script>
       function openModal1(alumno) {
    document.getElementById('Modal1').style.display = 'block';

    for (const key in alumno) {
        const el = document.querySelector(`.modal-contento .miinfo2.\${key}`);
        if (el) el.textContent = alumno[key];
    }
}


        function closeModal1() {
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
    </script>

    
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 275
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

        // line 276
        yield "<script>
    function filtrarPorCiclo(carreraId, cicloSeleccionado) {
    const filas = document.querySelectorAll(`#tablaCarreraEnCurso tbody tr[data-carrera-id=\"\${carreraId}\"]`);
    filas.forEach(fila => {
        const ciclo = fila.children[2]?.textContent?.trim(); // columna ciclo lectivo
        fila.style.display = (ciclo === cicloSeleccionado) ? \"\" : \"none\";
    });
}

</script>
<script>
    function filterTablaCarrera() {
    let inputNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
    let inputDni = document.getElementById(\"searchDni\").value.toLowerCase();
    let inputTecni = document.getElementById(\"searchTecnicatura\").value.toLowerCase();
    let estadoFiltro = document.getElementById(\"searchEstado\").value.toLowerCase();

    let tabla = document.getElementById(\"tablacarrera\");
    let filas = tabla.getElementsByTagName(\"tr\");

    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName(\"td\");
        if (celdas.length > 1) {
            let textoEstudiante = celdas[0].textContent.toLowerCase(); // incluye nombre y DNI
            let textoCarrera = celdas[1].textContent.toLowerCase(); // incluye nombre carrera y estado

            let coincideNombre = inputNombre === \"\" || textoEstudiante.includes(inputNombre);
            let coincideDni = inputDni === \"\" || textoEstudiante.includes(inputDni);
            let coincideTecni = inputTecni === \"\" || textoCarrera.includes(inputTecni);
            let coincideEstado = estadoFiltro === \"\" || textoCarrera.includes(estadoFiltro);

            if (coincideNombre && coincideDni && coincideTecni && coincideEstado) {
                filas[i].style.display = \"\";
            } else {
                filas[i].style.display = \"none\";
            }
        }
    }
}

</script>

<div id=\"body-vistas\">
 <div id=\"menuEstudiante\" class=\"contenedor-estudiante\">

    <!-- 🔹 OPCIÓN 1: BUSCAR UN ESTUDIANTE CONCRETO -->
    ";
        // line 322
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 323
            yield "    <div class=\"seccion-busqueda\">
        <h3>Buscar estudiante</h3>
        <div class=\"buscador-estudiante\">
            <input type=\"text\" id=\"inputBusquedaEstudiante\" placeholder=\"Ingrese nombre, apellido o DNI\">
            <button class=\"btn-destacado\" onclick=\"buscarEstudiante()\">Buscar</button>
        </div>
    </div>
    ";
        }
        // line 331
        yield "
    <!-- 🔹 OPCIÓN 2: BUSCAR CON FILTROS GENERALES -->
    ";
        // line 333
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 334
            yield "    <div class=\"seccion-filtros\">
        <h3>Filtrar por parámetros</h3>
        <div class=\"filtros-estudiante\">
            <label for=\"selectTecnicatura\">Tecnicatura:</label>
            <select id=\"selectTecnicatura\">
                <option value=\"\">Todas</option>
                ";
            // line 340
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["tecnicaturas"]) || array_key_exists("tecnicaturas", $context) ? $context["tecnicaturas"] : (function () { throw new RuntimeError('Variable "tecnicaturas" does not exist.', 340, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["tecnicatura"]) {
                // line 341
                yield "                    <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "id", [], "any", false, false, false, 341), "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tecnicatura"], "nombre", [], "any", false, false, false, 341), "html", null, true);
                yield "</option>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['tecnicatura'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 343
            yield "            </select>

            <label for=\"selectFechaInicio\">Año de inicio:</label>
            <select id=\"selectFechaInicio\">
                <option value=\"\">Todos</option>
                ";
            // line 348
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(2020, 2025));
            foreach ($context['_seq'] as $context["_key"] => $context["anio"]) {
                // line 349
                yield "                    <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield "</option>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['anio'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 351
            yield "            </select>

            <label for=\"selectFechaFin\">Año de fin:</label>
            <select id=\"selectFechaFin\">
                <option value=\"\">Todos</option>
                ";
            // line 356
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(range(2020, 2025));
            foreach ($context['_seq'] as $context["_key"] => $context["anio"]) {
                // line 357
                yield "                    <option value=\"";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield "\">";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["anio"], "html", null, true);
                yield "</option>
                ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['anio'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 359
            yield "            </select>

            <button class=\"btn-destacado\" onclick=\"buscarPorFiltros()\">Aplicar filtros</button>
        </div>
    </div>
    ";
        }
        // line 365
        yield "
    <!-- 🔹 TABLA DE RESULTADOS -->
    <table id=\"tablacarrera\" class=\"tabla_home\" border=\"1\">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Carrera</th>
            </tr>
        </thead>
        <tbody>
        ";
        // line 375
        if ((array_key_exists("resultados", $context) &&  !Twig\Extension\CoreExtension::testEmpty((isset($context["resultados"]) || array_key_exists("resultados", $context) ? $context["resultados"] : (function () { throw new RuntimeError('Variable "resultados" does not exist.', 375, $this->source); })())))) {
            // line 376
            yield "            ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["resultados"]) || array_key_exists("resultados", $context) ? $context["resultados"] : (function () { throw new RuntimeError('Variable "resultados" does not exist.', 376, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["res"]) {
                // line 377
                yield "                ";
                $context['_parent'] = $context;
                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["res"], "carreras", [], "any", false, false, false, 377));
                foreach ($context['_seq'] as $context["_key"] => $context["carrera"]) {
                    // line 378
                    yield "                    <tr onclick=\"showSituacionAcademica('";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 378), "html", null, true);
                    yield "')\" style=\"cursor: pointer;\">
                        <td>";
                    // line 379
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["res"], "alumno", [], "any", false, false, false, 379), "persona", [], "any", false, false, false, 379), "nombre", [], "any", false, false, false, 379), "html", null, true);
                    yield " ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["res"], "alumno", [], "any", false, false, false, 379), "persona", [], "any", false, false, false, 379), "apellido", [], "any", false, false, false, 379), "html", null, true);
                    yield " (DNI: ";
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["res"], "alumno", [], "any", false, false, false, 379), "persona", [], "any", false, false, false, 379), "dnipasaporte", [], "any", false, false, false, 379), "html", null, true);
                    yield ")</td>
                        <td>
                            ";
                    // line 381
                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "tecnicaturaid", [], "any", false, false, false, 381), "nombre", [], "any", false, false, false, 381), "html", null, true);
                    yield " -
                            ";
                    // line 382
                    if (CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "estado", [], "any", false, false, false, 382)) {
                        // line 383
                        yield "                                <span style=\"color: green;\">Terminado (";
                        yield ((CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "fin", [], "any", false, false, false, 383)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "fin", [], "any", false, false, false, 383), "d/m/Y"), "html", null, true)) : ("Sin fecha"));
                        yield ")</span>
                            ";
                    } else {
                        // line 385
                        yield "                                <span style=\"color: black;\">
                                    Cursando
                                    ";
                        // line 387
                        if (CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "inicio", [], "any", false, false, false, 387)) {
                            // line 388
                            yield "                                        (desde ";
                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "inicio", [], "any", false, false, false, 388), "Y"), "html", null, true);
                            yield ")
                                    ";
                        }
                        // line 390
                        yield "                                </span>
                            ";
                    }
                    // line 392
                    yield "                        </td>
                    </tr>
                ";
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_key'], $context['carrera'], $context['_parent']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                // line 395
                yield "            ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['res'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 396
            yield "        ";
        } else {
            // line 397
            yield "            <tr>
                <td colspan=\"2\">No se encontraron registros</td>
            </tr>
        ";
        }
        // line 401
        yield "        </tbody>
    </table>

</div>

";
        // line 406
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 407
            yield "<script>
function renderTabla(carreras) {
    const tbody = document.querySelector('#tablacarrera tbody');
    tbody.innerHTML = '';

    if (!carreras || carreras.length === 0) {
        tbody.innerHTML = '<tr><td colspan=\"2\">No se encontraron registros</td></tr>';
        return;
    }

    carreras.forEach(carrera => {
        tbody.innerHTML += `
            <tr onclick=\"showSituacionAcademica('\${carrera.id}')\" style=\"cursor: pointer;\">
                <td>\${carrera.estudiante}</td>
                <td>
                    \${carrera.tecnicatura} - 
                    \${carrera.estado === 'Terminado' 
                        ? `<span style=\"color: green;\">\${carrera.estado} (\${carrera.fin || 'Sin fecha'})</span>`
                        : `<span style=\"color: black;\">\${carrera.estado}\${carrera.inicio ? ' (desde ' + carrera.inicio + ')' : ''}</span>`
                    }
                </td>
            </tr>
        `;
    });
}

function buscarEstudiante() {
    const termino = document.getElementById('inputBusquedaEstudiante').value.trim();
    if (!termino) {
        alert(\"Ingrese un nombre, apellido o DNI\");
        return;
    }

    const url = \"";
            // line 440
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("buscar_estudiante");
            yield "?busqueda=\" + encodeURIComponent(termino);
    window.location.href = url;
}

function buscarPorFiltros() {
    const tecnicatura = document.getElementById('selectTecnicatura').value;
    const anioInicio = document.getElementById('selectFechaInicio').value;
    const anioFin = document.getElementById('selectFechaFin').value;
    const tbody = document.querySelector('#tablacarrera tbody');
    tbody.innerHTML = '<tr><td colspan=\"2\">Buscando...</td></tr>';

    const params = new URLSearchParams();
    if (tecnicatura) params.append('tecnicatura', tecnicatura);
    if (anioInicio) params.append('anioInicio', anioInicio);
    if (anioFin) params.append('anioFin', anioFin);

    fetch('";
            // line 456
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("buscar_estudiantes_filtros");
            yield "?' + params.toString())
        .then(r => r.json())
        .then(data => {
            if (data.error) {
                tbody.innerHTML = `<tr><td colspan=\"2\">\${data.error}</td></tr>`;
                return;
            }
            renderTabla(data.carreras);
        })
        .catch(() => {
            tbody.innerHTML = '<tr><td colspan=\"2\">Error al aplicar los filtros</td></tr>';
        });
}
</script>
";
        }
        // line 471
        yield "

";
        // line 473
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["carreras"]) || array_key_exists("carreras", $context) ? $context["carreras"] : (function () { throw new RuntimeError('Variable "carreras" does not exist.', 473, $this->source); })()));
        foreach ($context['_seq'] as $context["_key"] => $context["carrera"]) {
            // line 474
            yield "<div id=\"tabla-situacion-";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 474), "html", null, true);
            yield "\" class=\"tabla-situacion-academica\">

    <h2>Situación académica de ";
            // line 476
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 476), "persona", [], "any", false, false, false, 476), "nombre", [], "any", false, false, false, 476), "html", null, true);
            yield " ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 476), "persona", [], "any", false, false, false, 476), "apellido", [], "any", false, false, false, 476), "html", null, true);
            yield " - ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getTecnicaturaId", [], "method", false, false, false, 476), "nombre", [], "any", false, false, false, 476), "html", null, true);
            yield "</h2>

    <!-- Menú superior -->
    <div class=\"menu-superior\">
        <button class=\"button-volver\" onclick=\"volverAlMenu('";
            // line 480
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 480), "html", null, true);
            yield "')\">← Volver al Menú</button>
        <button onclick=\"imprimirDiv('tabla-situacion-";
            // line 481
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 481), "html", null, true);
            yield "')\">Imprimir certificado</button>
        ";
            // line 482
            $context["alumnoData"] = ["nombre" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 483
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 483), "persona", [], "any", false, false, false, 483), "nombre", [], "any", false, false, false, 483), "apellido" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 484
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 484), "persona", [], "any", false, false, false, 484), "apellido", [], "any", false, false, false, 484), "fechaNacimiento" => ((CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 485
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 485), "persona", [], "any", false, false, false, 485), "fechaNacimiento", [], "any", false, false, false, 485)) ? ($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 485), "persona", [], "any", false, false, false, 485), "fechaNacimiento", [], "any", false, false, false, 485), "Y-m-d")) : ("")), "dniPasaporte" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 486
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 486), "persona", [], "any", false, false, false, 486), "dniPasaporte", [], "any", false, false, false, 486), "genero" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 487
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 487), "persona", [], "any", false, false, false, 487), "genero", [], "any", false, false, false, 487), "email" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 488
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 488), "persona", [], "any", false, false, false, 488), "email", [], "any", false, false, false, 488), "telefono" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 489
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 489), "persona", [], "any", false, false, false, 489), "telefono", [], "any", false, false, false, 489), "partido" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 490
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 490), "persona", [], "any", false, false, false, 490), "partido", [], "any", false, false, false, 490), "calle" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 491
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 491), "persona", [], "any", false, false, false, 491), "calle", [], "any", false, false, false, 491), "numero" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 492
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 492), "persona", [], "any", false, false, false, 492), "numero", [], "any", false, false, false, 492), "piso" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 493
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 493), "persona", [], "any", false, false, false, 493), "piso", [], "any", false, false, false, 493), "departamento" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 494
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 494), "persona", [], "any", false, false, false, 494), "departamento", [], "any", false, false, false, 494), "pasillo" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 495
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 495), "persona", [], "any", false, false, false, 495), "pasillo", [], "any", false, false, false, 495), "pais" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 496
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 496), "persona", [], "any", false, false, false, 496), "pais", [], "any", false, false, false, 496), "descripcion", [], "any", false, false, false, 496), "localidad" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 497
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 497), "persona", [], "any", false, false, false, 497), "localidad", [], "any", false, false, false, 497), "nombre", [], "any", false, false, false, 497), "tituloSec" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 498
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 498), "tituloSec", [], "any", false, false, false, 498), "escuelaSec" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 499
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 499), "escuelaSec", [], "any", false, false, false, 499), "anioEgreso" => CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source,             // line 500
$context["carrera"], "getEstudianteId", [], "method", false, false, false, 500), "anioEgreso", [], "any", false, false, false, 500)];
            // line 502
            yield "        <button onclick='openModal1(";
            yield json_encode((isset($context["alumnoData"]) || array_key_exists("alumnoData", $context) ? $context["alumnoData"] : (function () { throw new RuntimeError('Variable "alumnoData" does not exist.', 502, $this->source); })()));
            yield ")'>Mis Datos</button>
        <button onclick=\"openCursosModal()\">Inscripción a Cursada</button>
        <button onclick=\"openModal('final')\">Inscripción a Final</button>
        <button onclick=\"openModal('clave')\">Cambiar Clave</button>
    </div>

    ";
            // line 509
            yield "    ";
            $context["ciclos_alumno"] = [];
            // line 510
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 510, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
                // line 511
                yield "        ";
                $context["cursada"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "getCursadas", [], "method", false, false, false, 511), function ($__cr__) use ($context, $macros) { $context["cr"] = $__cr__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cr"]) || array_key_exists("cr", $context) ? $context["cr"] : (function () { throw new RuntimeError('Variable "cr" does not exist.', 511, $this->source); })()), "alumno", [], "any", false, false, false, 511), "id", [], "any", false, false, false, 511) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 511), "id", [], "any", false, false, false, 511)); }));
                // line 512
                yield "        ";
                if (((isset($context["cursada"]) || array_key_exists("cursada", $context) ? $context["cursada"] : (function () { throw new RuntimeError('Variable "cursada" does not exist.', 512, $this->source); })()) && !CoreExtension::inFilter(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 512), "ciclolectivo", [], "any", false, false, false, 512), (isset($context["ciclos_alumno"]) || array_key_exists("ciclos_alumno", $context) ? $context["ciclos_alumno"] : (function () { throw new RuntimeError('Variable "ciclos_alumno" does not exist.', 512, $this->source); })())))) {
                    // line 513
                    yield "            ";
                    $context["ciclos_alumno"] = Twig\Extension\CoreExtension::merge((isset($context["ciclos_alumno"]) || array_key_exists("ciclos_alumno", $context) ? $context["ciclos_alumno"] : (function () { throw new RuntimeError('Variable "ciclos_alumno" does not exist.', 513, $this->source); })()), [CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 513), "ciclolectivo", [], "any", false, false, false, 513)]);
                    // line 514
                    yield "        ";
                }
                // line 515
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 516
            yield "
    <div class=\"filtro-ciclos\">
        <button onclick=\"filtrarCiclo('";
            // line 518
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 518), "html", null, true);
            yield "', 'all')\" class=\"btn-ciclo active\">Ver todo</button>
        ";
            // line 519
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["ciclos_alumno"]) || array_key_exists("ciclos_alumno", $context) ? $context["ciclos_alumno"] : (function () { throw new RuntimeError('Variable "ciclos_alumno" does not exist.', 519, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["ciclo"]) {
                // line 520
                yield "            <button onclick=\"filtrarCiclo('";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 520), "html", null, true);
                yield "', '";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["ciclo"], "html", null, true);
                yield "')\" class=\"btn-ciclo\">Ciclo ";
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["ciclo"], "html", null, true);
                yield "</button>
        ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['ciclo'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 522
            yield "    </div>

    ";
            // line 525
            yield "    ";
            $context["ciclos_mostrados"] = [];
            // line 526
            yield "    ";
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 526, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["curso"]) {
                // line 527
                yield "        ";
                $context["cursada"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "getCursadas", [], "method", false, false, false, 527), function ($__cr__) use ($context, $macros) { $context["cr"] = $__cr__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cr"]) || array_key_exists("cr", $context) ? $context["cr"] : (function () { throw new RuntimeError('Variable "cr" does not exist.', 527, $this->source); })()), "alumno", [], "any", false, false, false, 527), "id", [], "any", false, false, false, 527) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 527), "id", [], "any", false, false, false, 527)); }));
                // line 528
                yield "        ";
                if ((isset($context["cursada"]) || array_key_exists("cursada", $context) ? $context["cursada"] : (function () { throw new RuntimeError('Variable "cursada" does not exist.', 528, $this->source); })())) {
                    // line 529
                    yield "            ";
                    $context["ciclo"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["curso"], "comision", [], "any", false, false, false, 529), "ciclolectivo", [], "any", false, false, false, 529);
                    // line 530
                    yield "            ";
                    if (!CoreExtension::inFilter((isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 530, $this->source); })()), (isset($context["ciclos_mostrados"]) || array_key_exists("ciclos_mostrados", $context) ? $context["ciclos_mostrados"] : (function () { throw new RuntimeError('Variable "ciclos_mostrados" does not exist.', 530, $this->source); })()))) {
                        // line 531
                        yield "                ";
                        $context["ciclos_mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["ciclos_mostrados"]) || array_key_exists("ciclos_mostrados", $context) ? $context["ciclos_mostrados"] : (function () { throw new RuntimeError('Variable "ciclos_mostrados" does not exist.', 531, $this->source); })()), [(isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 531, $this->source); })())]);
                        // line 532
                        yield "                <h3 class=\"ciclo-titulo\" data-ciclo=\"";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 532, $this->source); })()), "html", null, true);
                        yield "\">Ciclo Lectivo ";
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 532, $this->source); })()), "html", null, true);
                        yield "</h3>
                <div class=\"cards-ciclo\" data-ciclo=\"";
                        // line 533
                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 533, $this->source); })()), "html", null, true);
                        yield "\">
                    ";
                        // line 534
                        $context['_parent'] = $context;
                        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["cursos"]) || array_key_exists("cursos", $context) ? $context["cursos"] : (function () { throw new RuntimeError('Variable "cursos" does not exist.', 534, $this->source); })()));
                        foreach ($context['_seq'] as $context["_key"] => $context["c"]) {
                            // line 535
                            yield "                        ";
                            $context["cursada_c"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "getCursadas", [], "method", false, false, false, 535), function ($__cr__) use ($context, $macros) { $context["cr"] = $__cr__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cr"]) || array_key_exists("cr", $context) ? $context["cr"] : (function () { throw new RuntimeError('Variable "cr" does not exist.', 535, $this->source); })()), "alumno", [], "any", false, false, false, 535), "id", [], "any", false, false, false, 535) == CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getEstudianteId", [], "method", false, false, false, 535), "id", [], "any", false, false, false, 535)); }));
                            // line 536
                            yield "                        ";
                            if (((isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 536, $this->source); })()) && (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "comision", [], "any", false, false, false, 536), "ciclolectivo", [], "any", false, false, false, 536) == (isset($context["ciclo"]) || array_key_exists("ciclo", $context) ? $context["ciclo"] : (function () { throw new RuntimeError('Variable "ciclo" does not exist.', 536, $this->source); })())))) {
                                // line 537
                                yield "                            <div class=\"card-asignatura\">
                                <table class=\"tabla-minimalista\">
                                    <thead>
                                        <tr>
                                            <th colspan=\"";
                                // line 541
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["c"], "getEvaluacions", [], "method", false, false, false, 541)) + 2), "html", null, true);
                                yield "\">";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "asignatura", [], "any", false, false, false, 541), "nombre", [], "any", false, false, false, 541), "html", null, true);
                                yield " - ";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "cupof", [], "any", false, false, false, 541), "html", null, true);
                                yield "</th>
                                        </tr>
                                        <tr>
                                            ";
                                // line 544
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "getEvaluacions", [], "method", false, false, false, 544));
                                foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                                    // line 545
                                    yield "                                                <th>";
                                    yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "tipo", [], "any", false, false, false, 545), "html", null, true);
                                    yield "<br>";
                                    yield ((CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 545)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "fecha", [], "any", false, false, false, 545), "d/m/Y"), "html", null, true)) : ("-"));
                                    yield "</th>
                                            ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent) + $_parent;
                                // line 547
                                yield "                                            <th>Correlativa</th>
                                            <th>Detalles</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            ";
                                // line 553
                                $context['_parent'] = $context;
                                $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "getEvaluacions", [], "method", false, false, false, 553));
                                foreach ($context['_seq'] as $context["_key"] => $context["evaluacion"]) {
                                    // line 554
                                    yield "                                                ";
                                    $context["nota"] = Twig\Extension\CoreExtension::first($this->env->getCharset(), Twig\Extension\CoreExtension::filter($this->env, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 554, $this->source); })()), "notas", [], "any", false, false, false, 554), function ($__n__) use ($context, $macros) { $context["n"] = $__n__; return (CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["n"]) || array_key_exists("n", $context) ? $context["n"] : (function () { throw new RuntimeError('Variable "n" does not exist.', 554, $this->source); })()), "evaluacion", [], "any", false, false, false, 554), "id", [], "any", false, false, false, 554) == CoreExtension::getAttribute($this->env, $this->source, $context["evaluacion"], "id", [], "any", false, false, false, 554)); }));
                                    // line 555
                                    yield "                                                <td>";
                                    yield (((isset($context["nota"]) || array_key_exists("nota", $context) ? $context["nota"] : (function () { throw new RuntimeError('Variable "nota" does not exist.', 555, $this->source); })())) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["nota"]) || array_key_exists("nota", $context) ? $context["nota"] : (function () { throw new RuntimeError('Variable "nota" does not exist.', 555, $this->source); })()), "calificacion", [], "any", false, false, false, 555), "html", null, true)) : ("-"));
                                    yield "</td>
                                            ";
                                }
                                $_parent = $context['_parent'];
                                unset($context['_seq'], $context['_key'], $context['evaluacion'], $context['_parent']);
                                $context = array_intersect_key($context, $_parent) + $_parent;
                                // line 557
                                yield "                                            <td>
                                                ";
                                // line 558
                                $context["correlativas"] = CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["c"], "asignatura", [], "any", false, false, false, 558), "getCorrelativas", [], "method", false, false, false, 558);
                                // line 559
                                yield "                                                ";
                                if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["correlativas"]) || array_key_exists("correlativas", $context) ? $context["correlativas"] : (function () { throw new RuntimeError('Variable "correlativas" does not exist.', 559, $this->source); })())) > 0)) {
                                    // line 560
                                    yield "                                                    <ul style=\"margin:0; padding-left:15px;\">
                                                        ";
                                    // line 561
                                    $context['_parent'] = $context;
                                    $context['_seq'] = CoreExtension::ensureTraversable((isset($context["correlativas"]) || array_key_exists("correlativas", $context) ? $context["correlativas"] : (function () { throw new RuntimeError('Variable "correlativas" does not exist.', 561, $this->source); })()));
                                    foreach ($context['_seq'] as $context["_key"] => $context["corr"]) {
                                        // line 562
                                        yield "                                                            <li>";
                                        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, $context["corr"], "correlativa", [], "any", false, false, false, 562), "nombre", [], "any", false, false, false, 562), "html", null, true);
                                        yield " ";
                                        if (CoreExtension::getAttribute($this->env, $this->source, $context["corr"], "motivo", [], "any", false, false, false, 562)) {
                                            yield "(";
                                            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["corr"], "motivo", [], "any", false, false, false, 562), "html", null, true);
                                            yield ")";
                                        }
                                        yield "</li>
                                                        ";
                                    }
                                    $_parent = $context['_parent'];
                                    unset($context['_seq'], $context['_key'], $context['corr'], $context['_parent']);
                                    $context = array_intersect_key($context, $_parent) + $_parent;
                                    // line 564
                                    yield "                                                    </ul>
                                                ";
                                } else {
                                    // line 566
                                    yield "                                                    -
                                                ";
                                }
                                // line 568
                                yield "                                            </td>
                                            <td>
                                                <button type=\"button\" onclick=\"toggleDetalles('detalles_";
                                // line 570
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 570), "html", null, true);
                                yield "_";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 570, $this->source); })()), "alumno", [], "any", false, false, false, 570), "id", [], "any", false, false, false, 570), "html", null, true);
                                yield "')\">Ver detalles</button>
                                                <div id=\"detalles_";
                                // line 571
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["c"], "id", [], "any", false, false, false, 571), "html", null, true);
                                yield "_";
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 571, $this->source); })()), "alumno", [], "any", false, false, false, 571), "id", [], "any", false, false, false, 571), "html", null, true);
                                yield "\" class=\"detalles-cursada\" style=\"display:none;\">
                                                    <strong>DNI:</strong> ";
                                // line 572
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 572, $this->source); })()), "alumno", [], "any", false, false, false, 572), "dnipasaporte", [], "any", false, false, false, 572), "html", null, true);
                                yield "<br>
                                                    <strong>Condición:</strong> ";
                                // line 573
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 573, $this->source); })()), "condicion", [], "any", false, false, false, 573), "html", null, true);
                                yield "<br>
                                                    <strong>Modalidad:</strong> ";
                                // line 574
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 574, $this->source); })()), "modalidad", [], "any", false, false, false, 574), "html", null, true);
                                yield "<br>
                                                    <strong>Estado:</strong> ";
                                // line 575
                                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["cursada_c"]) || array_key_exists("cursada_c", $context) ? $context["cursada_c"] : (function () { throw new RuntimeError('Variable "cursada_c" does not exist.', 575, $this->source); })()), "estado", [], "any", false, false, false, 575), "html", null, true);
                                yield "
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        ";
                            }
                            // line 583
                            yield "                    ";
                        }
                        $_parent = $context['_parent'];
                        unset($context['_seq'], $context['_key'], $context['c'], $context['_parent']);
                        $context = array_intersect_key($context, $_parent) + $_parent;
                        // line 584
                        yield "                </div>

            ";
                    }
                    // line 587
                    yield "        ";
                }
                // line 588
                yield "    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['curso'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 589
            yield "</div>
";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['carrera'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 591
        yield "
";
        // line 593
        yield "<script>
function filtrarCiclo(carreraId, ciclo) {
    const tablas = document.querySelectorAll(`#tabla-situacion-\${carreraId} .tabla-ciclo`);
    tablas.forEach(tabla => {
        if(ciclo === 'all' || tabla.dataset.ciclo === ciclo){
            tabla.style.display = 'block';
        } else {
            tabla.style.display = 'none';
        }
    });
}

 function toggleDetalles(id) {
        const div = document.getElementById(id);
        if (div.style.display === \"none\") {
            div.style.display = \"block\";
        } else {
            div.style.display = \"none\";
        }
    }
</script>



        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                <div class=\"modal-contento\">
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Nombre:</label>
                        <label class=\"miinfo2 nombre\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Apellido:</label>
                        <label class=\"miinfo2 apellido\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Fecha de Nacimiento:</label>
                        <label class=\"miinfo2 fechaNacimiento\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">DNI:</label>
                        <label class=\"miinfo2 dniPasaporte\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Género:</label>
                        <label class=\"miinfo2 genero\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">E-Mail:</label>
                        <label class=\"miinfo2 email\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Teléfono:</label>
                        <label class=\"miinfo2 telefono\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Partido:</label>
                        <label class=\"miinfo2 partido\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Calle:</label>
                        <label class=\"miinfo2 calle\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Número:</label>
                        <label class=\"miinfo2 numero\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Piso:</label>
                        <label class=\"miinfo2 piso\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Departamento:</label>
                        <label class=\"miinfo2 departamento\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Pasillo:</label>
                        <label class=\"miinfo2 pasillo\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Nacionalidad:</label>
                        <label class=\"miinfo2 pais\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Localidad:</label>
                        <label class=\"miinfo2 localidad\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Título Secundaria:</label>
                        <label class=\"miinfo2 tituloSec\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Escuela Secundaria:</label>
                        <label class=\"miinfo2 escuelaSec\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Año de Egreso:</label>
                        <label class=\"miinfo2 anioEgreso\"></label>
                    </div>
                    <div id=\"modalBody-1\" class=\"submodal\"></div>
                </div>
            </div>
        </div>

        <script>
            function openModal(action, asignaturaId = null, tecnicaturaId = null) {
                let url = '';
                if (action === 'add') {
                    url = \"";
        // line 702
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("add_correlativa", ["asignatura_id" => "__asignaturaId__", "tecnicatura_id" => "__tecnicaturaId__"]), "html", null, true);
        yield "\"
                        .replace('__asignaturaId__', asignaturaId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
                                        fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';

                            const correInput = document.getElementById('correlativa_asignatura');

                            // Ocultar label de tecnicatura
                            const labelCorre = document.querySelector('label[for=\"correlativa_asignatura\"]');
                            if (labelCorre) {
                                labelCorre.style.display = 'none';
                            }

                            if (correInput) { 
                                correInput.value = asignaturaId;
                                correInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                                correInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                            }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));

                } else if (action === 'view') {
                    url = \"";
        // line 730
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("view_correlativas", ["asignatura_id" => "__asignaturaId__"]);
        yield "\"
                        .replace('__asignaturaId__', asignaturaId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }


                //!!!!!!!!!Crear modal aparte donde elegir asignatura filtrar y reasignar todo auto aqui! para filtrar y evaluar cual materia puede inscribir
                if (action === 'final') {
                    url = \"";
        // line 744
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("nuevo_final");
        yield "\"
                        ;
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                        //inscripcion_final_fecha     inscripcion_final_alumno_id  inscripcion_final_asignatura_id

                        const fechaInput = document.getElementById('inscripcion_final_fecha');                 
                        const labelfecha = document.querySelector('label[for=\"inscripcion_final_fecha\"]');
                        if (labelfecha) {
                            labelfecha.style.display = 'none';
                        }
                        if (fechaInput) {                         
                            fechaInput.setAttribute('readonly', true); 
                            fechaInput.style.display = 'none'; 
                        }

                        const alumnoInput = document.getElementById('inscripcion_final_alumno_id');                 
                        const labelalumno = document.querySelector('label[for=\"inscripcion_final_alumno_id\"]');
                        if (labelalumno) {
                            labelalumno.style.display = 'none';
                        }
                        if (alumnoInput) {    
                            alumnoInput.value = alumnoId;                  
                            alumnoInput.setAttribute('readonly', true); 
                            alumnoInput.style.display = 'none'; 
                        }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }

                

                if (action === 'clave') {
                    var userId = '";
        // line 782
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 782, $this->source); })()), "user", [], "any", false, false, false, 782), "id", [], "any", false, false, false, 782), "html", null, true);
        yield "';
                    console.log(userId);
                    url = \"";
        // line 784
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_usuario", ["id" => "__id__"]);
        yield "\"
                        .replace('__id__', userId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalClave').innerHTML = html;
                        document.getElementById('claveModal').style.display = 'block';

                        //user_email     user_roles       user_password_first (el primer pass)
                        //user_password_second (repetir el pass) user_nombre user_apellido
                        
                        const rolInput = document.getElementById('user_roles');                 
                        const labelrol = document.querySelector('label[for=\"user_roles\"]');
                        if (labelrol) {
                            labelrol.style.display = 'none';
                        }
                        if (rolInput) {                         
                            rolInput.setAttribute('readonly', true); 
                            rolInput.style.display = 'none'; 
                        }
                        const emailInput = document.getElementById('user_email');                 
                        const labelemail = document.querySelector('label[for=\"user_email\"]');
                        if (labelemail) {
                            labelemail.style.display = 'none';
                        }
                        if (emailInput) {                         
                            emailInput.setAttribute('readonly', true); 
                            emailInput.style.display = 'none'; 
                        }

                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));
                }
                
            }

            function closeCorrelativaModal() {
                document.getElementById('correlativaModal').style.display = 'none';
                document.getElementById('modalCorre').innerHTML = '';
            }
            
            function closeClaveModal() {
                document.getElementById('claveModal').style.display = 'none';
                document.getElementById('modalClave').innerHTML = '';
            }


        </script>

        <!-- Modal  Correlativa -->
        <div id=\"correlativaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeCorrelativaModal()\">&times;</span>
                <div id=\"modalCorre\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal Clave -->
        <div id=\"claveModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeClaveModal()\">&times;</span>
                <div id=\"modalClave\" class=\"submodal\"></div>
            </div>
        </div>

 

    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "vistasestudiante/index.html.twig";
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
        return array (  1247 => 784,  1242 => 782,  1201 => 744,  1184 => 730,  1153 => 702,  1042 => 593,  1039 => 591,  1032 => 589,  1026 => 588,  1023 => 587,  1018 => 584,  1012 => 583,  1001 => 575,  997 => 574,  993 => 573,  989 => 572,  983 => 571,  977 => 570,  973 => 568,  969 => 566,  965 => 564,  950 => 562,  946 => 561,  943 => 560,  940 => 559,  938 => 558,  935 => 557,  926 => 555,  923 => 554,  919 => 553,  911 => 547,  900 => 545,  896 => 544,  886 => 541,  880 => 537,  877 => 536,  874 => 535,  870 => 534,  866 => 533,  859 => 532,  856 => 531,  853 => 530,  850 => 529,  847 => 528,  844 => 527,  839 => 526,  836 => 525,  832 => 522,  819 => 520,  815 => 519,  811 => 518,  807 => 516,  801 => 515,  798 => 514,  795 => 513,  792 => 512,  789 => 511,  784 => 510,  781 => 509,  771 => 502,  769 => 500,  768 => 499,  767 => 498,  766 => 497,  765 => 496,  764 => 495,  763 => 494,  762 => 493,  761 => 492,  760 => 491,  759 => 490,  758 => 489,  757 => 488,  756 => 487,  755 => 486,  754 => 485,  753 => 484,  752 => 483,  751 => 482,  747 => 481,  743 => 480,  732 => 476,  726 => 474,  722 => 473,  718 => 471,  700 => 456,  681 => 440,  646 => 407,  644 => 406,  637 => 401,  631 => 397,  628 => 396,  622 => 395,  614 => 392,  610 => 390,  604 => 388,  602 => 387,  598 => 385,  592 => 383,  590 => 382,  586 => 381,  577 => 379,  572 => 378,  567 => 377,  562 => 376,  560 => 375,  548 => 365,  540 => 359,  529 => 357,  525 => 356,  518 => 351,  507 => 349,  503 => 348,  496 => 343,  485 => 341,  481 => 340,  473 => 334,  471 => 333,  467 => 331,  457 => 323,  455 => 322,  407 => 276,  394 => 275,  365 => 255,  307 => 198,  242 => 135,  214 => 110,  208 => 106,  111 => 10,  106 => 7,  101 => 6,  88 => 5,  65 => 3,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Estudiante{% endblock %}

{% block javascripts %}
    {{ parent() }}
    \t<link rel=\"stylesheet\" href=\"{{ asset('css/situacion_academica.css') }}\">

    {# Script para imprimir el estado academico #}
    <script>
        function imprimirTable(tableId) {
            var table = document.getElementById(tableId);
            if (!table) {
                console.error('No se encontró la tabla con el ID:', tableId);
                return;
            }

            // Clona la tabla para evitar modificar la original
            var tableClone = table.cloneNode(true);

            // Elimina la primera fila de la tabla clonada
            var firstRow = tableClone.querySelector('thead tr');
            if (firstRow) {
                firstRow.remove();
            }

            var ventanaImpresion = window.open('', '_blank');

            var estilo = `
                <style>
                    body { font-family: Arial, sans-serif; font-size: 12px; }
                    .tabla_home, .tabla_comision, .tabla_cursada, .tabla_curso, .tabla_curso_cursada, .tabla_cursada_docente {
                        width: 100%;
                        border-collapse: collapse;
                        margin: 0 auto;
                        background-color: #fff;
                    }
                    
                    .tabla_home th, .tabla_home td, .tabla_comision th, .tabla_comision td, .tabla_cursada th, .tabla_cursada td, .tabla_curso th, .tabla_curso td, .tabla_curso_cursada th, .tabla_curso_cursada td, .tabla_cursada_docente th, .tabla_cursada_docente td {
                        color: black;
                        padding: 8px;
                        text-align: left;
                        border: 1px solid black; /* Ensure border lines are visible in print */
                    }
                    
                    .tabla_home th, .tabla_comision th, .tabla_cursada th, .tabla_curso th, .tabla_curso_cursada th, .tabla_cursada_docente th {
                        background-color: #fff; /* Remove background color for print */
                        color: black; /* Ensure header text is visible */
                        font-weight: bold;
                        text-align: center;
                    }
                    
                    .tabla_home tr:nth-child(even), .tabla_comision tr:nth-child(even), .tabla_cursada tr:nth-child(even), .tabla_curso tr:nth-child(even), .tabla_curso_cursada tr:nth-child(even), .tabla_cursada_docente tr:nth-child(even) {
                        background-color: #fff; /* Remove background color for print */
                    }
                    
                    .tabla_home tr:hover, .tabla_comision tr:hover, .tabla_cursada tr:hover, .tabla_curso tr:hover, .tabla_curso_cursada tr:hover, .tabla_cursada_docente tr:hover {
                        background-color: #fff; /* Remove hover effect for print */
                    }
                    
                    .tabla_home td a, .tabla_comision td a, .tabla_cursada td a, .tabla_curso td a, .tabla_curso_cursada td a, .tabla_cursada_docente td a {
                        color: black; /* Ensure link text is visible in print */
                        text-decoration: none;
                    }
                    
                    h1 { text-align: center; }
                    .align-right { text-align: right; }
                    .align-left { text-align: left; }
                    .detalle-container { display: flex; justify-content: space-between; }
                    .total-container { display: flex; justify-content: space-between; }
                    .total-label { font-weight: bold; font-size: 14px; }
                    .total-value { font-weight: bold; font-size: 14px; }
                    
                </style>
            `;

            var html = `
                <html>
                    <head>
                        <title>Certificado de Inscripción</title>
                        \${estilo}
                    </head>
                    <body>
                        <h1><strong>Estudiante:</strong> \${alumno.persona.apellido} \${alumno.persona.nombre} DNI:\${alumno.persona.dniPasaporte}</h1>
                        <h1><strong>TECNICATURA SUPERIOR EN </strong> \${carreraNombre}</h1>
                        <h1>Situacion académica al día \${new Date().toLocaleString()}</h1>
                        
                        \${tableClone.outerHTML}
                        <p>La presente certificación deberá contar con sello y firma de las autoridades de la institución para tener validez.</p>
                    </body>
                </html>
            `;

            ventanaImpresion.document.open();
            ventanaImpresion.document.write(html);
            ventanaImpresion.document.close();

            ventanaImpresion.onload = function () {
                ventanaImpresion.print();
                ventanaImpresion.close();
            };
        }
    </script>

    {#Script para agregar cursadas#}
    <script>
        function openCursosModal() {


            const url = \"{{ path('cursos_disponibles', { 'Id': '__id__', 'tecnicaturaId': '__tecnicaturaId__' }) }}\"
                        .replace('__id__', alumnoId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBodyCursos').innerHTML = html;
                    document.getElementById('ModalCursos').style.display = 'block';
                })
                .catch(error => console.error('Error al cargar los cursos disponibles:', error));
        }

        function closeCursosModal() {
            document.getElementById('ModalCursos').style.display = 'none';
            document.getElementById('modalBodyCursos').innerHTML = '';
        }


        function inscribirCurso(tecnicaturaId, comisionId, cursoId, alId) {
            // Verificar si los IDs están correctos
            if (!tecnicaturaId || !comisionId) {
                console.error(\"IDs inválidos. Tecnicatura ID o Comisión ID está faltando.\");
                return;
            }
            // Generar la URL con los IDs correctos
            const url = \"{{ path('crear_MiCursada', { 'tecnicatura_id': '__tecnicaturaId__', 'comision_id': '__comisionId__' }) }}\"
                .replace('__tecnicaturaId__', encodeURIComponent(tecnicaturaId))
                .replace('__comisionId__', encodeURIComponent(comisionId));
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-2').innerHTML = html;
                    document.getElementById('Modal2').style.display = 'block';

                    // Asignar valores y manipular campos

                    const condicionInput = document.getElementById('cursada_condicion');                   
                    const alumnoInput = document.getElementById('cursada_alumno');
                    const modalidadInput = document.getElementById('cursada_modalidad');
                    const cursoInput = document.getElementById('cursada_curso');                  
                    const notaInput = document.getElementById('cursada_nota_id');


                    const labelAlu = document.querySelector('label[for=\"cursada_alumno\"]');
                    if (labelAlu) {
                        labelAlu.style.display = 'none';
                    }

                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        alumnoInput.value = alId;
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }    
                    
                    // Ocultar label de tecnicatura
                    const labelCurso = document.querySelector('label[for=\"cursada_curso\"]');
                    if (labelCurso) {
                        labelCurso.style.display = 'none';
                    }

                    if (cursoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input 
                        cursoInput.value = cursoId;
                        cursoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        cursoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    // Ocultar label de nota se generan las notas vacias
                    const labelNota = document.querySelector('label[for=\"cursada_nota_id\"]');
                    if (labelNota) {
                        labelNota.style.display = 'none';
                    }

                    if (notaInput) {  //aqui evaluo la nota id de la posicion donde estoy y guardo en el input no lo necesita al crear cursada(nota empty) 
                        /*notaInput.value = '';  nada, ya que quiero guardar nota sin calificaciones se edita y agregan notas mas adelante*/
                        notaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        notaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }                 
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }
        function closeModal2() {
            document.getElementById('Modal2').style.display = 'none';
            document.getElementById('modalBody-2').innerHTML = '';
        }
    </script>

{#Script para ver las tablas ocultas #}
    
<script>
    function showSituacionAcademica(carreraId) {
        // Ocultar el menú principal de gestión
        const menuEstudiante = document.getElementById('menuEstudiante');
        if (menuEstudiante) menuEstudiante.style.display = 'none';

        // Ocultar todas las tablas de situación académica
        const tablasSituacion = document.querySelectorAll('.tabla-situacion-academica');
        tablasSituacion.forEach(tabla => tabla.style.display = 'none');

        // Mostrar la tabla de la carrera seleccionada
        const tablaActual = document.getElementById(`tabla-situacion-\${carreraId}`);
        if (tablaActual) tablaActual.style.display = 'block';

        // Extraer filas de la tabla y generar botones de ciclos
        const filas = tablaActual.querySelectorAll('tbody tr');
        const ciclos = new Set();
        filas.forEach(fila => {
            const ciclo = fila.dataset.ciclo;
            if (ciclo) ciclos.add(ciclo);
        });

        // Mostrar botones únicos por ciclo
        const contenedorCiclos = document.getElementById(`contenedor-botones-ciclos-\${carreraId}`);
        contenedorCiclos.innerHTML = '';
        ciclos.forEach(ciclo => {
            const btn = document.createElement('button');
            btn.textContent = `Ciclo Lectivo: \${ciclo}`;
            btn.onclick = () => filtrarPorCiclo(carreraId, ciclo);
            contenedorCiclos.appendChild(btn);
        });
    }

    // Función auxiliar para filtrar por ciclo
    function filtrarPorCiclo(carreraId, ciclo) {
        const tabla = document.getElementById(`tabla-situacion-\${carreraId}`);
        const filas = tabla.querySelectorAll('tbody tr');
        filas.forEach(fila => {
            fila.style.display = (fila.dataset.ciclo === ciclo) ? '' : 'none';
        });
    }

    function volverAlMenu(carreraId) {
    // Oculta la tabla de situación académica actual
    const tablaActual = document.getElementById(`tabla-situacion-\${carreraId}`);
    if (tablaActual) tablaActual.style.display = 'none';

    // Muestra nuevamente el menú principal
    const menuEstudiante = document.getElementById('menuEstudiante');
    if (menuEstudiante) menuEstudiante.style.display = 'block';
}
</script>



    {# Script para abrir modal #}
    <script>
       function openModal1(alumno) {
    document.getElementById('Modal1').style.display = 'block';

    for (const key in alumno) {
        const el = document.querySelector(`.modal-contento .miinfo2.\${key}`);
        if (el) el.textContent = alumno[key];
    }
}


        function closeModal1() {
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
    </script>

    
{% endblock %}

{% block body %}
<script>
    function filtrarPorCiclo(carreraId, cicloSeleccionado) {
    const filas = document.querySelectorAll(`#tablaCarreraEnCurso tbody tr[data-carrera-id=\"\${carreraId}\"]`);
    filas.forEach(fila => {
        const ciclo = fila.children[2]?.textContent?.trim(); // columna ciclo lectivo
        fila.style.display = (ciclo === cicloSeleccionado) ? \"\" : \"none\";
    });
}

</script>
<script>
    function filterTablaCarrera() {
    let inputNombre = document.getElementById(\"searchNombre\").value.toLowerCase();
    let inputDni = document.getElementById(\"searchDni\").value.toLowerCase();
    let inputTecni = document.getElementById(\"searchTecnicatura\").value.toLowerCase();
    let estadoFiltro = document.getElementById(\"searchEstado\").value.toLowerCase();

    let tabla = document.getElementById(\"tablacarrera\");
    let filas = tabla.getElementsByTagName(\"tr\");

    for (let i = 1; i < filas.length; i++) {
        let celdas = filas[i].getElementsByTagName(\"td\");
        if (celdas.length > 1) {
            let textoEstudiante = celdas[0].textContent.toLowerCase(); // incluye nombre y DNI
            let textoCarrera = celdas[1].textContent.toLowerCase(); // incluye nombre carrera y estado

            let coincideNombre = inputNombre === \"\" || textoEstudiante.includes(inputNombre);
            let coincideDni = inputDni === \"\" || textoEstudiante.includes(inputDni);
            let coincideTecni = inputTecni === \"\" || textoCarrera.includes(inputTecni);
            let coincideEstado = estadoFiltro === \"\" || textoCarrera.includes(estadoFiltro);

            if (coincideNombre && coincideDni && coincideTecni && coincideEstado) {
                filas[i].style.display = \"\";
            } else {
                filas[i].style.display = \"none\";
            }
        }
    }
}

</script>

<div id=\"body-vistas\">
 <div id=\"menuEstudiante\" class=\"contenedor-estudiante\">

    <!-- 🔹 OPCIÓN 1: BUSCAR UN ESTUDIANTE CONCRETO -->
    {% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
    <div class=\"seccion-busqueda\">
        <h3>Buscar estudiante</h3>
        <div class=\"buscador-estudiante\">
            <input type=\"text\" id=\"inputBusquedaEstudiante\" placeholder=\"Ingrese nombre, apellido o DNI\">
            <button class=\"btn-destacado\" onclick=\"buscarEstudiante()\">Buscar</button>
        </div>
    </div>
    {% endif %}

    <!-- 🔹 OPCIÓN 2: BUSCAR CON FILTROS GENERALES -->
    {% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
    <div class=\"seccion-filtros\">
        <h3>Filtrar por parámetros</h3>
        <div class=\"filtros-estudiante\">
            <label for=\"selectTecnicatura\">Tecnicatura:</label>
            <select id=\"selectTecnicatura\">
                <option value=\"\">Todas</option>
                {% for tecnicatura in tecnicaturas %}
                    <option value=\"{{ tecnicatura.id }}\">{{ tecnicatura.nombre }}</option>
                {% endfor %}
            </select>

            <label for=\"selectFechaInicio\">Año de inicio:</label>
            <select id=\"selectFechaInicio\">
                <option value=\"\">Todos</option>
                {% for anio in 2020..2025 %}
                    <option value=\"{{ anio }}\">{{ anio }}</option>
                {% endfor %}
            </select>

            <label for=\"selectFechaFin\">Año de fin:</label>
            <select id=\"selectFechaFin\">
                <option value=\"\">Todos</option>
                {% for anio in 2020..2025 %}
                    <option value=\"{{ anio }}\">{{ anio }}</option>
                {% endfor %}
            </select>

            <button class=\"btn-destacado\" onclick=\"buscarPorFiltros()\">Aplicar filtros</button>
        </div>
    </div>
    {% endif %}

    <!-- 🔹 TABLA DE RESULTADOS -->
    <table id=\"tablacarrera\" class=\"tabla_home\" border=\"1\">
        <thead>
            <tr>
                <th>Estudiante</th>
                <th>Carrera</th>
            </tr>
        </thead>
        <tbody>
        {% if resultados is defined and resultados is not empty %}
            {% for res in resultados %}
                {% for carrera in res.carreras %}
                    <tr onclick=\"showSituacionAcademica('{{ carrera.id }}')\" style=\"cursor: pointer;\">
                        <td>{{ res.alumno.persona.nombre }} {{ res.alumno.persona.apellido }} (DNI: {{ res.alumno.persona.dnipasaporte }})</td>
                        <td>
                            {{ carrera.tecnicaturaid.nombre }} -
                            {% if carrera.estado %}
                                <span style=\"color: green;\">Terminado ({{ carrera.fin ? carrera.fin|date('d/m/Y') : 'Sin fecha' }})</span>
                            {% else %}
                                <span style=\"color: black;\">
                                    Cursando
                                    {% if carrera.inicio %}
                                        (desde {{ carrera.inicio|date('Y') }})
                                    {% endif %}
                                </span>
                            {% endif %}
                        </td>
                    </tr>
                {% endfor %}
            {% endfor %}
        {% else %}
            <tr>
                <td colspan=\"2\">No se encontraron registros</td>
            </tr>
        {% endif %}
        </tbody>
    </table>

</div>

{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
<script>
function renderTabla(carreras) {
    const tbody = document.querySelector('#tablacarrera tbody');
    tbody.innerHTML = '';

    if (!carreras || carreras.length === 0) {
        tbody.innerHTML = '<tr><td colspan=\"2\">No se encontraron registros</td></tr>';
        return;
    }

    carreras.forEach(carrera => {
        tbody.innerHTML += `
            <tr onclick=\"showSituacionAcademica('\${carrera.id}')\" style=\"cursor: pointer;\">
                <td>\${carrera.estudiante}</td>
                <td>
                    \${carrera.tecnicatura} - 
                    \${carrera.estado === 'Terminado' 
                        ? `<span style=\"color: green;\">\${carrera.estado} (\${carrera.fin || 'Sin fecha'})</span>`
                        : `<span style=\"color: black;\">\${carrera.estado}\${carrera.inicio ? ' (desde ' + carrera.inicio + ')' : ''}</span>`
                    }
                </td>
            </tr>
        `;
    });
}

function buscarEstudiante() {
    const termino = document.getElementById('inputBusquedaEstudiante').value.trim();
    if (!termino) {
        alert(\"Ingrese un nombre, apellido o DNI\");
        return;
    }

    const url = \"{{ path('buscar_estudiante') }}?busqueda=\" + encodeURIComponent(termino);
    window.location.href = url;
}

function buscarPorFiltros() {
    const tecnicatura = document.getElementById('selectTecnicatura').value;
    const anioInicio = document.getElementById('selectFechaInicio').value;
    const anioFin = document.getElementById('selectFechaFin').value;
    const tbody = document.querySelector('#tablacarrera tbody');
    tbody.innerHTML = '<tr><td colspan=\"2\">Buscando...</td></tr>';

    const params = new URLSearchParams();
    if (tecnicatura) params.append('tecnicatura', tecnicatura);
    if (anioInicio) params.append('anioInicio', anioInicio);
    if (anioFin) params.append('anioFin', anioFin);

    fetch('{{ path(\"buscar_estudiantes_filtros\") }}?' + params.toString())
        .then(r => r.json())
        .then(data => {
            if (data.error) {
                tbody.innerHTML = `<tr><td colspan=\"2\">\${data.error}</td></tr>`;
                return;
            }
            renderTabla(data.carreras);
        })
        .catch(() => {
            tbody.innerHTML = '<tr><td colspan=\"2\">Error al aplicar los filtros</td></tr>';
        });
}
</script>
{% endif %}


{% for carrera in carreras %}
<div id=\"tabla-situacion-{{ carrera.id }}\" class=\"tabla-situacion-academica\">

    <h2>Situación académica de {{ carrera.getEstudianteId().persona.nombre }} {{ carrera.getEstudianteId().persona.apellido }} - {{ carrera.getTecnicaturaId().nombre }}</h2>

    <!-- Menú superior -->
    <div class=\"menu-superior\">
        <button class=\"button-volver\" onclick=\"volverAlMenu('{{ carrera.id }}')\">← Volver al Menú</button>
        <button onclick=\"imprimirDiv('tabla-situacion-{{ carrera.id }}')\">Imprimir certificado</button>
        {% set alumnoData = {
            nombre: carrera.getEstudianteId().persona.nombre,
            apellido: carrera.getEstudianteId().persona.apellido,
            fechaNacimiento: carrera.getEstudianteId().persona.fechaNacimiento ? carrera.getEstudianteId().persona.fechaNacimiento|date('Y-m-d') : '',
            dniPasaporte: carrera.getEstudianteId().persona.dniPasaporte,
            genero: carrera.getEstudianteId().persona.genero,
            email: carrera.getEstudianteId().persona.email,
            telefono: carrera.getEstudianteId().persona.telefono,
            partido: carrera.getEstudianteId().persona.partido,
            calle: carrera.getEstudianteId().persona.calle,
            numero: carrera.getEstudianteId().persona.numero,
            piso: carrera.getEstudianteId().persona.piso,
            departamento: carrera.getEstudianteId().persona.departamento,
            pasillo: carrera.getEstudianteId().persona.pasillo,
            pais: carrera.getEstudianteId().persona.pais.descripcion,
            localidad: carrera.getEstudianteId().persona.localidad.nombre,
            tituloSec: carrera.getEstudianteId().tituloSec,
            escuelaSec: carrera.getEstudianteId().escuelaSec,
            anioEgreso: carrera.getEstudianteId().anioEgreso
        } %}
        <button onclick='openModal1({{ alumnoData|json_encode|raw }})'>Mis Datos</button>
        <button onclick=\"openCursosModal()\">Inscripción a Cursada</button>
        <button onclick=\"openModal('final')\">Inscripción a Final</button>
        <button onclick=\"openModal('clave')\">Cambiar Clave</button>
    </div>

    {# ==== Botones filtro por ciclo lectivo ==== #}
    {% set ciclos_alumno = [] %}
    {% for curso in cursos %}
        {% set cursada = curso.getCursadas()|filter(cr => cr.alumno.id == carrera.getEstudianteId().id)|first %}
        {% if cursada and curso.comision.ciclolectivo not in ciclos_alumno %}
            {% set ciclos_alumno = ciclos_alumno|merge([curso.comision.ciclolectivo]) %}
        {% endif %}
    {% endfor %}

    <div class=\"filtro-ciclos\">
        <button onclick=\"filtrarCiclo('{{ carrera.id }}', 'all')\" class=\"btn-ciclo active\">Ver todo</button>
        {% for ciclo in ciclos_alumno %}
            <button onclick=\"filtrarCiclo('{{ carrera.id }}', '{{ ciclo }}')\" class=\"btn-ciclo\">Ciclo {{ ciclo }}</button>
        {% endfor %}
    </div>

    {# ==== Cards por ciclo ==== #}
    {% set ciclos_mostrados = [] %}
    {% for curso in cursos %}
        {% set cursada = curso.getCursadas()|filter(cr => cr.alumno.id == carrera.getEstudianteId().id)|first %}
        {% if cursada %}
            {% set ciclo = curso.comision.ciclolectivo %}
            {% if ciclo not in ciclos_mostrados %}
                {% set ciclos_mostrados = ciclos_mostrados|merge([ciclo]) %}
                <h3 class=\"ciclo-titulo\" data-ciclo=\"{{ ciclo }}\">Ciclo Lectivo {{ ciclo }}</h3>
                <div class=\"cards-ciclo\" data-ciclo=\"{{ ciclo }}\">
                    {% for c in cursos %}
                        {% set cursada_c = c.getCursadas()|filter(cr => cr.alumno.id == carrera.getEstudianteId().id)|first %}
                        {% if cursada_c and c.comision.ciclolectivo == ciclo %}
                            <div class=\"card-asignatura\">
                                <table class=\"tabla-minimalista\">
                                    <thead>
                                        <tr>
                                            <th colspan=\"{{ c.getEvaluacions()|length + 2 }}\">{{ c.asignatura.nombre }} - {{ c.cupof }}</th>
                                        </tr>
                                        <tr>
                                            {% for evaluacion in c.getEvaluacions() %}
                                                <th>{{ evaluacion.tipo }}<br>{{ evaluacion.fecha ? evaluacion.fecha|date('d/m/Y') : '-' }}</th>
                                            {% endfor %}
                                            <th>Correlativa</th>
                                            <th>Detalles</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            {% for evaluacion in c.getEvaluacions() %}
                                                {% set nota = cursada_c.notas|filter(n => n.evaluacion.id == evaluacion.id)|first %}
                                                <td>{{ nota ? nota.calificacion : '-' }}</td>
                                            {% endfor %}
                                            <td>
                                                {% set correlativas = c.asignatura.getCorrelativas() %}
                                                {% if correlativas|length > 0 %}
                                                    <ul style=\"margin:0; padding-left:15px;\">
                                                        {% for corr in correlativas %}
                                                            <li>{{ corr.correlativa.nombre }} {% if corr.motivo %}({{ corr.motivo }}){% endif %}</li>
                                                        {% endfor %}
                                                    </ul>
                                                {% else %}
                                                    -
                                                {% endif %}
                                            </td>
                                            <td>
                                                <button type=\"button\" onclick=\"toggleDetalles('detalles_{{ c.id }}_{{ cursada_c.alumno.id }}')\">Ver detalles</button>
                                                <div id=\"detalles_{{ c.id }}_{{ cursada_c.alumno.id }}\" class=\"detalles-cursada\" style=\"display:none;\">
                                                    <strong>DNI:</strong> {{ cursada_c.alumno.dnipasaporte }}<br>
                                                    <strong>Condición:</strong> {{ cursada_c.condicion }}<br>
                                                    <strong>Modalidad:</strong> {{ cursada_c.modalidad }}<br>
                                                    <strong>Estado:</strong> {{ cursada_c.estado }}
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        {% endif %}
                    {% endfor %}
                </div>

            {% endif %}
        {% endif %}
    {% endfor %}
</div>
{% endfor %}

{# ==== Script JS para filtrar ciclos ==== #}
<script>
function filtrarCiclo(carreraId, ciclo) {
    const tablas = document.querySelectorAll(`#tabla-situacion-\${carreraId} .tabla-ciclo`);
    tablas.forEach(tabla => {
        if(ciclo === 'all' || tabla.dataset.ciclo === ciclo){
            tabla.style.display = 'block';
        } else {
            tabla.style.display = 'none';
        }
    });
}

 function toggleDetalles(id) {
        const div = document.getElementById(id);
        if (div.style.display === \"none\") {
            div.style.display = \"block\";
        } else {
            div.style.display = \"none\";
        }
    }
</script>



        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                <div class=\"modal-contento\">
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Nombre:</label>
                        <label class=\"miinfo2 nombre\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Apellido:</label>
                        <label class=\"miinfo2 apellido\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Fecha de Nacimiento:</label>
                        <label class=\"miinfo2 fechaNacimiento\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">DNI:</label>
                        <label class=\"miinfo2 dniPasaporte\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Género:</label>
                        <label class=\"miinfo2 genero\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">E-Mail:</label>
                        <label class=\"miinfo2 email\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Teléfono:</label>
                        <label class=\"miinfo2 telefono\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Partido:</label>
                        <label class=\"miinfo2 partido\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Calle:</label>
                        <label class=\"miinfo2 calle\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Número:</label>
                        <label class=\"miinfo2 numero\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Piso:</label>
                        <label class=\"miinfo2 piso\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Departamento:</label>
                        <label class=\"miinfo2 departamento\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Pasillo:</label>
                        <label class=\"miinfo2 pasillo\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Nacionalidad:</label>
                        <label class=\"miinfo2 pais\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Localidad:</label>
                        <label class=\"miinfo2 localidad\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Título Secundaria:</label>
                        <label class=\"miinfo2 tituloSec\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Escuela Secundaria:</label>
                        <label class=\"miinfo2 escuelaSec\"></label>
                    </div>
                    <div class=\"info-pair\">
                        <label class=\"miinfo\">Año de Egreso:</label>
                        <label class=\"miinfo2 anioEgreso\"></label>
                    </div>
                    <div id=\"modalBody-1\" class=\"submodal\"></div>
                </div>
            </div>
        </div>

        <script>
            function openModal(action, asignaturaId = null, tecnicaturaId = null) {
                let url = '';
                if (action === 'add') {
                    url = \"{{ path('add_correlativa', { 'asignatura_id': '__asignaturaId__', 'tecnicatura_id': '__tecnicaturaId__' }) }}\"
                        .replace('__asignaturaId__', asignaturaId)
                        .replace('__tecnicaturaId__', tecnicaturaId);
                                        fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';

                            const correInput = document.getElementById('correlativa_asignatura');

                            // Ocultar label de tecnicatura
                            const labelCorre = document.querySelector('label[for=\"correlativa_asignatura\"]');
                            if (labelCorre) {
                                labelCorre.style.display = 'none';
                            }

                            if (correInput) { 
                                correInput.value = asignaturaId;
                                correInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                                correInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                            }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));

                } else if (action === 'view') {
                    url = \"{{ path('view_correlativas', { 'asignatura_id': '__asignaturaId__' }) }}\"
                        .replace('__asignaturaId__', asignaturaId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }


                //!!!!!!!!!Crear modal aparte donde elegir asignatura filtrar y reasignar todo auto aqui! para filtrar y evaluar cual materia puede inscribir
                if (action === 'final') {
                    url = \"{{ path('nuevo_final', ) }}\"
                        ;
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalCorre').innerHTML = html;
                        document.getElementById('correlativaModal').style.display = 'block';
                        //inscripcion_final_fecha     inscripcion_final_alumno_id  inscripcion_final_asignatura_id

                        const fechaInput = document.getElementById('inscripcion_final_fecha');                 
                        const labelfecha = document.querySelector('label[for=\"inscripcion_final_fecha\"]');
                        if (labelfecha) {
                            labelfecha.style.display = 'none';
                        }
                        if (fechaInput) {                         
                            fechaInput.setAttribute('readonly', true); 
                            fechaInput.style.display = 'none'; 
                        }

                        const alumnoInput = document.getElementById('inscripcion_final_alumno_id');                 
                        const labelalumno = document.querySelector('label[for=\"inscripcion_final_alumno_id\"]');
                        if (labelalumno) {
                            labelalumno.style.display = 'none';
                        }
                        if (alumnoInput) {    
                            alumnoInput.value = alumnoId;                  
                            alumnoInput.setAttribute('readonly', true); 
                            alumnoInput.style.display = 'none'; 
                        }


                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));    
                }

                

                if (action === 'clave') {
                    var userId = '{{ app.user.id }}';
                    console.log(userId);
                    url = \"{{ path('editar_usuario', { 'id': '__id__' }) }}\"
                        .replace('__id__', userId);
                    fetch(url)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('modalClave').innerHTML = html;
                        document.getElementById('claveModal').style.display = 'block';

                        //user_email     user_roles       user_password_first (el primer pass)
                        //user_password_second (repetir el pass) user_nombre user_apellido
                        
                        const rolInput = document.getElementById('user_roles');                 
                        const labelrol = document.querySelector('label[for=\"user_roles\"]');
                        if (labelrol) {
                            labelrol.style.display = 'none';
                        }
                        if (rolInput) {                         
                            rolInput.setAttribute('readonly', true); 
                            rolInput.style.display = 'none'; 
                        }
                        const emailInput = document.getElementById('user_email');                 
                        const labelemail = document.querySelector('label[for=\"user_email\"]');
                        if (labelemail) {
                            labelemail.style.display = 'none';
                        }
                        if (emailInput) {                         
                            emailInput.setAttribute('readonly', true); 
                            emailInput.style.display = 'none'; 
                        }

                    })
                    .catch(error => console.error('Error al cargar el contenido del modal:', error));
                }
                
            }

            function closeCorrelativaModal() {
                document.getElementById('correlativaModal').style.display = 'none';
                document.getElementById('modalCorre').innerHTML = '';
            }
            
            function closeClaveModal() {
                document.getElementById('claveModal').style.display = 'none';
                document.getElementById('modalClave').innerHTML = '';
            }


        </script>

        <!-- Modal  Correlativa -->
        <div id=\"correlativaModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeCorrelativaModal()\">&times;</span>
                <div id=\"modalCorre\" class=\"submodal\"></div>
            </div>
        </div>

        <!-- Modal Clave -->
        <div id=\"claveModal\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <span class=\"close\" onclick=\"closeClaveModal()\">&times;</span>
                <div id=\"modalClave\" class=\"submodal\"></div>
            </div>
        </div>

 

    </div>
{% endblock %}

", "vistasestudiante/index.html.twig", "C:\\xampp\\htdocs\\local\\templates\\vistasestudiante\\index.html.twig");
    }
}
