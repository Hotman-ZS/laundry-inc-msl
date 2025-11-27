<?php
$id = isset($_GET['edit']) ? $_GET['edit'] : '';
$query = mysqli_query($config, "SELECT * FROM levels WHERE id = '$id'");
$rowEdit = mysqli_fetch_assoc($query);

$level_id = $rowEdit['id'];

$queryModuls = mysqli_query($config, "SELECT * FROM moduls ORDER BY id DESC");
$rowModuls   = mysqli_fetch_all($queryModuls, MYSQLI_ASSOC);

$selectedModul = mysqli_query($config, "SELECT * FROM level_moduls WHERE level_id='$level_id'");
$selectedModulIds = [];
$rowSelectedModuls = mysqli_fetch_all($selectedModul, MYSQLI_ASSOC);
foreach ($rowSelectedModuls as $selectedModuls) {
    $selectedModulIds[] = $selectedModuls['modul_id'];
}

if (isset($_POST['save'])) {
    $level_id = $_POST['level_id'];
    $modul_id = $_POST['modul_id'];

    mysqli_query($config, "DELETE FROM level_moduls WHERE level_id ='$level_id'");

    foreach ($modul_id as $key => $modul) {
        $insert = mysqli_query($config, "INSERT INTO level_moduls (modul_id, level_id) VALUES ('$modul','$level_id')");
    }
    header("Location:?page=level&tambah=success");
}

?>
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?php echo isset($_GET['edit']) ? 'Update' : 'Tambah' ?> Level</h3>
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Level Name</label>
                        <input placeholder="Enter Level Name"
                            type="text" class="form-control"
                            value="<?php echo $rowEdit['name'] ?? '' ?>" readonly>

                        <input type="hidden" name="level_id" value="<?php echo $rowEdit['id'] ?? '' ?>">
                    </div>
                    <div class="mb-3">
                        <?php foreach ($rowModuls as $modul): ?>
                            <label for="" class="form-label">
                                <input type="checkbox"
                                    name="modul_id[]"
                                    value="<?php echo $modul['id'] ?>"
                                    <?php echo in_array($modul['id'], $selectedModulIds) ? 'checked' : '' ?>> <?php echo $modul['name'] ?>
                            </label>
                            <br>
                        <?php endforeach ?>
                    </div>
                    <button type="submit" class="btn btn-primary" name="save">Save Change</button>
                </form>
            </div>
        </div>
    </div>
</div>