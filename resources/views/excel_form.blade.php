<!DOCTYPE html>
<html>
<head>
    <title>Upload Excel</title>
</head>
<body>
    <h2>Upload Excel File</h2>
    <form action="{{ route('excel.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="category">Category:</label>
        <input type="text" name="category" required><br><br>

        <label for="file">Choose Excel File:</label>
        <input type="file" name="file" accept=".xlsx,.xls" required><br><br>

        <button type="submit">Send</button>
    </form>
</body>
</html>
