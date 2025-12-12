<?php
require_once "autoload.php";

$gestorTracks = new GestorTracks();
//Agregamos 50 productos
for ($i=1;$i<=50;$i++){
    $Tracks = new Tracks($i, "canción$i", rand(1,2));
    $gestorTracks->crear($Tracks);
}
    $gestorTracks->buscar(10);
    $gestorTracks->buscar(20);
//Actualizamos 2 productos
$gestorTracks->actualizar(10, "canciónmod", 'OGG'); //id, canción$, formato
$gestorTracks->actualizar(20, "canciónmod2", 'MP3');

//Eliminamos 2 productos
$gestorTracks->eliminar(30);
$gestorTracks->eliminar(40);

//Listamos
$playlist = $gestorTracks->listar();
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD PHP con POO y Arrays</title>
</head>
<body>

<!-- LISTADO -->
<h2>Listado de Productos</h2>

<?php if (empty($playlist)): ?>
    <p>No hay productos aún.</p>
<?php else: ?>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Formato</th>
    </tr>

    <?php foreach ($playlist as $p): ?>
    <tr>
        <td><?= $p->getId()?></td>
        <td><?= $p->getNombre()?></td>
        <td><?= $p->getFormato()?></td>
    </tr>
    <?php endforeach;?>
</table>

<?php endif; ?>

</body>
</html>