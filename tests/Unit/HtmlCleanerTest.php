<?php

namespace Tests\Unit;

use App\Support\HtmlCleaner;
use PHPUnit\Framework\TestCase;

class HtmlCleanerTest extends TestCase
{
    private function clean(string $html): string
    {
        return (new HtmlCleaner('https://cablemanagement.nl'))->clean($html);
    }

    public function test_strips_elementor_wrappers_and_attributes(): void
    {
        $html = '<div class="elementor-section"><div class="elementor-widget-container" style="color:red"><h2 class="elementor-heading-title">Titel</h2><p style="x">Tekst</p></div></div>';
        $this->assertSame('<h2>Titel</h2><p>Tekst</p>', $this->clean($html));
    }

    public function test_internal_links_become_relative_and_external_get_noopener(): void
    {
        $out = $this->clean('<p><a href="https://cablemanagement.nl/contact/">c</a> <a href="https://example.com" target="_blank">e</a></p>');
        $this->assertStringContainsString('href="/contact/"', $out);
        $this->assertStringContainsString('href="https://example.com" target="_blank" rel="noopener"', $out);
    }

    public function test_forms_scripts_and_product_lists_are_removed(): void
    {
        $out = $this->clean('<p>Blijft</p><script>alert(1)</script><div class="elementor-widget-form"><form><input name="x"></form></div><div class="woocommerce"><ul class="products"><li>P</li></ul></div>');
        $this->assertSame('<p>Blijft</p>', $out);
    }

    public function test_elementor_button_becomes_button(): void
    {
        $out = $this->clean('<a class="elementor-button elementor-button-link" href="https://cablemanagement.nl/contact/"><span class="elementor-button-content-wrapper"><span class="elementor-button-text">Contact</span></span></a>');
        $this->assertStringContainsString('<a href="/contact/" class="btn btn-primary">', $out);
        $this->assertStringContainsString('Contact', $out);
    }

    public function test_images_keep_src_and_alt_and_lazy_load(): void
    {
        $out = $this->clean('<img class="x" src="https://cablemanagement.nl/wp-content/uploads/a.jpg" srcset="..." alt="Stoel" width="10">');
        $this->assertStringContainsString('src="/wp-content/uploads/a.jpg"', $out);
        $this->assertStringContainsString('alt="Stoel"', $out);
        $this->assertStringContainsString('loading="lazy"', $out);
        $this->assertStringNotContainsString('srcset', $out);
    }

    public function test_keeps_special_characters(): void
    {
        $this->assertSame('<p>Dé projectinrichter – één “test”</p>', $this->clean('<p>Dé projectinrichter &#8211; één &#8220;test&#8221;</p>'));
    }

    public function test_empty_paragraphs_are_removed(): void
    {
        $this->assertSame('<p>a</p>', $this->clean('<p>a</p><p>&nbsp;</p><p> </p>'));
    }

    public function test_empty_links_are_unwrapped(): void
    {
        $this->assertSame('<h3>Vraag?</h3>', $this->clean('<div class="elementor-toggle-title"><h3><a href="" class="elementor-toggle-title">Vraag?</a></h3></div>'));
    }
}
