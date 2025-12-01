<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../modules/obat/validation.php'; 

class ValidateNamaObatTest extends TestCase
{
    public function testNamaKurangDari4Karakter()
    {
        $this->assertFalse(validateNamaObat("Pan"));
    }

    public function testNamaLebihDari50Karakter()
    {
        $nama = "ParacetamolSuperExtraFormulaBaruSekaliBanget123456789";
        $this->assertFalse(validateNamaObat($nama));
    }

    public function testNamaHanyaAngka()
    {
        $this->assertFalse(validateNamaObat("123456"));
    }

    public function testNamaBerisiSimbol()
    {
        $this->assertFalse(validateNamaObat("Paracetamol!"));
    }

    public function testNamaValid()
    {
        $this->assertTrue(validateNamaObat("Paracetamol 500mg"));
    }
}


