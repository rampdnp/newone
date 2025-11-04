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

/* modules/news/templates/views-style-news-featuredslider.html.twig */
class __TwigTemplate_ad5a09c7ea7b48cf78d5599d3e4d7b7f extends Template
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
        // line 24
        yield "
<div class=\"container-fluid pt-5 mb-3\">
        <div class=\"container\">
            <div class=\"section-title\">
                <h4 class=\"m-0 text-uppercase font-weight-bold\">Featured News</h4>
            </div>
            <div class=\"owl-carousel news-carousel carousel-item-4 position-relative\">
\t\t\t";
        // line 31
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(($context["rows"] ?? null));
        foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
            // line 32
            yield "                <div class=\"position-relative overflow-hidden\" style=\"height: 300px;\">
                    <img class=\"img-fluid h-100\" src=\"";
            // line 33
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "url", [], "any", false, false, true, 33), "html", null, true);
            yield "\" style=\"object-fit: cover;\">
                    <div class=\"overlay\">
                        <div class=\"mb-2\">
                            <a class=\"badge badge-primary text-uppercase font-weight-semi-bold p-2 mr-2\"
                                href=\"\">Business</a>
                            <a class=\"text-white\" href=\"\"><small>Jan 01, 2045</small></a>
                        </div>
                        <a class=\"h6 m-0 text-white text-uppercase font-weight-semi-bold\" href=\"\">";
            // line 40
            yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, $context["row"], "title", [], "any", false, false, true, 40), "html", null, true);
            yield "</a>
                    </div>
                </div>
\t\t\t\t";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['row'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 44
        yield "               
               
               
                
            </div>
        </div>
    </div>
            ";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["rows"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "modules/news/templates/views-style-news-featuredslider.html.twig";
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
        return array (  80 => 44,  70 => 40,  60 => 33,  57 => 32,  53 => 31,  44 => 24,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "modules/news/templates/views-style-news-featuredslider.html.twig", "/var/www/html/web/modules/news/templates/views-style-news-featuredslider.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["for" => 31];
        static $filters = ["escape" => 33];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['for'],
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
