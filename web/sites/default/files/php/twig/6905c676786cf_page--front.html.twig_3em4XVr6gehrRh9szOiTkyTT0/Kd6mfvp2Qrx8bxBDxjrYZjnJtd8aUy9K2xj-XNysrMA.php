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

/* themes/ctimestheme/templates/page/page--front.html.twig */
class __TwigTemplate_95a19415ecc460b4b851341cb34b1b4c extends Template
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
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 48
        yield "
<div id=\"page-wrapper\" class=\"page-wrapper\">
\t<div
\t\tid=\"page\">
\t\t";
        // line 53
        yield "

\t\t<div class=\"row align-items-center bg-dark px-lg-5\">
\t\t\t<div class=\"col-lg-9\">
\t\t\t\t";
        // line 57
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "topbarleft", [], "any", false, false, true, 57), "html", null, true);
        yield "
\t\t\t</div>
\t\t\t<div class=\"col-lg-3 text-right d-none d-md-block\">
\t\t\t\t";
        // line 60
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "socilaicon", [], "any", false, false, true, 60), "html", null, true);
        yield "
\t\t\t</div>
\t\t</div>
\t\t<div class=\"row align-items-center bg-white py-3 px-lg-5\">
\t\t\t<div class=\"col-lg-4\">
\t\t\t\t<a href=\"/\" class=\"navbar-brand p-0 d-none d-lg-block\">
\t\t\t\t\t<h1 class=\"m-0 display-4 text-uppercase text-primary\">Biz<span class=\"text-secondary font-weight-normal\">News</span>
\t\t\t\t\t</h1>
\t\t\t\t</a>
\t\t\t</div>
\t\t\t<div class=\"col-lg-8 text-center text-lg-right\">
\t\t\t\t<a href=\"https://htmlcodex.com\"><img class=\"img-fluid\" src=\"img/ads-728x90.png\" alt=\"\"></a>
\t\t\t</div>
\t\t</div>

\t\t";
        // line 75
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "navbar", [], "any", false, false, true, 75), "html", null, true);
        yield "
\t\t<div class=\"container-fluid\">

\t\t\t<div class=\"row\">
\t\t\t\t<div class=\"col-lg-7 px-0\">
\t\t\t\t\t";
        // line 80
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "newsslider", [], "any", false, false, true, 80), "html", null, true);
        yield "
\t\t\t\t</div>
\t\t\t\t<div class=\"col-lg-5 px-0\">
\t\t\t\t\t";
        // line 83
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "newsrightslider", [], "any", false, false, true, 83), "html", null, true);
        yield "
\t\t\t\t</div>
\t\t\t</div>
\t\t</div>

\t\t";
        // line 88
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "featurednews", [], "any", false, false, true, 88), "html", null, true);
        yield "
\t</div>
</div>
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/ctimestheme/templates/page/page--front.html.twig";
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
        return array (  102 => 88,  94 => 83,  88 => 80,  80 => 75,  62 => 60,  56 => 57,  50 => 53,  44 => 48,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/ctimestheme/templates/page/page--front.html.twig", "/var/www/html/web/themes/ctimestheme/templates/page/page--front.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = [];
        static $filters = ["escape" => 57];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                [],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
