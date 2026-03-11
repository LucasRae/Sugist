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

/* base.html.twig */
class __TwigTemplate_21d2b47f1bec405fd2b29e4011d05257 extends Template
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

        $this->parent = false;

        $this->blocks = [
            'stylesheets' => [$this, 'block_stylesheets'],
            'body' => [$this, 'block_body'],
            'javascripts' => [$this, 'block_javascripts'],
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "base.html.twig"));

        // line 1
        yield "<!DOCTYPE html>
<html>
\t<head>
\t\t<meta charset=\"UTF-8\">
\t\t<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
\t\t<title>Instituto Local</title>
\t\t";
        // line 7
        yield from $this->unwrap()->yieldBlock('stylesheets', $context, $blocks);
        // line 17
        yield "\t</head>

\t<style>
\t\t\t/* sidebar fijo y scrollable */
\t\t\t#accordionSidebar {
\t\t\tposition: fixed;
\t\t\ttop: 0;
\t\t\tleft: 0;
\t\t\twidth: 220px;
\t\t\theight: 100vh;
\t\t\toverflow-y: auto;
\t\t\toverflow-x: hidden;
\t\t\t-webkit-overflow-scrolling: touch;
\t\t\toverscroll-behavior: contain;
\t\t\tz-index: 1030;
\t\t\t}

\t\t\t/* el wrapper general, para que el contenido no quede debajo del sidebar */

\t\t\t/* Estado normal: sidebar expandida */
\t\t\t#wrapper {
\t\t\tmargin-left: 220px;
\t\t\ttransition: margin-left 0.3s ease;
\t\t\t}

\t\t\t.sidebar.toggled {
\t\t\t\twidth: 120px !important;
\t\t\t}

\t\t\t/* Estado contraído: sidebar reducida */
\t\t\tbody.sidebar-toggled #wrapper {
\t\t\tmargin-left: 120px;
\t\t\t}

\t\t\t/* scroll interno solo para la parte colapsable de Carreras */
\t\t\t#collapseTwo .collapse-inner {
\t\t\tmax-height: 250px;   
\t\t\toverflow-y: auto;
\t\t\toverflow-x: hidden;
\t\t\t-webkit-overflow-scrolling: touch;
\t\t\t}

\t\t\t/* Modo expandido: ícono + texto */
\t\t\t.sidebar .sidebar-icon,
\t\t\t.sidebar .sidebar-text {
\t\t\tdisplay: inline-block;
\t\t\t}

\t\t\t/* Modo contraído: ocultar solo el texto */
\t\t\t.sidebar.toggled .sidebar-text {
\t\t\tdisplay: none !important;
\t\t\t}

\t\t\t/* Opcional: ajustar padding/margin cuando está contraído */
\t\t\t.sidebar.toggled .nav-link {
\t\t\tpadding: 0.75rem 1rem;
\t\t\ttext-align: center;
\t\t\t}

\t\t\t/* Tamaño normal del ícono cuando la sidebar está expandida */
\t\t\t.sidebar .sidebar-icon {
\t\t\tfont-size: 10px !important;
\t\t\tmargin-right: 0.5rem;
\t\t\tdisplay: inline-block;
\t\t\ttext-align: center;
\t\t\twidth: 1.25rem;
\t\t\t}

\t\t\t/* Cuando la sidebar está contraída (.toggled) */
\t\t\t.sidebar.toggled .sidebar-icon {
\t\t\tfont-size: 24px !important; 
\t\t\twidth: 100% !important;
\t\t\tdisplay: inline-block !important;
\t\t\ttext-align: center !important;
\t\t\tline-height: 1.8 !important;
\t\t\t}

\t</style>

\t\t\t<body
\t\t\t\t\tid=\"page-top\">
\t\t\t\t\t\t<!--Page Wrapper 
\t\t\tDebug de roles
\t\t\t\t\t";
        // line 100
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 100, $this->source); })()), "user", [], "any", false, false, false, 100), "roles", [], "any", false, false, false, 100));
        foreach ($context['_seq'] as $context["_key"] => $context["rol"]) {
            // line 101
            yield "\t\t\t\t<p >Rol: ";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($context["rol"], "html", null, true);
            yield "</p> 
\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['rol'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 103
        yield "\t\t\t-->\t
\t\t\t\t\t
\t\t\t\t\t<div id=\"wrapper\">

\t\t\t\t\t\t<!-- Sidebar -->
\t\t\t\t\t\t<ul
\t\t\t\t\t\t\tclass=\"navbar-nav bg-gradient-primary sidebar sidebar-dark accordion\" id=\"accordionSidebar\" >

\t\t\t\t\t\t\t<!-- Sidebar - Brand -->
\t\t\t\t\t\t\t<a class=\"sidebar-brand d-flex align-items-center justify-content-center\" href=\"";
        // line 112
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_home");
        yield "\">
\t\t\t\t\t\t\t\t<div class=\"sidebar-brand-icon rotate-n-15\">
\t\t\t\t\t\t\t\t<img src=\"";
        // line 114
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/ISFT-12.jpg"), "html", null, true);
        yield "\" alt=\"Logo\" width=\"60\" class=\"logo-circular\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"sidebar-brand-text mx-3\">Instituto Local
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</a>

\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr
\t\t\t\t\t\t\tclass=\"sidebar-divider my-0\">

\t\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr
\t\t\t\t\t\t\tclass=\"sidebar-divider\">

\t\t\t\t\t\t\t<!-- Heading -->
\t\t\t\t\t\t\t<div class=\"sidebar-heading\">
\t\t\t\t\t\t\t\tMenú
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t";
        // line 135
        $context["mostrados"] = [];
        // line 136
        yield "
\t\t\t\t\t\t\t\t";
        // line 138
        yield "\t\t\t\t\t\t\t\t";
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 139
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("preinscriptos", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 139, $this->source); })()))) {
                // line 140
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 140, $this->source); })()), ["preinscriptos"]);
                // line 141
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"";
                // line 142
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistaspreinscriptos");
                yield "\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📝</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Preinscriptos</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 148
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 149
        yield "
