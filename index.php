<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Insert Student</title>
    <style>
        body {
            font: 16px Arial;
            background: #d1d1d1;
            margin: 0;
            padding: 0;
        }
        #form-container {
            padding: 25px;
            background: #fff;
            max-width: 400px;
            margin: 50px auto;
            border-radius: 5px;
        }
        h2 {
            margin-bottom: 15px;
            text-align: center;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 12px;
        }
        button {
            padding: 8px 15px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #555;
        }
    </style>
</head>
<body>

<div id="form-container">
    <h2>Add New Student</h2>
    <form action="" method="POST">
        <input type="text" name="sname" placeholder="Enter Name" required>
        <input type="text" name="saddras" placeholder="Enter Password" required>
        
        <select name="sclass" required>
            <option value="">Select Class</option>
            <?php
            // Fetch classes from studentclass table
            $conn = mysqli_connect("localhost", "root", "", "crud") or die("Connection failed");
            $class_sql = "SELECT * FROM studentclass";
            $class_result = mysqli_query($conn, $class_sql) or die("Query Failed");
            while ($class_row = mysqli_fetch_assoc($class_result)) {
                echo "<option value='{$class_row['cid']}'>{$class_row['cname']}</option>";
            }
            ?>
        </select>
        
        <button type="submit" name="save">Save</button>
    </form>

    <?php
    if (isset($_POST['save'])) {
        $name = mysqli_real_escape_string($conn, $_POST['sname']);
        $pass = mysqli_real_escape_string($conn, $_POST['saddras']);
        $class = mysqli_real_escape_string($conn, $_POST['sclass']);

        $insert_sql = "INSERT INTO student (sname, saddras, sclass) VALUES ('$name', '$pass', '$class')";

        if (mysqli_query($conn, $insert_sql)) {
            echo "<p style='color:green;'>Record Inserted Successfully!</p>";
        } else {
            echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    }
    ?>
</div>

</body>
</html>
