<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="css/bootstrap.min.css">
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Editar o Eliminar Sitios</title>
<link rel="stylesheet" href="css/editSitios.css">
<link rel="icon" type="image/png" href="LoginPTC/images/logoicono.png">
</head>
<style>
.line-clamp p, .line-clamp{
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.container {
            max-width: 100%;
            padding: 20px;
        }
        .table-wrapper-text h2{
            color:#FFF;
        }
        .table-title{
            background: #000;
        }
        .table-wrapper {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 1px 5px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .table-responsive {
            overflow-x: auto;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        
        .table {
            min-width: 1000px; /* Ancho mínimo para mantener la estructura */
            margin-bottom: 0;
        }
        
        .table th {
            background-color: #f8f9fa;
            position: sticky;
            top: 0;
            z-index: 10;
            white-space: nowrap;
        }
        
        .line-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }
        .telephone-number{
            color: #FFF;
        }
        .telephone-number:hover{
            color: #FFF;
        }
        .table td {
            vertical-align: middle;
        }
        
        .btn {
            margin-left: 5px;
        }
        
        /* Estilos para mejorar la legibilidad en dispositivos pequeños */
        @media (max-width: 768px) {
            .table-wrapper {
                padding: 10px;
            }
            
            .table-title .row {
                flex-direction: column;
            }
            
            .table-title .col-sm-6 {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .btn {
                margin-bottom: 5px;
                width: 100%;
            }
        }
</style>
<body>
    <?php   
    session_start();
    if(!isset($_SESSION["usuario"]) || $_SESSION["rolid"] != "1"){
        header('Location: index.php');
    }
        include 'Tienda/templates/cabecera6.php';
        include('Backend/db.php')

    ?>
     <div class="container">
        <div class="table-wrapper">
            <form method="post" action="editSitios.php">
                <div class="table-title">
                    <div class="row">
                        <div class="col-sm-6 table-wrapper-text">
                            <h2><b>Editar Sitios</b></h2>
                        </div>
                        <div class="col-sm-6 d-flex justify-content-end flex-wrap">
                            <input type="submit" name="editar" value="Editar Registros" class="btn btn-success" data-toggle="modal"/>
                            <input type="submit" name="borrar" value="Eliminar Registros" class="btn btn-danger" data-toggle="modal" />
                            <button type="button" class="btn btn-info" onclick="location.reload()">Recargar Página</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead >
                            <tr>
                                <th>ID</th>     
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Calificación</th>
                                <th>Ubicación</th>
                                <th>Categoría</th>
                                <th>Información</th>
                                <th>Seleccionar</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                $sql = "SELECT * FROM places";
                                $result = mysqli_query($connection, $sql);
                                while($mostrar = mysqli_fetch_array($result)) {
                            ?>
                            <tr>
                                <td><?php echo $mostrar['id'] ?></td>
                                <td><?php echo ($mostrar['name']); ?></td>
                                <td><div class="line-clamp"><?php echo ($mostrar['description']); ?></div></td>
                                <td><?php echo $mostrar['rating']; ?></td>
                                <td><?php echo ($mostrar['location']); ?></td>
                                <td><?php echo ($mostrar['category']); ?></td>
                                <td><div class="line-clamp"><?php echo urldecode($mostrar['info']);?></div></td>
                                <?php echo "<td> <input type='checkbox' name='eliminar[]' value='".$mostrar['id']."'/> </td>"; ?>
                                <td>
                                    <a href="modificarSitio.php?parametro=<?php echo $mostrar['id']; ?>" class="btn btn-sm btn-seconday">
                                        <i class="material-icons" data-toggle="tooltip" title="Editar elemento">&#xE254;</i>
                                    </a>
                                </td>
                            </tr>
                            <?php 
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
                
                <?php 
                    if (isset($_POST['borrar'])) {
                        if (empty($_POST['eliminar'])) {
                            echo "<script>
                                alert('Debe seleccionar al menos un elemento para eliminar.');
                                window.location.href = 'editSitios.php';
                            </script>";
                        } else {
                            foreach ($_POST['eliminar'] as $id_borrar) {
                                $borrarDatos = $connection->query("DELETE FROM places WHERE id='$id_borrar'");
                            }
                            echo "<script>
                                alert('Archivos eliminados exitosamente.');
                                window.location.href = 'editSitios.php';
                            </script>";
                        }
                    }
                ?>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
    <?php include('includes/footer.php');?>
</body>
</html>     