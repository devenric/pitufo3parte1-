<?php
class Tracks{
    protected $id;
    protected $nombre;
    protected $formato;

        function __construct($id,$nombre,$formato){
                //No te olvides de $this->parametro = $dato
$this->id = $id;
$this->nombre = $nombre;
$this->formato = $formato;

if ($this->formato == 1) {
    $this->formato = 'MP3';
}elseif($this->formato == 2){
    $this->formato = 'OGG';
}

        }
function getId(){
    return $this->id;
}
function getNombre(){
    return $this->nombre;
}
function getFormato(){
    return $this->formato;
}
function setNomb($nombre){
    $this->nombre = $nombre;
}
function setFormato($formato){
    $this->formato = $formato;
}
    }
?>