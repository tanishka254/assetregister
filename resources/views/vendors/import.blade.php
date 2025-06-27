<!-- resources/views/vendors/import.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Import Vendors</title>
</head>
<body>
    @if (session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    @if ($errors->has('file'))
        <div style="color: red;">{{ $errors->first('file') }}</div>
    @endif

    <form action="{{ route('vendors.import') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="file">Choose Excel file:</label>
        <input type="file" name="file" accept=".xlsx,.xls" required>
        <button type="submit">Import Vendors</button>
    </form>
</body>
</html>
