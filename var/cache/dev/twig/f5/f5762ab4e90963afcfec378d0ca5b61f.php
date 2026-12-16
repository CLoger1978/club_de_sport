<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* main/index.html.twig */
class __TwigTemplate_550858045c64cf3df55005f6698f2c56 extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];
    private \Twig\Runtime\EscaperRuntime $escaper;

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->escaper = $env->getRuntime('Twig\Runtime\EscaperRuntime');

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return $this->parent ??= $this->load("base.html.twig", 1);
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_5a27a8ba21ca79b61932376b2fa922d2 = $this->extensions["Symfony\\Bundle\\WebProfilerBundle\\Twig\\WebProfilerExtension"];
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->enter($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "main/index.html.twig"));

        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "main/index.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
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

        yield "Accueil - M2L Natation";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    // line 5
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

        // line 6
        yield "    <section class=\"hero-panel p-4 p-md-5 mb-4\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-8\">
                ";
        // line 9
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 9, $this->source); })()), "user", [], "any", false, false, false, 9)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 10
            yield "                    <p class=\"text-uppercase small opacity-75 mb-2\">Tableau de bord</p>
                    <h1 class=\"fw-bold mb-3\">Bienvenue, ";
            // line 11
            yield (string) $this->escaper->escape(CoreExtension::getAttribute($this->env, $this->source, CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 11, $this->source); })()), "user", [], "any", false, false, false, 11), "prenom", [], "any", false, false, false, 11), "html", null, true);
            yield " !</h1>
                    <p class=\"lead mb-4 opacity-75\">Suivez vos objectifs, vos compétences et votre progression en compétition.</p>
                ";
        } else {
            // line 14
            yield "                    <p class=\"text-uppercase small opacity-75 mb-2\">Maison des Ligues</p>
                    <h1 class=\"fw-bold mb-3\">M2L Natation</h1>
                    <p class=\"lead mb-4 opacity-75\">Gestion du suivi sportif : Un espace unique pour les sportifs et entraîneurs de natation</p>
                ";
        }
        // line 18
        yield "            </div>
            <div class=\"col-lg-4 text-lg-end\">
                ";
        // line 20
        if ((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 20, $this->source); })()), "user", [], "any", false, false, false, 20)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 21
            yield "                    <a class=\"btn btn-light me-2\" href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_performance");
            yield "\">Voir ma performance</a>
                    <a class=\"btn btn-outline-light\" href=\"";
            // line 22
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profil");
            yield "\">Mon profil</a>
                ";
        } else {
            // line 24
            yield "                    <a class=\"btn btn-light btn-lg\" href=\"";
            yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login");
            yield "\">Se connecter</a>
                ";
        }
        // line 26
        yield "            </div>
        </div>
    </section>

    <div class=\"row g-4\">
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"";
        // line 32
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_objectif_index");
        yield "\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Objectifs</h2>
                    <p class=\"text-muted mb-0\">Consulter et gérer les objectifs sportifs.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"";
        // line 40
        yield (string) $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_performance");
        yield "\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Performances</h2>
                    <p class=\"text-muted mb-0\">Suivre les progrès et les participations.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"";
        // line 48
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 48, $this->source); })()), "user", [], "any", false, false, false, 48)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_entrainement_index")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login")));
        yield "\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Entraînements</h2>
                    <p class=\"text-muted mb-0\">Consulter le calendrier des entraînements.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"";
        // line 56
        yield (string) (((($tmp = CoreExtension::getAttribute($this->env, $this->source, (isset($context["app"]) || array_key_exists("app", $context) ? $context["app"] : (function () { throw new RuntimeError('Variable "app" does not exist.', 56, $this->source); })()), "user", [], "any", false, false, false, 56)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_profil")) : ($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_login")));
        yield "\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Profil utilisateur</h2>
                    <p class=\"text-muted mb-0\">Accéder aux informations personnelles.</p>
                </div>
            </a>
        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        
        $__internal_5a27a8ba21ca79b61932376b2fa922d2->leave($__internal_5a27a8ba21ca79b61932376b2fa922d2_prof);

        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "main/index.html.twig";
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
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  190 => 56,  179 => 48,  168 => 40,  157 => 32,  149 => 26,  143 => 24,  138 => 22,  133 => 21,  131 => 20,  127 => 18,  121 => 14,  115 => 11,  112 => 10,  110 => 9,  105 => 6,  92 => 5,  69 => 3,  46 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends \x27base.html.twig\x27 %}

{% block title %}Accueil - M2L Natation{% endblock %}

{% block body %}
    <section class=\"hero-panel p-4 p-md-5 mb-4\">
        <div class=\"row align-items-center\">
            <div class=\"col-lg-8\">
                {% if app.user %}
                    <p class=\"text-uppercase small opacity-75 mb-2\">Tableau de bord</p>
                    <h1 class=\"fw-bold mb-3\">Bienvenue, {{ app.user.prenom }} !</h1>
                    <p class=\"lead mb-4 opacity-75\">Suivez vos objectifs, vos compétences et votre progression en compétition.</p>
                {% else %}
                    <p class=\"text-uppercase small opacity-75 mb-2\">Maison des Ligues</p>
                    <h1 class=\"fw-bold mb-3\">M2L Natation</h1>
                    <p class=\"lead mb-4 opacity-75\">Gestion du suivi sportif : Un espace unique pour les sportifs et entraîneurs de natation</p>
                {% endif %}
            </div>
            <div class=\"col-lg-4 text-lg-end\">
                {% if app.user %}
                    <a class=\"btn btn-light me-2\" href=\"{{ path(\x27app_performance\x27) }}\">Voir ma performance</a>
                    <a class=\"btn btn-outline-light\" href=\"{{ path(\x27app_profil\x27) }}\">Mon profil</a>
                {% else %}
                    <a class=\"btn btn-light btn-lg\" href=\"{{ path(\x27app_login\x27) }}\">Se connecter</a>
                {% endif %}
            </div>
        </div>
    </section>

    <div class=\"row g-4\">
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"{{ path(\x27app_objectif_index\x27) }}\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Objectifs</h2>
                    <p class=\"text-muted mb-0\">Consulter et gérer les objectifs sportifs.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"{{ path(\x27app_performance\x27) }}\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Performances</h2>
                    <p class=\"text-muted mb-0\">Suivre les progrès et les participations.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"{{ app.user ? path(\x27app_entrainement_index\x27) : path(\x27app_login\x27) }}\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Entraînements</h2>
                    <p class=\"text-muted mb-0\">Consulter le calendrier des entraînements.</p>
                </div>
            </a>
        </div>
        <div class=\"col-md-3\">
            <a class=\"card m2l-card h-100 text-decoration-none text-dark\" href=\"{{ app.user ? path(\x27app_profil\x27) : path(\x27app_login\x27) }}\">
                <div class=\"card-body p-4\">
                    <h2 class=\"h5\">Profil utilisateur</h2>
                    <p class=\"text-muted mb-0\">Accéder aux informations personnelles.</p>
                </div>
            </a>
        </div>
    </div>
{% endblock %}
", "main/index.html.twig", "C:\\Users\\BLEURVACQ\\M2L\\templates\\main\\index.html.twig");
    }
}
