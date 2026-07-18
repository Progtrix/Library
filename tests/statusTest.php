<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../status.php';

class ZajamStatusTest extends TestCase
{
    public function testVracenaKnjigaImaStatusReturned()
    {
        $rezultat = odrediStatusZajma('2026-07-01', '2026-07-10');
        $this->assertEquals('returned', $rezultat['status']);
    }

    public function testNevracenaKnjigaPreRokaJeAktivna()
    {
        $sutra = date('Y-m-d', strtotime('+5 days'));
        $rezultat = odrediStatusZajma(null, $sutra);
        $this->assertEquals('active', $rezultat['status']);
    }

    public function testNevracenaKnjigaPoslijeRokaKasni()
    {
        $juce = date('Y-m-d', strtotime('-5 days'));
        $rezultat = odrediStatusZajma(null, $juce);
        $this->assertEquals('late', $rezultat['status']);
    }
}

?>