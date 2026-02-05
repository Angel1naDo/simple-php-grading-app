<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Semester Project</title>

   <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }
        .container {
            width: 400px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background-color: #2c7be5;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #1a5bb8;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>PHP Semester Project</h1>

    <form method="post" action="results.php">
        <label>Student Name</label>
        <input type="text" name="student_name">

        <label>Grade 1</label>
        <input type="number" name="grade1" min="0" max="20">

        <label>Grade 2</label>
        <input type="number" name="grade2" min="0" max="20">

        <label>Grade 3</label>
        <input type="number" name="grade3" min="0" max="20">

        <button type="submit">Submit</button>
    </form>
</div>

</body>
</html>
