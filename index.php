<!DOCTYPE html>
<html>
<head>
    <title>WS101_Paraan_CASE-STUDY_3_Loopings</title>
    <style>
        table {
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid black;
            padding: 6px 12px;
            text-align: center;
        }
        .odd {
            background-color: yellow;
            font-weight: bold;
        }
        .header {
            background-color: #ddd;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <h2>Multiplication Table</h2>

    <form method="post">
        Rows: <input type="number" name="rows" min="1" required>
        Columns: <input type="number" name="cols" min="1" required>
        <input type="submit" value="Generate">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $rows = $_POST["rows"] + 0;
        $cols = $_POST["cols"] + 0;

        echo "<table>";

        
        echo "<tr>";
        echo "<th class='header'>X</th>";
        for ($col = 1; $col <= $cols; $col++) {
            echo "<th class='header'>" . $col . "</th>";
        }
        echo "</tr>";

        
        for ($row = 1; $row <= $rows; $row++) {
            echo "<tr>";
            echo "<th class='header'>" . $row . "</th>";

            for ($col = 1; $col <= $cols; $col++) {
                $product = $row * $col;

                if ($product % 2 != 0) {
                    echo "<td class='odd'>" . $product . "</td>";
                } else {
                    echo "<td>" . $product . "</td>";
                }
            }

            echo "</tr>";
        }

        echo "</table>";
    }
    ?>

</body>
</html>
