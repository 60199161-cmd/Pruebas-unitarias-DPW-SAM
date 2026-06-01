<?php
namespace App;
use PHPUnit\Framework\TestCase;
use App\calculadora;

class calculadoraTest extends TestCase {
    public function testSumar() {
        // Arrange
        $calc = new calculadora();
        // Act
        $result = $calc->sumar(2, 3);
        // Assert
        $this->assertEquals(5, $result);
    }
    public function testRestar() {
        $calc = new calculadora();
        $result = $calc->restar(5, 2);
        $this->assertEquals(3, $result);
    }
    public function testMultiplicar() {
        $calc = new calculadora();
        $result = $calc->multiplicar(2, 3);
        $this->assertEquals(6, $result);
    }
    public function testDividir() {
        $calc = new calculadora();
        $result = $calc->dividir(6, 2);
        $this->assertEquals(3, $result);
    }
    public function testDividirPorCero() {
        $calc = new calculadora();
        $this->expectException(\Exception::class);
        $calc->dividir(6, 0);
    }
    // ejercicios 01
    public function testEsPar() {
        $calc = new calculadora();
        $this->assertTrue($calc->esPar(4));
        $this->assertFalse($calc->esPar(5));
        $this->assertTrue($calc->esPar(0));
    }
    // ejercicios 02
    public function testEsPositivo() {
        $calc = new calculadora();
        $this->assertTrue($calc->esPositivo(5));
        $this->assertFalse($calc->esPositivo(-3));
        $this->assertFalse($calc->esPositivo(0));
    }
    // ejercicios 03
    public function testEsNegativo() {
        $calc = new calculadora();
        $this->assertTrue($calc->esNegativo(-5));
        $this->assertFalse($calc->esNegativo(3));
        $this->assertFalse($calc->esNegativo(0));
    }
    // ejercicios 04
    public function testEsCero() {
        $calc = new calculadora();
        $this->assertTrue($calc->esCero(0));
        $this->assertFalse($calc->esCero(5));
        $this->assertFalse($calc->esCero(-3));
    }

}