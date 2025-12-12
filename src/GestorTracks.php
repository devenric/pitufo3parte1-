<?php
class GestorTracks{
    private $playlist = [];

        function crear($objeto){
            $this->playlist[] = $objeto;
        }


        function buscar($id){
            foreach ($this->playlist as $objeto) {
                if ($objeto->getId() == $id) {
                    return $objeto;
                }
            }
        }
        function actualizar($id, $nombre, $formato){
            $objeto = $this->buscar($id);

            if ($objeto !== null) {
                $objeto->setNomb($nombre);
                $objeto->setFormato($formato);
                return true;
            }
            return false;
        }

        function eliminar($id){
            foreach ($this->playlist as $indice => $objeto) {
                if ($objeto->getId() == $id) {
                    unset($this->playlist[$indice]);
                    $this->playlist = array_values($this->playlist); //ordena elementos eliminados
                    return true;
                }
            }
            return false;
            //if $p->pgetid() == $indice
        }
        function listar(){
                return $this->playlist;
            }

}

?>