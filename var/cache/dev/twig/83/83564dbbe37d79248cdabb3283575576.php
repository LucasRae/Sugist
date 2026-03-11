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

/* vistaspersona/index.html.twig */
class __TwigTemplate_3fcc70e4fab290213327a40475cf2d6f extends Template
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
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistaspersona/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "vistaspersona/index.html.twig"));

        $this->parent = $this->loadTemplate("base.html.twig", "vistaspersona/index.html.twig", 1);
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

        yield "Carga de Recursos Humanos";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 5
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

        // line 6
        yield "  ";
        yield from $this->yieldParentBlock("stylesheets", $context, $blocks);
        yield "
  <link rel=\"stylesheet\" href=\"";
        // line 7
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/recursos_humanos.css"), "html", null, true);
        yield "\">
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 10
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

        // line 11
        yield "
    ";
        // line 12
        yield from $this->yieldParentBlock("javascripts", $context, $blocks);
        yield "

    ";
        // line 15
        yield "    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Evaluar si `comId` está definido y no es nulo
            ";
        // line 18
        if ((array_key_exists("alumnoId", $context) &&  !(null === (isset($context["alumnoId"]) || array_key_exists("alumnoId", $context) ? $context["alumnoId"] : (function () { throw new RuntimeError('Variable "alumnoId" does not exist.', 18, $this->source); })())))) {
            // line 19
            yield "                // Llamar a showCursada con los IDs de cursada y tecnicatura
                showTable('tablaalumno');
            ";
        } else {
            // line 22
            yield "            ";
        }
        // line 23
        yield "
            ";
        // line 24
        if ((array_key_exists("docenteId", $context) &&  !(null === (isset($context["docenteId"]) || array_key_exists("docenteId", $context) ? $context["docenteId"] : (function () { throw new RuntimeError('Variable "docenteId" does not exist.', 24, $this->source); })())))) {
            // line 25
            yield "                showTable('tablaDocentes');
            ";
        } else {
            // line 27
            yield "            ";
        }
        // line 28
        yield "
            ";
        // line 29
        if ((array_key_exists("carrerasId", $context) &&  !(null === (isset($context["carrerasId"]) || array_key_exists("carrerasId", $context) ? $context["carrerasId"] : (function () { throw new RuntimeError('Variable "carrerasId" does not exist.', 29, $this->source); })())))) {
            // line 30
            yield "                showTable('tablacarrera');
            ";
        } else {
            // line 32
            yield "            ";
        }
        // line 33
        yield "        });


        function showTable(tableId) {
            const tables = document.querySelectorAll('.tabla_home');
            const titleElement = document.getElementById('dynamicTitle');
            tables.forEach(table => {
                if (table.id === tableId) {
                    table.style.display = '';
                } else {
                    table.style.display = 'none';
                }
            });

                // CAMBIAR EL TÍTULO SEGÚN LA TABLA
            switch(tableId) {
                case 'tablaalumno':
                    titleElement.textContent = 'Estudiantes';
                    break;
                case 'tablaDocentes':
                    titleElement.textContent = 'Docentes';
                    break;
                case 'tablacarrera':
                    titleElement.textContent = 'Estudiantes según Carrera';
                    break;
                case 'tablaTecnicaturas':
                    titleElement.textContent = 'Recursos Humanos';
                    break;
                default:
                    titleElement.textContent = 'Recursos Humanos';
            }
            
            const backButton = document.getElementById('backButton');
            if (tableId === 'tablaTecnicaturas') {
                backButton.style.display = 'none';
            } else {
                backButton.style.display = '';
            }
        }

        function openModal1() {
            const url = \"";
        // line 74
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_persona");
        yield "\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal3() {
            const url = \"";
        // line 88
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_docente");
        yield "\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-3').innerHTML = html;
                    document.getElementById('Modal3').style.display = 'block';

                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal2() {
            const url = \"";
        // line 102
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_alumno");
        yield "\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-2').innerHTML = html;
                    document.getElementById('Modal2').style.display = 'block';

                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

       ";
        // line 114
        yield " 
       function openModal8() {
            const url = \"";
        // line 116
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("crear_carreras");
        yield "\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-4').innerHTML = html;
                    document.getElementById('Modal4').style.display = 'block';
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function closeModal1() { 
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
        function closeModal2() { 
            document.getElementById('Modal2').style.display = 'none';
            document.getElementById('modalBody-2').innerHTML = '';
        }
        function closeModal3() { 
            document.getElementById('Modal3').style.display = 'none';
            document.getElementById('modalBody-3').innerHTML = '';
        }
        function closeModal4() { 
            document.getElementById('Modal4').style.display = 'none';
            document.getElementById('modalBody-4').innerHTML = '';
        }";
        // line 147
        yield "function filterCarreraTable() {
            const table = document.getElementById(\"tablacarrera\");
            if (!table) return;

            const rows = table.querySelectorAll(\"tbody tr\");
            const selectedTecnicatura = document.getElementById(\"filterTecnicatura\")?.value.toLowerCase() || '';
            const selectedEstado = document.getElementById(\"filterEstado\")?.value || '';
            const searchAlumno = document.getElementById(\"searchAlumno2\")?.value.toLowerCase() || '';
            const anioIngreso = document.getElementById(\"searchAnioIngreso\")?.value || '';
            const anioFinalizacion = document.getElementById(\"searchAnioFinalizacion\")?.value || '';

            rows.forEach(row => {
                const cells = row.cells;
                if (cells.length < 6) {
                    row.style.display = \"\";
                    return;
                }

                const estudianteText = cells[0]?.textContent.toLowerCase() || '';
                const tecnicaturaText = cells[1]?.textContent.toLowerCase() || '';
                const ingresoText = cells[3]?.textContent.trim() || '';      // Año de ingreso (ej: \"2023\")
                const finalizacionText = cells[4]?.textContent.trim() || ''; // Año de finalización (ej: \"2025\")

                // 🔑 Lógica exacta según tu definición
                const hasIngreso = ingresoText !== '';
                const hasFinalizacion = finalizacionText !== '';

                let matchesEstado = true;
                if (selectedEstado === 'finalizado') {
                    // Solo los que TIENEN fecha de finalización (sin importar si tienen ingreso)
                    matchesEstado = hasFinalizacion;
                } else if (selectedEstado === 'no_finalizado') {
                    // Los que TIENEN ingreso PERO NO tienen finalización
                    matchesEstado = hasIngreso && !hasFinalizacion;
                }

                const matchesSearch = searchAlumno === '' || estudianteText.includes(searchAlumno);
                const matchesTecnicatura = selectedTecnicatura === '' || tecnicaturaText.includes(selectedTecnicatura);
                const matchesIngreso = anioIngreso === '' || ingresoText.includes(anioIngreso);
                const matchesFinalizacion = anioFinalizacion === '' || finalizacionText.includes(anioFinalizacion);

                if (matchesSearch && matchesTecnicatura && matchesEstado && matchesIngreso && matchesFinalizacion) {
                    row.style.display = \"\";
                } else {
                    row.style.display = \"none\";
                }
            });
        }
        
        function openModal4(AluId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 198
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_alumno", ["id" => "__id__"]);
        yield "\"
                .replace('__id__', AluId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const alumnoInput = document.getElementById('alumno_persona');                 
                    // Ocultar label de persona
                    const labelalumno = document.querySelector('label[for=\"alumno_persona\"]');
                    if (labelalumno) {
                        labelalumno.style.display = 'none';
                    }
                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function openModal5(DocId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 225
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_docente", ["id" => "__id__"]);
        yield "\"
                .replace('__id__', DocId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const docenteInput = document.getElementById('docente_persona');                 
                    // Ocultar label de persona
                    const labelpersona = document.querySelector('label[for=\"docente_persona\"]');
                    if (labelpersona) {
                        labelpersona.style.display = 'none';
                    }
                    if (docenteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        docenteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        docenteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        
        function openModal6(PerId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 251
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_persona", ["id" => "__id__"]);
        yield "\"
                .replace('__id__', PerId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal7(CarrId) {
            // Generar la URL con los IDs correctos
            const url = \"";
        // line 268
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("editar_carreras", ["id" => "__id__"]);
        yield "\"
                .replace('__id__', CarrId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const estudianteInput = document.getElementById('carreras_estudiante_id');                 
                    const labelestudiante = document.querySelector('label[for=\"carreras_estudiante_id\"]');
                    if (labelestudiante) {
                        labelestudiante.style.display = 'none';
                    }
                    if (estudianteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        estudianteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        estudianteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    const tecnicaturaInput = document.getElementById('carreras_tecnicatura_id');                 
                    const labeltecnicatura = document.querySelector('label[for=\"carreras_tecnicatura_id\"]');
                    if (labeltecnicatura) {
                        labeltecnicatura.style.display = 'none';
                    }
                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


    </script>

    ";
        // line 305
        yield "    
    <script>
        function filterPersona() {
            let searchPersona = document.getElementById(\"searchPersona\").value.toLowerCase();
            let table = document.getElementById(\"tablapersonas\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let persona = (cells[0].textContent + \" \" +
                    cells[1].textContent + \" \" +
                    cells[2].textContent).toLowerCase();
                    if (persona.includes(searchPersona)) {
                        rows[i].style.display = \"\";
                        } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }
    </script> 
    
    ";
        // line 327
        yield "    
    <script>
        function filterDocenteaqui() {
            let searchDocente = document.getElementById(\"searchDocente\").value.toLowerCase();
            let table = document.getElementById(\"tablaDocentes\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let docente = cells[0].textContent.toLowerCase();
                    if (docente.includes(searchDocente)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }

    </script>    

    ";
        // line 348
        yield "    
    <script>
        function filterAlumnoaqui() {
            let searchAlumno = document.getElementById(\"searchAlumno\").value.toLowerCase();
            let table = document.getElementById(\"tablaalumno\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let alumno = cells[0].textContent.toLowerCase();
                    if (alumno.includes(searchAlumno)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }

    </script>   

    ";
        // line 369
        yield "    
    <script>
        function filterAlumno2aqui() {
            let searchAlumno = document.getElementById(\"searchAlumno2\").value.toLowerCase();
            let table = document.getElementById(\"tablacarrera\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let alumno = cells[0].textContent.toLowerCase();
                    if (alumno.includes(searchAlumno)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }
    </script>  

            ";
        // line 390
        yield "        ";
        // line 391
        yield "                <script>
                function filterEstudiante() {
                    let searchNombre = document.getElementById(\"searchEstudiante\").value.toLowerCase();
                    let dropdown = document.getElementById(\"alumno_persona\"); 
                    let options = dropdown.getElementsByTagName(\"option\");
                    for (let i = 0; i < options.length; i++) {
                        let optionText = options[i].textContent.toLowerCase();
                        if (optionText.includes(searchNombre)) {
                            options[i].style.display = \"\"; 
                        } else {
                            options[i].style.display = \"none\"; 
                        }
                    }
                }

                
                function filterDocente() {
                    let searchNombre = document.getElementById(\"searchDocenteModal\").value.toLowerCase();
                    let dropdown = document.getElementById(\"docente_persona\"); 
                    let options = dropdown.getElementsByTagName(\"option\");
                    for (let i = 0; i < options.length; i++) {
                        let optionText = options[i].textContent.toLowerCase();
                        if (optionText.includes(searchNombre)) {
                            options[i].style.display = \"\"; 
                        } else {
                            options[i].style.display = \"none\"; 
                        }
                    }
                }
            function filterCestudiantes() {
                let searchNombre = document.getElementById(\"searchCarrerasEstudiantes\").value.toLowerCase();
                let dropdown = document.getElementById(\"carreras_estudiante_id\"); 
                let options = dropdown.getElementsByTagName(\"option\");
                
                for (let i = 0; i < options.length; i++) {
                    let optionText = options[i].textContent.toLowerCase();
                    if (optionText.includes(searchNombre)) {
                        options[i].style.display = \"\"; 
                    } else {
                        options[i].style.display = \"none\"; 
                    }
                }
            }

            function filterCtecnicaturas() {
                let searchNombre = document.getElementById(\"searchCarrerasTecnicaturas\").value.toLowerCase();
                let dropdown = document.getElementById(\"carreras_tecnicatura_id\"); 
                let options = dropdown.getElementsByTagName(\"option\");
                
                for (let i = 0; i < options.length; i++) {
                    let optionText = options[i].textContent.toLowerCase();
                    if (optionText.includes(searchNombre)) {
                        options[i].style.display = \"\"; 
                    } else {
                        options[i].style.display = \"none\"; 
                    }
                }
            }

    </script>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 453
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

        // line 454
        yield "
    <div id=\"body-vistas\">
        <div id=\"menuRecursosHumanos\"> 
        <h1 id=\"dynamicTitle\">Recursos Humanos</h1>
        <table class=\"tabla_home\" id=\"tablaTecnicaturas\" border=\"1\">
            <thead>
                <tr>
                    <th>Estudiantes</th>
                    <th>Docentes</th>
                    <th>Estudiantes según Carrera</th>
                </tr>
            </thead>
            <tbody>
                    <tr>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablaalumno')\">Ver</button>
                            <button onclick=\"openModal2()\" class=\"button\">Crear</button>
                        </td>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablaDocentes')\">Ver</button>
                            <button onclick=\"openModal3()\" class=\"button\">Crear</button>
                        </td>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablacarrera')\">Ver</button>
                            <button onclick=\"openModal8()\" class=\"button\">Crear</button>
                        </td>

                    </tr>
                </tbody>   
        </table>

        ";
        // line 486
        yield "        <button id=\"backButton\" class=\"button\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>

        ";
        // line 489
        yield "        <table id=\"tablaDocentes\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"3\">
                        Buscar Docente por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchDocente\" onkeyup=\"filterDocenteaqui()\" placeholder=\"Buscar Docente...\">
                    </th>
                </tr>
                <tr>
                    <th>Docente</th>
                    <th>Foja</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 504
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["docentes"]) || array_key_exists("docentes", $context) ? $context["docentes"] : (function () { throw new RuntimeError('Variable "docentes" does not exist.', 504, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["docente"]) {
            // line 505
            yield "                <tr>
                    <td>";
            // line 506
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["docente"], "html", null, true);
            yield "</td>
                    <td>";
            // line 507
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["docente"], "foja", [], "any", false, false, false, 507), "html", null, true);
            yield "</td>
                    <td>
                        <button class=\"button\" onclick=\"openModal5(";
            // line 509
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["docente"], "id", [], "any", false, false, false, 509), "html", null, true);
            yield ")\" >Editar</button>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 512
        if (!$context['_iterated']) {
            // line 513
            yield "                <tr>
                    <td colspan=\"3\">No se encontraron registros</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['docente'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 517
        yield "            </tbody>
        </table>


        ";
        // line 522
        yield "        <table id=\"tablaalumno\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"5\">
                        Buscar Estudiante por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchAlumno\" onkeyup=\"filterAlumnoaqui()\" placeholder=\"Buscar Estudiante...\">
                    </th>
                </tr>
                <tr>
                    <th>Estudiante</th>
                    <th>Título Secundaria</th>
                    <th>Escuela Secundaria</th>
                    <th>Año de Egreso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 539
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["alumnos"]) || array_key_exists("alumnos", $context) ? $context["alumnos"] : (function () { throw new RuntimeError('Variable "alumnos" does not exist.', 539, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["alumno"]) {
            // line 540
            yield "                <tr>
                    <td>";
            // line 541
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["alumno"], "html", null, true);
            yield "</td>
                    <td>";
            // line 542
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["alumno"], "tituloSec", [], "any", false, false, false, 542), "html", null, true);
            yield "</td>
                    <td>";
            // line 543
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["alumno"], "escuelaSec", [], "any", false, false, false, 543), "html", null, true);
            yield "</td>
                    <td>";
            // line 544
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["alumno"], "anioEgreso", [], "any", false, false, false, 544), "html", null, true);
            yield "</td>
                    <td>
                        <button class=\"button\" onclick=\"openModal4(";
            // line 546
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["alumno"], "id", [], "any", false, false, false, 546), "html", null, true);
            yield ")\" >Editar</button>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 549
        if (!$context['_iterated']) {
            // line 550
            yield "                <tr>
                    <td colspan=\"5\">No se encontraron registros</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['alumno'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 554
        yield "            </tbody>
        </table>

        ";
        // line 558
        yield "        <table id=\"tablacarrera\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"6\">
                        Buscar Estudiante por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchAlumno2\" onkeyup=\"filterAlumno2aqui()\" placeholder=\"Buscar Estudiante...\">
                        <div>
                        <span style=\"margin-left: 20px;\">Buscar por Año de Ingreso</span>
                        <input type=\"number\" id=\"searchAnioIngreso\" onkeyup=\"filterCarreraTable()\" placeholder=\"Ej: 2023\" min=\"2020\" max=\"2030\" style=\"width: 80px;\">
                        <span style=\"margin-left: 10px;\">Busca por Año de Finalización</span>
                        <input type=\"number\" id=\"searchAnioFinalizacion\" onkeyup=\"filterCarreraTable()\" placeholder=\"Ej: 2024\" min=\"2020\" max=\"2030\" style=\"width: 80px;\">
                        
                        <!-- Filtro por Carrera -->
                            <select id=\"filterTecnicatura\" onchange=\"filterCarreraTable()\">
                                <option value=\"\">Todas las Carreras</option>
                                ";
        // line 573
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(Twig\Extension\CoreExtension::sort($this->env, (isset($context["tecnicaturas_unicas"]) || array_key_exists("tecnicaturas_unicas", $context) ? $context["tecnicaturas_unicas"] : (function () { throw new RuntimeError('Variable "tecnicaturas_unicas" does not exist.', 573, $this->source); })()), function ($__a__, $__b__) use ($context, $macros) { $context["a"] = $__a__; $context["b"] = $__b__; return (CoreExtension::getAttribute($this->env, $this->source, (isset($context["a"]) || array_key_exists("a", $context) ? $context["a"] : (function () { throw new RuntimeError('Variable "a" does not exist.', 573, $this->source); })()), "nombre", [], "any", false, false, false, 573) <=> CoreExtension::getAttribute($this->env, $this->source, (isset($context["b"]) || array_key_exists("b", $context) ? $context["b"] : (function () { throw new RuntimeError('Variable "b" does not exist.', 573, $this->source); })()), "nombre", [], "any", false, false, false, 573)); }));
        foreach ($context['_seq'] as $context["_key"] => $context["tec"]) {
            // line 574
            yield "                                    <option value=\"";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tec"], "nombre", [], "any", false, false, false, 574), "html", null, true);
            yield "\">";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["tec"], "nombre", [], "any", false, false, false, 574), "html", null, true);
            yield "</option>
                                ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['tec'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 576
        yield "                            </select>

                        <!-- Filtro por estado -->
                            <select id=\"filterEstado\" onchange=\"filterCarreraTable()\">
                                <option value=\"\">Todos los Estudiantes</option>
                                <option value=\"finalizado\">Finalizados</option>
                                <option value=\"no_finalizado\">No Finalizados</option>
                            </select>
                        
                        </div>
                    </th>
                </tr>
                <tr>
                    <th>Estudiante</th>
                    <th>Carrera</th>
                    <th>Estado</th>
                    <th>Año de Ingreso</th>
                    <th>Año de Finalización</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            ";
        // line 598
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable((isset($context["carreras"]) || array_key_exists("carreras", $context) ? $context["carreras"] : (function () { throw new RuntimeError('Variable "carreras" does not exist.', 598, $this->source); })()));
        $context['_iterated'] = false;
        foreach ($context['_seq'] as $context["_key"] => $context["carrera"]) {
            // line 599
            yield "                <tr>
                    <td>";
            // line 600
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "getestudianteId", [], "method", false, false, false, 600), "html", null, true);
            yield "</td>
                    <td>";
            // line 601
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "gettecnicaturaId", [], "method", false, false, false, 601), "html", null, true);
            yield "</td>
                    <td>";
            // line 602
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "estado", [], "any", false, false, false, 602)) ? ("") : ("Regular"));
            yield "</td>
                    <td>";
            // line 603
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "inicio", [], "any", false, false, false, 603)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "inicio", [], "any", false, false, false, 603), "Y"), "html", null, true)) : (""));
            yield "</td>
                    <td>";
            // line 604
            yield ((CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "fin", [], "any", false, false, false, 604)) ? ($this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "fin", [], "any", false, false, false, 604), "Y"), "html", null, true)) : (""));
            yield "</td>    
                    <td>
                        <button class=\"button\" onclick=\"openModal7(";
            // line 606
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["carrera"], "id", [], "any", false, false, false, 606), "html", null, true);
            yield ")\" >Editar</button>
                    </td>
                </tr>
            ";
            $context['_iterated'] = true;
        }
        // line 609
        if (!$context['_iterated']) {
            // line 610
            yield "                <tr>
                    <td colspan=\"5\">No se encontraron registros</td>
                </tr>
            ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['carrera'], $context['_parent'], $context['_iterated']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 614
        yield "            </tbody>
        </table>



        <!-- Modal1 Crear persona y editar varios!!!-->
        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content1\">
                    <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                    <div id=\"modalBody-1\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal2 para crear Estudiantes!!!-->
        <div id=\"Modal2\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <label> REGISTRANDO ESTUDIANTE </label>
                <div id=\"modal-cursadas\">
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Persona </label>
                        <input type=\"text\" id=\"searchEstudiante\" onkeyup=\"filterEstudiante()\" placeholder=\"Filtro de personas...\">
                    </div>

                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal2()\">&times;</span>
                        <div id=\"modalBody-2\" class=\"submodal\"></div>
                        <button onclick= \"closeModal2(); openModal1();\" class=\"button\">Crear Persona</button>
                    </div>  
                    </div>
                </div>
            </div>    
        </div>
        
        <!-- Modal3 para crear Docente!!! -->
        <div id=\"Modal3\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <label> REGISTRANDO DOCENTE </label>
                <div id=\"modal-cursadas\">
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Persona </label>
                        <input type=\"text\" class=\"busca\" id=\"searchDocenteModal\" onkeyup=\"filterDocente()\" placeholder=\"Filtro de personas...\">
                    </div>
                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal3()\">&times;</span>
                        <div id=\"modalBody-3\" class=\"submodal\"></div>
                        <button onclick=\"closeModal3(); openModal1();\" class=\"button\">Crear Persona</button>
                    </div>
                </div>
            </div>    
        </div>


        <!-- Modal4 para crear Carreras!!!-->
        <div id=\"Modal4\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div id=\"modal-cursadas\">
                    <label> REGISTRANDO ESTUDIANTE EN CARRERA </label>
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Estudiante </label>
                        <input type=\"text\" class=\"busca\" id=\"searchCarrerasEstudiantes\" onkeyup=\"filterCestudiantes()\" placeholder=\"Filtro de estudiantes...\">
                        <label> Buscar Carrera </label>
                        <input type=\"text\" class=\"busca\" id=\"searchCarrerasTecnicaturas\" onkeyup=\"filterCtecnicaturas()\" placeholder=\"Filtro de carreras...\">
                    </div>
                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal4()\">&times;</span>
                        <div id=\"modalBody-4\" class=\"submodal\"></div>
                    </div>
                </div>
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
        return "vistaspersona/index.html.twig";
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
        return array (  924 => 614,  915 => 610,  913 => 609,  905 => 606,  900 => 604,  896 => 603,  892 => 602,  888 => 601,  884 => 600,  881 => 599,  876 => 598,  852 => 576,  841 => 574,  837 => 573,  820 => 558,  815 => 554,  806 => 550,  804 => 549,  796 => 546,  791 => 544,  787 => 543,  783 => 542,  779 => 541,  776 => 540,  771 => 539,  752 => 522,  746 => 517,  737 => 513,  735 => 512,  727 => 509,  722 => 507,  718 => 506,  715 => 505,  710 => 504,  693 => 489,  689 => 486,  656 => 454,  643 => 453,  572 => 391,  570 => 390,  548 => 369,  525 => 348,  502 => 327,  478 => 305,  438 => 268,  418 => 251,  389 => 225,  359 => 198,  306 => 147,  276 => 116,  272 => 114,  257 => 102,  240 => 88,  223 => 74,  180 => 33,  177 => 32,  173 => 30,  171 => 29,  168 => 28,  165 => 27,  161 => 25,  159 => 24,  156 => 23,  153 => 22,  148 => 19,  146 => 18,  141 => 15,  136 => 12,  133 => 11,  120 => 10,  107 => 7,  102 => 6,  89 => 5,  66 => 3,  43 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Carga de Recursos Humanos{% endblock %}

{% block stylesheets %}
  {{ parent() }}
  <link rel=\"stylesheet\" href=\"{{ asset('css/recursos_humanos.css') }}\">
{% endblock %}

{% block javascripts %}

    {{ parent() }}

    {#sesiones, crear y editar personas/docentes/alumnos#}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Evaluar si `comId` está definido y no es nulo
            {% if alumnoId is defined and alumnoId is not null %}
                // Llamar a showCursada con los IDs de cursada y tecnicatura
                showTable('tablaalumno');
            {% else %}
            {% endif %}

            {% if docenteId is defined and docenteId is not null %}
                showTable('tablaDocentes');
            {% else %}
            {% endif %}

            {% if carrerasId is defined and carrerasId is not null %}
                showTable('tablacarrera');
            {% else %}
            {% endif %}
        });


        function showTable(tableId) {
            const tables = document.querySelectorAll('.tabla_home');
            const titleElement = document.getElementById('dynamicTitle');
            tables.forEach(table => {
                if (table.id === tableId) {
                    table.style.display = '';
                } else {
                    table.style.display = 'none';
                }
            });

                // CAMBIAR EL TÍTULO SEGÚN LA TABLA
            switch(tableId) {
                case 'tablaalumno':
                    titleElement.textContent = 'Estudiantes';
                    break;
                case 'tablaDocentes':
                    titleElement.textContent = 'Docentes';
                    break;
                case 'tablacarrera':
                    titleElement.textContent = 'Estudiantes según Carrera';
                    break;
                case 'tablaTecnicaturas':
                    titleElement.textContent = 'Recursos Humanos';
                    break;
                default:
                    titleElement.textContent = 'Recursos Humanos';
            }
            
            const backButton = document.getElementById('backButton');
            if (tableId === 'tablaTecnicaturas') {
                backButton.style.display = 'none';
            } else {
                backButton.style.display = '';
            }
        }

        function openModal1() {
            const url = \"{{ path('crear_persona') }}\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal3() {
            const url = \"{{ path('crear_docente') }}\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-3').innerHTML = html;
                    document.getElementById('Modal3').style.display = 'block';

                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal2() {
            const url = \"{{ path('crear_alumno') }}\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-2').innerHTML = html;
                    document.getElementById('Modal2').style.display = 'block';

                })
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

       {# Modal para crear Carreas Alumnos-x-tecnicatura #} 
       function openModal8() {
            const url = \"{{ path('crear_carreras') }}\";
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-4').innerHTML = html;
                    document.getElementById('Modal4').style.display = 'block';
                    
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function closeModal1() { 
            document.getElementById('Modal1').style.display = 'none';
            document.getElementById('modalBody-1').innerHTML = '';
        }
        function closeModal2() { 
            document.getElementById('Modal2').style.display = 'none';
            document.getElementById('modalBody-2').innerHTML = '';
        }
        function closeModal3() { 
            document.getElementById('Modal3').style.display = 'none';
            document.getElementById('modalBody-3').innerHTML = '';
        }
        function closeModal4() { 
            document.getElementById('Modal4').style.display = 'none';
            document.getElementById('modalBody-4').innerHTML = '';
        }

        {#---- FILTROS DE LA TABLA ESTUDIANTE POR CARRERA ----#}

        function filterCarreraTable() {
            const table = document.getElementById(\"tablacarrera\");
            if (!table) return;

            const rows = table.querySelectorAll(\"tbody tr\");
            const selectedTecnicatura = document.getElementById(\"filterTecnicatura\")?.value.toLowerCase() || '';
            const selectedEstado = document.getElementById(\"filterEstado\")?.value || '';
            const searchAlumno = document.getElementById(\"searchAlumno2\")?.value.toLowerCase() || '';
            const anioIngreso = document.getElementById(\"searchAnioIngreso\")?.value || '';
            const anioFinalizacion = document.getElementById(\"searchAnioFinalizacion\")?.value || '';

            rows.forEach(row => {
                const cells = row.cells;
                if (cells.length < 6) {
                    row.style.display = \"\";
                    return;
                }

                const estudianteText = cells[0]?.textContent.toLowerCase() || '';
                const tecnicaturaText = cells[1]?.textContent.toLowerCase() || '';
                const ingresoText = cells[3]?.textContent.trim() || '';      // Año de ingreso (ej: \"2023\")
                const finalizacionText = cells[4]?.textContent.trim() || ''; // Año de finalización (ej: \"2025\")

                // 🔑 Lógica exacta según tu definición
                const hasIngreso = ingresoText !== '';
                const hasFinalizacion = finalizacionText !== '';

                let matchesEstado = true;
                if (selectedEstado === 'finalizado') {
                    // Solo los que TIENEN fecha de finalización (sin importar si tienen ingreso)
                    matchesEstado = hasFinalizacion;
                } else if (selectedEstado === 'no_finalizado') {
                    // Los que TIENEN ingreso PERO NO tienen finalización
                    matchesEstado = hasIngreso && !hasFinalizacion;
                }

                const matchesSearch = searchAlumno === '' || estudianteText.includes(searchAlumno);
                const matchesTecnicatura = selectedTecnicatura === '' || tecnicaturaText.includes(selectedTecnicatura);
                const matchesIngreso = anioIngreso === '' || ingresoText.includes(anioIngreso);
                const matchesFinalizacion = anioFinalizacion === '' || finalizacionText.includes(anioFinalizacion);

                if (matchesSearch && matchesTecnicatura && matchesEstado && matchesIngreso && matchesFinalizacion) {
                    row.style.display = \"\";
                } else {
                    row.style.display = \"none\";
                }
            });
        }
        
        function openModal4(AluId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_alumno', { 'id': '__id__' }) }}\"
                .replace('__id__', AluId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const alumnoInput = document.getElementById('alumno_persona');                 
                    // Ocultar label de persona
                    const labelalumno = document.querySelector('label[for=\"alumno_persona\"]');
                    if (labelalumno) {
                        labelalumno.style.display = 'none';
                    }
                    if (alumnoInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        alumnoInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        alumnoInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        function openModal5(DocId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_docente', { 'id': '__id__' }) }}\"
                .replace('__id__', DocId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const docenteInput = document.getElementById('docente_persona');                 
                    // Ocultar label de persona
                    const labelpersona = document.querySelector('label[for=\"docente_persona\"]');
                    if (labelpersona) {
                        labelpersona.style.display = 'none';
                    }
                    if (docenteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        docenteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        docenteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }
                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }

        
        function openModal6(PerId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_persona', { 'id': '__id__' }) }}\"
                .replace('__id__', PerId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


        function openModal7(CarrId) {
            // Generar la URL con los IDs correctos
            const url = \"{{ path('editar_carreras', { 'id': '__id__' }) }}\"
                .replace('__id__', CarrId);
            // Realizar la solicitud fetch
            fetch(url)
                .then(response => response.text())
                .then(html => {
                    document.getElementById('modalBody-1').innerHTML = html;
                    document.getElementById('Modal1').style.display = 'block';

                    const estudianteInput = document.getElementById('carreras_estudiante_id');                 
                    const labelestudiante = document.querySelector('label[for=\"carreras_estudiante_id\"]');
                    if (labelestudiante) {
                        labelestudiante.style.display = 'none';
                    }
                    if (estudianteInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        estudianteInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        estudianteInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }

                    const tecnicaturaInput = document.getElementById('carreras_tecnicatura_id');                 
                    const labeltecnicatura = document.querySelector('label[for=\"carreras_tecnicatura_id\"]');
                    if (labeltecnicatura) {
                        labeltecnicatura.style.display = 'none';
                    }
                    if (tecnicaturaInput) {  //aqui evaluo la tec id de la posicion donde estoy y guardo en el input                       
                        tecnicaturaInput.setAttribute('readonly', true); // Hacerlo solo lectura -suele no dar resultado al ser opciones desplegadas-
                        tecnicaturaInput.style.display = 'none'; //ocultar el campo evitando que se edite por el usuario
                    }


                })  
                .catch(error => console.error('Error al cargar el formulario de edición:', error));
        }


    </script>

    {#Busquedas en la tabla personas#}    
    <script>
        function filterPersona() {
            let searchPersona = document.getElementById(\"searchPersona\").value.toLowerCase();
            let table = document.getElementById(\"tablapersonas\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let persona = (cells[0].textContent + \" \" +
                    cells[1].textContent + \" \" +
                    cells[2].textContent).toLowerCase();
                    if (persona.includes(searchPersona)) {
                        rows[i].style.display = \"\";
                        } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }
    </script> 
    
    {#Busquedas en la tabla Docentes#}    
    <script>
        function filterDocenteaqui() {
            let searchDocente = document.getElementById(\"searchDocente\").value.toLowerCase();
            let table = document.getElementById(\"tablaDocentes\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let docente = cells[0].textContent.toLowerCase();
                    if (docente.includes(searchDocente)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }

    </script>    

    {#Busquedas en la tabla Alumnos#}    
    <script>
        function filterAlumnoaqui() {
            let searchAlumno = document.getElementById(\"searchAlumno\").value.toLowerCase();
            let table = document.getElementById(\"tablaalumno\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let alumno = cells[0].textContent.toLowerCase();
                    if (alumno.includes(searchAlumno)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }

    </script>   

    {#Busquedas en la tabla Carrera/s#}    
    <script>
        function filterAlumno2aqui() {
            let searchAlumno = document.getElementById(\"searchAlumno2\").value.toLowerCase();
            let table = document.getElementById(\"tablacarrera\");
            let rows = table.getElementsByTagName(\"tr\");
            for (let i = 2; i < rows.length; i++) {
                let cells = rows[i].getElementsByTagName(\"td\");
                if (cells.length > 0) {
                    let alumno = cells[0].textContent.toLowerCase();
                    if (alumno.includes(searchAlumno)) {
                        rows[i].style.display = \"\";
                    } else {
                        rows[i].style.display = \"none\";
                    }
                }
            }
        }
    </script>  

            {#FILTROS DE MODALES#}
        {#Filtros modales Estudiante y Docente#}
                <script>
                function filterEstudiante() {
                    let searchNombre = document.getElementById(\"searchEstudiante\").value.toLowerCase();
                    let dropdown = document.getElementById(\"alumno_persona\"); 
                    let options = dropdown.getElementsByTagName(\"option\");
                    for (let i = 0; i < options.length; i++) {
                        let optionText = options[i].textContent.toLowerCase();
                        if (optionText.includes(searchNombre)) {
                            options[i].style.display = \"\"; 
                        } else {
                            options[i].style.display = \"none\"; 
                        }
                    }
                }

                
                function filterDocente() {
                    let searchNombre = document.getElementById(\"searchDocenteModal\").value.toLowerCase();
                    let dropdown = document.getElementById(\"docente_persona\"); 
                    let options = dropdown.getElementsByTagName(\"option\");
                    for (let i = 0; i < options.length; i++) {
                        let optionText = options[i].textContent.toLowerCase();
                        if (optionText.includes(searchNombre)) {
                            options[i].style.display = \"\"; 
                        } else {
                            options[i].style.display = \"none\"; 
                        }
                    }
                }
            function filterCestudiantes() {
                let searchNombre = document.getElementById(\"searchCarrerasEstudiantes\").value.toLowerCase();
                let dropdown = document.getElementById(\"carreras_estudiante_id\"); 
                let options = dropdown.getElementsByTagName(\"option\");
                
                for (let i = 0; i < options.length; i++) {
                    let optionText = options[i].textContent.toLowerCase();
                    if (optionText.includes(searchNombre)) {
                        options[i].style.display = \"\"; 
                    } else {
                        options[i].style.display = \"none\"; 
                    }
                }
            }

            function filterCtecnicaturas() {
                let searchNombre = document.getElementById(\"searchCarrerasTecnicaturas\").value.toLowerCase();
                let dropdown = document.getElementById(\"carreras_tecnicatura_id\"); 
                let options = dropdown.getElementsByTagName(\"option\");
                
                for (let i = 0; i < options.length; i++) {
                    let optionText = options[i].textContent.toLowerCase();
                    if (optionText.includes(searchNombre)) {
                        options[i].style.display = \"\"; 
                    } else {
                        options[i].style.display = \"none\"; 
                    }
                }
            }

    </script>
{% endblock %}

{% block body %}

    <div id=\"body-vistas\">
        <div id=\"menuRecursosHumanos\"> 
        <h1 id=\"dynamicTitle\">Recursos Humanos</h1>
        <table class=\"tabla_home\" id=\"tablaTecnicaturas\" border=\"1\">
            <thead>
                <tr>
                    <th>Estudiantes</th>
                    <th>Docentes</th>
                    <th>Estudiantes según Carrera</th>
                </tr>
            </thead>
            <tbody>
                    <tr>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablaalumno')\">Ver</button>
                            <button onclick=\"openModal2()\" class=\"button\">Crear</button>
                        </td>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablaDocentes')\">Ver</button>
                            <button onclick=\"openModal3()\" class=\"button\">Crear</button>
                        </td>
                        <td>
                            <button class=\"button\" onclick=\"showTable('tablacarrera')\">Ver</button>
                            <button onclick=\"openModal8()\" class=\"button\">Crear</button>
                        </td>

                    </tr>
                </tbody>   
        </table>

        {# Botón de regreso #}
        <button id=\"backButton\" class=\"button\" onclick=\"showTable('tablaTecnicaturas')\" style=\"display: none;\"> ← Regresar </button>

        {# Docentes Vistas #}
        <table id=\"tablaDocentes\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"3\">
                        Buscar Docente por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchDocente\" onkeyup=\"filterDocenteaqui()\" placeholder=\"Buscar Docente...\">
                    </th>
                </tr>
                <tr>
                    <th>Docente</th>
                    <th>Foja</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            {% for docente in docentes %}
                <tr>
                    <td>{{ docente }}</td>
                    <td>{{ docente.foja}}</td>
                    <td>
                        <button class=\"button\" onclick=\"openModal5({{ docente.id }})\" >Editar</button>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"3\">No se encontraron registros</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>


        {# Estudiantes Vistas #}
        <table id=\"tablaalumno\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"5\">
                        Buscar Estudiante por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchAlumno\" onkeyup=\"filterAlumnoaqui()\" placeholder=\"Buscar Estudiante...\">
                    </th>
                </tr>
                <tr>
                    <th>Estudiante</th>
                    <th>Título Secundaria</th>
                    <th>Escuela Secundaria</th>
                    <th>Año de Egreso</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            {% for alumno in alumnos %}
                <tr>
                    <td>{{ alumno }}</td>
                    <td>{{ alumno.tituloSec }}</td>
                    <td>{{ alumno.escuelaSec }}</td>
                    <td>{{ alumno.anioEgreso }}</td>
                    <td>
                        <button class=\"button\" onclick=\"openModal4({{ alumno.id }})\" >Editar</button>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"5\">No se encontraron registros</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>

        {# Carrera/s Vistas #}
        <table id=\"tablacarrera\" class=\"tabla_home\" style=\"display: none;\" border=\"1\">
            <thead>
                <tr>
                    <th colspan=\"6\">
                        Buscar Estudiante por Nombre, Apellido o DNI
                        <input type=\"text\" id=\"searchAlumno2\" onkeyup=\"filterAlumno2aqui()\" placeholder=\"Buscar Estudiante...\">
                        <div>
                        <span style=\"margin-left: 20px;\">Buscar por Año de Ingreso</span>
                        <input type=\"number\" id=\"searchAnioIngreso\" onkeyup=\"filterCarreraTable()\" placeholder=\"Ej: 2023\" min=\"2020\" max=\"2030\" style=\"width: 80px;\">
                        <span style=\"margin-left: 10px;\">Busca por Año de Finalización</span>
                        <input type=\"number\" id=\"searchAnioFinalizacion\" onkeyup=\"filterCarreraTable()\" placeholder=\"Ej: 2024\" min=\"2020\" max=\"2030\" style=\"width: 80px;\">
                        
                        <!-- Filtro por Carrera -->
                            <select id=\"filterTecnicatura\" onchange=\"filterCarreraTable()\">
                                <option value=\"\">Todas las Carreras</option>
                                {% for tec in tecnicaturas_unicas|sort((a, b) => a.nombre <=> b.nombre) %}
                                    <option value=\"{{ tec.nombre }}\">{{ tec.nombre }}</option>
                                {% endfor %}
                            </select>

                        <!-- Filtro por estado -->
                            <select id=\"filterEstado\" onchange=\"filterCarreraTable()\">
                                <option value=\"\">Todos los Estudiantes</option>
                                <option value=\"finalizado\">Finalizados</option>
                                <option value=\"no_finalizado\">No Finalizados</option>
                            </select>
                        
                        </div>
                    </th>
                </tr>
                <tr>
                    <th>Estudiante</th>
                    <th>Carrera</th>
                    <th>Estado</th>
                    <th>Año de Ingreso</th>
                    <th>Año de Finalización</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            {% for carrera in carreras %}
                <tr>
                    <td>{{ carrera.getestudianteId() }}</td>
                    <td>{{ carrera.gettecnicaturaId() }}</td>
                    <td>{{ carrera.estado ? '' : 'Regular' }}</td>
                    <td>{{ carrera.inicio ? carrera.inicio|date('Y') : '' }}</td>
                    <td>{{ carrera.fin ? carrera.fin|date('Y') : '' }}</td>    
                    <td>
                        <button class=\"button\" onclick=\"openModal7({{ carrera.id }})\" >Editar</button>
                    </td>
                </tr>
            {% else %}
                <tr>
                    <td colspan=\"5\">No se encontraron registros</td>
                </tr>
            {% endfor %}
            </tbody>
        </table>



        <!-- Modal1 Crear persona y editar varios!!!-->
        <div id=\"Modal1\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div class=\"modal-content1\">
                    <span class=\"close\" onclick=\"closeModal1()\">&times;</span>
                    <div id=\"modalBody-1\" class=\"submodal\"></div>
                </div>
            </div>    
        </div>

        <!-- Modal2 para crear Estudiantes!!!-->
        <div id=\"Modal2\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <label> REGISTRANDO ESTUDIANTE </label>
                <div id=\"modal-cursadas\">
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Persona </label>
                        <input type=\"text\" id=\"searchEstudiante\" onkeyup=\"filterEstudiante()\" placeholder=\"Filtro de personas...\">
                    </div>

                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal2()\">&times;</span>
                        <div id=\"modalBody-2\" class=\"submodal\"></div>
                        <button onclick= \"closeModal2(); openModal1();\" class=\"button\">Crear Persona</button>
                    </div>  
                    </div>
                </div>
            </div>    
        </div>
        
        <!-- Modal3 para crear Docente!!! -->
        <div id=\"Modal3\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <label> REGISTRANDO DOCENTE </label>
                <div id=\"modal-cursadas\">
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Persona </label>
                        <input type=\"text\" class=\"busca\" id=\"searchDocenteModal\" onkeyup=\"filterDocente()\" placeholder=\"Filtro de personas...\">
                    </div>
                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal3()\">&times;</span>
                        <div id=\"modalBody-3\" class=\"submodal\"></div>
                        <button onclick=\"closeModal3(); openModal1();\" class=\"button\">Crear Persona</button>
                    </div>
                </div>
            </div>    
        </div>


        <!-- Modal4 para crear Carreras!!!-->
        <div id=\"Modal4\" class=\"modal\" style=\"display: none;\">
            <div class=\"modal-content\">
                <div id=\"modal-cursadas\">
                    <label> REGISTRANDO ESTUDIANTE EN CARRERA </label>
                    <div id=\"searchsEs\" class=\"search-container\">
                        <label> Buscar Estudiante </label>
                        <input type=\"text\" class=\"busca\" id=\"searchCarrerasEstudiantes\" onkeyup=\"filterCestudiantes()\" placeholder=\"Filtro de estudiantes...\">
                        <label> Buscar Carrera </label>
                        <input type=\"text\" class=\"busca\" id=\"searchCarrerasTecnicaturas\" onkeyup=\"filterCtecnicaturas()\" placeholder=\"Filtro de carreras...\">
                    </div>
                    <div class=\"modal-content4\">
                        <span class=\"close\" onclick=\"closeModal4()\">&times;</span>
                        <div id=\"modalBody-4\" class=\"submodal\"></div>
                    </div>
                </div>
            </div>    
        </div>

    </div>
{% endblock %}", "vistaspersona/index.html.twig", "C:\\xampp\\htdocs\\local\\templates\\vistaspersona\\index.html.twig");
    }
}
