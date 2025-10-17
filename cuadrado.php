

<?php
class Cuadrado{
    private $lado;
    public function __construct($lado1){
      $this->lado=$lado1; 
    }
    public function Area(){
        $area=$this->lado*$this->$lado;
        return $area;

    }
    public function Perimetro(){
        $perimetre=4*$this->lado;
        return $perimetre;

    }
   public  function Volumen(){
        $volumen=$this->lado*$this->lado*$this->lado;
        return $volumen;
    }
    

}
$c= new cuadrado(6);

    echo "La area de este cuadrado es ".$c->Area()."<br>";
    echo "El perimetro de este cuadrado es :".$c->Perimetro()."<br>";
    echo "El volumen de este cuadrado es:".$c->Volumen()."<br>";
    
?>