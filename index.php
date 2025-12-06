<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Student Data</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .form-container {
            background: white;
            width: 420px;
            padding: 30px 35px;
            border-radius: 12px;
            box-shadow: 0px 6px 30px rgba(0, 0, 0, 0.12);
        }

        .form-container h1 {
            margin-bottom: 25px;
            text-align: center;
            color: #1e293b;
            font-size: 24px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            margin-bottom: 18px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #2563eb;
            outline: none;
            box-shadow: 0px 0px 6px rgba(37, 99, 235, 0.35);
        }

        button {
            width: 100%;
            padding: 13px;
            border: none;
            background: #2563eb;
            color: white;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.25s;
        }

        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h1>Store Student Data</h1>

        <form action="insert.php" method="post">
            <label for="firstName">First Name</label>
            <input type="text" name="first_name" id="firstName" required>

            <label for="lastName">Last Name</label>
            <input type="text" name="last_name" id="lastName" required>

            <label for="Gender">Gender</label>
            <input type="text" name="gender" id="Gender" required>

            <label for="Address">Address</label>
            <input type="text" name="address" id="Address" required>

            <label for="emailAddress">Email Address</label>
            <input type="email" name="email" id="emailAddress" required>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
