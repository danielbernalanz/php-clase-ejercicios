<?php
$categorias = json_decode(file_get_contents("https://raw.githubusercontent.com/MAlejandroR/json_tv/refs/heads/main/tv.json"), true);

if (isset($_GET['categoria'])) {
    $filtro = $_GET['categoria'];
} else {
    $filtro = 'todas';
}
?>

    <h1>TV Online</h1>

    <form method="GET" action="television.php">
        <select name="categoria" onchange="this.form.submit()">

            <option value="todas">Todas</option>

            <?php foreach ($categorias as $categoria) { ?>

                <option value="<?= $categoria['name'] ?>"
                        <?php
                        if ($filtro == $categoria['name']) {
                            echo 'selected';
                        }
                        ?>>
                    <?= $categoria['name'] ?>
                </option>

            <?php } ?>

        </select>
    </form>

<?php
foreach ($categorias as $categoria) {

    if ($filtro == 'todas' || $filtro == $categoria['name']) {

        echo "<h2>" . $categoria['name'] . "</h2>";

        foreach ($categoria['channels'] as $canal) {

            if (isset($canal['web'])) {

                echo "<a href='" . $canal['web'] . "'>";
                echo "<img src='" . $canal['logo'] . "' width='100'>";
                echo "</a>";

            }
        }
    }
}
?>