\t\t\t\t\t\t\t\t";
        // line 151
        yield "\t\t\t\t\t\t\t\t";
        if ((($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN")) || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ESTUDIANTE"))) {
            // line 152
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("estudiantes", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 152, $this->source); })()))) {
                // line 153
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 153, $this->source); })()), ["estudiantes"]);
                // line 154
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"";
                // line 155
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistasestudiante");
                yield "\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">🎓</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Estudiantes</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 161
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 162
        yield "
\t\t\t\t\t\t\t\t";
        // line 164
        yield "\t\t\t\t\t\t\t\t";
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 165
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("cursos", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 165, $this->source); })()))) {
                // line 166
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 166, $this->source); })()), ["cursos"]);
                // line 167
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionCursos(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👥</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\"> Comisiones, Cursos y Cursadas</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 174
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 175
        yield "
\t\t\t\t\t\t\t\t";
        // line 177
        yield "\t\t\t\t\t\t\t\t";
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_ADMIN"))) {
            // line 178
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("finales", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 178, $this->source); })()))) {
                // line 179
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 179, $this->source); })()), ["finales"]);
                // line 180
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"";
                // line 181
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistasmesas");
                yield "\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📚</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Finales</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 187
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 188
        yield "
\t\t\t\t\t\t\t\t";
        // line 190
        yield "\t\t\t\t\t\t\t\t";
        if (($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN") || $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_DOCENTE"))) {
            // line 191
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("docentes", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 191, $this->source); })()))) {
                // line 192
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 192, $this->source); })()), ["docentes"]);
                // line 193
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionDocentes(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👨‍🏫</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Docentes</span>\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 200
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 201
        yield "
\t\t\t\t\t\t\t\t";
        // line 203
        yield "\t\t\t\t\t\t\t\t";
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN")) {
            // line 204
            yield "\t\t\t\t\t\t\t\t\t";
            if (!CoreExtension::inFilter("rrhh", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 204, $this->source); })()))) {
                // line 205
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 205, $this->source); })()), ["rrhh"]);
                // line 206
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionPersonas(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">💼</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Recursos Humanos</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 213
            yield "
\t\t\t\t\t\t\t\t\t";
            // line 214
            if (!CoreExtension::inFilter("tecnicaturas", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 214, $this->source); })()))) {
                // line 215
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 215, $this->source); })()), ["tecnicaturas"]);
                // line 216
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionTecnicaturas(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📐</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Tecnicaturas y Asignaturas</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 223
            yield "
\t\t\t\t\t\t\t\t\t";
            // line 224
            if (!CoreExtension::inFilter("usuarios", (isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 224, $this->source); })()))) {
                // line 225
                yield "\t\t\t\t\t\t\t\t\t\t";
                $context["mostrados"] = Twig\Extension\CoreExtension::merge((isset($context["mostrados"]) || array_key_exists("mostrados", $context) ? $context["mostrados"] : (function () { throw new RuntimeError('Variable "mostrados" does not exist.', 225, $this->source); })()), ["usuarios"]);
                // line 226
                yield "\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"";
                // line 227
                yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_user_index");
                yield "\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👤</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Usuarios</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t";
            }
            // line 233
            yield "\t\t\t\t\t\t\t\t";
        }
        // line 234
        yield "



\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Nav Item - Charts -->
\t\t\t\t\t\t\t";
        // line 240
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN")) {
            // line 241
            yield "\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapseTwo\" aria-expanded=\"true\" aria-controls=\"collapseTwo\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">🏛️</span>
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Carreras</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapseTwo\" class=\"collapse\" aria-labelledby=\"headingTwo\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos de carreras</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 250
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_carreras_index");
            yield "\">Estudiante Por Carrera</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 251
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_tecnicatura_index");
            yield "\">Tecnicatura</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 252
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_asignatura_index");
            yield "\">Asignatura</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 253
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_carreras_index");
            yield "\">Carrera</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 254
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_comision_index");
            yield "\">Comisiones</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 255
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_correlativa_index");
            yield "\">Correlativas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 256
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cursada_index");
            yield "\">Cursadas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 257
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_curso_index");
            yield "\">Curso</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 258
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_evaluacion_index");
            yield "\">Evaluación</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 259
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_examen_alumno_index");
            yield "\">Examen Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 260
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_examen_final_index");
            yield "\">Examen Final</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 261
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_habilitante_index");
            yield "\">Habilitante</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 262
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_examen_alumno_new");
            yield "\">Ingreso de Examen Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 263
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_nota_index");
            yield "\">Nota Anual de Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 264
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_cursada_docente_index");
            yield "\">Cursadas Por Docentes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 265
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_revista_index");
            yield "\">Revista</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 266
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_titulo_index");
            yield "\">Título</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 267
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_horario_index");
            yield "\">Horarios</a>

\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t";
        }
        // line 273
        yield "\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t";
        // line 275
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN")) {
            // line 276
            yield "\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapseTree\" aria-expanded=\"true\" aria-controls=\"collapseTree\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👪</span>
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Personas</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapseTree\" class=\"collapse\" aria-labelledby=\"headingTree\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos de Personas</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 284
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_alumno_index");
            yield "\">Estudiantes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 285
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_docente_index");
            yield "\">Docentes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 286
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_persona_index");
            yield "\">Personas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 287
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_rol_index");
            yield "\">Rol</a>
\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t";
        }
        // line 293
        yield "

