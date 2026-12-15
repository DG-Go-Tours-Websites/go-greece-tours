<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The header copies gogreecetours.com: top bar, then Home, Self Drive, Chauffeur Driven, Coach Tours, About (mega menus of photo cards). */
class MainMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_matches_gogreecetours_order_and_mega_menus(): void
    {
        $this->seedContent();
        $html = $this->get('/about')->assertOk()->getContent();

        $desktop = substr($html, strpos($html, 'aria-label="Main"'), 60000);
        $order = array_map(fn ($l) => strpos($desktop, $l), ['>Home</a>', '>Self Drive', '>Chauffeur Driven', '>Coach Tours', '>FAQS</a>', '>About Us']);
        $this->assertSame($order, array_values(array_filter($order, 'is_int')), 'every item is there');
        $sorted = $order; sort($sorted);
        $this->assertSame($sorted, $order, 'in the source order');

        foreach (['mega-self', 'mega-chauffeur', 'mega-coach', 'mega-about'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        foreach (['Why Us', 'Meet Our Team', 'Testimonials', 'Blogs'] as $card) {
            $this->assertStringContainsString($card, $html);
        }
        $this->assertMatchesRegularExpression('#id="mobile-menu".*?>Home</a>#s', $html);
    }
}
