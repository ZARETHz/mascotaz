<?php 
    include "./clases/Conexion.php";
    include "./clases/Crud.php";
    include "./header.php"; 

    $crud = new Crud();
    $id = $_POST['id'];
    $datos = $crud->obtenerDocumento($id);
?>

<div class="container">
        <div class="row">
            <div class="col">
              <div class="card mt-4 fondoDelete" style="border-radius:15px; background-color:#2c2c2c; box-shadow: 0 8px 20px rgba(0,0,0,0.15); border: 1px solid #00FFFF;">
                <div class="card-body">

                    <a href="index.php" class="btn btn-outline-info">
                        <i class="fa-solid fa-angles-left"></i> Regresar
                    </a>
                    <h2 style="color: #00FFFF;">Eliminar registro de Mascota</h2>
                    
                    <table class="table table-bordered" style="color: #F0F0F0; border-color: #00FFFF;">
                        <thead>
                            <tr style="color: #39FF14;">
                                <th>Nombre de la mascota</th>
                                <th>Edad</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Nombre del dueño</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="color: #F0F0F0;">
                                <td><?php echo $datos->nom_mascota; ?></td>
                                <td><?php echo $datos->edad; ?></td>
                                <td><?php echo $datos->especie; ?></td>
                                <td><?php echo $datos->raza; ?></td>
                                <td><?php echo $datos->nombre_dueño; ?></td>
                            </tr>
                        </tbody>
                    </table>
                    <hr>
                    
                    <div class="alert alert-danger text-center" role="alert" style="background-color: rgba(255, 0, 0, 0.15); border: 2px solid #FF3333; color: #F0F0F0;">
                        <h5 style="color: #FF3333;">¡ADVERTENCIA CRÍTICA!</h5>
                        <p class="mb-0">
                            **Está a punto de ELIMINAR permanentemente el registro de la mascota.**
                        </p>
                        <p class="mb-0">
                            Una vez eliminado, **no podrá ser recuperado**.
                        </p>
                    </div>
                    
                    <form action="./procesos/eliminar.php" method="POST">
                        <input type="text" name="id" value="<?php echo $datos->_id; ?>" hidden>
                        <button class="btn btn-danger" style="background-color: #FF3333; border: none;">
                            <i class="fa-solid fa-user-xmark"></i> Eliminar
                        </button>
                    </form>
                </div>
              </div>
            </div>
        </div>
    </div>

<?php include "./scripts.php"; ?>