\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t";
        // line 296
        if ($this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_SUPER_ADMIN")) {
            // line 297
            yield "\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapsePages\" aria-expanded=\"true\" aria-controls=\"collapsePages\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">⚙️</span>\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Configuración</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapsePages\" class=\"collapse\" aria-labelledby=\"headingPages\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos Institucionales</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 305
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_instituto_index");
            yield "\">Instituto</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 306
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_telefono_index");
            yield "\">Teléfono</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 307
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_localidad_index");
            yield "\">Localidad</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 308
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_region_index");
            yield "\">Región</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 309
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_provincia_index");
            yield "\">Provincia</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 310
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_pais_index");
            yield "\">Nacionalidad</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 311
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_turno_index");
            yield "\">Turnos</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"";
            // line 312
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_modalidad_index");
            yield "\">Modalidad</a>\t\t\t\t\t
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t";
        }
        // line 318
        yield "
\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr class=\"sidebar-divider d-none d-md-block\">

\t\t\t\t\t\t\t<!-- Sidebar Toggler (Sidebar) -->
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<div class=\"text-center d-none d-md-inline\">
\t\t\t\t\t\t\t\t<button class=\"rounded-circle border-0\" id=\"sidebarToggle\"></button>
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t</ul>
\t\t\t\t\t\t<!-- End of Sidebar -->

\t\t\t\t\t\t<!-- Content Wrapper -->
\t\t\t\t\t\t<div
\t\t\t\t\t\t\tid=\"content-wrapper\" class=\"d-flex flex-column\">

\t\t\t\t\t\t\t<!-- Main Content -->
\t\t\t\t\t\t\t<div
\t\t\t\t\t\t\t\tid=\"content\">

\t\t\t\t\t\t\t\t<!-- Topbar -->
\t\t\t\t\t\t\t\t<nav
\t\t\t\t\t\t\t\t\tclass=\"navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow\">

\t\t\t\t\t\t\t\t\t<!-- Sidebar Toggle (Topbar) -->
\t\t\t\t\t\t\t\t\t<button id=\"sidebarToggleTop\" class=\"btn btn-link d-md-none rounded-circle mr-3\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fa fa-bars\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t<div class=\"super\" style=\"position: absolute; left: 25%; top: 44%; transform: translateY(-50%); display: flex; align-items: center;\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t






\t\t\t\t\t\t\t\t\t<!-- Topbar Navbar -->
\t\t\t\t\t\t\t\t\t<ul class=\"navbar-nav ml-auto\" id=\"topbarToggle\">

\t\t\t\t\t\t\t\t\t\t<!-- Nav Item - Search Dropdown (Visible Only XS) -->
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown no-arrow d-sm-none\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"searchDropdown\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-search fa-fw\"></i>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t<!-- Dropdown - Messages -->
\t\t\t\t\t\t\t\t\t\t\t<div class=\"dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in\" aria-labelledby=\"searchDropdown\">
\t\t\t\t\t\t\t\t\t\t\t\t<form class=\"form-inline mr-auto w-100 navbar-search\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"input-group\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control bg-light border-0 small\" placeholder=\"Search for...\" aria-label=\"Search\" aria-describedby=\"basic-addon2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"input-group-append\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button class=\"btn btn-primary\" type=\"button\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-search fa-sm\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</li>



\t\t\t\t\t\t\t\t\t\t<div class=\"topbar-divider d-none d-sm-block\"></div>

\t\t\t\t\t\t\t\t\t\t<!-- Nav Item - User Information -->
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown no-arrow\">
\t\t\t\t\t\t\t\t\t\t\t";
        // line 390
        yield "
\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"userDropdown\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t\t<span class=\"mr-2 d-none d-lg-inline text-gray-600 small\">
\t\t\t\t\t";
        // line 393
        if (((CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 393, $this->source); })()), "user", [], "any", false, false, false, 393) && CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 393, $this->source); })()), "user", [], "any", false, false, false, 393), "persona", [], "any", false, false, false, 393)) && $this->extensions['Symfony\Bridge\Twig\Extension\SecurityExtension']->isGranted("ROLE_USER"))) {
            // line 394
            yield "\t\t\t\t\t\t";
            yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 394, $this->source); })()), "user", [], "any", false, false, false, 394), "persona", [], "any", false, false, false, 394), "nombre", [], "any", false, false, false, 394), "html", null, true);
            yield "
\t\t\t\t\t";
        } else {
            // line 396
            yield "\t\t\t\t\t\tInvitado
\t\t\t\t\t";
        }
        // line 398
        yield "\t\t\t\t</span>
\t\t\t\t<img class=\"img-profile rounded-circle\" src=\"";
        // line 399
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("img/undraw_profile.svg"), "html", null, true);
        yield "\">
\t\t\t</a>



\t\t\t\t\t\t\t\t<!-- Dropdown - User Information -->
\t\t\t\t\t\t\t\t<div class=\"dropdown-menu dropdown-menu-right shadow animated--grow-in\" aria-labelledby=\"userDropdown\" >
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-user fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tProfile
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-cogs fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tConfiguracion
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-list fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tActivity Log
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<div class=\"dropdown-divider\" style=\"display: flex; justify-content: center !important; align-items: center;\"></div>
                                        <p style=\"display: flex !important ; justify-content: center !important; align-items: center !important;\">
\t\t\t\t\t\t\t\t\t    <a class=\"buttonn\" style=\"margin: 0 auto !important; text-align: center !important; display: block;\" href=\"";
        // line 420
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_logout");
        yield "\">Salir</a>
\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t </div>
\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t</ul>

\t\t\t\t\t</nav>
\t\t\t\t\t<!-- End of Topbar -->\t\t\t\t
\t\t\t\t\t<!-- Begin Page Content -->
\t\t\t\t\t<div class=\"container_X\"> ";
        // line 430
        yield from $this->unwrap()->yieldBlock('body', $context, $blocks);
        // line 431
        yield "\t\t\t\t\t\t</div> \t\t\t\t\t\t\t\t\t\t\t 
