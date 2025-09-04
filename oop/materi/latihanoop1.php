<?php
 
 class mobil {

    public $warna_mobil = "merah" ;
    public $suara_mobil = "emberrrrr" ;
 
  public function  warna()
{
    return "merah mengkilat";
}
public function suara()
{
    return "emberrrrrrr";
}
 }
$mobil1 = new mobil();
echo "warna mobill 1:" .$mobil1->warna_mobil . "<br>";
echo "suaara mobill 1:" .$mobil1->suara_mobil."<br>";
echo "mobil sangat " .$mobil1->warna()."<br>";