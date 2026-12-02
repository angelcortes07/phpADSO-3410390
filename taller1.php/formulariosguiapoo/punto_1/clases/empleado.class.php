<?php
class Empleado {
    private $nombre;
    private $sueldo;
    private $email;
    private $fecha_nacimiento;
    private $peso;
    private $altura;

    public function inicializar($nombre, $sueldo, $email, $fecha_nacimiento, $peso, $altura) {
        $this->nombre = $nombre;
        $this->sueldo = $sueldo;
        $this->email = $email;
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    private function debePagarImpuestos($sueldo) {
        return $sueldo > 2000000;
    }

    public function imprimirImpuestos() {
        echo "<h3>Información Tributaria</h3>";
        echo "Empleado: <strong>" . $this->nombre . "</strong><br>";
        echo "Correo: " . $this->email . " | Peso: " . $this->peso . " kg | Altura: " . $this->altura . " m<br>";
        
        if ($this->debePagarImpuestos($this->sueldo)) {
            echo "Estado: <strong>Debe pagar impuestos</strong> (sueldo superior a $2.000.000).<br>";
        } else {
            echo "Estado: <strong>No debe pagar impuestos</strong>.<br>";
        }
    }

    public function verificarVotacion() {
        $fecha_nac = new DateTime($this->fecha_nacimiento);
        $hoy = new DateTime();
        $edad = $hoy->diff($fecha_nac)->y;

        echo "<h3>Validación de Edad y Votación</h3>";
        echo "Edad actual: <strong>" . $edad . " años</strong><br>";

        if ($edad >= 18) {
            echo "Resultado: <strong>Puede votar</strong>.<br>";
        } else {
            echo "Resultado: <strong>No puede votar</strong> (es menor de edad).<br>";
        }
    }
}
?>