\t\t\t\t\t\t</div>\t\t
\t\t\t\t\t\t
\t\t\t\t\t\t
\t
\t\t\t\t\t<!-- End of Content Wrapper -->
\t\t\t</div>\t
\t\t\t\t<!-- End of Page Wrapper -->
\t\t\t\t<!-- Scroll to Top Button-->
\t\t\t\t<a class=\"scroll-to-top rounded\" href=\"#page-top\">
\t\t\t\t\t<i class=\"fas fa-angle-up\"></i>
\t\t\t\t</a>


\t\t\t\t";
        // line 445
        yield from $this->unwrap()->yieldBlock('javascripts', $context, $blocks);
        // line 552
        yield "\t\t\t</body>
\t\t</body>
\t</html>
";
        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 7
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

        // line 8
        yield "\t\t\t<link rel=\"stylesheet\" href=\"";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/all.css"), "html", null, true);
        yield "\">
\t\t\t<link rel=\"stylesheet\" href=\"";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/oter.css"), "html", null, true);
        yield "\">
\t\t\t<link rel=\"stylesheet\" href=\"";
        // line 10
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/container.css"), "html", null, true);
        yield "\">
\t\t\t<link rel=\"stylesheet\" href=\"";
        // line 11
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\AssetExtension']->getAssetUrl("css/styles.css"), "html", null, true);
        yield "\">
\t\t\t<link href=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css\" rel=\"stylesheet\" />

\t\t\t
\t\t\t\t
\t\t";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 430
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

        yield "   ";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    // line 445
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

        // line 446
        yield "\t\t\t\t\t<script>
