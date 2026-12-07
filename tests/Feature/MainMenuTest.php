<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The header copies goasiantours.com: Home, Destinations and About Us mega menus, FAQs, Contact Us, Get Quote. */
class MainMenuTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_matches_goasiantours_order_and_mega_menus(): void
    {
        $this->seedContent();
        $html = $this->get('/about')->assertOk()->getContent();
        $desktop = substr($html, strpos($html, 'aria-label="Main"'), 30000);
        $order = array_map(fn ($l) => strpos($desktop, $l), ['>Home</a>', '>Destinations', '>About Us', '>FAQs</a>', '>Contact Us</a>']);
        $this->assertSame($order, array_values(array_filter($order, 'is_int')), 'every item is there');
        $sorted = $order;
        sort($sorted);
        $this->assertSame($sorted, $order, 'in the source order');
        foreach (['mega-destinations', 'mega-about'] as $id) {
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }
        foreach (['Japan', 'Thailand', 'Vietnam', 'Singapore', 'Who We Are', 'Meet Our Team', 'Terms and Conditions', 'Get Quote'] as $item) {
            $this->assertStringContainsString($item, $html);
        }
        $this->assertMatchesRegularExpression('#id="mobile-menu".*?>Home</a>#s', $html);
    }
}