\t\t\t\t\t\tfunction clearSessionTecnicaturas() {  //Al abrir la vista personalizada de TECNICATURAS limpia la sesiones anteriores. 
\t\t\t\t\t\t\t// URL a la que redirigir
\t\t\t\t\t\t\tvar url = '";
        // line 449
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistas");
        yield "';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionCursos() {  
\t\t\t\t\t\t\tvar url1 = '";
        // line 458
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistascursada");
        yield "';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionPersonas() {  
\t\t\t\t\t\t\tvar url1 = '";
        // line 467
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistaspersona");
        yield "';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionDocentes() {  
\t\t\t\t\t\t\tvar url1 = '";
        // line 476
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistasdocente");
        yield "';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}
\t\t\t\t\t\tfunction clearSessionEstudiantes() {  
\t\t\t\t\t\t\tvar url1 = '";
        // line 484
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_vistasestudiante");
        yield "';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tdocument.addEventListener(\"DOMContentLoaded\", function() {
\t\t\t\t\t\t\t// 1. Toggle del sidebar (principal)
\t\t\t\t\t\t\tconst sidebarToggle = document.getElementById('sidebarToggle');
\t\t\t\t\t\t\tconst sidebar = document.getElementById('accordionSidebar');
\t\t\t\t\t\t\tif (sidebarToggle && sidebar) {
\t\t\t\t\t\t\tsidebarToggle.addEventListener('click', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tdocument.body.classList.toggle('sidebar-toggled');
\t\t\t\t\t\t\t\tsidebar.classList.toggle('toggled');
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 2. Scroll personalizado del sidebar
\t\t\t\t\t\t\tconst sb = document.getElementById('accordionSidebar');
\t\t\t\t\t\t\tif (sb) {
\t\t\t\t\t\t\tsb.addEventListener('wheel', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tthis.scrollTop += e.deltaY;
\t\t\t\t\t\t\t}, { passive: false });
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 3. Toggle desde topbar (móvil)
\t\t\t\t\t\t\tconst sidebarToggleTop = document.getElementById('sidebarToggleTop');
\t\t\t\t\t\t\tif (sidebarToggleTop && sidebar) {
\t\t\t\t\t\t\tsidebarToggleTop.addEventListener('click', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tsidebar.classList.toggle('toggled');
\t\t\t\t\t\t\t\tdocument.getElementById('content-wrapper')?.classList.toggle('toggled');
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 4. Menús colapsables (si usás lógica personalizada)
\t\t\t\t\t\t\tconst navLinks = document.querySelectorAll('.nav-link[data-toggle=\"collapse\"]');
\t\t\t\t\t\t\tnavLinks.forEach(function(navLink) {
\t\t\t\t\t\t\tnavLink.addEventListener('click', function(event) {
\t\t\t\t\t\t\t\tevent.preventDefault();
\t\t\t\t\t\t\t\tconst targetId = navLink.getAttribute('data-target');
\t\t\t\t\t\t\t\tconst targetCollapse = document.querySelector(targetId);
\t\t\t\t\t\t\t\tif (targetCollapse) {
\t\t\t\t\t\t\t\ttargetCollapse.classList.toggle('show');
\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t// 5. Dropdown de usuario
\t\t\t\t\t\t\tconst userDropdown = document.getElementById('userDropdown');
\t\t\t\t\t\t\tif (userDropdown) {
\t\t\t\t\t\t\tuserDropdown.addEventListener('click', function(event) {
\t\t\t\t\t\t\t\tevent.preventDefault();
\t\t\t\t\t\t\t\tconst dropdownMenu = this.nextElementSibling;
\t\t\t\t\t\t\t\tif (dropdownMenu) {
\t\t\t\t\t\t\t\tdropdownMenu.classList.toggle('show');
\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}
\t\t\t\t\t\t});
\t\t\t\t\t\t</script>

\t\t\t\t
\t\t\t\t";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "base.html.twig";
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
        return array (  872 => 484,  861 => 476,  849 => 467,  837 => 458,  825 => 449,  820 => 446,  807 => 445,  784 => 430,  767 => 11,  763 => 10,  759 => 9,  754 => 8,  741 => 7,  727 => 552,  725 => 445,  709 => 431,  707 => 430,  694 => 420,  670 => 399,  667 => 398,  663 => 396,  657 => 394,  655 => 393,  650 => 390,  580 => 318,  571 => 312,  567 => 311,  563 => 310,  559 => 309,  555 => 308,  551 => 307,  547 => 306,  543 => 305,  533 => 297,  531 => 296,  526 => 293,  517 => 287,  513 => 286,  509 => 285,  505 => 284,  495 => 276,  493 => 275,  489 => 273,  480 => 267,  476 => 266,  472 => 265,  468 => 264,  464 => 263,  460 => 262,  456 => 261,  452 => 260,  448 => 259,  444 => 258,  440 => 257,  436 => 256,  432 => 255,  428 => 254,  424 => 253,  420 => 252,  416 => 251,  412 => 250,  401 => 241,  399 => 240,  391 => 234,  388 => 233,  379 => 227,  376 => 226,  373 => 225,  371 => 224,  368 => 223,  359 => 216,  356 => 215,  354 => 214,  351 => 213,  342 => 206,  339 => 205,  336 => 204,  333 => 203,  330 => 201,  327 => 200,  318 => 193,  315 => 192,  312 => 191,  309 => 190,  306 => 188,  303 => 187,  294 => 181,  291 => 180,  288 => 179,  285 => 178,  282 => 177,  279 => 175,  276 => 174,  267 => 167,  264 => 166,  261 => 165,  258 => 164,  255 => 162,  252 => 161,  243 => 155,  240 => 154,  237 => 153,  234 => 152,  231 => 151,  228 => 149,  225 => 148,  216 => 142,  213 => 141,  210 => 140,  207 => 139,  204 => 138,  201 => 136,  199 => 135,  175 => 114,  170 => 112,  159 => 103,  150 => 101,  146 => 100,  61 => 17,  59 => 7,  51 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("<!DOCTYPE html>
<html>
\t<head>
\t\t<meta charset=\"UTF-8\">
\t\t<meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
\t\t<title>Instituto Local</title>
\t\t{% block stylesheets %}
\t\t\t<link rel=\"stylesheet\" href=\"{{asset('css/all.css')}}\">
\t\t\t<link rel=\"stylesheet\" href=\"{{asset('css/oter.css')}}\">
\t\t\t<link rel=\"stylesheet\" href=\"{{asset('css/container.css')}}\">
\t\t\t<link rel=\"stylesheet\" href=\"{{asset('css/styles.css')}}\">
\t\t\t<link href=\"https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css\" rel=\"stylesheet\" />

\t\t\t
\t\t\t\t
\t\t{% endblock %}
\t</head>

\t<style>
\t\t\t/* sidebar fijo y scrollable */
\t\t\t#accordionSidebar {
\t\t\tposition: fixed;
\t\t\ttop: 0;
\t\t\tleft: 0;
\t\t\twidth: 220px;
\t\t\theight: 100vh;
\t\t\toverflow-y: auto;
\t\t\toverflow-x: hidden;
\t\t\t-webkit-overflow-scrolling: touch;
\t\t\toverscroll-behavior: contain;
\t\t\tz-index: 1030;
\t\t\t}

\t\t\t/* el wrapper general, para que el contenido no quede debajo del sidebar */

\t\t\t/* Estado normal: sidebar expandida */
\t\t\t#wrapper {
\t\t\tmargin-left: 220px;
\t\t\ttransition: margin-left 0.3s ease;
\t\t\t}

\t\t\t.sidebar.toggled {
\t\t\t\twidth: 120px !important;
\t\t\t}

\t\t\t/* Estado contraído: sidebar reducida */
\t\t\tbody.sidebar-toggled #wrapper {
\t\t\tmargin-left: 120px;
\t\t\t}

\t\t\t/* scroll interno solo para la parte colapsable de Carreras */
\t\t\t#collapseTwo .collapse-inner {
\t\t\tmax-height: 250px;   
\t\t\toverflow-y: auto;
\t\t\toverflow-x: hidden;
\t\t\t-webkit-overflow-scrolling: touch;
\t\t\t}

\t\t\t/* Modo expandido: ícono + texto */
\t\t\t.sidebar .sidebar-icon,
\t\t\t.sidebar .sidebar-text {
\t\t\tdisplay: inline-block;
\t\t\t}

\t\t\t/* Modo contraído: ocultar solo el texto */
\t\t\t.sidebar.toggled .sidebar-text {
\t\t\tdisplay: none !important;
\t\t\t}

\t\t\t/* Opcional: ajustar padding/margin cuando está contraído */
\t\t\t.sidebar.toggled .nav-link {
\t\t\tpadding: 0.75rem 1rem;
\t\t\ttext-align: center;
\t\t\t}

\t\t\t/* Tamaño normal del ícono cuando la sidebar está expandida */
\t\t\t.sidebar .sidebar-icon {
\t\t\tfont-size: 10px !important;
\t\t\tmargin-right: 0.5rem;
\t\t\tdisplay: inline-block;
\t\t\ttext-align: center;
\t\t\twidth: 1.25rem;
\t\t\t}

\t\t\t/* Cuando la sidebar está contraída (.toggled) */
\t\t\t.sidebar.toggled .sidebar-icon {
\t\t\tfont-size: 24px !important; 
\t\t\twidth: 100% !important;
\t\t\tdisplay: inline-block !important;
\t\t\ttext-align: center !important;
\t\t\tline-height: 1.8 !important;
\t\t\t}

\t</style>

\t\t\t<body
\t\t\t\t\tid=\"page-top\">
\t\t\t\t\t\t<!--Page Wrapper 
\t\t\tDebug de roles
\t\t\t\t\t{% for rol in app.user.roles %}
\t\t\t\t<p >Rol: {{ rol }}</p> 
\t\t\t{% endfor %}
\t\t\t-->\t
\t\t\t\t\t
\t\t\t\t\t<div id=\"wrapper\">

\t\t\t\t\t\t<!-- Sidebar -->
\t\t\t\t\t\t<ul
\t\t\t\t\t\t\tclass=\"navbar-nav bg-gradient-primary sidebar sidebar-dark accordion\" id=\"accordionSidebar\" >

\t\t\t\t\t\t\t<!-- Sidebar - Brand -->
\t\t\t\t\t\t\t<a class=\"sidebar-brand d-flex align-items-center justify-content-center\" href=\"{{ path('app_home')}}\">
\t\t\t\t\t\t\t\t<div class=\"sidebar-brand-icon rotate-n-15\">
\t\t\t\t\t\t\t\t<img src=\"{{ asset('img/ISFT-12.jpg') }}\" alt=\"Logo\" width=\"60\" class=\"logo-circular\">
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t<div class=\"sidebar-brand-text mx-3\">Instituto Local
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</a>

\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr
\t\t\t\t\t\t\tclass=\"sidebar-divider my-0\">

\t\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr
\t\t\t\t\t\t\tclass=\"sidebar-divider\">

\t\t\t\t\t\t\t<!-- Heading -->
\t\t\t\t\t\t\t<div class=\"sidebar-heading\">
\t\t\t\t\t\t\t\tMenú
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t\t{% set mostrados = [] %}

\t\t\t\t\t\t\t\t{# PREINSCRIPTOS #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
\t\t\t\t\t\t\t\t\t{% if 'preinscriptos' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['preinscriptos']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"{{ path('app_vistaspreinscriptos') }}\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📝</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Preinscriptos</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t{# ESTUDIANTES #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') or is_granted('ROLE_ESTUDIANTE') %}
\t\t\t\t\t\t\t\t\t{% if 'estudiantes' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['estudiantes']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"{{ path('app_vistasestudiante') }}\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">🎓</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Estudiantes</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t{# CURSOS Y CURSADAS #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
\t\t\t\t\t\t\t\t\t{% if 'cursos' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['cursos']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionCursos(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👥</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\"> Comisiones, Cursos y Cursadas</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t{# FINALES #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_ADMIN') %}
\t\t\t\t\t\t\t\t\t{% if 'finales' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['finales']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"{{ path('app_vistasmesas') }}\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📚</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Finales</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t{# DOCENTES #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') or is_granted('ROLE_DOCENTE') %}
\t\t\t\t\t\t\t\t\t{% if 'docentes' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['docentes']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionDocentes(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👨‍🏫</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Docentes</span>\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t{# RRHH (solo SUPER_ADMIN) #}
\t\t\t\t\t\t\t\t{% if is_granted('ROLE_SUPER_ADMIN') %}
\t\t\t\t\t\t\t\t\t{% if 'rrhh' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['rrhh']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionPersonas(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">💼</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Recursos Humanos</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t{% if 'tecnicaturas' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['tecnicaturas']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"#\" onclick=\"clearSessionTecnicaturas(); return false;\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">📐</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Tecnicaturas y Asignaturas</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t\t\t{% if 'usuarios' not in mostrados %}
\t\t\t\t\t\t\t\t\t\t{% set mostrados = mostrados|merge(['usuarios']) %}
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link\" href=\"{{ path('app_user_index') }}\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👤</span>
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Usuarios</span>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t\t{% endif %}




\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Nav Item - Charts -->
\t\t\t\t\t\t\t{% if is_granted ('ROLE_SUPER_ADMIN')  %}
\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapseTwo\" aria-expanded=\"true\" aria-controls=\"collapseTwo\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">🏛️</span>
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Carreras</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapseTwo\" class=\"collapse\" aria-labelledby=\"headingTwo\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos de carreras</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_carreras_index')}}\">Estudiante Por Carrera</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_tecnicatura_index')}}\">Tecnicatura</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_asignatura_index')}}\">Asignatura</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_carreras_index')}}\">Carrera</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_comision_index')}}\">Comisiones</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_correlativa_index')}}\">Correlativas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_cursada_index')}}\">Cursadas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_curso_index')}}\">Curso</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_evaluacion_index')}}\">Evaluación</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_examen_alumno_index')}}\">Examen Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_examen_final_index')}}\">Examen Final</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_habilitante_index')}}\">Habilitante</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_examen_alumno_new')}}\">Ingreso de Examen Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_nota_index')}}\">Nota Anual de Alumno</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_cursada_docente_index')}}\">Cursadas Por Docentes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_revista_index')}}\">Revista</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_titulo_index')}}\">Título</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_horario_index')}}\">Horarios</a>

\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t{% endif %}
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t{% if is_granted ('ROLE_SUPER_ADMIN')  %}
\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapseTree\" aria-expanded=\"true\" aria-controls=\"collapseTree\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">👪</span>
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Personas</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapseTree\" class=\"collapse\" aria-labelledby=\"headingTree\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos de Personas</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_alumno_index')}}\">Estudiantes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_docente_index')}}\">Docentes</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_persona_index')}}\">Personas</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_rol_index')}}\">Rol</a>
\t\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t{% endif %}


\t\t\t\t\t\t\t<!-- Nav Item - Pages Collapse Menu -->
\t\t\t\t\t\t\t{% if is_granted ('ROLE_SUPER_ADMIN')  %}
\t\t\t\t\t\t\t<li class=\"nav-item\">
\t\t\t\t\t\t\t\t<a class=\"nav-link collapsed\" href=\"#\" data-toggle=\"collapse\" data-target=\"#collapsePages\" aria-expanded=\"true\" aria-controls=\"collapsePages\">
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-icon\">⚙️</span>\t\t\t\t\t\t
\t\t\t\t\t\t\t\t\t<span class=\"sidebar-text\">Configuración</span>
\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t<div id=\"collapsePages\" class=\"collapse\" aria-labelledby=\"headingPages\" data-parent=\"#accordionSidebar\">
\t\t\t\t\t\t\t\t\t<div class=\"bg-white py-2 collapse-inner rounded\">
\t\t\t\t\t\t\t\t\t\t<h6 class=\"collapse-header\">Datos Institucionales</h6>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_instituto_index')}}\">Instituto</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_telefono_index')}}\">Teléfono</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_localidad_index') }}\">Localidad</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_region_index')}}\">Región</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_provincia_index') }}\">Provincia</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_pais_index')}}\">Nacionalidad</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_turno_index') }}\">Turnos</a>
\t\t\t\t\t\t\t\t\t\t<a class=\"collapse-item\" href=\"{{ path('app_modalidad_index') }}\">Modalidad</a>\t\t\t\t\t
\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t
\t\t\t\t\t\t\t</li>
\t\t\t\t\t\t\t{% endif %}

\t\t\t\t\t\t\t<!-- Divider -->
\t\t\t\t\t\t\t<hr class=\"sidebar-divider d-none d-md-block\">

\t\t\t\t\t\t\t<!-- Sidebar Toggler (Sidebar) -->
\t\t\t\t\t\t\t
\t\t\t\t\t\t\t<div class=\"text-center d-none d-md-inline\">
\t\t\t\t\t\t\t\t<button class=\"rounded-circle border-0\" id=\"sidebarToggle\"></button>
\t\t\t\t\t\t\t</div>


\t\t\t\t\t\t</ul>
\t\t\t\t\t\t<!-- End of Sidebar -->

\t\t\t\t\t\t<!-- Content Wrapper -->
\t\t\t\t\t\t<div
\t\t\t\t\t\t\tid=\"content-wrapper\" class=\"d-flex flex-column\">

\t\t\t\t\t\t\t<!-- Main Content -->
\t\t\t\t\t\t\t<div
\t\t\t\t\t\t\t\tid=\"content\">

\t\t\t\t\t\t\t\t<!-- Topbar -->
\t\t\t\t\t\t\t\t<nav
\t\t\t\t\t\t\t\t\tclass=\"navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow\">

\t\t\t\t\t\t\t\t\t<!-- Sidebar Toggle (Topbar) -->
\t\t\t\t\t\t\t\t\t<button id=\"sidebarToggleTop\" class=\"btn btn-link d-md-none rounded-circle mr-3\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fa fa-bars\"></i>
\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t<div class=\"super\" style=\"position: absolute; left: 25%; top: 44%; transform: translateY(-50%); display: flex; align-items: center;\">
\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t






\t\t\t\t\t\t\t\t\t<!-- Topbar Navbar -->
\t\t\t\t\t\t\t\t\t<ul class=\"navbar-nav ml-auto\" id=\"topbarToggle\">

\t\t\t\t\t\t\t\t\t\t<!-- Nav Item - Search Dropdown (Visible Only XS) -->
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown no-arrow d-sm-none\">
\t\t\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"searchDropdown\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-search fa-fw\"></i>
\t\t\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t\t\t<!-- Dropdown - Messages -->
\t\t\t\t\t\t\t\t\t\t\t<div class=\"dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in\" aria-labelledby=\"searchDropdown\">
\t\t\t\t\t\t\t\t\t\t\t\t<form class=\"form-inline mr-auto w-100 navbar-search\">
\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"input-group\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<input type=\"text\" class=\"form-control bg-light border-0 small\" placeholder=\"Search for...\" aria-label=\"Search\" aria-describedby=\"basic-addon2\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t<div class=\"input-group-append\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<button class=\"btn btn-primary\" type=\"button\">
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-search fa-sm\"></i>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t\t</button>
\t\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t\t\t</form>
\t\t\t\t\t\t\t\t\t\t\t</div>
\t\t\t\t\t\t\t\t\t\t</li>



\t\t\t\t\t\t\t\t\t\t<div class=\"topbar-divider d-none d-sm-block\"></div>

\t\t\t\t\t\t\t\t\t\t<!-- Nav Item - User Information -->
\t\t\t\t\t\t\t\t\t\t<li class=\"nav-item dropdown no-arrow\">
\t\t\t\t\t\t\t\t\t\t\t{#<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"userDropdown\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t\t\t\t\t\t\t\t\t\t<span class=\"mr-2 d-none d-lg-inline text-gray-600 small\">{{ app.user.nombre }}</span>
\t\t\t\t\t\t\t\t\t\t\t\t<img class=\"img-profile rounded-circle\" src={{asset(\"img/undraw_profile.svg\")}}>
\t\t\t\t\t\t\t\t\t\t\t</a>#}

\t\t\t\t\t\t\t\t\t<a class=\"nav-link dropdown-toggle\" href=\"#\" id=\"userDropdown\" role=\"button\" data-toggle=\"dropdown\" aria-haspopup=\"true\" aria-expanded=\"false\">
\t\t\t\t<span class=\"mr-2 d-none d-lg-inline text-gray-600 small\">
\t\t\t\t\t{% if app.user and app.user.persona and is_granted('ROLE_USER') %}
\t\t\t\t\t\t{{ app.user.persona.nombre }}
\t\t\t\t\t{% else %}
\t\t\t\t\t\tInvitado
\t\t\t\t\t{% endif %}
\t\t\t\t</span>
\t\t\t\t<img class=\"img-profile rounded-circle\" src=\"{{ asset('img/undraw_profile.svg') }}\">
\t\t\t</a>



\t\t\t\t\t\t\t\t<!-- Dropdown - User Information -->
\t\t\t\t\t\t\t\t<div class=\"dropdown-menu dropdown-menu-right shadow animated--grow-in\" aria-labelledby=\"userDropdown\" >
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-user fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tProfile
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-cogs fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tConfiguracion
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<a class=\"dropdown-item\" href=\"#\">
\t\t\t\t\t\t\t\t\t\t<i class=\"fas fa-list fa-sm fa-fw mr-2 text-gray-400\"></i>
\t\t\t\t\t\t\t\t\t\tActivity Log
\t\t\t\t\t\t\t\t\t</a>
\t\t\t\t\t\t\t\t\t<div class=\"dropdown-divider\" style=\"display: flex; justify-content: center !important; align-items: center;\"></div>
                                        <p style=\"display: flex !important ; justify-content: center !important; align-items: center !important;\">
\t\t\t\t\t\t\t\t\t    <a class=\"buttonn\" style=\"margin: 0 auto !important; text-align: center !important; display: block;\" href=\"{{ path('app_logout')}}\">Salir</a>
\t\t\t\t\t\t\t\t\t\t</p>
\t\t\t\t\t\t\t\t\t </div>
\t\t\t\t\t\t\t</li>

\t\t\t\t\t\t</ul>

\t\t\t\t\t</nav>
\t\t\t\t\t<!-- End of Topbar -->\t\t\t\t
\t\t\t\t\t<!-- Begin Page Content -->
\t\t\t\t\t<div class=\"container_X\"> {% block body %}   {% endblock %}
\t\t\t\t\t\t</div> \t\t\t\t\t\t\t\t\t\t\t 
\t\t\t\t\t\t</div>\t\t
\t\t\t\t\t\t
\t\t\t\t\t\t
\t
\t\t\t\t\t<!-- End of Content Wrapper -->
\t\t\t</div>\t
\t\t\t\t<!-- End of Page Wrapper -->
\t\t\t\t<!-- Scroll to Top Button-->
\t\t\t\t<a class=\"scroll-to-top rounded\" href=\"#page-top\">
\t\t\t\t\t<i class=\"fas fa-angle-up\"></i>
\t\t\t\t</a>


\t\t\t\t{% block javascripts %}
\t\t\t\t\t<script>
\t\t\t\t\t\tfunction clearSessionTecnicaturas() {  //Al abrir la vista personalizada de TECNICATURAS limpia la sesiones anteriores. 
\t\t\t\t\t\t\t// URL a la que redirigir
\t\t\t\t\t\t\tvar url = '{{ path('app_vistas') }}';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionCursos() {  
\t\t\t\t\t\t\tvar url1 = '{{ path('app_vistascursada') }}';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionPersonas() {  
\t\t\t\t\t\t\tvar url1 = '{{ path('app_vistaspersona') }}';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tfunction clearSessionDocentes() {  
\t\t\t\t\t\t\tvar url1 = '{{ path('app_vistasdocente') }}';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}
\t\t\t\t\t\tfunction clearSessionEstudiantes() {  
\t\t\t\t\t\t\tvar url1 = '{{ path('app_vistasestudiante') }}';
\t\t\t\t\t\t\t// Redirigir dos veces
\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\tsetTimeout(function() {
\t\t\t\t\t\t\t\twindow.location.href = url1;
\t\t\t\t\t\t\t}, 200);
\t\t\t\t\t\t}

\t\t\t\t\t\tdocument.addEventListener(\"DOMContentLoaded\", function() {
\t\t\t\t\t\t\t// 1. Toggle del sidebar (principal)
\t\t\t\t\t\t\tconst sidebarToggle = document.getElementById('sidebarToggle');
\t\t\t\t\t\t\tconst sidebar = document.getElementById('accordionSidebar');
\t\t\t\t\t\t\tif (sidebarToggle && sidebar) {
\t\t\t\t\t\t\tsidebarToggle.addEventListener('click', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tdocument.body.classList.toggle('sidebar-toggled');
\t\t\t\t\t\t\t\tsidebar.classList.toggle('toggled');
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 2. Scroll personalizado del sidebar
\t\t\t\t\t\t\tconst sb = document.getElementById('accordionSidebar');
\t\t\t\t\t\t\tif (sb) {
\t\t\t\t\t\t\tsb.addEventListener('wheel', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tthis.scrollTop += e.deltaY;
\t\t\t\t\t\t\t}, { passive: false });
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 3. Toggle desde topbar (móvil)
\t\t\t\t\t\t\tconst sidebarToggleTop = document.getElementById('sidebarToggleTop');
\t\t\t\t\t\t\tif (sidebarToggleTop && sidebar) {
\t\t\t\t\t\t\tsidebarToggleTop.addEventListener('click', function(e) {
\t\t\t\t\t\t\t\te.preventDefault();
\t\t\t\t\t\t\t\tsidebar.classList.toggle('toggled');
\t\t\t\t\t\t\t\tdocument.getElementById('content-wrapper')?.classList.toggle('toggled');
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}

\t\t\t\t\t\t\t// 4. Menús colapsables (si usás lógica personalizada)
\t\t\t\t\t\t\tconst navLinks = document.querySelectorAll('.nav-link[data-toggle=\"collapse\"]');
\t\t\t\t\t\t\tnavLinks.forEach(function(navLink) {
\t\t\t\t\t\t\tnavLink.addEventListener('click', function(event) {
\t\t\t\t\t\t\t\tevent.preventDefault();
\t\t\t\t\t\t\t\tconst targetId = navLink.getAttribute('data-target');
\t\t\t\t\t\t\t\tconst targetCollapse = document.querySelector(targetId);
\t\t\t\t\t\t\t\tif (targetCollapse) {
\t\t\t\t\t\t\t\ttargetCollapse.classList.toggle('show');
\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t});

\t\t\t\t\t\t\t// 5. Dropdown de usuario
\t\t\t\t\t\t\tconst userDropdown = document.getElementById('userDropdown');
\t\t\t\t\t\t\tif (userDropdown) {
\t\t\t\t\t\t\tuserDropdown.addEventListener('click', function(event) {
\t\t\t\t\t\t\t\tevent.preventDefault();
\t\t\t\t\t\t\t\tconst dropdownMenu = this.nextElementSibling;
\t\t\t\t\t\t\t\tif (dropdownMenu) {
\t\t\t\t\t\t\t\tdropdownMenu.classList.toggle('show');
\t\t\t\t\t\t\t\t}
\t\t\t\t\t\t\t});
\t\t\t\t\t\t\t}
\t\t\t\t\t\t});
\t\t\t\t\t\t</script>

\t\t\t\t
\t\t\t\t{% endblock %}
\t\t\t</body>
\t\t</body>
\t</html>
", "base.html.twig", "C:\\xampp\\htdocs\\local\\templates\\base.html.twig");
    }
}
